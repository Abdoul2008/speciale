<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConducteurRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
 public function rules(): array
    {
        return [
            'inco_conduc'   => ['required', 'string', 'max:255'],
            'nom_conduc'     => ['required', 'string', 'max:255'],
            'prenom_conduc'      => ['required', 'string'],
            'service_id'      => ['nullable', 'exists:services,id'],
            'grade_id'     => ['nullable', 'exists:grades,id'],
            'permi_id'     => ['nullable', 'exists:permis,id'],
            'observe_conduc'           => ['nullable', 'string'],
            'autre'          => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
{
    return [
        'inco_conduc.required' => 'Le champ matricule du conducteur est obligatoire.',
        'inco_conduc.string' => 'Le matricule doit être une chaîne de caractères.',
        'inco_conduc.max' => 'Le matricule ne doit pas dépasser 255 caractères.',

        'nom_conduc.required' => 'Le nom du conducteur est obligatoire.',
        'nom_conduc.string' => 'Le nom doit être une chaîne de caractères.',
        'nom_conduc.max' => 'Le nom ne doit pas dépasser 255 caractères.',

        'prenom_conduc.required' => 'Le prénom du conducteur est obligatoire.',
        'prenom_conduc.string' => 'Le prénom doit être une chaîne de caractères.',

        'service_id.exists' => 'Le service sélectionné est invalide.',
        'grade_id.exists' => 'Le grade sélectionné est invalide.',
        'permi_id.exists' => 'Le permis sélectionné est invalide.',

        'observe_conduc.string' => 'L\'observation doit être une chaîne de caractères.',
        'autre.string' => 'Le champ "autre" doit être une chaîne de caractères.',
        'autre.max' => 'Le champ "autre" ne doit pas dépasser 255 caractères.',
    ];
}

}
