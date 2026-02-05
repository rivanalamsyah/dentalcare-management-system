<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ __('Generate Invoice') }}
        </h2>
        <a href="{{ route('admin.invoices.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm max-w-5xl mx-auto">
        <form action="{{ route('admin.invoices.store') }}" method="POST">
            @csrf
            
            <!-- Invoice Header -->
            <div class="flex flex-col md:flex-row justify-between items-start border-b border-gray-100 dark:border-gray-700 pb-8 mb-8 gap-8">
                <div>
                    <h3 class="text-lg font-bold text-dental-blue-600 dark:text-dental-blue-400 mb-2">INVOICE</h3>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <span class="font-semibold">Invoice #:</span>
                        <input type="text" value="INV-{{ date('Y') }}-0001" readonly class="bg-gray-50 dark:bg-gray-900 border-none rounded-md px-2 py-1 text-sm w-32 cursor-not-allowed">
                    </div>
                    <div class="flex items-center gap-2 mt-2 text-sm text-gray-600 dark:text-gray-400">
                        <span class="font-semibold">Date:</span>
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" class="border-gray-200 dark:border-gray-700 rounded-md px-2 py-1 text-sm dark:bg-gray-800 dark:text-white">
                    </div>
                </div>
                <div class="w-full md:w-1/3">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Bill To (Patient)</label>
                    <select name="patient_id" class="w-full border-gray-200 dark:border-gray-700 rounded-xl shadow-sm dark:bg-gray-800 dark:text-white">
                        <option value="">Select Patient...</option>
                        @foreach(range(1,5) as $i)
                            <option value="{{ $i }}">Patient Name {{ $i }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Line Items -->
            <div class="mb-8">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3 rounded-l-lg">Description</th>
                            <th class="px-4 py-3 w-32">Cost</th>
                            <th class="px-4 py-3 w-24 text-center">Qty</th>
                            <th class="px-4 py-3 w-32 text-right rounded-r-lg">Total</th>
                        </tr>
                    </thead>
                    <tbody class="space-y-2">
                        @foreach(range(1, 3) as $i)
                        <tr>
                            <td class="px-4 py-2">
                                <input type="text" placeholder="Treatment description..." class="w-full border-gray-100 dark:border-gray-700 border-b focus:border-dental-blue-500 px-0 py-2 dark:bg-transparent dark:text-white placeholder-gray-400" />
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" placeholder="0.00" class="w-full border-gray-100 dark:border-gray-700 border-b focus:border-dental-blue-500 px-0 py-2 dark:bg-transparent dark:text-white text-right" />
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" value="1" class="w-full border-gray-100 dark:border-gray-700 border-b focus:border-dental-blue-500 px-0 py-2 dark:bg-transparent dark:text-white text-center" />
                            </td>
                            <td class="px-4 py-2 text-right font-medium text-gray-700 dark:text-gray-300">
                                $0.00
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <button type="button" class="mt-4 text-sm font-medium text-dental-blue-600 dark:text-dental-blue-400 hover:underline">
                    <i class="fas fa-plus mr-1"></i> Add Line Item
                </button>
            </div>

            <!-- Totals -->
            <div class="flex justify-end">
                <div class="w-full md:w-1/3 space-y-3">
                    <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                        <span>Subtotal</span>
                        <span>$0.00</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                        <span>Tax (0%)</span>
                        <span>$0.00</span>
                    </div>
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-3 flex justify-between text-lg font-bold text-gray-900 dark:text-white">
                        <span>Total Due</span>
                        <span>$0.00</span>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="mt-8 pt-8 border-t border-gray-100 dark:border-gray-700">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes / Terms</label>
                <textarea rows="3" class="w-full border-gray-200 dark:border-gray-700 rounded-xl shadow-sm dark:bg-gray-800 dark:text-white text-sm" placeholder="Payment due within 30 days..."></textarea>
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <x-secondary-button>Save as Draft</x-secondary-button>
                <x-primary-button>Create Invoice</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
