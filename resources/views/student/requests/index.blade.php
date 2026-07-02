<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Requests</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('status') === 'request-sent')
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800 border border-green-200">
                    Your request has been sent. Our team will review and connect you with the tutor soon.
                </div>
            @elseif (session('status') === 'review-submitted')
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800 border border-green-200">
                    Thanks! Your review will appear after admin approval.
                </div>
            @endif

            @if ($requests->isEmpty())
                <div class="bg-white rounded-lg shadow p-10 text-center">
                    <p class="text-gray-500">You haven't sent any requests yet.</p>
                    <a href="{{ route('tutors.index') }}" class="mt-3 inline-block text-indigo-600 hover:underline">Find a tutor</a>
                </div>
            @else
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Tutor</th>
                                <th class="px-4 py-3">Subject</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Sent</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($requests as $req)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $req->tutorProfile->user->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $req->subject?->name ?? '—' }}</td>
                                    <td class="px-4 py-3">
                                        <span @class([
                                            'px-2 py-0.5 rounded text-xs',
                                            'bg-yellow-100 text-yellow-700' => $req->status === \App\Enums\RequestStatus::Pending,
                                            'bg-blue-100 text-blue-700' => $req->status === \App\Enums\RequestStatus::Accepted,
                                            'bg-green-100 text-green-700' => $req->status === \App\Enums\RequestStatus::Completed,
                                            'bg-red-100 text-red-700' => $req->status === \App\Enums\RequestStatus::Rejected,
                                            'bg-gray-100 text-gray-600' => $req->status === \App\Enums\RequestStatus::Cancelled,
                                        ])>{{ $req->status->label() }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-500">{{ $req->created_at->format('d M Y') }}</td>
                                    <td class="px-4 py-3 text-right">
                                        @if ($req->status === \App\Enums\RequestStatus::Completed)
                                            @if ($req->review)
                                                <span class="text-xs text-gray-400">Reviewed</span>
                                            @else
                                                <a href="{{ route('student.reviews.create', $req) }}" class="text-indigo-600 hover:underline text-xs">Leave review</a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div>{{ $requests->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
