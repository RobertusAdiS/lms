<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm text-gray-500">
                    <a href="{{ route('classrooms.show', $classroom) }}" class="hover:underline">{{ $classroom->name }}</a>
                    / {{ __('Assignment') }}
                </p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $assignment->title }}
                </h2>
            </div>

            @if (auth()->user()->isTeacher() && auth()->id() === $classroom->teacher_id)
                <div class="flex items-center gap-3">
                    <a href="{{ route('grades.index', $assignment) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                        {{ __('View Submissions') }}
                    </a>
                    <a href="{{ route('assignments.edit', [$classroom, $assignment]) }}" class="text-sm font-medium text-gray-600 hover:text-gray-500">
                        {{ __('Edit') }}
                    </a>

                    <form method="POST" action="{{ route('assignments.destroy', [$classroom, $assignment]) }}"
                          onsubmit="return confirm('{{ __('Delete this assignment? This also removes all of its submissions.') }}');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500">
                            {{ __('Delete') }}
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 text-sm rounded-md p-4">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 space-y-6">
                    <dl class="grid gap-4 sm:grid-cols-2 text-sm">
                        <div>
                            <dt class="font-medium text-gray-600">{{ __('Due') }}</dt>
                            <dd class="mt-1 text-gray-900">
                                {{ $assignment->due_at->format('M j, Y g:i A') }}
                                @if ($assignment->isPastDue())
                                    <span class="ms-2 inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">{{ __('Closed') }}</span>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="font-medium text-gray-600">{{ __('Maximum score') }}</dt>
                            <dd class="mt-1 text-gray-900">{{ $assignment->max_score }}</dd>
                        </div>
                    </dl>

                    @if ($assignment->instructions)
                        <div class="text-gray-800">
                            {!! nl2br(e($assignment->instructions)) !!}
                        </div>
                    @endif

                    @if ($assignment->attachment_path)
                        <div>
                            <a href="{{ Storage::url($assignment->attachment_path) }}" target="_blank"
                               class="inline-flex items-center rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-200">
                                {{ __('Download attachment') }} ({{ basename($assignment->attachment_path) }})
                            </a>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-gray-100">
                        <a href="{{ route('classrooms.show', $classroom) }}" class="text-sm text-gray-600 hover:text-gray-900">
                            {{ __('Back to class') }}
                        </a>
                    </div>
                </div>
            </div>

            @if (auth()->user()->isStudent())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 space-y-6">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Your submission') }}</h3>

                            @if ($submission)
                                @if ($submission->isGraded())
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ __('Graded on') }} {{ $submission->graded_at->format('M j, Y g:i A') }}
                                    </p>
                                    <p class="mt-2 text-2xl font-semibold text-gray-900">
                                        {{ $submission->score }} <span class="text-base font-normal text-gray-500">/ {{ $assignment->max_score }}</span>
                                    </p>

                                    @if ($submission->feedback)
                                        <div class="mt-3 rounded-md bg-gray-50 p-4 text-sm text-gray-700">
                                            <p class="font-medium text-gray-900">{{ __('Feedback') }}</p>
                                            <p class="mt-1">{{ $submission->feedback }}</p>
                                        </div>
                                    @endif
                                @else
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ __('Submitted') }} {{ $submission->submitted_at->format('M j, Y g:i A') }} —
                                        <span class="font-medium text-yellow-700">{{ __('awaiting grading') }}</span>
                                    </p>
                                @endif

                                @if ($submission->content)
                                    <div class="mt-4 text-gray-800">
                                        {!! nl2br(e($submission->content)) !!}
                                    </div>
                                @endif

                                @if ($submission->file_path)
                                    <div class="mt-4">
                                        <a href="{{ Storage::url($submission->file_path) }}" target="_blank"
                                           class="inline-flex items-center rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-200">
                                            {{ __('Download your file') }} ({{ basename($submission->file_path) }})
                                        </a>
                                    </div>
                                @endif
                            @else
                                <p class="mt-2 text-sm text-gray-600">{{ __('You have not submitted this assignment yet.') }}</p>
                            @endif
                        </div>

                        @if ($assignment->isPastDue())
                            <div class="rounded-md bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                                {{ __('The deadline has passed. New submissions and changes are closed.') }}
                            </div>
                        @else
                            <form method="POST" action="{{ route('submissions.store', $assignment) }}" enctype="multipart/form-data" class="space-y-4">
                                @csrf

                                <div>
                                    <x-input-label for="content" :value="__('Text answer')" />
                                    <textarea id="content" name="content" rows="6"
                                              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('content', $submission?->content) }}</textarea>
                                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="file" :value="__('File (optional)')" />

                                    @if ($submission?->file_path)
                                        <p class="mt-1 text-sm text-gray-600">
                                            {{ __('Current file:') }}
                                            <a href="{{ Storage::url($submission->file_path) }}" target="_blank" class="text-indigo-600 hover:text-indigo-500 underline">
                                                {{ basename($submission->file_path) }}
                                            </a>
                                            — {{ __('upload a new file to replace it.') }}
                                        </p>
                                    @endif

                                    <input id="file" name="file" type="file"
                                           class="mt-2 block w-full text-sm text-gray-700 file:me-4 file:rounded-md file:border-0 file:bg-gray-800 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-gray-700" />
                                    <x-input-error :messages="$errors->get('file')" class="mt-2" />
                                </div>

                                <p class="text-xs text-gray-500">
                                    {{ __('Provide a text answer or a file. If your work was already graded, resubmitting clears the grade so your teacher can review the new version.') }}
                                </p>

                                <x-primary-button>
                                    {{ $submission ? __('Resubmit') : __('Submit') }}
                                </x-primary-button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
