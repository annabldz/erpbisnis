<x-app-layout title="User Management">
    <x-card>
        <x-table :headers="['Name', 'Email', 'Role', 'Actions']">
            @foreach($users as $user)
                <tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
                    <td class="px-4 py-3 text-sm font-semibold">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-sm">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-sm"><x-badge variant="primary">{{ $user->role }}</x-badge></td>
                    <td class="px-4 py-3 text-sm">
                        <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="role" class="rounded-lg border border-gray-200 px-2 py-1 text-sm dark:border-gray-700">
                                <option value="staff" {{ $user->role === 'staff' ? 'selected' : '' }}>Staff</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="superadmin" {{ $user->role === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                            </select>
                            <x-button type="submit" variant="ghost">Update</x-button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </x-table>
    </x-card>
</x-app-layout>


