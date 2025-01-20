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
                                :value="old('name', $project->name)" required autofocus autocomplete="name" />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="description" :value="__('description')" />
                            <x-text-input id="description" name="description" type="text" class="mt-1 block w-full"
                                :value="old('description', $project->description)" required autofocus
                                autocomplete="description" />
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div>
                            <x-input-label for="start_date" :value="__('Start Date')" />
                            <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full"
                                :value="old('start_date', $project->start_date)" required autofocus
                                autocomplete="start_date" />
                            <x-input-error class="mt-2" :messages="$errors->get('start_date')" />
                        </div>

                        <div class="flex items-center">
                            <x-primary-button>{{ __('Save Project') }}</x-primary-button>
                        </div>
                    </form>

                    <div class="flex flex-wrap -mx-2 mt-6">
                        <div class="w-full md:w-1/2 px-2">
                            <form action="/categories" method="post" class="flex items-center space-x-4">
                                @csrf
                                <input type="hidden" name="project_id" value="{{ $project->id }}">
                                <div>
                                    <x-input-label for="name" :value="__('Categories')" />
                                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                                        :value="old('name')" required autofocus autocomplete="name" />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                                <div class="flex items-center mt-6">
                                    <x-primary-button>{{ __('Add') }}</x-primary-button>
                                </div>
                            </form>
                            <table class="table-auto border border-gray-300 mt-4 w-full">
                                <thead>
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-2">Name</th>
                                        <th class="border border-gray-300 px-4 py-2">Options</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $category)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">{{ $category->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <button type="button"
                                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                                title="Edit" data-category="{{ $category->id }}" x-data
                                                x-on:click="$dispatch('open-modal', 'category-modal')">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                                </svg>
                                            </button>
                                            <a class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                                href="/category/{{$category->id}}/delete" title="Unsubscribe">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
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
                        <div class="w-full md:w-1/2 px-2">
                            <form action="/levels" method="post" class="flex items-center space-x-4">
                                @csrf
                                <input type="hidden" name="project_id" value="{{ $project->id }}">
                                <div>
                                    <x-input-label for="name" :value="__('Levels')" />
                                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                                        :value="old('name')" required autofocus autocomplete="name" />
                                    <x-input-error :messages="$errors->get('level')" class="mt-2" />
                                </div>
                                <div class="flex items-center mt-6">
                                    <x-primary-button>{{ __('Add') }}</x-primary-button>
                                </div>
                            </form>
                            <table class="table-auto border border-gray-300 mt-4 w-full">
                                <thead>
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-2">#</th>
                                        <th class="border border-gray-300 px-4 py-2">Level</th>
                                        <th class="border border-gray-300 px-4 py-2">Options</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($levels as $key => $level)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2">N{{ $key + 1 }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $level->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <button type="button"
                                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                                title="Edit" data-level="{{ $level->id }}" x-data
                                                x-on:click="$dispatch('open-modal', 'level-modal')">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                                </svg>
                                            </button>
                                            <a class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                                href="/level/{{$level->id}}/delete" title="Unsubscribe">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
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
        </div>
    </div>

    <x-modal name="category-modal">
        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
            <div class="sm:flex sm:items-start">
                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                    <h3 class="text-base font-semibold text-gray-900" id="modal-title">Edit Category</h3>
                    <div class="mt-2">
                        <form action="/category/edit" method="post">
                            @csrf
                            <div>
                                <input type="hidden" name="category_id" id="category_id" value="">
                                <div>
                                    <x-input-label for="name" :value="__('Name')" />
                                    <x-text-input id="category_name" class="block mt-1 w-full" type="text" name="name"
                                        required autofocus autocomplete="name" />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                            </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
            <div class="flex items-center justify-end mt-4">
                <x-secondary-button class="ms-4" x-data x-on:click="$dispatch('close-modal', 'category-modal')">
                    {{ __('Cancel') }}
                </x-secondary-button>
                <x-primary-button class="ms-4">
                    {{ __('Save Changes') }}
                </x-primary-button>
            </div>
        </div>
        </form>
    </x-modal>

    <x-modal name="level-modal">
        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
            <div class="sm:flex sm:items-start">
                <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                    <h3 class="text-base font-semibold text-gray-900" id="modal-title">Edit Level</h3>
                    <div class="mt-2">
                        <form action="/level/edit" method="post">
                            @csrf
                            <div>
                                <input type="hidden" name="level_id" id="level_id" value="">
                                <div>
                                    <x-input-label for="name" :value="__('Name')" />
                                    <x-text-input id="level_name" class="block mt-1 w-full" type="text" name="name"
                                        required autofocus autocomplete="name" />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
            <div class="flex items-center justify-end mt-4">
                <x-secondary-button class="ms-4" x-data x-on:click="$dispatch('close-modal', 'level-modal')">
                    {{ __('Cancel') }}
                </x-secondary-button>
                <x-primary-button class="ms-4">
                    {{ __('Save Changes') }}
                </x-primary-button>
            </div>
        </div>
        </form>
    </x-modal>

</x-app-layout>