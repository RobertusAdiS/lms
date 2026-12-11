<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('classrooms.show', $assignment->classroom) }}" class="hover:underline">{{ $assignment->classroom->name }}</a>
                / <a href="{{ route('assignments.show', [$assignment->classroom, $assignment]) }}" class="hover:underline">{{ $assignment->title }}</a>
                / {{ __('Submissions') }}
            </p>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Submissions') }}
            </h2>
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
                <div class="p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-lg font-medium text-gray-900">{{ $assignment->title }}</h3>
                        <p class="text-sm text-gray-500">
                            {{ __('Due') }} {{ $assignment->due_at->format('M j, Y g:i A') }} ·
                            {{ __('Max score') }} {{ $assignment->max_score }}
                        </p>
                    </div>

                    @if ($students->isEmpty())
                        <p class="mt-4 text-sm text-gray-500">{{ __('No students have joined this class yet.') }}</p>
                    @else
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead>
                                    <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        <th class="py-3 pe-4">{{ __('Student') }}</th>
                                        <th class="py-3 pe-4">{{ __('Submitted') }}</th>
                                        <th class="py-3 pe-4">{{ __('Status') }}</th>
                                        <th class="py-3">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($students as $student)
                                        @php($submission = $student->submissions->first())
                                        <tr>
                                            <td class="py-3 pe-4 font-medium text-gray-900">{{ $student->name }}</td>
                                            <td class="py-3 pe-4 text-gray-600">
                                                {{ $submission?->submitted_at?->format('M j, Y g:i A') ?? '—' }}
                                            </td>
                                            <td class="py-3 pe-4">
                                                @if (! $submission)
                                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-600">{{ __('Not submitted') }}</span>
                                                @elseif ($submission->isGraded())
                                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">
                                                        {{ __('Graded') }}: {{ $submission->score }} / {{ $assignment->max_score }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-700">{{ __('Needs grading') }}</span>
                                                @endif
                                            </td>
                                            <td class="py-3">
                                                @if ($submission)
                                                    <a href="{{ route('grades.show', $submission) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                                        {{ $submission->isGraded() ? __('Review') : __('Grade') }}
                                                    </a>
                                                @else
                                                    <span class="text-sm text-gray-400">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="pt-4 mt-4 border-t border-gray-100">
                        <a href="{{ route('assignments.show', [$assignment->classroom, $assignment]) }}" class="text-sm text-gray-600 hover:text-gray-900">
                            {{ __('Back to assignment') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
