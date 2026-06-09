@php
    // Absolute row number for the first row on this page (computed in the controller).
    $i = $startIndex + 1;
@endphp
@forelse ($users as $user)
    <tr>
        <td>{{ $i }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>
            @forelse ($user->roles as $role)
                <span class="badge badge-primary">{{ $role->name }}</span>
            @empty
                <span class="text-muted small">—</span>
            @endforelse
        </td>
        <td>{{ $user->created_at?->format('Y-m-d') }}</td>
        <td class="text-center">
            @can('users.edit')
                <a href="{{ route('users.edit', $user) }}" class="btn btn-info btn-circle btn-sm" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
            @endcan
            @can('users.delete')
                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-circle btn-sm" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            @endcan
            @cannot('users.edit')
                @cannot('users.delete')
                    <span class="text-muted small">—</span>
                @endcannot
            @endcannot
        </td>
    </tr>
    @php $i++; @endphp
@empty
    <tr>
        <td colspan="6" class="text-center text-muted">No users found.</td>
    </tr>
@endforelse
