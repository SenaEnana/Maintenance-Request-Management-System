<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header & Primary Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Technicians</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Manage field technicians, assigned locations, and specialties.</p>
        </div>
        <a href="{{ route('technician-component') }}"
           class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-500 transition">
            <i class="fas fa-plus mr-2 text-xs"></i> Add Technician
        </a>
    </div>

    <!-- Search Bar -->
    <div class="flex items-center justify-between bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">
            Showing {{ $technicians->total() }} {{ \Illuminate\Support\Str::plural('technician', $technicians->total()) }}
        </p>
