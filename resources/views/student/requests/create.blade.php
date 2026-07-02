<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Send a request to {{ $tutor->user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-500 mb-5">
                    Your details go to our admin team first. Your contact number is shared with the tutor
                    only after admin review — this keeps you safe from spam.
                </p>

                <form method="POST" action="{{ route('student.requests.store', $tutor->slug) }}" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="student_name" value="Your name *" />
                            <x-text-input id="student_name" name="student_name" type="text" class="block mt-1 w-full"
                                          :value="old('student_name', $student?->user?->name ?? auth()->user()->name)" required />
                            <x-input-error :messages="$errors->get('student_name')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="parent_name" value="Parent name" />
                            <x-text-input id="parent_name" name="parent_name" type="text" class="block mt-1 w-full"
                                          :value="old('parent_name', $student?->parent_name)" />
                            <x-input-error :messages="$errors->get('parent_name')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="phone" value="Phone *" />
                            <x-text-input id="phone" name="phone" type="text" class="block mt-1 w-full"
                                          :value="old('phone', auth()->user()->phone)" required />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="block mt-1 w-full"
                                          :value="old('email', auth()->user()->email)" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <x-input-label for="subject_id" value="Subject" />
                            <select id="subject_id" name="subject_id" class="block mt-1 w-full border-gray-300 rounded-md">
                                <option value="">— Select —</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}" @selected((int) old('subject_id') === $subject->id)>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="class_level_id" value="Class" />
                            <select id="class_level_id" name="class_level_id" class="block mt-1 w-full border-gray-300 rounded-md">
                                <option value="">— Select —</option>
                                @foreach ($classLevels as $class)
                                    <option value="{{ $class->id }}" @selected((int) old('class_level_id', $student?->class_level_id) === $class->id)>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="mode" value="Mode *" />
                            <select id="mode" name="mode" class="block mt-1 w-full border-gray-300 rounded-md">
                                @foreach (\App\Enums\TeachingMode::options() as $value => $label)
                                    <option value="{{ $value }}" @selected(old('mode') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('mode')" class="mt-2" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="city_id" value="City" />
                            <select id="city_id" name="city_id" class="block mt-1 w-full border-gray-300 rounded-md">
                                <option value="">— Select —</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}" @selected((int) old('city_id', $student?->city_id) === $city->id)>{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="preferred_time" value="Preferred time" />
                            <x-text-input id="preferred_time" name="preferred_time" type="text" class="block mt-1 w-full"
                                          :value="old('preferred_time')" placeholder="e.g. Weekday evenings" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="area" value="Area / locality" />
                        <x-text-input id="area" name="area" type="text" class="block mt-1 w-full" :value="old('area', $student?->area)" />
                    </div>

                    <div>
                        <x-input-label for="message" value="Message" />
                        <textarea id="message" name="message" rows="3"
                                  class="block mt-1 w-full border-gray-300 rounded-md">{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('tutors.show', $tutor->slug) }}" class="text-sm text-gray-500 hover:underline">Cancel</a>
                        <x-primary-button>Send request</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
