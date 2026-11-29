<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header & Primary Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Maintenance Requests</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Track, filter, and resolve incoming equipment maintenance requests.</p>
        </div>
        <a href="{{ route('request-component') }}"
           class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-500 transition">
            <i class="fas fa-plus mr-2 text-xs"></i> New Request
        </a>
    </div>

