@extends('layouts.app')

@section('title', 'Docs')

@section('content')
<div class="space-y-6">
    <x-card title="Purpose & Scope">
        <p class="text-sm leading-6 text-gray-700 dark:text-gray-300">
            Mini ERP for inventory, sales, purchasing, HR, and admin controls. Clear flows, guard rails for roles, and exports for handoffs.
        </p>
    </x-card>

    <x-card title="Modules & Capabilities">
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            @foreach($modules as $module)
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm dark:border-gray-800 dark:bg-gray-900/50">
                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ $module['name'] }}</div>
                    <p class="mt-1 text-gray-700 dark:text-gray-300">{{ $module['description'] }}</p>
                </div>
            @endforeach
        </div>
    </x-card>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Inventory / Sales / Purchasing Flow">
            <pre class="mermaid text-sm">
flowchart LR
    PO[Purchase Order Draft] -->|Submit| POApproved[PO Approved]
    POApproved -->|Receive| StockIn[Stock Increases]
    StockIn --> Inventory[Item On-hand]
    Inventory --> SO[Sales Order Draft]
    SO -->|Confirm| SOConfirmed[SO Confirmed]
    SOConfirmed --> Pick[Pick/Ship]
    Pick --> StockOut[Stock Decreases]
    StockOut --> Invoice[Invoice/Payment]
    Inventory --> Adjust[Stock Adjustment]
    Adjust --> Inventory
            </pre>
        </x-card>

        <x-card title="Data Model (ER)">
            <pre class="mermaid text-sm">
erDiagram
    ITEMS ||--o{ STOCK_TRANSACTIONS : updates
    ITEMS ||--o{ SALES_ORDER_LINES : sold_in
    ITEMS ||--o{ PURCHASE_ORDER_LINES : bought_in
    CONTACTS ||--o{ SALES_ORDERS : customer
    CONTACTS ||--o{ PURCHASE_ORDERS : vendor
    SALES_ORDERS ||--o{ SALES_ORDER_LINES : lines
    PURCHASE_ORDERS ||--o{ PURCHASE_ORDER_LINES : lines
    DEPARTMENTS ||--o{ EMPLOYEES : assigns
    EMPLOYEES ||--o{ ATTENDANCE : logs
    EMPLOYEES ||--o{ LEAVE_REQUESTS : requests
    USERS ||--o{ AUDIT_LOGS : records
            </pre>
        </x-card>
    </div>

    <x-card title="Roles & Permissions">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 dark:text-gray-400">
                        <th class="px-2 py-2 font-semibold">Role</th>
                        <th class="px-2 py-2 font-semibold">Can</th>
                        <th class="px-2 py-2 font-semibold">Limits</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($roles as $role)
                        <tr class="align-top">
                            <td class="px-2 py-3 font-semibold text-gray-900 dark:text-gray-100">{{ $role['role'] }}</td>
                            <td class="px-2 py-3 text-gray-700 dark:text-gray-300">{{ $role['can'] }}</td>
                            <td class="px-2 py-3 text-gray-700 dark:text-gray-300">{{ $role['limits'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <x-card title="Available Exports (Excel/PDF)">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 dark:text-gray-400">
                        <th class="px-2 py-2 font-semibold">Dataset</th>
                        <th class="px-2 py-2 font-semibold">Formats</th>
                        <th class="px-2 py-2 font-semibold">Where</th>
                        <th class="px-2 py-2 font-semibold">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach($exports as $export)
                        <tr class="align-top">
                            <td class="px-2 py-3 font-semibold text-gray-900 dark:text-gray-100">{{ $export['name'] }}</td>
                            <td class="px-2 py-3 text-gray-700 dark:text-gray-300">{{ $export['formats'] }}</td>
                            <td class="px-2 py-3 text-gray-700 dark:text-gray-300">{{ $export['access'] }}</td>
                            <td class="px-2 py-3 text-gray-700 dark:text-gray-300">{{ $export['notes'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <x-card title="Usage Tips">
        <ul class="list-disc space-y-2 pl-5 text-sm text-gray-700 dark:text-gray-300">
            <li>Use categories before adding items so stock and reporting stay tidy.</li>
            <li>Confirm a sales order only when stock is available; receiving a purchase order restocks automatically.</li>
            <li>Prefer stock transactions for corrections instead of editing item quantities directly.</li>
            <li>Admins review leave; only superadmins can import/export, restore, or force delete.</li>
            <li>Keep dates and statuses set—reports and exports filter by these fields.</li>
        </ul>
    </x-card>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/mermaid@10/dist/mermaid.min.js"></script>
<script>
    const mermaidTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'default';
    mermaid.initialize({ startOnLoad: true, theme: mermaidTheme });
</script>
@endpush


