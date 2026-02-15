<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Experiences') }}
            </h2>
            <a href="{{ route('dashboard.experiences.create') }}"
                class="bg-green-600 p-1 px-8 rounded text-white hover:bg-green-600 duration-200">{{ __('Add experience') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('dashboard.experiences.update', $experience->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('dashboard.experiences._form')
                        {{-- save --}}
                        <button class="bg-blue-600 p-1 px-8 rounded text-white hover:bg-blue-600 duration-200 mt-4">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
