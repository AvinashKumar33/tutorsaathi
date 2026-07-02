<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tutor Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Verification status banner --}}
            @php($status = $profile->status)
            <div class="rounded-lg p-4 text-sm
                @class([
                    'bg-yellow-50 text-yellow-800 border border-yellow-200' => $status === \App\Enums\TutorStatus::Pending,
                    'bg-green-50 text-green-800 border border-green-200' => $status === \App\Enums\TutorStatus::Approved,
                    'bg-red-50 text-red-800 border border-red-200' => $status === \App\Enums\TutorStatus::Rejected,
                ])">
                <span class="font-semibold">Verification status:</span> {{ $status->label() }}
                @if ($status === \App\Enums\TutorStatus::Pending)
                    — Complete your profile and upload your documents so an admin can verify you.
                @elseif ($status === \App\Enums\TutorStatus::Approved)
                    — Your profile is live and visible to students.
                @endif
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-5">
                    <div class="text-3xl font-bold text-gray-900">{{ $profile->subjects_count }}</div>
                    <div class="text-sm text-gray-500">Subjects</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <div class="text-3xl font-bold text-gray-900">{{ $profile->class_levels_count }}</div>
                    <div class="text-sm text-gray-500">Classes</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <div class="text-3xl font-bold text-gray-900">{{ $profile->documents_count }}</div>
                    <div class="text-sm text-gray-500">Documents</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <div class="text-3xl font-bold text-indigo-600">{{ $profile->pending_requests_count }}</div>
                    <div class="text-sm text-gray-500">New requests</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 flex flex-wrap gap-3">
                <a href="{{ route('tutor.profile.edit') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700">
                    Edit profile &amp; documents
                </a>
                <a href="{{ route('tutor.requests.index') }}"
                   class="inline-flex items-center px-4 py-2 border text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50">
                    View student requests ({{ $profile->tuition_requests_count }})
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
