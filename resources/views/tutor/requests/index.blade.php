<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Student Requests</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <div class="rounded-md bg-blue-50 p-3 text-xs text-blue-800 border border-blue-200">
                You see limited details until our admin releases the student's full contact.
            </div>

            @if ($requests->isEmpty())
                <div class="bg-white rounded-lg shadow p-10 text-center">
                    <p class="text-gray-500">No student requests yet.</p>
                </div>
            @else
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Student</th>
                                <th class="px-4 py-3">Subject</th>
                                <th class="px-4 py-3">Class</th>
                                <th class="px-4 py-3">City</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Contact</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($requests as $req)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $req->firstName() }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $req->subject?->name ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $req->classLevel?->name ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $req->city?->name ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $req->status->label() }}</td>
                                    <td class="px-4 py-3">
                                        @if ($req->contact_released)
                                            <span class="text-green-600 text-xs">Released</span>
                                        @else
                                            <span class="text-gray-400 text-xs">Locked</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('tutor.requests.show', $req) }}" class="text-indigo-600 hover:underline">View</a>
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
