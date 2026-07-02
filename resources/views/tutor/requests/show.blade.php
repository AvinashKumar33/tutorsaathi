<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Request Details</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status') === 'request-updated')
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800 border border-green-200">Request updated.</div>
            @endif

            {{-- Request info (always visible hints) --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Request</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div><dt class="text-gray-500">Student</dt><dd class="text-gray-900">{{ $tuitionRequest->firstName() }}</dd></div>
                    <div><dt class="text-gray-500">Subject</dt><dd class="text-gray-900">{{ $tuitionRequest->subject?->name ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Class</dt><dd class="text-gray-900">{{ $tuitionRequest->classLevel?->name ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">City</dt><dd class="text-gray-900">{{ $tuitionRequest->city?->name ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Area</dt><dd class="text-gray-900">{{ $tuitionRequest->area ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Mode</dt><dd class="text-gray-900">{{ $tuitionRequest->mode->label() }}</dd></div>
                    <div><dt class="text-gray-500">Preferred time</dt><dd class="text-gray-900">{{ $tuitionRequest->preferred_time ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Status</dt><dd class="text-gray-900">{{ $tuitionRequest->status->label() }}</dd></div>
                </dl>
            </div>

            {{-- Contact: locked until admin release --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Student contact</h3>
                @if ($canSeeContact)
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        <div><dt class="text-gray-500">Full name</dt><dd class="text-gray-900">{{ $tuitionRequest->student_name }}</dd></div>
                        <div><dt class="text-gray-500">Parent name</dt><dd class="text-gray-900">{{ $tuitionRequest->parent_name ?? '—' }}</dd></div>
                        <div><dt class="text-gray-500">Phone</dt><dd class="text-gray-900">{{ $tuitionRequest->phone }}</dd></div>
                        <div><dt class="text-gray-500">Email</dt><dd class="text-gray-900">{{ $tuitionRequest->email ?? '—' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-gray-500">Message</dt><dd class="text-gray-900 whitespace-pre-line">{{ $tuitionRequest->message ?? '—' }}</dd></div>
                    </dl>
                @else
                    <div class="rounded-md bg-yellow-50 border border-yellow-200 p-4 text-sm text-yellow-800">
                        🔒 The student's contact details are locked. Our admin will release them to you shortly.
                    </div>
                @endif
            </div>

            {{-- Lifecycle actions --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Update status</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach ([\App\Enums\RequestStatus::Accepted, \App\Enums\RequestStatus::Rejected, \App\Enums\RequestStatus::Completed] as $option)
                        <form method="POST" action="{{ route('tutor.requests.update', $tuitionRequest) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $option->value }}">
                            <button type="submit"
                                @class([
                                    'px-3 py-1.5 rounded-md text-sm border',
                                    'bg-blue-50 border-blue-200 text-blue-700 hover:bg-blue-100' => $option === \App\Enums\RequestStatus::Accepted,
                                    'bg-red-50 border-red-200 text-red-700 hover:bg-red-100' => $option === \App\Enums\RequestStatus::Rejected,
                                    'bg-green-50 border-green-200 text-green-700 hover:bg-green-100' => $option === \App\Enums\RequestStatus::Completed,
                                ])
                                @disabled($tuitionRequest->status === $option)>
                                Mark {{ $option->label() }}
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('tutor.requests.index') }}" class="inline-block text-sm text-gray-500 hover:underline">&larr; Back to requests</a>
        </div>
    </div>
</x-app-layout>
