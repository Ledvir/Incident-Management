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
                                <td class="border border-gray-300 p-2">Visibility</td>
                                <td class="border border-gray-300 p-2">Status</td>
                                <td class="border border-gray-300 p-2">Severity</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-gray-300 p-2">{{ $incident->support_name }}</td>
                                <td class="border border-gray-300 p-2">Public</td>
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

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Address incident') }}</x-primary-button>            
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>