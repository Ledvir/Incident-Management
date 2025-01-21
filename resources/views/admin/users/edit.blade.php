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
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg">
                        <ul>{{ session('notification') }}</ul>
                    </div>
                    @endif
                    <form action="" class="space-y-3" method="POST">
                        @csrf

                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                :value="old('name', $user->name)" required autofocus autocomplete="name" />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                :value="old('email', $user->email)" required autocomplete="username" readonly />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="password" :value="__('Password')" /> <em>Enter only if you want to
                                change your password</em>

                            <x-text-input id="password" class="block mt-1 w-full" type="text" name="password"
                                :value="old('password')" autocomplete="new-password" />

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex items-center">
                            <x-primary-button>{{ __('Save User') }}</x-primary-button>
                        </div>
                    </form>

                    <form action="/project-user" method="post">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                        <div class="flex flex-wrap -mx-4 mt-3">
                            <div class="w-full md:w-1/3 px-4">
                                <label for="" class="block text-sm/6 font-medium text-gray-900"></label>
                                <div class="mt-2 grid grid-cols-1">
                                    <select id="select-project" name="project_id" autocomplete="project-id"
                                        class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-1.5 pl-3 pr-8 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">
                                        <option>Select Project</option>
                                        @foreach($projects as $project)
                                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                                        @endforeach
                                    </select>                                
                                </div>
                            </div>
                            <div class="w-full md:w-1/3 px-4">
                                <label for="" class="block text-sm/6 font-medium text-gray-900"></label>
                                <div class="mt-2 grid grid-cols-1">
                                    <select id="select-level" name="level_id" autocomplete="level-id"
                                        class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-1.5 pl-3 pr-8 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">
                                        <option>Select Level</option>
                                    </select>                                
                                </div>
                            </div>
                            <div class="w-full md:w-1/3 px-4">
                                <x-primary-button>{{ __('Assign Project') }}</x-primary-button>
                            </div>
                        </div>
                    </form>

                    <p class="mt-3">Assigned Projects</p>
                    <table class="table-auto border border-gray-300 mt-4 w-full">
                        <thead>
                            <tr>
                                <th class="border border-gray-300 px-4 py-2">Project</th>
                                <th class="border border-gray-300 px-4 py-2">Level</th>
                                <th class="border border-gray-300 px-4 py-2">Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projects_user as $project_user)
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">{{ $project_user->project->name }}</td>
                                <td class="border border-gray-300 px-4 py-2">{{ $project_user->level->name }}</td>
                                <td class="border border-gray-300 px-4 py-2">    
                                    <a href="/project-user/{{ $project_user->id }}/delete" title="Unsubscribe" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>