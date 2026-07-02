@props(['tutor'])

<a href="{{ route('tutors.show', $tutor->slug) }}"
   class="block bg-white rounded-lg shadow-sm hover:shadow-md transition p-5">
    <div class="flex items-start gap-4">
        @if ($tutor->photo)
            <img src="{{ Storage::url($tutor->photo) }}" alt="{{ $tutor->user->name }}"
                 class="h-16 w-16 rounded-full object-cover flex-shrink-0">
        @else
            <div class="h-16 w-16 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl font-semibold flex-shrink-0">
                {{ Str::substr($tutor->user->name, 0, 1) }}
            </div>
        @endif

        <div class="min-w-0">
            <div class="flex items-center gap-2">
                <h3 class="font-semibold text-gray-900 truncate">{{ $tutor->user->name }}</h3>
                @if ($tutor->is_featured)
                    <span class="text-xs bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded">Featured</span>
                @endif
            </div>
            @if ($tutor->headline)
                <p class="text-sm text-gray-600 truncate">{{ $tutor->headline }}</p>
            @endif
            <p class="text-xs text-gray-500 mt-1">
                {{ $tutor->teaching_mode->label() }}
                @if ($tutor->city) · {{ $tutor->city->name }} @endif
            </p>
        </div>
    </div>

    <div class="mt-4 flex items-center justify-between text-sm">
        <span class="text-gray-700">
            @if ($tutor->fee_min)
                ₹{{ number_format($tutor->fee_min) }}<span class="text-gray-400">/{{ $tutor->fee_type->value === 'hourly' ? 'hr' : 'mo' }}</span>
            @else
                <span class="text-gray-400">Fee on request</span>
            @endif
        </span>
        @if ($tutor->rating_count > 0)
            <span class="text-amber-500">★ {{ number_format($tutor->rating_avg, 1) }}
                <span class="text-gray-400">({{ $tutor->rating_count }})</span>
            </span>
        @endif
    </div>
</a>
