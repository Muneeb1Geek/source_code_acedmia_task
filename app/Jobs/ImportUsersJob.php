<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ImportUsersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private const CHUNK = 1000;

    private const IMPORT_ROUNDS = 10;

    public int $timeout = 3600;

    public function __construct(
        public string $importId,
        public string $path,
    ) {}

    public function handle(): void
    {
        if (! is_file($this->path)) {
            $this->fail('Import file missing.');

            return;
        }

        $roleId = Role::where('name', 'user')->value('id');
        $morph = (new User)->getMorphClass();

        $total = $this->countDataRows();
        $this->update(['status' => 'processing', 'total' => $total]);

        $handle = fopen($this->path, 'rb');
        fgetcsv($handle); // skip header

        $buffer = [];
        $processed = 0;
        $imported = 0;
        $skipped = 0;

        $hashedPassword = Hash::make('Password123', [
            'rounds' => self::IMPORT_ROUNDS,
        ]);

        while (($row = fgetcsv($handle)) !== false) {
            // Ignore fully blank lines.
            if ($row === [null] || (count($row) === 1 && trim((string) $row[0]) === '')) {
                continue;
            }

            $processed++;

            $name = trim((string) ($row[0] ?? ''));
            $email = strtolower(trim((string) ($row[1] ?? '')));
            $password = (string) ($row[2] ?? '');

            if ($name === '' || $password === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $skipped++;

                continue;
            }

            $buffer[$email] = [
                'name' => $name,
                'email' => $email,
                'password' => $hashedPassword,
                'email_verified_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($buffer) >= self::CHUNK) {
                [$ins, $skip] = $this->flush($buffer, $roleId, $morph);
                $imported += $ins;
                $skipped += $skip;
                $buffer = [];
                $this->update([
                    'processed' => $processed,
                    'imported' => $imported,
                    'skipped' => $skipped,
                ]);
            }
        }

        if ($buffer !== []) {
            [$ins, $skip] = $this->flush($buffer, $roleId, $morph);
            $imported += $ins;
            $skipped += $skip;
        }

        fclose($handle);
        @unlink($this->path);

        $this->update([
            'status' => 'done',
            'processed' => $processed,
            'imported' => $imported,
            'skipped' => $skipped,
        ]);
    }

    /**
     * Bulk-insert a batch of users (skipping duplicate emails) and assign the user role.
     *
     * @param  array<string, array<string, mixed>>  $buffer  keyed by email
     * @return array{0: int, 1: int}  [inserted, skipped]
     */
    private function flush(array $buffer, ?int $roleId, string $morph): array
    {
        $emails = array_keys($buffer);

        // Which of these emails already exist? Those rows will be ignored on insert.
        $existing = User::whereIn('email', $emails)->pluck('email')->all();
        $rows = array_values($buffer);

        User::insertOrIgnore($rows);

        $inserted = count($buffer) - count($existing);
        $skipped = count($existing);

        if ($roleId) {
            // Pivot rows only for users we actually inserted in this batch.
            $newEmails = array_values(array_diff($emails, $existing));
            if ($newEmails !== []) {
                $ids = User::whereIn('email', $newEmails)->pluck('id');
                $pivot = $ids->map(fn ($id) => [
                    'role_id' => $roleId,
                    'model_type' => $morph,
                    'model_id' => $id,
                ])->all();
                DB::table('model_has_roles')->insertOrIgnore($pivot);
            }
        }

        return [$inserted, $skipped];
    }

    private function countDataRows(): int
    {
        $count = 0;
        $handle = fopen($this->path, 'rb');
        while (($line = fgets($handle)) !== false) {
            if (trim($line) !== '') {
                $count++;
            }
        }
        fclose($handle);

        return max(0, $count - 1); // minus header
    }

    private function update(array $changes): void
    {
        $current = Cache::get("import:{$this->importId}", []);
        Cache::put("import:{$this->importId}", array_merge($current, $changes), now()->addHour());
    }

    public function failed(\Throwable $e): void
    {
        $this->update(['status' => 'failed', 'error' => $e->getMessage()]);
        @unlink($this->path);
    }
}
