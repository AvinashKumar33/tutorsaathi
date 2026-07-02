<x-public-layout title="Find Tutors"
    description="Search verified home and online tutors by subject, class, city, mode and fee on TutorSaathi.">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Find a tutor</h1>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

            {{-- Filters --}}
            <aside class="lg:col-span-1">
                <form method="GET" action="{{ route('tutors.index') }}" class="bg-white rounded-lg shadow-sm p-5 space-y-4 text-sm">
                    <div>
                        <label for="subject" class="block font-medium text-gray-700">Subject</label>
                        <select id="subject" name="subject" class="mt-1 w-full border-gray-300 rounded-md">
                            <option value="">All subjects</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->slug }}" @selected(($filters['subject'] ?? '') === $subject->slug)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="class" class="block font-medium text-gray-700">Class</label>
                        <select id="class" name="class" class="mt-1 w-full border-gray-300 rounded-md">
                            <option value="">All classes</option>
                            @foreach ($classLevels as $class)
                                <option value="{{ $class->slug }}" @selected(($filters['class'] ?? '') === $class->slug)>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="city" class="block font-medium text-gray-700">City</label>
                        <select id="city" name="city" class="mt-1 w-full border-gray-300 rounded-md">
                            <option value="">All cities</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city->slug }}" @selected(($filters['city'] ?? '') === $city->slug)>{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="mode" class="block font-medium text-gray-700">Mode</label>
                        <select id="mode" name="mode" class="mt-1 w-full border-gray-300 rounded-md">
                            <option value="">Any</option>
                            <option value="home" @selected(($filters['mode'] ?? '') === 'home')>Home Tuition</option>
                            <option value="online" @selected(($filters['mode'] ?? '') === 'online')>Online Tuition</option>
                        </select>
                    </div>

                    <div>
                        <label for="fee_max" class="block font-medium text-gray-700">Max fee (₹)</label>
                        <input type="number" id="fee_max" name="fee_max" min="0" value="{{ $filters['fee_max'] ?? '' }}"
                               class="mt-1 w-full border-gray-300 rounded-md" placeholder="e.g. 5000">
                    </div>

                    {{-- Location / radius search --}}
                    <div class="pt-2 border-t">
                        <label class="block font-medium text-gray-700">Near me</label>
                        <input type="hidden" name="lat" id="lat" value="{{ $filters['lat'] ?? '' }}">
                        <input type="hidden" name="lng" id="lng" value="{{ $filters['lng'] ?? '' }}">
                        <div class="mt-1 flex gap-2">
                            <select name="radius" class="flex-1 border-gray-300 rounded-md">
                                @foreach ([5, 10, 15, 25, 50] as $r)
                                    <option value="{{ $r }}" @selected((int) ($filters['radius'] ?? 15) === $r)>{{ $r }} km</option>
                                @endforeach
                            </select>
                            <button type="button" id="useLocation" class="px-3 py-2 border rounded-md text-indigo-600 hover:bg-indigo-50 whitespace-nowrap">📍 Use my location</button>
                        </div>
                        <p id="locStatus" class="mt-1 text-xs text-gray-400"></p>
                    </div>

                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="flex-1 bg-indigo-600 text-white rounded-md py-2 hover:bg-indigo-700">Apply</button>
                        <a href="{{ route('tutors.index') }}" class="px-3 py-2 border rounded-md text-gray-600 hover:bg-gray-50">Reset</a>
                    </div>
                </form>
            </aside>

            {{-- Results --}}
            <section class="lg:col-span-3">
                <div class="flex items-center justify-between mb-4">
                    <p class="text-sm text-gray-500">{{ $tutors->total() }} tutor(s) found</p>
                    <form method="GET" action="{{ route('tutors.index') }}">
                        @foreach (array_filter($filters, fn ($v, $k) => $k !== 'sort' && filled($v), ARRAY_FILTER_USE_BOTH) as $k => $v)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endforeach
                        <select name="sort" onchange="this.form.submit()" class="text-sm border-gray-300 rounded-md">
                            <option value="relevance" @selected(($filters['sort'] ?? 'relevance') === 'relevance')>Relevance</option>
                            <option value="rating" @selected(($filters['sort'] ?? '') === 'rating')>Top rated</option>
                            <option value="fee_low" @selected(($filters['sort'] ?? '') === 'fee_low')>Fee: low to high</option>
                            <option value="fee_high" @selected(($filters['sort'] ?? '') === 'fee_high')>Fee: high to low</option>
                            <option value="latest" @selected(($filters['sort'] ?? '') === 'latest')>Newest</option>
                        </select>
                    </form>
                </div>

                @if ($mapPoints->isNotEmpty())
                    <div id="tutorMap" class="w-full h-72 rounded-lg shadow-sm mb-4 z-0"></div>
                @endif

                @if ($tutors->isEmpty())
                    <div class="bg-white rounded-lg shadow-sm p-10 text-center">
                        <p class="text-gray-500">No tutors match your filters yet.</p>
                        <a href="{{ route('tutors.index') }}" class="mt-3 inline-block text-indigo-600 hover:underline">Clear filters</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($tutors as $tutor)
                            <x-tutor-card :tutor="$tutor" />
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $tutors->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>

    <x-slot name="head">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
              integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin="" defer></script>
    </x-slot>

    <script>
        // Geolocation: fill hidden lat/lng and submit the filter form.
        document.getElementById('useLocation')?.addEventListener('click', function () {
            const status = document.getElementById('locStatus');
            if (!navigator.geolocation) { status.textContent = 'Geolocation not supported.'; return; }
            status.textContent = 'Locating…';
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    document.getElementById('lat').value = pos.coords.latitude.toFixed(6);
                    document.getElementById('lng').value = pos.coords.longitude.toFixed(6);
                    this.closest('form').submit();
                },
                () => { status.textContent = 'Could not get your location.'; }
            );
        });

        // Render tutor markers on the map.
        const points = @json($mapPoints);
        window.addEventListener('load', function () {
            const el = document.getElementById('tutorMap');
            if (!el || !window.L || !points.length) return;

            const map = L.map('tutorMap');
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors', maxZoom: 18,
            }).addTo(map);

            const group = [];
            points.forEach(p => {
                const marker = L.marker([p.lat, p.lng]).addTo(map);
                const fee = p.fee ? ('₹' + p.fee) : 'Fee on request';
                marker.bindPopup(`<strong>${p.name}</strong><br>${fee}<br><a href="${p.url}">View profile</a>`);
                group.push([p.lat, p.lng]);
            });
            map.fitBounds(group, { padding: [30, 30], maxZoom: 13 });
        });
    </script>
</x-public-layout>
