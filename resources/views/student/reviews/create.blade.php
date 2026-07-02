<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Review {{ $request->tutorProfile->user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-lg mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-sm text-gray-500 mb-5">
                    Your review will be published after a quick admin check.
                </p>

                <form method="POST" action="{{ route('student.reviews.store', $request) }}" class="space-y-5">
                    @csrf

                    <div>
                        <x-input-label for="rating" value="Rating *" />
                        <select id="rating" name="rating" class="block mt-1 w-full border-gray-300 rounded-md" required>
                            <option value="">— Select —</option>
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected((int) old('rating') === $i)>{{ $i }} ★</option>
                            @endfor
                        </select>
                        <x-input-error :messages="$errors->get('rating')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="comment" value="Comment" />
                        <textarea id="comment" name="comment" rows="4"
                                  class="block mt-1 w-full border-gray-300 rounded-md">{{ old('comment') }}</textarea>
                        <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('student.requests.index') }}" class="text-sm text-gray-500 hover:underline">Cancel</a>
                        <x-primary-button>Submit review</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
