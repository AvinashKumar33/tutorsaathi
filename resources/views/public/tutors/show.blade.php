<x-public-layout
    :title="$tutor->user->name.($tutor->city ? ' — Tutor in '.$tutor->city->name : ' — Tutor')"
    :description="Str::limit(($tutor->headline ?: $tutor->bio) ?: ('Connect with '.$tutor->user->name.' on TutorSaathi.'), 160)">

    <x-slot name="head">
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $tutor->user->name,
            'jobTitle' => 'Tutor',
            'description' => $tutor->headline,
            'url' => route('tutors.show', $tutor->slug),
            'address' => $tutor->city ? ['@type' => 'PostalAddress', 'addressLocality' => $tutor->city->name] : null,
            'aggregateRating' => $tutor->rating_count > 0 ? [
                '@type' => 'AggregateRating',
                'ratingValue' => (string) $tutor->rating_avg,
                'reviewCount' => $tutor->rating_count,
            ] : null,
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <nav class="text-sm text-gray-500 mb-4">
            <a href="{{ route('tutors.index') }}" class="hover:underline">Tutors</a>
            <span class="mx-1">/</span>
            <span class="text-gray-700">{{ $tutor->user->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Main --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-start gap-5">
                        @if ($tutor->photo)
                            <img src="{{ Storage::url($tutor->photo) }}" alt="{{ $tutor->user->name }}" class="h-24 w-24 rounded-full object-cover">
                        @else
                            <div class="h-24 w-24 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-3xl font-semibold">
                                {{ Str::substr($tutor->user->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">{{ $tutor->user->name }}</h1>
                            @if ($tutor->headline)<p class="text-gray-600">{{ $tutor->headline }}</p>@endif
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $tutor->teaching_mode->label() }}
                                @if ($tutor->city) · {{ $tutor->city->name }}@endif
                                @if ($tutor->area) ({{ $tutor->area }})@endif
                            </p>
                            @if ($tutor->rating_count > 0)
                                <p class="text-amber-500 text-sm mt-1">★ {{ number_format($tutor->rating_avg, 1) }}
                                    <span class="text-gray-400">({{ $tutor->rating_count }} reviews)</span></p>
                            @endif
                        </div>
                    </div>

                    @if ($tutor->bio)
                        <div class="mt-5">
                            <h2 class="font-semibold text-gray-900">About</h2>
                            <p class="text-gray-700 mt-1 whitespace-pre-line">{{ $tutor->bio }}</p>
                        </div>
                    @endif
                </div>

                <div class="bg-white rounded-lg shadow-sm p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-2">Subjects</h3>
                        <div class="flex flex-wrap gap-1.5">
                            @forelse ($tutor->subjects as $subject)
                                <span class="bg-gray-100 px-2 py-0.5 rounded text-gray-700">{{ $subject->name }}</span>
                            @empty
                                <span class="text-gray-400">—</span>
                            @endforelse
                        </div>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-2">Classes</h3>
                        <div class="flex flex-wrap gap-1.5">
                            @forelse ($tutor->classLevels as $class)
                                <span class="bg-gray-100 px-2 py-0.5 rounded text-gray-700">{{ $class->name }}</span>
                            @empty
                                <span class="text-gray-400">—</span>
                            @endforelse
                        </div>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-1">Qualification</h3>
                        <p class="text-gray-700">{{ $tutor->qualification ?: '—' }}</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-1">Experience</h3>
                        <p class="text-gray-700">{{ $tutor->experience_years }} years</p>
                    </div>
                    @if ($tutor->board)
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Board</h3>
                            <p class="text-gray-700">{{ $tutor->board->name }}</p>
                        </div>
                    @endif
                    @if ($tutor->availability_text)
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-1">Availability</h3>
                            <p class="text-gray-700">{{ $tutor->availability_text }}</p>
                        </div>
                    @endif
                </div>

                {{-- Reviews --}}
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h2 class="font-semibold text-gray-900 mb-4">
                        Reviews
                        @if ($tutor->rating_count > 0)
                            <span class="text-amber-500 text-sm">★ {{ number_format($tutor->rating_avg, 1) }} ({{ $tutor->rating_count }})</span>
                        @endif
                    </h2>

                    @forelse ($tutor->reviews as $review)
                        <div class="py-3 border-t first:border-t-0">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-gray-800 text-sm">{{ $review->student->name }}</span>
                                <span class="text-amber-500 text-sm">{{ str_repeat('★', $review->rating) }}<span class="text-gray-300">{{ str_repeat('★', 5 - $review->rating) }}</span></span>
                            </div>
                            @if ($review->comment)
                                <p class="text-sm text-gray-600 mt-1">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No reviews yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- Sidebar / CTA --}}
            <aside class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-6">
                    <p class="text-2xl font-bold text-gray-900">
                        @if ($tutor->fee_min)
                            ₹{{ number_format($tutor->fee_min) }}@if ($tutor->fee_max && $tutor->fee_max !== $tutor->fee_min)–₹{{ number_format($tutor->fee_max) }}@endif
                            <span class="text-sm font-normal text-gray-500">/ {{ $tutor->fee_type->value === 'hourly' ? 'hour' : 'month' }}</span>
                        @else
                            <span class="text-lg text-gray-500">Fee on request</span>
                        @endif
                    </p>

                    @auth
                        @if (auth()->user()->isStudent())
                            <a href="{{ route('student.requests.create', $tutor->slug) }}"
                               class="mt-4 block text-center w-full bg-indigo-600 text-white rounded-md py-2.5 hover:bg-indigo-700">
                                Send tuition request
                            </a>
                        @else
                            <p class="mt-4 text-sm text-gray-500 text-center">Log in as a student to send a request.</p>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="mt-4 block text-center w-full bg-indigo-600 text-white rounded-md py-2.5 hover:bg-indigo-700">
                            Login to send a request
                        </a>
                    @endauth

                    <p class="mt-3 text-xs text-gray-400 text-center">Your contact details are shared only after admin review.</p>

                    @auth
                        @if (auth()->user()->isStudent())
                            <form method="POST" action="{{ route('student.saved.toggle', $tutor->slug) }}" class="mt-3">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center justify-center gap-2 rounded-md py-2 border text-sm
                                        {{ $isSaved ? 'border-red-300 text-red-600 bg-red-50' : 'border-gray-300 text-gray-600 hover:bg-gray-50' }}">
                                    {{ $isSaved ? '♥ Saved' : '♡ Save tutor' }}
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            </aside>
        </div>
    </div>
</x-public-layout>
