<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ __('Edit Invoice') }}
        </h2>
        <a href="{{ route('admin.invoices.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <!-- Reusing the layout from Create but with values -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-100 dark:border-gray-700 shadow-sm max-w-5xl mx-auto">
        <form action="{{ route('admin.invoices.update', 1) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Invoice Header -->
            <div class="flex flex-col md:flex-row justify-between items-start border-b border-gray-100 dark:border-gray-700 pb-8 mb-8 gap-8">
                <div>
                    <h3 class="text-lg font-bold text-dental-blue-600 dark:text-dental-blue-400 mb-2">INVOICE</h3>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <span class="font-semibold">Invoice #:</span>
                        <input type="text" value="INV-2023-0001" readonly class="bg-gray-50 dark:bg-gray-900 border-none rounded-md px-2 py-1 text-sm w-32 cursor-not-allowed">
                    </div>
                </div>
                <div class="w-full md:w-1/3">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Bill To (Patient)</label>
                    <!-- Pre-selected for edit -->
                    <select name="patient_id" class="w-full border-gray-200 dark:border-gray-700 rounded-xl shadow-sm dark:bg-gray-800 dark:text-white">
                        <option value="1" selected>John Doe</option>
                        <option value="2">Patient 2</option>
                    </select>
                </div>
            </div>

            <!-- Line Items (Pre-filled) -->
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
                        <tr>
                            <td class="px-4 py-2">
                                <input type="text" value="Consultation" class="w-full border-gray-100 dark:border-gray-700 border-b focus:border-dental-blue-500 px-0 py-2 dark:bg-transparent dark:text-white" />
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" value="150.00" class="w-full border-gray-100 dark:border-gray-700 border-b focus:border-dental-blue-500 px-0 py-2 dark:bg-transparent dark:text-white text-right" />
                            </td>
                            <td class="px-4 py-2">
                                <input type="number" value="1" class="w-full border-gray-100 dark:border-gray-700 border-b focus:border-dental-blue-500 px-0 py-2 dark:bg-transparent dark:text-white text-center" />
                            </td>
                            <td class="px-4 py-2 text-right font-medium text-gray-700 dark:text-gray-300">
                                $150.00
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end gap-3 mt-8">
                <x-secondary-button>Save as Draft</x-secondary-button>
                <x-primary-button>Update Invoice</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
