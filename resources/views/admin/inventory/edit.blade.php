<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            {{ __('Edit Inventory Item') }}
        </h2>
        <a href="{{ route('admin.inventory.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Back to Inventory
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 border border-gray-100 dark:border-gray-700 shadow-sm max-w-4xl mx-auto">
        <form action="{{ route('admin.inventory.update', 1) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Item Name -->
                <div class="md:col-span-2">
                    <x-input-label for="name" :value="__('Item Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', 'Surgical Gloves')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- SKU -->
                <div>
                    <x-input-label for="sku" :value="__('SKU / Code')" />
                    <x-text-input id="sku" class="block mt-1 w-full bg-gray-100 dark:bg-gray-700 cursor-not-allowed" type="text" name="sku" :value="old('sku', 'SUP-001')" readonly />
                    <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                </div>

                <!-- Category -->
                <div>
                    <x-input-label for="category" :value="__('Category')" />
                    <select id="category" name="category" class="block mt-1 w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-dental-blue-500 dark:focus:border-dental-blue-500 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-500 rounded-xl shadow-sm transition-colors duration-200">
                        <option value="equipment">Equipment</option>
                        <option value="supplies" selected>Consumable Supplies</option>
                        <option value="medicine">Medicine</option>
                        <option value="materials">Materials</option>
                    </select>
                    <x-input-error :messages="$errors->get('category')" class="mt-2" />
                </div>

                <!-- Quantity -->
                <div>
                    <x-input-label for="quantity" :value="__('Current Quantity')" />
                    <x-text-input id="quantity" class="block mt-1 w-full" type="number" name="quantity" :value="old('quantity', 150)" required min="0" />
                    <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                </div>

                <!-- Unit -->
                <div>
                    <x-input-label for="unit" :value="__('Unit')" />
                    <x-text-input id="unit" class="block mt-1 w-full" type="text" name="unit" :value="old('unit', 'Box')" required />
                    <x-input-error :messages="$errors->get('unit')" class="mt-2" />
                </div>

                <!-- Reorder Level -->
                <div>
                    <x-input-label for="reorder_level" :value="__('Reorder Level')" />
                    <p class="text-xs text-gray-500 mb-1">Alert when stock drops below this</p>
                    <x-text-input id="reorder_level" class="block mt-1 w-full" type="number" name="reorder_level" :value="old('reorder_level', 20)" required min="0" />
                </div>

                <!-- Expiry Date -->
                <div>
                    <x-input-label for="expiry_date" :value="__('Expiry Date (Optional)')" />
                    <p class="text-xs text-gray-500 mb-1">For medicines or perishable items</p>
                    <x-text-input id="expiry_date" class="block mt-1 w-full" type="date" name="expiry_date" :value="old('expiry_date')" />
                </div>
            </div>

            <!-- Description -->
            <div>
                <x-input-label for="description" :value="__('Description / Notes')" />
                <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-dental-blue-500 dark:focus:border-dental-blue-500 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-500 rounded-xl shadow-sm transition-colors duration-200">Latex-free gloves, size medium.</textarea>
            </div>

            <div class="flex items-center justify-end pt-4 bg-gray-50 dark:bg-gray-700/30 -mx-6 -mb-6 p-6 rounded-b-2xl">
                <x-secondary-button class="mr-3" onclick="window.history.back()">
                    Cancel
                </x-secondary-button>
                <x-primary-button>
                    {{ __('Update Item') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
