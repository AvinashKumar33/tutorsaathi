<x-public-layout :title="$metaTitle" :description="$metaDescription">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <nav class="text-sm text-gray-500 mb-3">
            <a href="{{ route('tutors.index') }}" class="hover:underline">Tutors</a>
            <span class="mx-1">/</span>
            <span class="text-gray-700">{{ $h1 }}</span>
        </nav>

        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $h1 }}</h1>
        <p class="mt-2 text-gray-600 max-w-3xl">{{ $intro }}</p>

        <div class="mt-6">
            @if ($tutors->isEmpty())
                <div class="bg-white rounded-lg shadow-sm p-10 text-center">
                    <p class="text-gray-500">No verified tutors listed here yet.</p>
                    <a href="{{ route('tutors.index') }}" class="mt-3 inline-block text-indigo-600 hover:underline">Browse all tutors</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($tutors as $tutor)
                        <x-tutor-card :tutor="$tutor" />
                    @endforeach
                </div>
                <div class="mt-6">{{ $tutors->links() }}</div>
            @endif
        </div>

        {{-- Internal links for SEO discovery --}}
        @if ($relatedLinks->isNotEmpty())
            <section class="mt-10 border-t pt-6">
                <h2 class="font-semibold text-gray-900">{{ $relatedTitle }}</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($relatedLinks as $link)
                        <a href="{{ $link['url'] }}" class="px-3 py-1.5 bg-white border rounded-full text-sm text-gray-700 hover:border-indigo-400 hover:text-indigo-600">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <x-slot name="head">
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => $h1,
            'numberOfItems' => $tutors->total(),
            'itemListElement' => $tutors->take(10)->values()->map(fn ($t, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'url' => route('tutors.show', $t->slug),
                'name' => $t->user->name,
            ])->all(),
        ], JSON_UNESCAPED_SLASHES) !!}
        </script>
    </x-slot>
</x-public-layout>
