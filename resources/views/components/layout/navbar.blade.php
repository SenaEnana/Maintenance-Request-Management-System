<div x-data>
    <nav class="fixed top-0 left-0 right-0 z-50 h-16 bg-white/95 backdrop-blur border-b border-slate-200 dark:bg-slate-900/95 dark:border-slate-800 px-4 sm:px-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <button data-drawer-target="drawer-navigation" data-drawer-toggle="drawer-navigation"
                    aria-controls="drawer-navigation"
                    class="p-2 rounded-lg text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 lg:hidden">
                <i class="fas fa-bars text-base"></i>
                <span class="sr-only">Toggle sidebar</span>
            </button>

            <button x-on:click="$store.showSidebar.toggle()"
                    class="hidden lg:inline-flex p-2 rounded-lg text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                <i class="fas fa-bars text-base"></i>
                <span class="sr-only">Toggle sidebar</span>
            </button>

            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <span class="h-8 w-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-sm font-bold">
                    M
                </span>
                <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">MRM</span>
            </a>
        </div>

        <div class="flex items-center gap-3">
            <x-layout.sub.user-avatar />
        </div>
    </nav>
</div>