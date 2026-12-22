<?php

namespace App\Http\Requests;

// use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\CourseLevel;

class StoreCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()->hasRole('teacher');
    }

    public function rules(): array
    {
        return [

            'title' => ['required', 'string', 'max:255'],

            'description' => ['required', 'string'],

            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048',],

            'price' => [
                'required',
                'numeric',
            ],

            'level' => [
                'required',
                new Enum(CourseLevel::class),
            ],

            'is_published' => ['required', 'boolean'],

        ];
    }


}
