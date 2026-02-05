<x-app-layout>
    <x-slot name="header">
        Invoices & Billing
    </x-slot>

    <!-- Stats -->
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <x-stat-card 
            title="Total Revenue (Monthly)" 
            value="Rp {{ number_format($totalRevenue, 0, ',', '.') }}" 
            change="" 
            desc="vs last month"
            icon="fas fa-chart-line" 
            color="blue" 
        />
        <x-stat-card 
            title="Outstanding" 
            value="Rp {{ number_format($outstanding, 0, ',', '.') }}" 
            change="" 
            desc="pending payments"
            icon="fas fa-clock" 
            color="yellow" 
        />
        <x-stat-card 
            title="Overdue" 
            value="Rp {{ number_format($overdue, 0, ',', '.') }}" 
            change="" 
            desc="needs attention"
            icon="fas fa-exclamation-circle" 
            color="red" 
        />
        <x-stat-card 
            title="Paid Invoices" 
            value="{{ number_format($paidCount) }}" 
            change="" 
            desc="this month"
            icon="fas fa-check-circle" 
            color="green" 
        />
    </div>

    <x-table 
        :headers="['Invoice ID', 'Patient', 'Date', 'Amount', 'Status', 'Actions']"
        :actionLink="route('admin.invoices.create')"
        actionText="Generate Invoice"
    >
        @foreach($invoices as $invoice)
        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors group">
            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-gray-500">
                #{{ $invoice->invoice_number }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="font-medium text-gray-900 dark:text-white">{{ $invoice->patient->name }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                {{ $invoice->created_at->format('M d, Y') }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">
                Rp {{ number_format($invoice->amount, 0, ',', '.') }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                @if($invoice->status == 'paid')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                        Paid
                    </span>
                @elseif($invoice->status == 'pending')
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                        Pending
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300">
                        {{ ucfirst($invoice->status) }}
                    </span>
                @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="p-1 text-gray-400 hover:text-dental-blue-600 dark:hover:text-dental-blue-400 transition-colors" title="View Details">
                        <i class="fas fa-eye"></i>
                    </a>
                </div>
            </td>
        </tr>
        @endforeach
    </x-table>
</x-app-layout>
