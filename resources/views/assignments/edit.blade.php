<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Assignment') }} — {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('assignments.update', [$classroom, $assignment]) }}" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                      :value="old('title', $assignment->title)" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="instructions" :value="__('Instructions (optional)')" />
                        <textarea id="instructions" name="instructions" rows="6"
                                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('instructions', $assignment->instructions) }}</textarea>
                        <x-input-error :messages="$errors->get('instructions')" class="mt-2" />
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <x-input-label for="due_at" :value="__('Due date and time')" />
                            <x-text-input id="due_at" name="due_at" type="datetime-local" class="mt-1 block w-full"
                                          :value="old('due_at', $assignment->due_at->format('Y-m-d\TH:i'))" required />
                            <x-input-error :messages="$errors->get('due_at')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="max_score" :value="__('Maximum score')" />
                            <x-text-input id="max_score" name="max_score" type="number" min="1" max="1000" class="mt-1 block w-full"
                                          :value="old('max_score', $assignment->max_score)" required />
                            <x-input-error :messages="$errors->get('max_score')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="attachment" :value="__('Replace attachment (optional)')" />

                        @if ($assignment->attachment_path)
                            <p class="mt-1 text-sm text-gray-600">
                                {{ __('Current attachment:') }}
                                <a href="{{ Storage::url($assignment->attachment_path) }}" target="_blank" class="text-indigo-600 hover:text-indigo-500 underline">
                                    {{ basename($assignment->attachment_path) }}
                                </a>
                            </p>
                        @endif

                        <input id="attachment" name="attachment" type="file"
                               class="mt-2 block w-full text-sm text-gray-700 file:me-4 file:rounded-md file:border-0 file:bg-gray-800 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-gray-700" />
                        <p class="mt-1 text-xs text-gray-500">{{ __('PDF, Word, PowerPoint, ZIP, or image. Max 10 MB.') }}</p>
                        <x-input-error :messages="$errors->get('attachment')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>{{ __('Save Changes') }}</x-primary-button>

                        <a href="{{ route('assignments.show', [$classroom, $assignment]) }}" class="text-sm text-gray-600 hover:text-gray-900">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
