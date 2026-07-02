<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Complaints</h2>
            <a href="{{ route('complaints.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">New complaint</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('status') === 'complaint-filed')
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800 border border-green-200">
                    Your complaint has been submitted. We'll review it shortly.
                </div>
            @endif

            @if ($complaints->isEmpty())
                <div class="bg-white rounded-lg shadow p-10 text-center">
                    <p class="text-gray-500">You haven't raised any complaints.</p>
                </div>
            @else
                <div class="bg-white rounded-lg shadow divide-y divide-gray-100">
                    @foreach ($complaints as $complaint)
                        <div class="p-4">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-gray-900">{{ $complaint->subject }}</span>
                                <span @class([
                                    'px-2 py-0.5 rounded text-xs',
                                    'bg-yellow-100 text-yellow-700' => $complaint->status === \App\Enums\ComplaintStatus::Open,
                                    'bg-blue-100 text-blue-700' => $complaint->status === \App\Enums\ComplaintStatus::InReview,
                                    'bg-green-100 text-green-700' => $complaint->status === \App\Enums\ComplaintStatus::Resolved,
                                    'bg-gray-100 text-gray-600' => $complaint->status === \App\Enums\ComplaintStatus::Dismissed,
                                ])>{{ $complaint->status->label() }}</span>
                            </div>
                            @if ($complaint->tutorProfile)
                                <p class="text-xs text-gray-400 mt-0.5">About: {{ $complaint->tutorProfile->user->name }}</p>
                            @endif
                            <p class="text-sm text-gray-600 mt-1">{{ $complaint->message }}</p>
                            @if ($complaint->admin_note)
                                <p class="mt-2 text-sm text-indigo-700 bg-indigo-50 rounded p-2">
                                    <span class="font-medium">Response:</span> {{ $complaint->admin_note }}
                                </p>
                            @endif
                            <p class="text-xs text-gray-400 mt-1">{{ $complaint->created_at->format('d M Y') }}</p>
                        </div>
                    @endforeach
                </div>
                <div>{{ $complaints->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
