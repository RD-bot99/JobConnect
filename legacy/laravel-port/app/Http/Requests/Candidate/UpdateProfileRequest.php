<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCandidate() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'professional_title' => ['required', 'string', 'max:180'],
            'city' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'skills' => ['required', 'string', 'max:1000'],
            'bio' => ['nullable', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom complet est obligatoire.',
            'professional_title.required' => 'Le titre professionnel est obligatoire.',
            'city.required' => 'La ville est obligatoire.',
            'skills.required' => 'Veuillez renseigner vos compétences clés.',
        ];
    }
}
