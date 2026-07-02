<x-public-layout
    description="TutorSaathi connects students and parents with verified home tutors and online tuition near you. Search by subject, class, city and mode.">

    {{-- Hero + search --}}
    <section class="bg-gradient-to-b from-indigo-600 to-indigo-700 text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
            <h1 class="text-3xl sm:text-5xl font-bold leading-tight">Trusted home tutors &amp; online tuition near you</h1>
            <p class="mt-4 text-indigo-100 text-lg">Verified tutors for every subject, class and board. Find the right one in minutes.</p>

            <form method="GET" action="{{ route('tutors.index') }}"
                  class="mt-8 bg-white rounded-xl shadow-lg p-3 grid grid-cols-1 sm:grid-cols-4 gap-3 text-gray-800">
                <select name="subject" class="border-gray-300 rounded-md sm:col-span-1">
                    <option value="">Any subject</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->slug }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
                <select name="city" class="border-gray-300 rounded-md sm:col-span-1">
                    <option value="">Any city</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city->slug }}">{{ $city->name }}</option>
                    @endforeach
                </select>
                <select name="mode" class="border-gray-300 rounded-md sm:col-span-1">
                    <option value="">Home or Online</option>
                    <option value="home">Home Tuition</option>
                    <option value="online">Online Tuition</option>
                </select>
                <button type="submit" class="bg-indigo-600 text-white rounded-md py-2.5 hover:bg-indigo-700 sm:col-span-1">Search tutors</button>
            </form>

            <p class="mt-4 text-sm text-indigo-100">{{ $tutorCount }}+ verified tutors and growing</p>
        </div>
    </section>

    {{-- Popular subjects --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-2xl font-bold text-gray-900 text-center">Popular subjects</h2>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            @foreach ($subjects as $subject)
                <a href="{{ route('seo.subject', $subject->slug) }}"
                   class="px-4 py-2 bg-white border rounded-full text-sm text-gray-700 hover:border-indigo-400 hover:text-indigo-600">
                    {{ $subject->name }}
                </a>
            @endforeach
        </div>
    </section>

    {{-- How it works --}}
    <section class="bg-white border-y">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h2 class="text-2xl font-bold text-gray-900 text-center">How TutorSaathi works</h2>
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
                <div>
                    <div class="mx-auto h-12 w-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl font-bold">1</div>
                    <h3 class="mt-3 font-semibold text-gray-900">Search &amp; compare</h3>
                    <p class="text-sm text-gray-600 mt-1">Filter verified tutors by subject, class, city, mode and fee.</p>
                </div>
                <div>
                    <div class="mx-auto h-12 w-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl font-bold">2</div>
                    <h3 class="mt-3 font-semibold text-gray-900">Send a request</h3>
                    <p class="text-sm text-gray-600 mt-1">Share your needs. Our team reviews it to keep you spam-free.</p>
                </div>
                <div>
                    <div class="mx-auto h-12 w-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xl font-bold">3</div>
                    <h3 class="mt-3 font-semibold text-gray-900">Start learning</h3>
                    <p class="text-sm text-gray-600 mt-1">Connect with the tutor and begin your home or online tuition.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured tutors --}}
    @if ($featuredTutors->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-gray-900">Featured tutors</h2>
                <a href="{{ route('tutors.index') }}" class="text-indigo-600 hover:underline text-sm">View all</a>
            </div>
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($featuredTutors as $tutor)
                    <x-tutor-card :tutor="$tutor" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Home vs Online --}}
    <section class="bg-white border-y">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="rounded-lg border p-6">
                <h3 class="font-semibold text-gray-900 text-lg">🏠 Home tuition</h3>
                <p class="text-sm text-gray-600 mt-2">Personalised one-on-one teaching at your home, in your locality, at your pace.</p>
                <a href="{{ route('tutors.index', ['mode' => 'home']) }}" class="mt-3 inline-block text-indigo-600 hover:underline text-sm">Find home tutors →</a>
            </div>
            <div class="rounded-lg border p-6">
                <h3 class="font-semibold text-gray-900 text-lg">💻 Online tuition</h3>
                <p class="text-sm text-gray-600 mt-2">Learn from anywhere with expert tutors over video — flexible and affordable.</p>
                <a href="{{ route('tutors.index', ['mode' => 'online']) }}" class="mt-3 inline-block text-indigo-600 hover:underline text-sm">Find online tutors →</a>
            </div>
        </div>
    </section>

    {{-- Why choose --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-2xl font-bold text-gray-900 text-center">Why choose TutorSaathi</h2>
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
            <div class="p-4">
                <h3 class="font-semibold text-gray-900">✅ Verified tutors</h3>
                <p class="text-sm text-gray-600 mt-1">Every tutor is document-verified by our admin team before listing.</p>
            </div>
            <div class="p-4">
                <h3 class="font-semibold text-gray-900">🔒 Your privacy first</h3>
                <p class="text-sm text-gray-600 mt-1">Your contact is shared only after review — no spam, no misuse.</p>
            </div>
            <div class="p-4">
                <h3 class="font-semibold text-gray-900">⭐ Real reviews</h3>
                <p class="text-sm text-gray-600 mt-1">Read genuine ratings from students who completed their tuition.</p>
            </div>
        </div>
    </section>

    {{-- Dual CTA --}}
    <section class="bg-indigo-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <h3 class="font-semibold text-gray-900 text-lg">Looking for a tutor?</h3>
                <p class="text-sm text-gray-600 mt-1">Find the perfect match for your child today.</p>
                <a href="{{ route('tutors.index') }}" class="mt-4 inline-block bg-indigo-600 text-white rounded-md px-5 py-2.5 hover:bg-indigo-700">Find a tutor</a>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 text-center">
                <h3 class="font-semibold text-gray-900 text-lg">Are you a tutor?</h3>
                <p class="text-sm text-gray-600 mt-1">Create your profile and start receiving student requests.</p>
                <a href="{{ route('register') }}" class="mt-4 inline-block border border-indigo-600 text-indigo-600 rounded-md px-5 py-2.5 hover:bg-indigo-50">Become a tutor</a>
            </div>
        </div>
    </section>

    {{-- City links (SEO) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-2xl font-bold text-gray-900 text-center">Tutors by city</h2>
        <div class="mt-6 flex flex-wrap justify-center gap-3">
            @foreach ($cities as $city)
                <a href="{{ route('seo.city', $city->slug) }}"
                   class="px-4 py-2 bg-white border rounded-full text-sm text-gray-700 hover:border-indigo-400 hover:text-indigo-600">
                    Tutors in {{ $city->name }}
                </a>
            @endforeach
        </div>
    </section>

    {{-- FAQ --}}
    <section class="bg-white border-t">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <h2 class="text-2xl font-bold text-gray-900 text-center">Frequently asked questions</h2>
            <div class="mt-8 space-y-4">
                <details class="bg-gray-50 rounded-lg p-4">
                    <summary class="font-medium text-gray-900 cursor-pointer">Is TutorSaathi free for students?</summary>
                    <p class="text-sm text-gray-600 mt-2">Yes, searching tutors and sending requests is free for students and parents.</p>
                </details>
                <details class="bg-gray-50 rounded-lg p-4">
                    <summary class="font-medium text-gray-900 cursor-pointer">How are tutors verified?</summary>
                    <p class="text-sm text-gray-600 mt-2">Tutors upload identity and qualification documents, which our admin team reviews before their profile goes live.</p>
                </details>
                <details class="bg-gray-50 rounded-lg p-4">
                    <summary class="font-medium text-gray-900 cursor-pointer">When does the tutor get my contact details?</summary>
                    <p class="text-sm text-gray-600 mt-2">Only after our team reviews and releases your request. This protects you from spam and misuse.</p>
                </details>
                <details class="bg-gray-50 rounded-lg p-4">
                    <summary class="font-medium text-gray-900 cursor-pointer">Can I get both home and online tuition?</summary>
                    <p class="text-sm text-gray-600 mt-2">Yes — filter by your preferred mode, and many tutors offer both.</p>
                </details>
            </div>
        </div>
    </section>
</x-public-layout>
