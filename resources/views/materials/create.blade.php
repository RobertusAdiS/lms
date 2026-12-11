<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Material') }} — {{ $classroom->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('materials.store', $classroom) }}" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                      :value="old('title')" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="body" :value="__('Body (optional)')" />
                        <textarea id="body" name="body" rows="6"
                                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="link" :value="__('External link (optional)')" />
                        <x-text-input id="link" name="link" type="url" class="mt-1 block w-full"
                                      :value="old('link')" placeholder="https://example.com" />
                        <x-input-error :messages="$errors->get('link')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="file" :value="__('File attachment (optional)')" />
                        <input id="file" name="file" type="file"
                               class="mt-1 block w-full text-sm text-gray-700 file:me-4 file:rounded-md file:border-0 file:bg-gray-800 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-gray-700" />
                        <p class="mt-1 text-xs text-gray-500">{{ __('PDF, Word, PowerPoint, ZIP, or image. Max 10 MB.') }}</p>
                        <x-input-error :messages="$errors->get('file')" class="mt-2" />
                    </div>

                    <p class="text-sm text-gray-500">{{ __('Provide at least one of: body, external link, or file.') }}</p>

                    <div class="flex items-center gap-3">
                        <x-primary-button>{{ __('Post Material') }}</x-primary-button>

                        <a href="{{ route('classrooms.show', $classroom) }}" class="text-sm text-gray-600 hover:text-gray-900">
                            {{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
