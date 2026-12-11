<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            @if (auth()->user()->isTeacher())
                <a href="{{ route('classrooms.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Create Class') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900">
                        {{ __('Welcome, :name!', ['name' => auth()->user()->name]) }}
                    </h3>

                    @if (auth()->user()->isTeacher())
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-md bg-gray-50 p-4">
                                <p class="text-sm text-gray-600">{{ __('My classes') }}</p>
                                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $classrooms->count() }}</p>
                            </div>
                            <div class="rounded-md bg-gray-50 p-4">
                                <p class="text-sm text-gray-600">{{ __('Submissions needing grading') }}</p>
                                <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $needingGrading->count() }}</p>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="{{ route('classrooms.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                {{ __('My Classes') }}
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

            @if (auth()->user()->isTeacher())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Needs grading') }}</h3>

                        @if ($needingGrading->isEmpty())
                            <p class="mt-4 text-sm text-gray-500">{{ __('Nothing is waiting for grading right now.') }}</p>
                        @else
                            <div class="mt-4 overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 text-sm">
                                    <thead>
                                        <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            <th class="py-3 pe-4">{{ __('Student') }}</th>
                                            <th class="py-3 pe-4">{{ __('Assignment') }}</th>
                                            <th class="py-3 pe-4">{{ __('Class') }}</th>
                                            <th class="py-3 pe-4">{{ __('Submitted') }}</th>
                                            <th class="py-3">{{ __('Action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach ($needingGrading as $submission)
                                            <tr>
                                                <td class="py-3 pe-4 font-medium text-gray-900">{{ $submission->student->name }}</td>
                                                <td class="py-3 pe-4 text-gray-700">{{ $submission->assignment->title }}</td>
                                                <td class="py-3 pe-4 text-gray-600">{{ $submission->assignment->classroom->name }}</td>
                                                <td class="py-3 pe-4 text-gray-600">{{ $submission->submitted_at->diffForHumans() }}</td>
                                                <td class="py-3">
                                                    <a href="{{ route('grades.show', $submission) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                                        {{ __('Grade') }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <p class="mt-3 text-xs text-gray-500">{{ __('Submissions that need grading appear here, newest first.') }}</p>
                        @endif
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Upcoming assignments') }}</h3>

                        @if ($upcomingAssignments->isEmpty())
                            <p class="mt-4 text-sm text-gray-500">{{ __('No upcoming assignments.') }}</p>
                        @else
                            <ul class="mt-4 divide-y divide-gray-100">
                                @foreach ($upcomingAssignments as $assignment)
                                    @php($submission = $assignment->submissions->first())
                                    <li class="py-3 flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <a href="{{ route('assignments.show', [$assignment->classroom, $assignment]) }}" class="font-medium text-gray-900 hover:underline">
                                                {{ $assignment->title }}
                                            </a>
                                            <p class="text-xs text-gray-500">
                                                {{ $assignment->classroom->name }} · {{ __('Due') }} {{ $assignment->due_at->format('M j, Y g:i A') }}
                                            </p>
                                        </div>

                                        @if (! $submission)
                                            <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">{{ __('Not submitted') }}</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-700">{{ __('Submitted — awaiting grading') }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('Overdue / missing') }}</h3>

                        @if ($overdueAssignments->isEmpty())
                            <p class="mt-4 text-sm text-gray-500">{{ __('Nothing overdue. You are up to date.') }}</p>
                        @else
                            <ul class="mt-4 divide-y divide-gray-100">
                                @foreach ($overdueAssignments as $assignment)
                                    <li class="py-3 flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <a href="{{ route('assignments.show', [$assignment->classroom, $assignment]) }}" class="font-medium text-gray-900 hover:underline">
                                                {{ $assignment->title }}
                                            </a>
                                            <p class="text-xs text-gray-500">
                                                {{ $assignment->classroom->name }} · {{ __('Was due') }} {{ $assignment->due_at->format('M j, Y g:i A') }}
                                            </p>
                                        </div>

                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">{{ __('Missing') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-gray-900">{{ __('My classes') }}</h3>
                        <a href="{{ route('classrooms.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                            {{ __('View all') }}
                        </a>
                    </div>

                    @if ($classrooms->isEmpty())
                        <p class="mt-4 text-sm text-gray-500">
                            @if (auth()->user()->isTeacher())
                                {{ __('You have not created any classes yet.') }}
                            @else
                                {{ __('You have not joined any classes yet.') }}
                            @endif
                        </p>
                    @else
                        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($classrooms as $classroom)
                                <a href="{{ route('classrooms.show', $classroom) }}"
                                   class="block rounded-md border border-gray-200 p-4 hover:border-indigo-300 hover:bg-gray-50">
                                    <p class="font-medium text-gray-900">{{ $classroom->name }}</p>
                                    <p class="mt-1 text-sm text-gray-500">{{ trans_choice(':count student|:count students', $classroom->students_count) }}</p>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
