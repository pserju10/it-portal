<?php

namespace App\Http\Requests;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['code', 'name', 'credits', 'prerequisites', 'description'] as $field) {
            $value = $this->input($field);

            if (! is_string($value)) {
                continue;
            }

            $value = trim($value);

            if ($field === 'code') {
                $value = strtoupper($value);
            } elseif ($field === 'prerequisites' && $value === '') {
                $value = null;
            }

            $this->merge([$field => $value]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $course = $this->route('course');
        $uniqueCode = Rule::unique('courses', 'code');

        if ($course instanceof Course) {
            $uniqueCode->ignore($course->getKey());
        }

        return [
            'code' => ['required', 'string', 'max:6', 'regex:/^[A-Z]{3}[0-9]{3}$/', $uniqueCode],
            'name' => ['required', 'string', 'max:150'],
            'credits' => ['required', 'integer', 'between:1,4', 'regex:/^[1-4]$/'],
            'prerequisites' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.regex' => 'Course code must be three letters followed by three digits.',
            'code.unique' => 'That course code is already used.',
            'credits.between' => 'Credits must be a whole number from 1 to 4.',
            'credits.regex' => 'Credits must be a whole number from 1 to 4.',
        ];
    }
}
