@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-dental-blue-500 dark:focus:border-dental-blue-500 focus:ring-dental-blue-500 dark:focus:ring-dental-blue-500 rounded-xl shadow-sm transition-colors duration-200']) }}>
