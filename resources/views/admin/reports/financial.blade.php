<x-app-layout>
    <x-slot name="header">
        Reports & Analytics
    </x-slot>

    <div class="mb-8 bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <form action="{{ route('admin.reports.financial') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4 w-full">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Start Date</label>
                    <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="w-full rounded-xl border-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-2">End Date</label>
                    <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="w-full rounded-xl border-gray-200 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
            </div>
            <button type="submit" class="px-6 py-3 bg-dental-blue-600 hover:bg-dental-blue-700 text-white font-bold rounded-xl transition-all h-[42px] flex items-center gap-2">
                <i class="fas fa-filter"></i> Apply Filter
            </button>
        </form>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <x-stat-card 
            title="Gross Revenue" 
            value="Rp {{ number_format($grossRevenue, 0, ',', '.') }}" 
            change="" 
            desc="{{ $startDate->format('M d') }} - {{ $endDate->format('M d, Y') }}"
            icon="fas fa-chart-pie" 
            color="blue" 
        />
        <x-stat-card 
            title="Net Profit" 
            value="Rp {{ number_format($netProfit, 0, ',', '.') }}" 
            change="" 
            desc="Collected Payments"
            icon="fas fa-wallet" 
            color="green" 
        />
        <x-stat-card 
            title="Outstanding" 
            value="Rp {{ number_format($outstanding, 0, ',', '.') }}" 
            change="" 
            desc="Unpaid Invoices"
            icon="fas fa-file-invoice" 
            color="orange" 
        />
    </div>

    <!-- Revenue Chart Area -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 mb-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Revenue Overview ({{ $startDate->year }})</h3>
            <div class="flex gap-2">
                <select class="text-sm border-gray-200 dark:border-gray-600 rounded-xl dark:bg-gray-700 dark:text-white">
                    <option>Yearly</option>
                    <option>Monthly</option>
                    <option>Weekly</option>
                </select>
                <button class="p-2 text-gray-400 hover:text-dental-blue-600"><i class="fas fa-download"></i></button>
            </div>
        </div>
        
        <!-- Fake Histogram using Flex -->
        <div class="h-64 flex items-end justify-between gap-2 px-4 pb-4 border-b border-gray-100 dark:border-gray-700">
            @php $maxVal = max($chartData) > 0 ? max($chartData) : 1; @endphp
            @foreach($chartData as $key => $amount)
            @php $height = ($amount / $maxVal) * 100; @endphp
            <div class="w-full flex flex-col justify-end group cursor-pointer">
                <div class="bg-dental-blue-500 dark:bg-dental-blue-600 rounded-t-lg hover:bg-dental-blue-400 transition-all relative w-full" style="height: {{ $height > 0 ? $height : 1 }}%">
                    <div class="opacity-0 group-hover:opacity-100 absolute -top-10 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-xs py-1 px-2 rounded shadow-lg whitespace-nowrap z-10">
                        Rp {{ number_format($amount, 0, ',', '.') }}
                    </div>
                </div>
                <div class="text-center text-xs text-gray-400 mt-2 font-medium">{{ ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'][$key] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Transaction List -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Recent Transactions</h3>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 uppercase font-semibold">
                <tr>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Transaction ID</th>
                    <th class="px-6 py-4">Patient</th>
                    <th class="px-6 py-4">Service</th>
                    <th class="px-6 py-4 text-right">Amount</th>
                    <th class="px-6 py-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @foreach($recentTransactions as $transaction)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $transaction->created_at->format('M d, Y') }}</td>
                    <td class="px-6 py-4 font-mono text-xs text-gray-500">#{{ $transaction->invoice_number }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $transaction->patient->name }}</td>
                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $transaction->appointment->service->name ?? 'Dental Service' }}</td>
                    <td class="px-6 py-4 text-right font-bold text-gray-900 dark:text-white">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($transaction->status == 'paid')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300">
                                Paid
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
