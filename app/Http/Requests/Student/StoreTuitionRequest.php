<?php

namespace App\Http\Requests\Student;

use App\Enums\TeachingMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTuitionRequest extends FormRequest
{
    /**
     * Only students (enforced by route middleware) reach this. The tutor is
     * resolved from the route, so a student can only create requests to
     * approved tutors.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'class_level_id' => ['nullable', 'exists:class_levels,id'],
            'city_id' => ['nullable', 'exists:cities,id'],
            'mode' => ['required', Rule::enum(TeachingMode::class)],
            'area' => ['nullable', 'string', 'max:255'],
            'preferred_time' => ['nullable', 'string', 'max:255'],

            'student_name' => ['required', 'string', 'max:255'],
            'parent_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
        ];
    }
}
