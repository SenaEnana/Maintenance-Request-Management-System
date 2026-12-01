<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Submit Maintenance Request</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Log a new maintenance issue for a customer and piece of equipment.
        </p>
    </div>

    @if (session()->has('message'))
        <div class="rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 px-4 py-3 text-sm font-medium text-emerald-800 dark:text-emerald-200">
            {{ session('message') }}
        </div>
    @endif
