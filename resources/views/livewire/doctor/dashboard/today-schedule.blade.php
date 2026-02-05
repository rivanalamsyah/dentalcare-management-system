<div>
    <h3 class="font-semibold text-lg mb-4">Today's Schedule</h3>
    @if($appointments->count() > 0)
        <ul class="divide-y divide-gray-200">
            @foreach($appointments as $appointment)
                <li class="py-4 flex">
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900">{{ $appointment->patient->name }}</p>
                        <p class="text-sm text-gray-500">{{ $appointment->scheduled_at->format('H:i') }} - {{ $appointment->service->name ?? 'Checkup' }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-gray-500">No appointments for today.</p>
    @endif
</div>
