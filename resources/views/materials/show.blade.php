<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-sm text-gray-500">
                    <a href="{{ route('classrooms.show', $classroom) }}" class="hover:underline">{{ $classroom->name }}</a>
                    / {{ __('Material') }}
                </p>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $material->title }}
                </h2>
            </div>

            @if (auth()->user()->isTeacher() && auth()->id() === $classroom->teacher_id)
                <div class="flex items-center gap-3">
                    <a href="{{ route('materials.edit', [$classroom, $material]) }}" class="text-sm font-medium text-gray-600 hover:text-gray-500">
                        {{ __('Edit') }}
                    </a>

                    <form method="POST" action="{{ route('materials.destroy', [$classroom, $material]) }}"
                          onsubmit="return confirm('{{ __('Delete this material?') }}');">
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
                    <div class="text-sm text-gray-500">
                        {{ __('Posted') }} {{ $material->created_at->diffForHumans() }}
                    </div>

                    @if ($material->body)
                        <div class="prose max-w-none text-gray-800">
                            {!! nl2br(e($material->body)) !!}
                        </div>
                    @endif

                    @if ($material->file_path)
                        <div>
                            <a href="{{ Storage::url($material->file_path) }}" target="_blank"
                               class="inline-flex items-center rounded-md bg-gray-100 px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-200">
                                {{ __('Download attachment') }} ({{ basename($material->file_path) }})
                            </a>
                        </div>
                    @endif

                    @if ($material->link)
                        <div>
                            <a href="{{ $material->link }}" target="_blank" rel="noopener noreferrer"
                               class="text-sm font-medium text-indigo-600 hover:text-indigo-500 underline break-all">
                                {{ $material->link }}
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
        </div>
    </div>
</x-app-layout>
