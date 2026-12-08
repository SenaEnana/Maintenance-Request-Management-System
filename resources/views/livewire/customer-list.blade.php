<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header & Primary Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900 dark:text-white">Customers</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Manage registered customers, contact details, and locations.</p>
        </div>
        <a href="{{ route('customer-component') }}"
           class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-indigo-500 transition">
            <i class="fas fa-plus mr-2 text-xs"></i> Add Customer
        </a>
    </div>

    <!-- Search Bar -->
    <div class="flex items-center justify-between bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-sm">
        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">
            Showing {{ $customers->total() }} {{ \Illuminate\Support\Str::plural('customer', $customers->total()) }}
        </p>

        <div class="relative w-full sm:w-72">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Search name, email, phone..."
                   class="w-full pl-8 pr-3 py-2 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-900 focus:border-indigo-500 outline-none">
        </div>
    </div>

    <!-- Customers Table -->
    <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-600 dark:text-slate-300">
                    <tr>
                        <th class="px-5 py-3 text-left font-medium">#</th>
                        <th class="px-5 py-3 text-left font-medium">Name</th>
                        <th class="px-5 py-3 text-left font-medium">Email</th>
                        <th class="px-5 py-3 text-left font-medium">Phone</th>
                        <th class="px-5 py-3 text-left font-medium">Location</th>
                        <th class="px-5 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200/70 dark:divide-slate-800">
                    @forelse ($customers as $customer)
                        <tr wire:key="customer-{{ $customer->id }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                            <td class="px-5 py-3.5 text-slate-500 font-mono text-xs">#{{ $customer->id }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-900 dark:text-white whitespace-nowrap">
                                {{ $customer->first_name }} {{ $customer->last_name }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                {{ $customer->email }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                {{ $customer->phone }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 dark:text-slate-400 whitespace-nowrap">
                                {{ $customer->location }}
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                <button type="button"
                                        wire:click="deleteCustomer({{ $customer->id }})"
                                        wire:confirm="Delete customer {{ $customer->first_name }} {{ $customer->last_name }}?"
                                        class="inline-flex items-center rounded-lg bg-rose-50 dark:bg-rose-950/60 px-2.5 py-1.5 text-xs font-medium text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-rose-900/60 transition">
                                    <i class="fas fa-trash-alt mr-1"></i> Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400">
                                No customers found in the database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="px-5 py-3 border-t border-slate-200 dark:border-slate-800">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</div>