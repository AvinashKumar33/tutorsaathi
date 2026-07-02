<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Student Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-5">
                    <div class="text-3xl font-bold text-gray-900">{{ $total }}</div>
                    <div class="text-sm text-gray-500">Total requests</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <div class="text-3xl font-bold text-yellow-600">{{ $pending }}</div>
                    <div class="text-sm text-gray-500">Pending</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <div class="text-3xl font-bold text-blue-600">{{ $accepted }}</div>
                    <div class="text-sm text-gray-500">Accepted</div>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <div class="text-3xl font-bold text-green-600">{{ $completed }}</div>
                    <div class="text-sm text-gray-500">Completed</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('tutors.index') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700">Find a tutor</a>
                <a href="{{ route('student.requests.index') }}" class="px-4 py-2 border text-gray-700 text-sm rounded-md hover:bg-gray-50">My requests</a>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Recent requests</h3>
                @if ($recent->isEmpty())
                    <p class="text-sm text-gray-500">You haven't sent any requests yet.
                        <a href="{{ route('tutors.index') }}" class="text-indigo-600 hover:underline">Find a tutor</a>.
                    </p>
                @else
                    <ul class="divide-y divide-gray-100 text-sm">
                        @foreach ($recent as $req)
                            <li class="py-3 flex items-center justify-between">
                                <span>
                                    <span class="font-medium text-gray-900">{{ $req->tutorProfile->user->name }}</span>
                                    <span class="text-gray-500">· {{ $req->subject?->name ?? 'General' }}</span>
                                </span>
                                <span class="text-gray-500">{{ $req->status->label() }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
