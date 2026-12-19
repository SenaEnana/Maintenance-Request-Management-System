<div class="max-w-6xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Service Locations</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Manage branches, sites, and service zones where technicians and equipment operate.
        </p>
    </div>

    @if (session()->has('message'))
        <div class="rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 px-4 py-3 text-sm font-medium text-emerald-800 dark:text-emerald-200">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Add Form -->
        <form wire:submit.prevent="submit"
              class="lg:col-span-1 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm p-5 space-y-4">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Add Service Location</h2>

            <div>
                <label for="location_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                    Location ID
                </label>
                <input id="location_id"
                       type="text"
                       wire:model="location_id"
                       placeholder="e.g. LOC-01"
                       class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                @error('location_id')
                    <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                    Service Location Name
                </label>
                <input id="name"
                       type="text"
                       wire:model="name"
                       placeholder="e.g. Main Branch / District Office"
                       class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                @error('name')
                    <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="street" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                    Street / Address
                </label>
                <input id="street"
                       type="text"
                       wire:model="street"
                       placeholder="e.g. Churchill Ave, Building 4"
                       class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                @error('street')
                    <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    wire:loading.attr="disabled"
                    class="w-full inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-500 disabled:opacity-50 transition">
                <span wire:loading.remove wire:target="submit">Save Location</span>
                <span wire:loading wire:target="submit">Saving...</span>
            </button>
        </form>

        <!-- Existing Items Table -->
        <div class="lg:col-span-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200/80 dark:border-slate-800">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Registered Service Locations</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-600 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3 text-left font-medium">Code</th>
                            <th class="px-5 py-3 text-left font-medium">Name</th>
                            <th class="px-5 py-3 text-left font-medium">Address</th>
                            <th class="px-5 py-3 text-right font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 dark:divide-slate-800">
                        @forelse ($locations as $location)
                            <tr wire:key="location-{{ $location->id }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                                <td class="px-5 py-3 font-mono text-xs text-slate-500 whitespace-nowrap">{{ $location->location_id }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-white whitespace-nowrap">{{ $location->name }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-300">{{ $location->street }}</td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <button type="button"
                                            wire:click="deleteLocation({{ $location->id }})"
                                            wire:confirm="Delete location {{ $location->name }}?"
                                            class="inline-flex items-center rounded-lg bg-rose-50 dark:bg-rose-950/60 px-2.5 py-1.5 text-xs font-medium text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/60 transition">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">
                                    No service locations added yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($locations->hasPages())
                <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>