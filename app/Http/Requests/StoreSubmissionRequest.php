<?php

namespace App\Http\Requests;

use App\Models\Submission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreSubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', [Submission::class, $this->route('assignment')]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'content' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,zip,png,jpg,jpeg', 'max:10240'],
        ];
    }

    /**
     * Require a text answer or a file. A file kept from an earlier
     * submission also counts when the student resubmits.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $existingFile = Submission::where('assignment_id', $this->route('assignment')->id)
                ->where('student_id', $this->user()->id)
                ->value('file_path');

            if (! $this->filled('content') && ! $this->hasFile('file') && ! $existingFile) {
                $validator->errors()->add('content', 'Provide a text answer or a file.');
            }
        });
    }
}
