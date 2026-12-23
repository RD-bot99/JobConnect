<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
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
            'cv' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:5120'],
            'motivation' => ['nullable', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cv.required' => 'Le CV au format PDF est obligatoire.',
            'cv.file' => 'Le fichier transmis est invalide.',
            'cv.mimes' => 'Le CV doit être un fichier PDF.',
            'cv.mimetypes' => 'Le fichier doit être un document PDF valide.',
            'cv.max' => 'Le CV ne doit pas dépasser 5 Mo.',
            'motivation.max' => 'Le message de motivation ne doit pas dépasser 3 000 caractères.',
        ];
    }
}
