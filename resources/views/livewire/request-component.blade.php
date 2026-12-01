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

    <form wire:submit.prevent="submit"
          class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm p-6 space-y-5">
        <div>
            <label for="customer_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                Customer
            </label>
            <select id="customer_id"
                    wire:model="customer_id"
                    class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
