<x-app-layout title="Import / Export">
    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Export">
            <div class="space-y-3">
                @foreach($exportEntities as $entity)
                    <form method="POST" action="{{ route('admin.export', ['entity' => $entity]) }}" class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 px-3 py-2 dark:border-gray-800">
                        @csrf
                        <div class="text-sm font-semibold capitalize">{{ str_replace('-', ' ', $entity) }}</div>
                        <div class="flex items-center gap-2">
                            <input type="hidden" name="format" value="excel">
                            <x-button type="submit" variant="primary">Excel</x-button>
                            <button type="submit" class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800" onclick="this.form.format.value='pdf'">PDF</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </x-card>

        <x-card title="Import">
            <form method="POST" action="{{ route('admin.import', ['entity' => 'items']) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid gap-3">
                    <x-select name="entity" label="Dataset">
                        @foreach($importEntities as $entity)
                            <option value="{{ $entity }}">{{ ucfirst($entity) }}</option>
                        @endforeach
                    </x-select>
                    <x-input type="file" name="file" label="CSV / Excel file" />
                </div>
                @if(session('import_errors'))
                    <x-card title="Errors" class="bg-rose-50 dark:bg-rose-900/20">
                        <ul class="space-y-1 text-sm text-rose-700 dark:text-rose-100">
                            @foreach(session('import_errors') as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </x-card>
                @endif
                <div class="flex items-center justify-end gap-2">
                    <x-button type="submit" variant="primary">Import</x-button>
                </div>
            </form>
            <div class="mt-4 space-y-2 text-sm text-gray-600 dark:text-gray-300">
                <div class="font-semibold">Templates</div>
                @foreach($templates as $entity => $headers)
                    <div class="rounded-lg border border-gray-200 px-3 py-2 text-xs dark:border-gray-800">
                        <div class="font-semibold capitalize">{{ $entity }}</div>
                        <div class="text-gray-500">{{ implode(', ', $headers) }}</div>
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>
</x-app-layout>


