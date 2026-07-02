<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Raise a Complaint</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-500 mb-5">
                    Tell us what went wrong. Our team will review and get back to you.
                </p>

                <form method="POST" action="{{ route('complaints.store') }}" class="space-y-5">
                    @csrf

                    @if ($tutor)
                        <input type="hidden" name="tutor_profile_id" value="{{ $tutor->id }}">
                        <div class="rounded-md bg-gray-50 p-3 text-sm text-gray-600">
                            Regarding tutor: <span class="font-medium">{{ $tutor->user->name }}</span>
                        </div>
                    @endif

                    <div>
                        <x-input-label for="subject" value="Subject *" />
                        <x-text-input id="subject" name="subject" type="text" class="block mt-1 w-full"
                                      :value="old('subject')" required />
                        <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="message" value="Details *" />
                        <textarea id="message" name="message" rows="5"
                                  class="block mt-1 w-full border-gray-300 rounded-md" required>{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('complaints.index') }}" class="text-sm text-gray-500 hover:underline">Cancel</a>
                        <x-primary-button>Submit complaint</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
