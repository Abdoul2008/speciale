<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAffectationRequest extends FormRequest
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
            'date_affect'     => ['required', 'date', 'max:255'],
            'vehicule_id'     => ['required', 'array', 'min:1'],
            'vehicule_id.*'   => ['exists:vehicules,id'],
            'service_id'      => ['nullable', 'exists:services,id'],
            'observe_affect'  => ['nullable', 'string'],
            'autre'           => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_affect.required' => 'Le champ "date_affect" est obligatoire.',
            'vehicule_id.required' => 'Vous devez sélectionner au moins un véhicule.',
            'vehicule_id.array' => 'Les véhicules doivent être un tableau.',
            'vehicule_id.min' => 'Vous devez sélectionner au moins un véhicule.',
            'vehicule_id.*.exists' => 'Un des véhicules sélectionnés est invalide.',
            'service_id.exists' => 'Le service sélectionné est invalide.',
        ];
    }
}
