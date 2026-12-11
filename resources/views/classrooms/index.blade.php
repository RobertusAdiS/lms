<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Classes') }}
            </h2>

            @if (auth()->user()->isTeacher())
                <a href="{{ route('classrooms.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Create Class') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-md p-4">
                    {{ session('status') }}
                </div>
            @endif

            @if (auth()->user()->isStudent())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Join a Class') }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ __('Enter the join code your teacher shared with you.') }}</p>

                        <form method="POST" action="{{ route('classrooms.join') }}" class="mt-4 flex flex-col sm:flex-row gap-3">
                            @csrf

                            <div class="flex-1">
                                <x-text-input id="join_code" name="join_code" type="text" class="block w-full"
                                              :value="old('join_code')" placeholder="{{ __('e.g. ABC123') }}" required />
                                <x-input-error :messages="$errors->get('join_code')" class="mt-2" />
                            </div>

                            <x-primary-button class="sm:self-start">
                                {{ __('Join Class') }}
                            </x-primary-button>
                        </form>
                    </div>
                </div>
            @endif

            @if ($classrooms->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-600">
                        @if (auth()->user()->isTeacher())
                            {{ __('You have not created any classes yet.') }}
                        @else
                            {{ __('You have not joined any classes yet. Use a join code above.') }}
                        @endif
                    </div>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($classrooms as $classroom)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                            <div class="p-6 flex-1">
                                <h3 class="text-lg font-semibold text-gray-900">
                                    <a href="{{ route('classrooms.show', $classroom) }}" class="hover:underline">
                                        {{ $classroom->name }}
                                    </a>
                                </h3>

                                @if ($classroom->description)
                                    <p class="mt-2 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit($classroom->description, 120) }}</p>
                                @endif

                                <p class="mt-3 text-sm text-gray-500">
                                    {{ trans_choice(':count student|:count students', $classroom->students_count) }}
                                </p>
                            </div>

                            <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 flex items-center gap-3">
                                <a href="{{ route('classrooms.show', $classroom) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                    {{ __('View') }}
                                </a>

                                @if (auth()->user()->isTeacher())
                                    <a href="{{ route('classrooms.edit', $classroom) }}" class="text-sm font-medium text-gray-600 hover:text-gray-500">
                                        {{ __('Edit') }}
                                    </a>

                                    <form method="POST" action="{{ route('classrooms.destroy', $classroom) }}"
                                          onsubmit="return confirm('{{ __('Delete this class? This also removes its materials and assignments.') }}');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500">
                                            {{ __('Delete') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
