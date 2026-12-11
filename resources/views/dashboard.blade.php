<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900">
                        {{ __('Welcome, :name!', ['name' => auth()->user()->name]) }}
                    </h3>

                    @if (auth()->user()->isTeacher())
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Create classes, share join codes, post materials and assignments, and grade student work.') }}
                        </p>

                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="{{ route('classrooms.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                {{ __('My Classes') }}
                            </a>

                            <a href="{{ route('classrooms.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                {{ __('Create Class') }}
                            </a>
                        </div>
                    @else
                        <p class="mt-1 text-sm text-gray-600">
                            {{ __('Join a class with a code from your teacher, view materials, submit assignments, and check your grades.') }}
                        </p>

                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="{{ route('classrooms.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                {{ __('My Classes') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
