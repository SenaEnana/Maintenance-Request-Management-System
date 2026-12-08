<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MRM') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/assets/scss/app.scss', 'resources/assets/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100">
    <x-layout.navbar />
    <x-layout.sidebar />

    <div x-data>
        <main :class="$store.showSidebar.on ? 'lg:ml-64' : 'lg:ml-0'"
              class="p-4 sm:p-6 pt-20 transition-all duration-300 min-h-screen">
            {{ $slot }}
        </main>
    </div>

    @stack('modals')

    <script src="/plugins/toast/toast.js"></script>
    <script>
        window.addEventListener('toast', (event) => {
            const { type = 'info', message = '' } = event.detail || {};
            const titles = { info: 'Information', success: 'Success', warning: 'Warning', error: 'Error' };
            if (typeof Notify === 'function') {
                new Notify({
                    title: `${titles[type] || 'Notice'}!`,
                    text: message,
                    showCloseButton: true,
                    showIcon: false,
                    customClass: `c-${type}`,
                    speed: 400,
                    autoclose: true,
                    autotimeout: 4500,
                });
            }
        });
    </script>

    @livewireScriptConfig
</body>
</html>