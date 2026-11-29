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

    <!-- Filters & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <div class="flex items-center gap-1.5">
            @foreach(['all' => 'All', 'Pending' => 'Pending', 'Completed' => 'Completed'] as $value => $label)
                <button wire:click="$set('statusFilter', '{{ $value }}')"
                        @class([
                            'px-3 py-1.5 rounded-lg text-xs font-medium transition',
                            'bg-indigo-600 text-white shadow-sm' => $statusFilter === $value,
                            'text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' => $statusFilter !== $value,
                        ])>
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="relative w-full sm:w-72">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Search customer, equipment..."
                   class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 focus:border-indigo-500 outline-none">
        </div>
    </div>

    <!-- Requests Table -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-600 dark:text-slate-300">
                    <tr>
                        <th class="px-5 py-3 text-left font-medium">#</th>
                        <th class="px-5 py-3 text-left font-medium">Customer</th>
                        <th class="px-5 py-3 text-left font-medium">Equipment</th>
                        <th class="px-5 py-3 text-left font-medium">Type</th>
                        <th class="px-5 py-3 text-left font-medium">Description</th>
                        <th class="px-5 py-3 text-left font-medium">Status</th>
                        <th class="px-5 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-800">
                    @forelse ($requests as $request)
                        @php $isCompleted = $request->status === 'Completed'; @endphp
                        <tr wire:key="request-{{ $request->id }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                            <td class="px-5 py-3.5 text-slate-500 font-mono text-xs">#{{ $request->id }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-900 dark:text-white whitespace-nowrap">
                                {{ optional($request->customer)->first_name }} {{ optional($request->customer)->last_name }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                {{ optional($request->equipment)->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                {{ optional($request->requestType)->name ?? 'N/A' }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 dark:text-slate-300 max-w-xs truncate" title="{{ $request->description }}">
                                {{ $request->description }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                    'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' => $isCompleted,
                                    'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' => ! $isCompleted,
                                ])>
                                    {{ $request->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                @if (! $isCompleted)
                                    <button wire:click="markCompleted({{ $request->id }})"
                                            class="inline-flex items-center rounded-lg bg-emerald-50 dark:bg-emerald-950/60 px-2.5 py-1.5 text-xs font-medium text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 transition">
                                        <i class="fas fa-check mr-1"></i> Complete
                                    </button>
                                @endif
                                <button wire:click="deleteRequest({{ $request->id }})"
                                        wire:confirm="Are you sure you want to delete request #{{ $request->id }}?"
                                        class="inline-flex items-center rounded-lg bg-rose-50 dark:bg-rose-950/60 px-2.5 py-1.5 text-xs font-medium text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/60 transition">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400">
                                No maintenance requests found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($requests->hasPages())
            <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</div>