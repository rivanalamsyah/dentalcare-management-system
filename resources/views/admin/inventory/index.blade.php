<x-app-layout>
    <x-slot name="header">
        Inventory Management
    </x-slot>

    <!-- Stats Overview -->
    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <x-stat-card 
            title="Total Items" 
            value="{{ number_format($totalItems) }}" 
            change="" 
            desc="in inventory"
            icon="fas fa-boxes" 
            color="blue" 
        />
        <x-stat-card 
            title="Low Stock" 
            value="{{ number_format($lowStock) }}" 
            change="" 
            desc="items needing attention"
            icon="fas fa-exclamation-triangle" 
            color="red" 
        />
        <x-stat-card 
            title="Total Value" 
            value="Rp {{ number_format($totalValue, 0, ',', '.') }}" 
            change="" 
            desc="inventory worth"
            icon="fas fa-dollar-sign" 
            color="green" 
        />
    </div>

    <x-table 
        :headers="['Item Name', 'SKU', 'Category', 'Quantity', 'Status', 'Actions']"
        :actionLink="route('admin.inventory.create')"
        actionText="Add Item"
    >
        @foreach($items as $item)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors group">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="font-medium text-gray-900 dark:text-white">{{ $item->name }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-gray-500">
                {{ $item->sku ?? 'N/A' }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                {{ $item->category }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                {{ $item->quantity }} {{ $item->unit }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($item->quantity <= $item->reorder_level)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                        Low Stock
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                        In Stock
                    </span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('admin.inventory.edit', $item) }}" class="p-1 text-gray-400 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
            </td>
        </tr>
        @endforeach
    </x-table>
</x-app-layout>
