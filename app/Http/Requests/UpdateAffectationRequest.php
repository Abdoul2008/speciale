<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAffectationRequest extends FormRequest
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
            'date_affect'   => ['required', 'max:255'],
            'service_id'      => ['nullable', 'exists:services,id'],
            'vehicule_id'     => ['required', 'exists:vehicules,id'],
            'observe_affect'           => ['nullable', 'string'],
            'autre'          => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
{
    return [
        'date_affect.required' => 'Le champ matricule du conducteur est obligatoire.',
        'date_affect.date' => 'Le matricule doit être une chaîne de caractères.',

        'service_id.exists' => 'Le service sélectionné est invalide.',
        'vehicule_id.exists' => 'Le grade sélectionné est invalide.',

        'observe_affect.string' => 'L\'observation doit être une chaîne de caractères.',
        'autre.string' => 'Le champ "autre" doit être une chaîne de caractères.',
        'autre.max' => 'Le champ "autre" ne doit pas dépasser 255 caractères.',
    ];
}
}
