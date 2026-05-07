<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // User must be authenticated and have edit_course permission
        return $this->user() && $this->user()->roles()
            ->whereHas('permissions', function ($query) {
                $query->where('slug', 'edit_course');
            })
            ->exists();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'slug' => 'sometimes|required|string|max:255|unique:courses,slug,' . $this->course,
            'start_date' => 'sometimes|required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'cover_image' => 'nullable|string|max:255',
            'status' => 'sometimes|required|in:draft,published,archived',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul course wajib diisi',
            'title.max' => 'Judul course maksimal 255 karakter',
            'slug.unique' => 'Slug sudah digunakan',
            'start_date.required' => 'Tanggal mulai wajib diisi',
            'end_date.after_or_equal' => 'Tanggal selesai harus lebih dari atau sama dengan tanggal mulai',
        ];
    }
}
