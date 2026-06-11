<?php

namespace App\Http\Controllers;

use App\Jobs\ImportUsersJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        [$users, $startIndex] = $this->paginateUsers();

        return view('users.index', compact('users', 'startIndex'));
    }


    public function list()
    {
        [$users, $startIndex] = $this->paginateUsers();

        return response()->json([
            'html' => view('users._rows', compact('users', 'startIndex'))->render(),
            'nextCursor' => $users->nextCursor()?->encode(),
            'prevCursor' => $users->previousCursor()?->encode(),
        ]);
    }

    private function paginateUsers(): array
    {
        $search = trim((string) request('q', ''));

        $applySearch = function ($query) use ($search) {
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            }
        };

        $users = User::with('roles')
            ->tap($applySearch)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->cursorPaginate(50);

        $startIndex = 0;
        if ($first = $users->first()) {
            $startIndex = User::query()
                ->tap($applySearch)
                ->where(function ($query) use ($first) {
                    $query->where('created_at', '>', $first->created_at)
                        ->orWhere(function ($q) use ($first) {
                            $q->where('created_at', $first->created_at)
                                ->where('id', '>', $first->id);
                        });
                })
                ->count();
        }

        return [$users, $startIndex];
    }

    public function edit(User $user)
    {
        $roles = Role::pluck('name');

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'role' => ['nullable', 'string', Rule::exists(Role::class, 'name')],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $user->syncRoles($validated['role'] ? [$validated['role']] : []);

        return redirect()->route('users.index')->with('status', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'You cannot delete your own account here.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('status', 'User deleted successfully.');
    }

    public function template()
    {
        $csv = "name,email,password\n"
            ."John Doe,john.doe@example.com,Password123\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="users_import_template.csv"',
        ]);
    }

    /**
     * Receive one slice of the CSV file and append it to the assembled import file.
     */
    public function uploadChunk(Request $request)
    {
        $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[A-Za-z0-9-]+$/', 'max:64'],
            'index' => ['required', 'integer', 'min:0'],
            'total' => ['required', 'integer', 'min:1'],
            'chunk' => ['required', 'file'],
        ]);

        $dir = storage_path('app/imports');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $path = $dir.DIRECTORY_SEPARATOR.$request->input('upload_id').'.csv';

        // First chunk starts a fresh file; subsequent chunks append.
        $mode = (int) $request->input('index') === 0 ? 'wb' : 'ab';
        $out = fopen($path, $mode);
        $in = fopen($request->file('chunk')->getRealPath(), 'rb');
        stream_copy_to_stream($in, $out);
        fclose($in);
        fclose($out);

        return response()->json(['ok' => true]);
    }

    /**
     * Kick off the background import for a fully-uploaded file.
     */
    public function startImport(Request $request)
    {
        $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[A-Za-z0-9-]+$/', 'max:64'],
        ]);

        $id = $request->input('upload_id');
        $path = storage_path('app/imports'.DIRECTORY_SEPARATOR.$id.'.csv');

        if (! is_file($path)) {
            return response()->json(['message' => 'Uploaded file not found.'], 404);
        }

        Cache::put("import:{$id}", [
            'status' => 'queued',
            'total' => 0,
            'processed' => 0,
            'imported' => 0,
            'skipped' => 0,
        ], now()->addHour());

        ImportUsersJob::dispatch($id, $path);

        return response()->json(['import_id' => $id]);
    }

    /**
     * Report progress of a running/finished import (polled by the popup).
     */
    public function importProgress(string $id)
    {
        $progress = Cache::get("import:{$id}");

        if (! $progress) {
            return response()->json(['status' => 'unknown'], 404);
        }

        return response()->json($progress);
    }
}
