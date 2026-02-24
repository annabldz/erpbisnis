<x-app-layout title="Audit Logs">
    <x-card>
        <x-table :headers="['When', 'User', 'Action', 'Entity', 'Meta']">
            @forelse($logs as $log)
                <tr class="odd:bg-gray-50/60 dark:odd:bg-gray-900/40 hover:bg-pink-50/50 dark:hover:bg-gray-800/50">
                    <td class="px-4 py-3 text-sm">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3 text-sm">{{ $log->user?->name ?? 'System' }}</td>
                    <td class="px-4 py-3 text-sm font-semibold">{{ $log->action }}</td>
                    <td class="px-4 py-3 text-sm">{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                    <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-300">{{ $log->meta ? json_encode($log->meta) : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-4 text-center text-sm">No logs</td></tr>
            @endforelse
        </x-table>
        <div class="mt-3">{{ $logs->links() }}</div>
    </x-card>
</x-app-layout>


