@props(['name', 'class' => 'h-5 w-5'])
@php
$paths = [
    'home' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 4l9 6.5V20a1 1 0 0 1-1 1h-5v-5H9v5H4a1 1 0 0 1-1-1v-9.5Z"/>',
    'cube' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5 12 12 3.75 7.5M12 3 20.25 7.5V16.5L12 21l-8.25-4.5V7.5L12 3z"/>',
    'tag' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7.5 7.5h.008v.008H7.5V7.5zM3.75 4.875c0-.621.504-1.125 1.125-1.125h4.126c.298 0 .583.118.793.329l7.837 7.837a1.125 1.125 0 0 1 0 1.591l-4.126 4.126a1.125 1.125 0 0 1-1.591 0L4.874 9.669a1.125 1.125 0 0 1-.329-.793V4.875z"/>',
    'arrows-up-down' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 9l4-4m0 0 4 4M7 5v14m14-4-4 4m0 0-4-4m4 4V5"/>',
    'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M18 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m16-8a4 4 0 1 0-8 0m8 0v4m0 0a4 4 0 1 0 8 0v-4a4 4 0 1 0-8 0z"/>',
    'id' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7.5 7.5h3m-3 3h3m-3 3H12m2.25 3H6.75A2.25 2.25 0 0 1 4.5 16.25v-8.5A2.25 2.25 0 0 1 6.75 5.5h10.5A2.25 2.25 0 0 1 19.5 7.75v8.5A2.25 2.25 0 0 1 17.25 18.5Z"/>',
    'building' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 21V7.5L12 3l7.5 4.5V21m-12-3h2.25v3H8.25v-3zM13.5 15H18m-4.5-3H18M4.5 12H9m-4.5 3H9"/>',
    'calendar' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25m10.5-2.25V5.25M4.5 9.75h15M5.25 6h13.5a1.5 1.5 0 0 1 1.5 1.5v11.25A1.5 1.5 0 0 1 18.75 20H5.25A1.5 1.5 0 0 1 3.75 18.75V7.5A1.5 1.5 0 0 1 5.25 6z"/>',
    'leave' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c-2.9 0-5.25 2.35-5.25 5.25S9.1 17.25 12 17.25 17.25 14.9 17.25 12 14.9 6.75 12 6.75z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5m0 15V21m9-9h-1.5M4.5 12H3m15.364 6.364-1.06-1.06M6.697 6.697 5.636 5.636m12.728 0-1.06 1.06M6.697 17.303l-1.06 1.06"/>',
    'receipt' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5M8.25 9.75h7.5m-7.5 3h4.5M3.75 4.125c0-.621.504-1.125 1.125-1.125h14.25c.621 0 1.125.504 1.125 1.125v15.75a.75.75 0 0 1-1.184.62l-1.866-1.4a.75.75 0 0 0-.89 0l-1.866 1.4a.75.75 0 0 1-.89 0l-1.866-1.4a.75.75 0 0 0-.89 0l-1.866 1.4a.75.75 0 0 1-1.184-.62z"/>',
    'cart' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3.75h1.386a.75.75 0 0 1 .735.587l.383 1.723m0 0L6.75 15h10.011a.75.75 0 0 0 .735-.587l1.154-5.353a.375.375 0 0 0-.366-.46H6.115M4.754 6.06l-.383-1.723m0 0L3.72 2.25M16.5 19.5a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0zm-8.25 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0z"/>',
    'chart' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18m18 0H3m3-4.5 4.5-4.5 3 3L21 6"/>',
    'arrow-down-tray' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A1.25 1.25 0 0 0 4.25 20h15.5A1.25 1.25 0 0 0 21 18.75V16.5M7.5 10.5 12 15l4.5-4.5M12 4.5V15"/>',
    'shield' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 4.5 6v6c0 4.419 3.134 6.918 7.03 8.208a.75.75 0 0 0 .47 0C16.866 18.918 20 16.419 20 12V6L12 3.75z"/>',
    'key' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a5.25 5.25 0 0 0-5.25 5.25 5.2 5.2 0 0 0 .24 1.56L3 19.5v1.5h3v-1.5h1.5V18h1.5l2.755-2.755A5.25 5.25 0 1 0 15.75 5.25zM18 9.75h.008v.008H18V9.75z"/>',
    'check' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 9 17.25l10.5-10.5"/>',
    'danger' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.948 3.378c-.866-1.5-3.03-1.5-3.896 0L2.697 16.126Z"/>',
    'book-open' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75c-1.488-1.055-3.356-1.5-5.25-1.5A2.25 2.25 0 0 0 4.5 7.5v9.75c0 .621.504 1.125 1.125 1.125 1.894 0 3.762.445 5.25 1.5m1.125-13.125c1.488-1.055 3.356-1.5 5.25-1.5A2.25 2.25 0 0 1 19.5 7.5v9.75c0 .621-.504 1.125-1.125 1.125-1.894 0-3.762.445-5.25 1.5m1.125-13.125v13.125m0 0c-1.488-1.055-3.356-1.5-5.25-1.5-1.621 0-3.17.356-4.5 1.043m9.75-11.625c1.488-1.055 3.356-1.5 5.25-1.5 1.621 0 3.17.356 4.5 1.043"/>',
];
@endphp
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" {{ $attributes->merge(['class' => $class]) }}>
    {!! $paths[$name] ?? '' !!}
</svg>


