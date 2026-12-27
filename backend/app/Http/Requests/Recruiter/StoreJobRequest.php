<?php

namespace App\Http\Requests\Recruiter;

use App\Models\Job;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isRecruiter() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $publication = ['required', 'date_format:Y-m-d'];
        $original = $this->route('job')?->publication_date?->toDateString();
        if (! $original || $this->input('publication_date') !== $original) {
            $publication[] = 'after_or_equal:'.today('Africa/Casablanca')->toDateString();
        }

        return [
            'title' => ['required', 'string', 'max:180'],
            'city' => ['required', 'string', 'max:120'],
            'contract_type' => ['required', Rule::in(Job::CONTRACT_TYPES)],
            'salary' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['required', 'string', 'max:5000'],
            'publication_date' => $publication,
            'deadline' => ['required', 'date', 'after_or_equal:publication_date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Le titre du poste est obligatoire.',
            'city.required' => 'La ville est obligatoire.',
            'contract_type.in' => 'Le type de contrat sélectionné est invalide.',
            'description.required' => 'La description du poste est obligatoire.',
            'requirements.required' => 'Les compétences et exigences sont obligatoires.',
            'publication_date.required' => 'La date de publication est obligatoire.',
            'publication_date.after_or_equal' => 'Choisissez aujourd’hui ou une date ultérieure.',
            'deadline.required' => 'La date limite est obligatoire.',
            'deadline.after_or_equal' => 'La date limite doit être postérieure ou égale à la date de publication.',
        ];
    }
}
