<?php

namespace App\Http\Requests\Assignment;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssignmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // User must be authenticated and have create_assignment permission
        return $this->user() && $this->user()->roles()
            ->whereHas('permissions', function ($query) {
                $query->where('slug', 'create_assignment');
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
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'due_at' => 'required|date|after:now',
            'allow_late_submission' => 'required|boolean',
            'max_score' => 'required|integer|min:1|max:1000',
            'status' => 'required|in:draft,published,closed,archived',
            'module_id' => 'nullable|integer|exists:modules,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul assignment wajib diisi',
            'description.required' => 'Deskripsi assignment wajib diisi',
            'due_at.required' => 'Tenggat waktu wajib diisi',
            'due_at.after' => 'Tenggat waktu harus di masa depan',
            'max_score.required' => 'Nilai maksimal wajib diisi',
            'max_score.min' => 'Nilai maksimal minimal 1',
            'module_id.exists' => 'Module tidak ditemukan',
        ];
    }
}
