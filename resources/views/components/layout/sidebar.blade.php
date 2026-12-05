<div x-data>
    <aside :class="$store.showSidebar.on ? 'lg:w-64' : 'lg:w-0'"
           x-transition.duration.300ms
           id="drawer-navigation"
           aria-label="Sidenav"
           class="fixed top-0 left-0 z-50 lg:z-40 w-64 lg:w-0 h-screen pt-16 transition-transform -translate-x-full bg-white border-r border-slate-200 lg:translate-x-0 dark:bg-slate-900 dark:border-slate-800">

