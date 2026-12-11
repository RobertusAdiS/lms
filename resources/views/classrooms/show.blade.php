<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $classroom->name }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    {{ trans_choice(':count student|:count students', $classroom->students_count) }}
                </p>
            </div>

            @if (auth()->user()->isTeacher() && auth()->id() === $classroom->teacher_id)
                <div class="flex items-center gap-3">
                    <a href="{{ route('classrooms.edit', $classroom) }}" class="text-sm font-medium text-gray-600 hover:text-gray-500">
                        {{ __('Edit Class') }}
                    </a>

                    <form method="POST" action="{{ route('classrooms.destroy', $classroom) }}"
                          onsubmit="return confirm('{{ __('Delete this class? This also removes its materials and assignments.') }}');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500">
                            {{ __('Delete Class') }}
                        </button>
                    </form>
                </div>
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-4">
                    @if ($classroom->description)
                        <p class="text-gray-700">{{ $classroom->description }}</p>
                    @else
                        <p class="text-gray-500 italic">{{ __('No description.') }}</p>
                    @endif

                    @if (auth()->user()->isTeacher() && auth()->id() === $classroom->teacher_id)
                        <div class="pt-4 border-t border-gray-100">
                            <p class="text-sm font-medium text-gray-600">{{ __('Join code') }}</p>
                            <p class="mt-1 inline-flex items-center rounded-md bg-gray-100 px-3 py-1 font-mono text-lg tracking-widest text-gray-900">
                                {{ $classroom->join_code }}
                            </p>
                            <p class="mt-2 text-sm text-gray-500">{{ __('Share this code with your students so they can join the class.') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Materials') }}</h3>

                        @if (auth()->user()->isTeacher() && auth()->id() === $classroom->teacher_id)
                            <a href="{{ route('materials.create', $classroom) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                {{ __('Add Material') }}
                            </a>
                        @endif
                    </div>

                    @if ($classroom->materials->isEmpty())
                        <p class="mt-4 text-sm text-gray-500">{{ __('No materials yet.') }}</p>
                    @else
                        <ul class="mt-4 divide-y divide-gray-100">
                            @foreach ($classroom->materials as $material)
                                <li class="py-3 flex items-center justify-between gap-4">
                                    <div>
                                        <a href="{{ route('materials.show', [$classroom, $material]) }}" class="font-medium text-gray-900 hover:underline">
                                            {{ $material->title }}
                                        </a>
                                        <p class="text-xs text-gray-500">{{ $material->created_at->diffForHumans() }}</p>
                                    </div>

                                    @if (auth()->user()->isTeacher() && auth()->id() === $classroom->teacher_id)
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('materials.edit', [$classroom, $material]) }}" class="text-sm text-gray-600 hover:text-gray-500">
                                                {{ __('Edit') }}
                                            </a>

                                            <form method="POST" action="{{ route('materials.destroy', [$classroom, $material]) }}"
                                                  onsubmit="return confirm('{{ __('Delete this material?') }}');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="text-sm text-red-600 hover:text-red-500">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Assignments') }}</h3>

                        @if (auth()->user()->isTeacher() && auth()->id() === $classroom->teacher_id)
                            <a href="{{ route('assignments.create', $classroom) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                {{ __('Add Assignment') }}
                            </a>
                        @endif
                    </div>

                    @if ($classroom->assignments->isEmpty())
                        <p class="mt-4 text-sm text-gray-500">{{ __('No assignments yet.') }}</p>
                    @else
                        <ul class="mt-4 divide-y divide-gray-100">
                            @foreach ($classroom->assignments as $assignment)
                                <li class="py-3 flex items-center justify-between gap-4">
                                    <div>
                                        <a href="{{ route('assignments.show', [$classroom, $assignment]) }}" class="font-medium text-gray-900 hover:underline">
                                            {{ $assignment->title }}
                                        </a>
                                        <p class="text-xs text-gray-500">
                                            {{ __('Due') }} {{ $assignment->due_at->format('M j, Y g:i A') }}
                                            @if ($assignment->isPastDue())
                                                · <span class="text-red-600">{{ __('Closed') }}</span>
                                            @endif
                                        </p>
                                    </div>

                                    @if (auth()->user()->isTeacher() && auth()->id() === $classroom->teacher_id)
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('grades.index', $assignment) }}" class="text-sm text-indigo-600 hover:text-indigo-500">
                                                {{ __('Submissions') }}
                                            </a>
                                            <a href="{{ route('assignments.edit', [$classroom, $assignment]) }}" class="text-sm text-gray-600 hover:text-gray-500">
                                                {{ __('Edit') }}
                                            </a>

                                            <form method="POST" action="{{ route('assignments.destroy', [$classroom, $assignment]) }}"
                                                  onsubmit="return confirm('{{ __('Delete this assignment? This also removes all of its submissions.') }}');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="text-sm text-red-600 hover:text-red-500">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
