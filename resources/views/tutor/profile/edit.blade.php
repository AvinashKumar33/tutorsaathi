<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Tutor Profile') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status') === 'profile-updated')
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800 border border-green-200">
                    Profile saved successfully.
                </div>
            @endif

            {{-- ============ Profile form ============ --}}
            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="{{ route('tutor.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="photo" value="Profile photo" />
                        @if ($profile->photo)
                            <img src="{{ Storage::url($profile->photo) }}" alt="Photo" class="mt-2 h-20 w-20 rounded-full object-cover">
                        @endif
                        <input id="photo" name="photo" type="file" accept="image/*" class="mt-1 block w-full text-sm">
                        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="headline" value="Headline" />
                        <x-text-input id="headline" name="headline" type="text" class="block mt-1 w-full"
                                      :value="old('headline', $profile->headline)" placeholder="e.g. Experienced Maths & Science tutor" />
                        <x-input-error :messages="$errors->get('headline')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="bio" value="About you" />
                        <textarea id="bio" name="bio" rows="4"
                                  class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('bio', $profile->bio) }}</textarea>
                        <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="qualification" value="Qualification" />
                            <x-text-input id="qualification" name="qualification" type="text" class="block mt-1 w-full"
                                          :value="old('qualification', $profile->qualification)" />
                            <x-input-error :messages="$errors->get('qualification')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="experience_years" value="Experience (years)" />
                            <x-text-input id="experience_years" name="experience_years" type="number" min="0" max="60" class="block mt-1 w-full"
                                          :value="old('experience_years', $profile->experience_years)" />
                            <x-input-error :messages="$errors->get('experience_years')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="teaching_mode" value="Teaching mode" />
                            <select id="teaching_mode" name="teaching_mode" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach (\App\Enums\TeachingMode::options() as $value => $label)
                                    <option value="{{ $value }}" @selected(old('teaching_mode', $profile->teaching_mode?->value) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('teaching_mode')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="board_id" value="Board" />
                            <select id="board_id" name="board_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">— Select —</option>
                                @foreach ($boards as $board)
                                    <option value="{{ $board->id }}" @selected((int) old('board_id', $profile->board_id) === $board->id)>{{ $board->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('board_id')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="fee_type" value="Fee type" />
                            <select id="fee_type" name="fee_type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach (\App\Enums\FeeType::options() as $value => $label)
                                    <option value="{{ $value }}" @selected(old('fee_type', $profile->fee_type?->value) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="fee_min" value="Fee min (₹)" />
                            <x-text-input id="fee_min" name="fee_min" type="number" min="0" class="block mt-1 w-full"
                                          :value="old('fee_min', $profile->fee_min)" />
                            <x-input-error :messages="$errors->get('fee_min')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="fee_max" value="Fee max (₹)" />
                            <x-text-input id="fee_max" name="fee_max" type="number" min="0" class="block mt-1 w-full"
                                          :value="old('fee_max', $profile->fee_max)" />
                            <x-input-error :messages="$errors->get('fee_max')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="availability_text" value="Availability" />
                        <x-text-input id="availability_text" name="availability_text" type="text" class="block mt-1 w-full"
                                      :value="old('availability_text', $profile->availability_text)" placeholder="e.g. Weekdays 4pm–8pm" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="city_id" value="City" />
                            <select id="city_id" name="city_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">— Select —</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}" @selected((int) old('city_id', $profile->city_id) === $city->id)>{{ $city->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('city_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="area" value="Area / locality" />
                            <x-text-input id="area" name="area" type="text" class="block mt-1 w-full"
                                          :value="old('area', $profile->area)" />
                        </div>
                    </div>

                    {{-- Location: drop a pin on the map to set your service-area coordinates. --}}
                    <div>
                        <x-input-label value="Location (drop a pin for map search)" />
                        <p class="text-xs text-gray-500 mb-2">Click on the map to set your location, or use the button. This powers "tutors near me" search.</p>
                        <button type="button" id="pinUseLocation" class="mb-2 px-3 py-1.5 text-sm border rounded-md text-indigo-600 hover:bg-indigo-50">📍 Use my current location</button>
                        <div id="pinMap" class="w-full h-64 rounded-lg border z-0"></div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-3">
                            <div>
                                <x-input-label for="latitude" value="Latitude" />
                                <x-text-input id="latitude" name="latitude" type="text" class="block mt-1 w-full"
                                              :value="old('latitude', $profile->latitude)" readonly />
                                <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="longitude" value="Longitude" />
                                <x-text-input id="longitude" name="longitude" type="text" class="block mt-1 w-full"
                                              :value="old('longitude', $profile->longitude)" readonly />
                                <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div>
                        <x-input-label value="Subjects you teach" />
                        <div class="mt-2 grid grid-cols-2 sm:grid-cols-3 gap-2">
                            @foreach ($subjects as $subject)
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                                           @checked(in_array($subject->id, old('subjects', $selectedSubjects)))
                                           class="rounded text-indigo-600 focus:ring-indigo-500">
                                    {{ $subject->name }}
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('subjects')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Classes you handle" />
                        <div class="mt-2 grid grid-cols-2 sm:grid-cols-4 gap-2">
                            @foreach ($classLevels as $class)
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" name="class_levels[]" value="{{ $class->id }}"
                                           @checked(in_array($class->id, old('class_levels', $selectedClassLevels)))
                                           class="rounded text-indigo-600 focus:ring-indigo-500">
                                    {{ $class->name }}
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('class_levels')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>{{ __('Save profile') }}</x-primary-button>
                    </div>
                </form>
            </div>

            {{-- ============ Documents ============ --}}
            <div class="bg-white rounded-lg shadow p-6 space-y-4">
                <h3 class="font-semibold text-gray-900">Verification documents</h3>

                @if (session('status') === 'document-uploaded')
                    <div class="rounded-md bg-green-50 p-3 text-sm text-green-800">Document uploaded.</div>
                @elseif (session('status') === 'document-deleted')
                    <div class="rounded-md bg-gray-50 p-3 text-sm text-gray-700">Document deleted.</div>
                @endif

                @if ($profile->documents->isEmpty())
                    <p class="text-sm text-gray-500">No documents uploaded yet.</p>
                @else
                    <ul class="divide-y divide-gray-100 border rounded-md">
                        @foreach ($profile->documents as $document)
                            <li class="flex items-center justify-between px-4 py-3 text-sm">
                                <span>
                                    <span class="font-medium">{{ $document->type->label() }}</span>
                                    — {{ $document->original_name }}
                                    <span class="text-xs text-gray-400">({{ $document->status->label() }})</span>
                                </span>
                                <span class="flex items-center gap-3">
                                    <a href="{{ route('tutor.documents.download', $document) }}" class="text-indigo-600 hover:underline">Download</a>
                                    <form method="POST" action="{{ route('tutor.documents.destroy', $document) }}"
                                          onsubmit="return confirm('Delete this document?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <form method="POST" action="{{ route('tutor.documents.store') }}" enctype="multipart/form-data"
                      class="flex flex-col sm:flex-row sm:items-end gap-3 pt-2">
                    @csrf
                    <div>
                        <x-input-label for="type" value="Document type" />
                        <select id="type" name="type" class="block mt-1 border-gray-300 rounded-md shadow-sm">
                            @foreach (\App\Enums\DocumentType::options() as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1">
                        <x-input-label for="file" value="File (PDF/JPG/PNG, max 4MB)" />
                        <input id="file" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="mt-1 block w-full text-sm">
                        <x-input-error :messages="$errors->get('file')" class="mt-2" />
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>
                    <x-secondary-button type="submit">Upload</x-secondary-button>
                </form>
            </div>
        </div>
    </div>

    {{-- Leaflet pin picker (free OpenStreetMap tiles) --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        window.addEventListener('load', function () {
            if (!window.L) return;
            const latEl = document.getElementById('latitude');
            const lngEl = document.getElementById('longitude');

            const startLat = parseFloat(latEl.value) || 20.5937;   // India centre fallback
            const startLng = parseFloat(lngEl.value) || 78.9629;
            const hasPin = latEl.value && lngEl.value;

            const map = L.map('pinMap').setView([startLat, startLng], hasPin ? 13 : 4);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors', maxZoom: 18,
            }).addTo(map);

            let marker = hasPin ? L.marker([startLat, startLng]).addTo(map) : null;

            function setPin(lat, lng) {
                latEl.value = lat.toFixed(6);
                lngEl.value = lng.toFixed(6);
                if (marker) { marker.setLatLng([lat, lng]); }
                else { marker = L.marker([lat, lng]).addTo(map); }
            }

            map.on('click', (e) => setPin(e.latlng.lat, e.latlng.lng));

            document.getElementById('pinUseLocation')?.addEventListener('click', function () {
                if (!navigator.geolocation) return;
                navigator.geolocation.getCurrentPosition((pos) => {
                    const { latitude, longitude } = pos.coords;
                    map.setView([latitude, longitude], 14);
                    setPin(latitude, longitude);
                });
            });
        });
    </script>
</x-app-layout>
