@php($pageTitle = trim($__env->yieldContent('title')) ?: ($title ?? config('app.name', 'ERP')))

<x-app-layout :title="$pageTitle">
    @yield('content')
</x-app-layout>


