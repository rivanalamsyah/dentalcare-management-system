<x-app-layout>
    <x-slot name="header">
        Inventory Report
    </x-slot>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <x-stat-card 
            title="Total Items" 
            value="{{ number_format($totalItems) }}" 
            change="" 
            desc="unique SKUs"
            icon="fas fa-boxes" 
            color="blue" 
        />
        <x-stat-card 
            title="Total Valuation" 
            value="Rp {{ number_format($totalValue, 0, ',', '.') }}" 
            change="" 
            desc="asset value"
            icon="fas fa-sack-dollar" 
            color="green" 
        />
        <x-stat-card 
            title="Low Stock Alert" 
            value="{{ $lowStockItems->count() }}" 
            change="items" 
            desc="need reorder"
            icon="fas fa-exclamation-triangle" 
            color="yellow" 
        />
        <x-stat-card 
            title="Out of Stock" 
            value="{{ $outOfStockCount }}" 
            change="critical" 
            desc="items"
            icon="fas fa-ban" 
            color="red" 
        />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Low Stock Table -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                <h3 class="font-bold text-gray-900 dark:text-white text-lg">
                    <i class="fas fa-exclamation-circle text-yellow-500 mr-2"></i> Low Stock Items
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">Item Name</th>
                            <th class="px-6 py-4">Stock</th>
                            <th class="px-6 py-4">Reorder</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($lowStockItems as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $item->name }}</td>
                            <td class="px-6 py-4 text-red-600 font-bold">{{ $item->quantity }} {{ $item->unit }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $item->reorder_level }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 text-center text-gray-500">No low stock items.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Valued Assets -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                <h3 class="font-bold text-gray-900 dark:text-white text-lg">
                    <i class="fas fa-chart-bar text-green-500 mr-2"></i> Top Valued Assets
                </h3>
            </div>
             <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-4">Item Name</th>
                            <th class="px-6 py-4">Qty</th>
                            <th class="px-6 py-4 text-right">Total Value</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($topValuedItems as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $item->name }}</td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $item->quantity }}</td>
                            <td class="px-6 py-4 text-right font-bold text-gray-900 dark:text-white">
                                Rp {{ number_format($item->quantity * $item->unit_price, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-app-layout>
