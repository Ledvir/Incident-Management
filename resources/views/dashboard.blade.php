<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (auth()->user()->isSupport)
                    <div class="border border-green-600 rounded-lg shadow-lg">
                        <div class="bg-green-600 text-white p-4 rounded-t-lg">
                            <h3 class="text-lg font-semibold">Incidents assigned to me</h3>
                        </div>
                        <div class="p-4">
                            <table class="table-auto border-collapse border border-gray-300 w-full">
                                <thead>
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-2">Code</th>
                                        <th class="border border-gray-300 px-4 py-2">Category</th>
                                        <th class="border border-gray-300 px-4 py-2">Severity</th>
                                        <th class="border border-gray-300 px-4 py-2">Status</th>
                                        <th class="border border-gray-300 px-4 py-2">Creation Date</th>
                                        <th class="border border-gray-300 px-4 py-2">Title</th>
                                    </tr>
                                </thead>
                                <tbody id="dashboard_my_incidents" class="text-gray-700">
                                    @foreach($my_incidents as $incident)
                                    <tr>
                                        <td>
                                            <a href="/see/{{ $incident->id }}">{{ $incident->id }}</a>
                                        </td>
                                        <td>{{ $incident->category->name }}</td>
                                        <td>{{ $incident->severityFull }}</td>
                                        <td>{{ $incident->state }}</td>
                                        <td>{{ $incident->created_at }}</td>
                                        <td>{{ $incident->titleShort }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="border border-green-600 rounded-lg shadow-lg">
                        <div class="bg-green-600 text-white p-4 rounded-t-lg">
                            <h3 class="text-lg font-semibold">Unassigned incidents</h3>
                        </div>
                        <div class="p-4">
                            <table class="table-auto border-collapse border border-gray-300 w-full">
                                <thead>
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-2">Code</th>
                                        <th class="border border-gray-300 px-4 py-2">Category</th>
                                        <th class="border border-gray-300 px-4 py-2">Severity</th>
                                        <th class="border border-gray-300 px-4 py-2">Status</th>
                                        <th class="border border-gray-300 px-4 py-2">Creation Date</th>
                                        <th class="border border-gray-300 px-4 py-2">Title</th>
                                        <th class="border border-gray-300 px-4 py-2">Option</th>
                                    </tr>
                                </thead>
                                <tbody id="dashboard_pending_incidents" class="text-gray-700">
                                    @foreach ($pending_incidents as $incident)
                                    <tr>
                                        <td>
                                            <a href="/see/{{ $incident->id }}">{{ $incident->id }}</a>
                                        </td>
                                        <td>{{ $incident->category->name }}</td>
                                        <td>{{ $incident->severityFull }}</td>
                                        <td>{{ $incident->state }}</td>
                                        <td>{{ $incident->created_at }}</td>
                                        <td>{{ $incident->titleShort }}</td>
                                        <td>
                                            <a href="" class="">Attend</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif

                    <div class="border border-green-600 rounded-lg shadow-lg">
                        <div class="bg-green-600 text-white p-4 rounded-t-lg">
                            <h3 class="text-lg font-semibold">Incidents reported by me</h3>
                        </div>
                        <div class="p-4">
                            <table class="table-auto border-collapse border border-gray-300 w-full">
                                <thead>
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-2">Code</th>
                                        <th class="border border-gray-300 px-4 py-2">Category</th>
                                        <th class="border border-gray-300 px-4 py-2">Severity</th>
                                        <th class="border border-gray-300 px-4 py-2">Status</th>
                                        <th class="border border-gray-300 px-4 py-2">Creation Date</th>
                                        <th class="border border-gray-300 px-4 py-2">Title</th>
                                        <th class="border border-gray-300 px-4 py-2">Person in charge</th>
                                    </tr>
                                </thead>
                                <tbody id="dashboard_by_me" class="text-gray-700">
                                    @foreach ($incidents_by_me as $incident)
                                    <tr>
                                        <td>
                                            <a href="/see/{{ $incident->id }}">{{ $incident->id }}</a>
                                        </td>
                                        <td>{{ $incident->categoryName }}</td>
                                        <td>{{ $incident->severityFull }}</td>
                                        <td>{{ $incident->state }}</td>
                                        <td>{{ $incident->created_at }}</td>
                                        <td>{{ $incident->titleShort }}</td>
                                        <td>{{ $incident->support_id ?: 'Unassigned' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>