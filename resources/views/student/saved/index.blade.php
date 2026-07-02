<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Saved Tutors</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('status') === 'tutor-saved')
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800 border border-green-200">Tutor saved.</div>
            @elseif (session('status') === 'tutor-unsaved')
                <div class="rounded-md bg-gray-50 p-4 text-sm text-gray-700 border">Removed from saved.</div>
            @endif

            @if ($tutors->isEmpty())
                <div class="bg-white rounded-lg shadow p-10 text-center">
                    <p class="text-gray-500">You haven't saved any tutors yet.</p>
                    <a href="{{ route('tutors.index') }}" class="mt-3 inline-block text-indigo-600 hover:underline">Find tutors</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($tutors as $tutor)
                        <div class="relative">
                            <x-tutor-card :tutor="$tutor" />
                            <form method="POST" action="{{ route('student.saved.toggle', $tutor->slug) }}" class="absolute top-3 right-3">
                                @csrf
                                <button type="submit" title="Remove"
                                        class="h-8 w-8 rounded-full bg-white shadow text-red-500 hover:bg-red-50">♥</button>
                            </form>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6">{{ $tutors->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
