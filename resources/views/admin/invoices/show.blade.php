<x-app-layout>
    <div class="flex items-center justify-between mb-8 text-gray-900 dark:text-white">
        <div>
            <h2 class="text-xl font-bold">Invoice #{{ $invoice->invoice_number }}</h2>
            <p class="text-sm text-gray-500">Created on {{ $invoice->created_at->format('M d, Y') }}</p>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                <i class="fas fa-print mr-2"></i> Print
            </button>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm max-w-4xl mx-auto" id="invoice-pdf">
        <!-- Header -->
        <div class="flex justify-between items-start border-b border-gray-100 dark:border-gray-700 pb-8 mb-8 text-gray-900 dark:text-white">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-dental-blue-500 to-dental-teal-400 flex items-center justify-center text-white font-bold text-xl">
                    <i class="fas fa-tooth"></i>
                </div>
                <span class="text-xl font-bold tracking-tight">Dental<span class="text-dental-blue-400">Care</span></span>
            </div>
            <div class="text-right text-gray-500 dark:text-gray-400 text-sm">
                <p>Jl. Kaliurang km 14</p>
                <p>Sleman, DIY 55584</p>
                <p>+62 855-9114-2923</p>
                <p>billing@dentalcare.com</p>
            </div>
        </div>

        <!-- Bill To -->
        <div class="flex justify-between mb-8 text-gray-900 dark:text-white">
            <div>
                <h4 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Bill To</h4>
                <p class="font-bold">{{ $invoice->patient->name }}</p>
                <p class="text-sm text-gray-500">{{ $invoice->patient->address ?? 'N/A' }}</p>
                <p class="text-sm text-gray-500">{{ $invoice->patient->email }}</p>
                <p class="text-sm text-gray-500">{{ $invoice->patient->phone }}</p>
            </div>
            <div class="text-right">
                <div class="mb-2">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block">Invoice Status</span>
                    <span class="font-bold uppercase {{ $invoice->status === 'paid' ? 'text-emerald-500' : 'text-amber-500' }}">{{ $invoice->status }}</span>
                </div>
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block">Total Due</span>
                    <span class="text-2xl font-bold text-dental-blue-600">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="mb-8">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white">
                        <th class="py-3 text-xs font-bold text-gray-400 uppercase tracking-wider">Description</th>
                        <th class="py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Qty</th>
                        <th class="py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Price</th>
                        <th class="py-3 text-xs font-bold text-gray-400 uppercase tracking-wider text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-900 dark:text-white">
                    @if($invoice->appointment && $invoice->appointment->service)
                    <tr>
                        <td class="py-4 font-medium">
                            {{ $invoice->appointment->service->name }}
                            <p class="text-xs text-gray-500 font-normal">Treatment on {{ $invoice->appointment->scheduled_at->format('M d, Y') }}</p>
                        </td>
                        <td class="py-4 text-right text-gray-600 dark:text-gray-400">1</td>
                        <td class="py-4 text-right text-gray-600 dark:text-gray-400">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                        <td class="py-4 text-right font-bold">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                    </tr>
                    @else
                    <tr>
                        <td class="py-4 font-medium">
                            Dental Service / Treatment
                        </td>
                        <td class="py-4 text-right text-gray-600 dark:text-gray-400">1</td>
                        <td class="py-4 text-right text-gray-600 dark:text-gray-400">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                        <td class="py-4 text-right font-bold">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Totals -->
        <div class="flex justify-end border-t border-gray-200 dark:border-gray-700 pt-8 text-gray-900 dark:text-white">
            <div class="w-64 space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                    <span class="font-medium">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600 dark:text-gray-400">Paid Amount</span>
                    <span class="font-medium">Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-lg font-bold border-t border-gray-100 dark:border-gray-700 pt-3">
                    <span class="">Balance Due</span>
                    <span class="text-dental-blue-600">Rp {{ number_format($invoice->amount - $invoice->paid_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-12 pt-8 border-t border-gray-100 dark:border-gray-700 text-center text-gray-900 dark:text-white">
            <p class="text-sm text-gray-500">Thank you for choosing DentalCare!</p>
            <p class="text-xs text-gray-400 mt-2">Due Date: {{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : 'N/A' }}</p>
        </div>
    </div>
</x-app-layout>
