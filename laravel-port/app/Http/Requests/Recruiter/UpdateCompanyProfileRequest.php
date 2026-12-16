<?php

namespace App\Http\Requests\Recruiter;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyProfileRequest extends FormRequest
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
        return [
            'company_name' => ['required', 'string', 'max:180'],
            'activity_sector' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:4000'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'company_name.required' => 'Le nom de l’entreprise est obligatoire.',
            'activity_sector.required' => 'Le secteur d’activité est obligatoire.',
            'description.required' => 'La description de l’entreprise est obligatoire.',
        ];
    }
}
