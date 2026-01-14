<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMaintenanceRequest extends FormRequest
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
            'chassis_maint'   => ['nullable', 'string', 'max:255'],
            'immat_maint'     => ['nullable', 'string', 'max:255'],
            'date_maint'      => ['required', 'date'],
            'inco'            => ['required', 'string', 'max:255'],
            'service_id'      => ['nullable', 'exists:services,id'],
            'vehicule_id'     => ['nullable', 'exists:vehicules,id'],
            'panne'           => ['nullable', 'string', 'max:255'],
            'observe_maint'   => ['nullable', 'string'],
            'autre2'          => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'chassis_maint.string' => 'Le numéro de châssis doit être une chaîne de caractères.',
            'chassis_maint.max' => 'Le numéro de châssis ne peut pas dépasser 255 caractères.',

            'immat_maint.string' => 'L\'immatriculation doit être une chaîne de caractères.',
            'immat_maint.max' => 'L\'immatriculation ne peut pas dépasser 255 caractères.',

            'date_maint.required' => 'La date d\'arrivée est obligatoire.',
            'date_maint.date' => 'La date d\'arrivée doit être une date valide.',

            'inco.required' => 'Le numéro Inco est obligatoire.',
            'inco.string' => 'Le numéro Inco doit être une chaîne de caractères.',
            'inco.max' => 'Le numéro Inco ne peut pas dépasser 255 caractères.',

            'service_id.exists' => 'Le service sélectionné est invalide.',
            'vehicule_id.exists' => 'Le véhicule sélectionné est invalide.',

            'panne.string' => 'La panne doit être une chaîne de caractères.',
            'panne.max' => 'La panne ne peut pas dépasser 255 caractères.',

            'observe_maint.string' => 'L\'observation doit être une chaîne de caractères.',

            'autre2.string' => 'Le champ Autre doit être une chaîne de caractères.',
            'autre2.max' => 'Le champ Autre ne peut pas dépasser 255 caractères.',
        ];
    }
}
