<div class="max-w-6xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Request Types</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Categorize incoming maintenance requests (such as Repair, Installation, or Inspection).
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
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Add Request Type</h2>

            <div>
                <label for="request_type_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                    Request Type ID
                </label>
                <input id="request_type_id"
                       type="text"
                       wire:model="request_type_id"
                       placeholder="e.g. RT-01"
                       class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                @error('request_type_id')
                    <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                    Request Type Name
                </label>
                <input id="name"
                       type="text"
                       wire:model="name"
                       placeholder="e.g. Corrective Maintenance"
                       class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none">
                @error('name')
                    <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">
                    Description
                </label>
                <textarea id="description"
                          rows="3"
                          wire:model="description"
                          placeholder="When should this request type be selected?"
                          class="w-full rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2 text-sm text-slate-900 dark:text-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 outline-none"></textarea>
                @error('description')
                    <p class="mt-1 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    wire:loading.attr="disabled"
                    class="w-full inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-500 disabled:opacity-50 transition">
                <span wire:loading.remove wire:target="submit">Save Request Type</span>
                <span wire:loading wire:target="submit">Saving...</span>
            </button>
        </form>

        <!-- Existing Items Table -->
        <div class="lg:col-span-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-200/80 dark:border-slate-800">
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Registered Request Types</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-600 dark:text-slate-300">
                        <tr>
                            <th class="px-5 py-3 text-left font-medium">Code</th>
                            <th class="px-5 py-3 text-left font-medium">Name</th>
                            <th class="px-5 py-3 text-left font-medium">Description</th>
                            <th class="px-5 py-3 text-right font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/70 dark:divide-slate-800">
                        @forelse ($requestTypes as $requestType)
                            <tr wire:key="request-type-{{ $requestType->id }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                                <td class="px-5 py-3 font-mono text-xs text-slate-500 whitespace-nowrap">{{ $requestType->request_type_id }}</td>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-white whitespace-nowrap">{{ $requestType->name }}</td>
                                <td class="px-5 py-3 text-slate-600 dark:text-slate-300 max-w-xs truncate" title="{{ $requestType->description }}">
                                    {{ $requestType->description }}
                                </td>
                                <td class="px-5 py-3 text-right whitespace-nowrap">
                                    <button type="button"
                                            wire:click="deleteRequestType({{ $requestType->id }})"
                                            wire:confirm="Delete request type {{ $requestType->name }}?"
                                            class="inline-flex items-center rounded-lg bg-rose-50 dark:bg-rose-950/60 px-2.5 py-1.5 text-xs font-medium text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/60 transition">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">
                                    No request types added yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($requestTypes->hasPages())
                <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">
                    {{ $requestTypes->links() }}
                </div>
            @endif
        </div>
    </div>
</div>