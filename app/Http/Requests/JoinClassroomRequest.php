<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JoinClassroomRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->isStudent();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * The join code is normalised to uppercase so a student can type it
     * in lowercase and still join the classroom.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'join_code' => [
                'required',
                'string',
                Rule::exists('classrooms', 'join_code'),
            ],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->join_code)) {
            $this->merge(['join_code' => strtoupper(trim($this->join_code))]);
        }
    }
}
