<div x-data>
    <aside :class="$store.showSidebar.on ? 'lg:w-64' : 'lg:w-0'"
           x-transition.duration.300ms
           id="drawer-navigation"
           aria-label="Sidenav"
           class="fixed top-0 left-0 z-50 lg:z-40 w-64 lg:w-0 h-screen pt-16 transition-transform -translate-x-full bg-white border-r border-slate-200 lg:translate-x-0 dark:bg-slate-900 dark:border-slate-800">

        <div class="flex items-center justify-between bg-slate-50 dark:bg-slate-800/60 px-4 py-3 border-b border-slate-200 dark:border-slate-800 lg:hidden">
            <span class="text-sm font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                MRM System
            </span>
            <button type="button"
                    data-drawer-hide="drawer-navigation"
                    aria-controls="drawer-navigation"
                    class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-200/70 hover:text-slate-900 dark:hover:bg-slate-700 dark:hover:text-white">
                <i class="fas fa-xmark text-base"></i>
                <span class="sr-only">Close menu</span>
            </button>
        </div>

        <div :class="$store.showSidebar.on ? 'lg:block' : 'lg:hidden'"
             class="h-full overflow-y-auto px-3 py-4 bg-white dark:bg-slate-900">
            <ul class="space-y-1.5">
                <x-layout.sub.sidebar-item label="{{ __('Dashboard') }}" icon="fa-solid fa-gauge"
                    route="{{ route('dashboard') }}" />

                <x-layout.sub.sidebar-collapse id="catalog" label="{{ __('Setup & Catalog') }}" icon="fa-solid fa-sliders">
                    <x-layout.sub.sidebar-collapse-item label="{{ __('Job Types') }}" route="/job-types" />
                    <x-layout.sub.sidebar-collapse-item label="{{ __('Equipment') }}" route="/equipments" />
                    <x-layout.sub.sidebar-collapse-item label="{{ __('Service Locations') }}" route="/service-locations" />
                    <x-layout.sub.sidebar-collapse-item label="{{ __('Request Types') }}" route="/request-types" />
                </x-layout.sub.sidebar-collapse>

                <x-layout.sub.sidebar-collapse id="operations" label="{{ __('Operations') }}" icon="fa-solid fa-clipboard-list">
                    <x-layout.sub.sidebar-collapse-item label="{{ __('New Request') }}" route="/requests" />
                    <x-layout.sub.sidebar-collapse-item label="{{ __('Add Customer') }}" route="/customers" />
                    <x-layout.sub.sidebar-collapse-item label="{{ __('Add Technician') }}" route="/technicians" />
                </x-layout.sub.sidebar-collapse>
            </ul>

            <div class="pt-4 mt-4 border-t border-slate-200 dark:border-slate-800">
                <p class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Directories
                </p>
                <ul class="space-y-1.5">
                    <x-layout.sub.sidebar-item label="{{ __('Customers') }}" icon="fa-solid fa-users" route="/customer-list" />
                    <x-layout.sub.sidebar-item label="{{ __('Technicians') }}" icon="fa-solid fa-user-gear" route="/technician-list" />
                    <x-layout.sub.sidebar-item label="{{ __('Maintenance Requests') }}" icon="fa-solid fa-wrench" route="/request-list" />
                </ul>
            </div>
        </div>
    </aside>
</div>