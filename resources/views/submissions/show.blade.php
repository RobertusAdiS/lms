<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-gray-500">
                <a href="{{ route('classrooms.show', $submission->assignment->classroom) }}" class="hover:underline">{{ $submission->assignment->classroom->name }}</a>
                / <a href="{{ route('assignments.show', [$submission->assignment->classroom, $submission->assignment]) }}" class="hover:underline">{{ $submission->assignment->title }}</a>
                / {{ __('Submission') }}
            </p>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $submission->student->name }}
            </h2>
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
                            <dt class="font-medium text-gray-600">{{ __('Submitted') }}</dt>
                            <dd class="mt-1 text-gray-900">{{ $submission->submitted_at?->format('M j, Y g:i A') ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-600">{{ __('Status') }}</dt>
                            <dd class="mt-1">
                                @if ($submission->isGraded())
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">{{ __('Graded') }}</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-yellow-100 px-2 py-0.5 text-xs font-medium text-yellow-700">{{ __('Needs grading') }}</span>
                                @endif
                            </dd>
                        </div>
                    </dl>

                    @if ($submission->content)
                        <div class="text-gray-800">
                            {!! nl2br(e($submission->content)) !!}
                        </div>
                    @endif

                    @if ($submission->file_path)
                        <div>
                            <a href="{{ Storage::url($submission->file_path) }}" target="_blank"
                               class="inline-flex items-center rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-200">
                                {{ __('Download submission file') }} ({{ basename($submission->file_path) }})
                            </a>
                        </div>
                    @endif

                    @if ($submission->isGraded())
                        <p class="text-sm text-gray-500">
                            {{ __('Last graded') }} {{ $submission->graded_at->format('M j, Y g:i A') }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('grades.update', $submission) }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <h3 class="text-lg font-medium text-gray-900">{{ __('Grade submission') }}</h3>

                    <div>
                        <x-input-label for="score" :value="__('Score (0 - :max)', ['max' => $submission->assignment->max_score])" />
                        <x-text-input id="score" name="score" type="number" min="0" max="{{ $submission->assignment->max_score }}"
                                      class="mt-1 block w-full sm:w-40" :value="old('score', $submission->score)" required />
                        <x-input-error :messages="$errors->get('score')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="feedback" :value="__('Feedback (optional)')" />
                        <textarea id="feedback" name="feedback" rows="5"
                                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('feedback', $submission->feedback) }}</textarea>
                        <x-input-error :messages="$errors->get('feedback')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>{{ __('Save Grade') }}</x-primary-button>

                        <a href="{{ route('grades.index', $submission->assignment) }}" class="text-sm text-gray-600 hover:text-gray-900">
                            {{ __('Back to submissions') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
