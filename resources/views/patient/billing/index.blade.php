<x-app-layout>
    <x-slot name="header">
        Billing & Invoices
    </x-slot>

    <!-- Billing Summary -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-gradient-to-br from-dental-blue-600 to-dental-blue-700 rounded-2xl p-6 text-white shadow-lg shadow-dental-blue-500/20">
            <p class="text-blue-100 text-sm font-medium mb-1">Total Outstanding</p>
            <h2 class="text-3xl font-bold mb-4">Rp {{ number_format($totalOutstanding, 0, ',', '.') }}</h2>
            <button class="bg-white text-dental-blue-600 px-4 py-2 rounded-xl text-sm font-bold hover:bg-blue-50 transition-colors shadow-sm">
                Pay Now
            </button>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
            <h3 class="font-bold text-gray-900 dark:text-white mb-4">Payment Methods</h3>
            <div class="flex items-center gap-4">
                <div class="h-12 w-16 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center text-2xl text-gray-400">
                    <i class="fab fa-cc-visa"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">Visa ending in 4242</p>
                    <p class="text-xs text-gray-500">Expires 12/26</p>
                </div>
                <button class="ml-auto text-sm text-dental-blue-600 dark:text-dental-blue-400 font-medium">Edit</button>
            </div>
        </div>
    </div>

    <!-- Invoices List -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="font-bold text-gray-900 dark:text-white">Invoice History</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Invoice ID</th>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 font-semibold">Service</th>
                        <th class="px-6 py-4 font-semibold">Amount</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse($invoices as $inv)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4 font-mono text-gray-500">#{{ $inv->invoice_number }}</td>
                        <td class="px-6 py-4 text-gray-900 dark:text-white">{{ $inv->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $inv->appointment->service->name ?? 'General Service' }}</td>
                        <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">Rp {{ number_format($inv->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @if($inv->status == 'paid')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                    Paid
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                                    {{ ucfirst($inv->status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                             <button class="text-gray-400 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors">
                                <i class="fas fa-download"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">No invoices found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
