<?php

namespace App\Http\Requests\Tutor;

use App\Enums\FeeType;
use App\Enums\TeachingMode;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTutorProfileRequest extends FormRequest
{
    /**
     * Authorization is handled by the route middleware (role:tutor) and the
     * controller resolves the profile from the authenticated user, so a
     * tutor can only ever edit their own profile.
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
            'headline' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],

            'teaching_mode' => ['required', Rule::enum(TeachingMode::class)],
            'board_id' => ['nullable', 'exists:boards,id'],
            'fee_type' => ['required', Rule::enum(FeeType::class)],
            'fee_min' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'fee_max' => ['nullable', 'integer', 'min:0', 'max:1000000', 'gte:fee_min'],
            'availability_text' => ['nullable', 'string', 'max:255'],

            'city_id' => ['nullable', 'exists:cities,id'],
            'area' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],

            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'subjects' => ['nullable', 'array'],
            'subjects.*' => ['integer', 'exists:subjects,id'],
            'class_levels' => ['nullable', 'array'],
            'class_levels.*' => ['integer', 'exists:class_levels,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'fee_max.gte' => 'The maximum fee must be greater than or equal to the minimum fee.',
        ];
    }
}
