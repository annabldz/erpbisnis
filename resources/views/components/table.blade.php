@props(['headers' => []])
<div class="overflow-hidden rounded-2xl border border-gray-200 shadow-sm dark:border-gray-800">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    @foreach($headers as $header)
                        <th scope="col" class="sticky top-0 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-600 dark:text-gray-300 bg-gray-50 dark:bg-gray-900">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-800 dark:bg-gray-950">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>


