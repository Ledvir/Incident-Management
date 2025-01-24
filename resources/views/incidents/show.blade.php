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
                    @if (session('notification'))
                        <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded">
                            {{ session('notification') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <table class="border border-gray-300 border-collapse w-full">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border border-gray-300 p-2">Code</th>
                                <th class="border border-gray-300 p-2">Project</th>
                                <th class="border border-gray-300 p-2">Category</th>
                                <th class="border border-gray-300 p-2">Start Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 p-2">{{ $incident->id }}</td>
                                <td class="border border-gray-300 p-2">{{ $incident->project->name }}</td>
                                <td class="border border-gray-300 p-2">{{ $incident->category_name }}</td>
                                <td class="border border-gray-300 p-2">{{ $incident->created_at }}</td>
                            </tr>
                        </tbody>
                        <thead>
                            <tr class="bg-gray-200">
                                <td class="border border-gray-300 p-2">Assigned to</td>
                                <td class="border border-gray-300 p-2">Level</td>
                                <td class="border border-gray-300 p-2">Status</td>
                                <td class="border border-gray-300 p-2">Severity</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 p-2">{{ $incident->support_name }}</td>
                                <td class="border border-gray-300 p-2">{{ $incident->level->name }}</td>
                                <td class="border border-gray-300 p-2">{{ $incident->state }}</td>
                                <td class="border border-gray-300 p-2">{{ $incident->severity_full }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="border border-gray-300 border-collapse w-full">
                        <tbody>
                            <tr>
                                <th>Title</th>
                                <td class="border border-gray-300 p-2">{{ $incident->title }}</td>                                
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td class="border border-gray-300 p-2">{{ $incident->description }}</td>                                
                            </tr>
                            <tr>
                                <th>Attachments</th>
                                <td class="border border-gray-300 p-2">No files have been attached.</td>                                
                            </tr>
                        </tbody>
                    </table>

                    <div class="mt-6">

                        @if ($incident->support_id == null && $incident->active && auth()->user()->canTake($incident))
                            <a href="/incidence/{{ $incident->id }}/attend" class="bg-blue-500 hover:bg-blue-600 text-white font-medium text-sm px-3 py-1 rounded">Address Incident</a>
                        @endif

                        @if (auth()->user()->id == $incident->client_id)
                            @if($incident->active)
                                <a href="/incidence/{{ $incident->id }}/solve" class="bg-teal-500 hover:bg-teal-600 text-white font-medium text-sm px-3 py-1 rounded">Mark as resolved</a>
                                <a href="/incidence/{{ $incident->id }}/edit" class="bg-green-500 hover:bg-green-600 text-white font-medium text-sm px-3 py-1 rounded">Edit incident</a>
                            @else
                                <a href="/incidence/{{ $incident->id }}/open"  class="bg-teal-500 hover:bg-teal-600 text-white font-medium text-sm px-3 py-1 rounded">Reopen Incident</a >                        
                            @endif
                        @endif                        

                        @if (auth()->user()->id == $incident->support_id && $incident->active)
                            <a href="/incidence/{{ $incident->id }}/derive" class="bg-red-500 hover:bg-red-600 text-white font-medium text-sm px-3 py-1 rounded">Move to the next level</a>                        
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>