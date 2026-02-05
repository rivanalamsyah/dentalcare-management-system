@props([
    'title' => '',
    'value' => 0,
    'change' => '0%',
    'desc' => '',
    'icon' => 'fas fa-chart-line',
    'color' => 'blue'
])

@php
    $colors = [
        'blue' => [
            'bg' => 'bg-blue-50 dark:bg-blue-900/20',
            'icon' => 'text-blue-600 dark:text-blue-400',
            'ring' => 'ring-blue-100 dark:ring-blue-900/30'
        ],
        'green' => [
            'bg' => 'bg-green-50 dark:bg-green-900/20',
            'icon' => 'text-green-600 dark:text-green-400',
            'ring' => 'ring-green-100 dark:ring-green-900/30'
        ],
        'purple' => [
            'bg' => 'bg-purple-50 dark:bg-purple-900/20',
            'icon' => 'text-purple-600 dark:text-purple-400',
            'ring' => 'ring-purple-100 dark:ring-purple-900/30'
        ],
        'orange' => [
            'bg' => 'bg-orange-50 dark:bg-orange-900/20',
            'icon' => 'text-orange-600 dark:text-orange-400',
            'ring' => 'ring-orange-100 dark:ring-orange-900/30'
        ]
    ];
    
    $selectedColor = $colors[$color] ?? $colors['blue'];
@endphp

<div class="relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 shadow-sm hover:shadow-lg transition-all duration-300 hover:scale-[1.02] group">
    <div class="absolute top-4 right-4 h-12 w-12 rounded-xl {{ $selectedColor['bg'] }} flex items-center justify-center {{ $selectedColor['ring'] }} ring-4">
        <i class="{{ $icon }} {{ $selectedColor['icon'] }} text-xl"></i>
    </div>
    
    <div class="pt-4">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $title }}</p>
        <div class="flex items-end justify-between">
            <div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white mb-2">{{ $value }}</p>
                <div class="flex items-center gap-2">
                    @php
                        $isPositive = str_starts_with($change, '+');
                        $changeColor = $isPositive ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400';
                        $changeBg = $isPositive ? 'bg-green-100 dark:bg-green-900/30' : 'bg-red-100 dark:bg-red-900/30';
                    @endphp
                    <span class="text-xs px-2 py-1 rounded-full {{ $changeBg }} {{ $changeColor }} font-medium">
                        <i class="fas fa-arrow-{{ $isPositive ? 'up' : 'down' }} mr-1 text-xs"></i>
                        {{ $change }}
                    </span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $desc }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Animated underline effect -->
    <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-{{ $color }}-500 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
</div>