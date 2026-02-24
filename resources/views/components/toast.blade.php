@php
$success = session('success');
$error = session('error') ?? (session('errors') ? session('errors')->first() : null);
@endphp
@if($success || $error)
    <div class="mb-4 space-y-2">
        @if($success)
            <div class="flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-100">
                <x-icon name="check" class="h-4 w-4" />
                <span>{{ $success }}</span>
            </div>
        @endif
        @if($error)
            <div class="flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 dark:border-rose-800 dark:bg-rose-900/40 dark:text-rose-100">
                <x-icon name="danger" class="h-4 w-4" />
                <span>{{ $error }}</span>
            </div>
        @endif
    </div>
@endif


