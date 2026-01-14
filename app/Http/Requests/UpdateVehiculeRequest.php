<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehiculeRequest extends FormRequest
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
        $id = $this->route('id');
        return [
            'numero_chassis' => 'required|string|max:255|unique:vehicules,numero_chassis,' . $id,
            'immatriculation'  => ['nullable', 'string', 'max:255'],
            'date_manufacture' => ['required', 'date'],
            'etat'             => ['required', 'string', 'max:255'],
            'service_id'       => ['nullable', 'exists:services,id'],
            'modele_id'        => ['nullable', 'exists:modeles,id'],
            'marque_id'        => ['nullable', 'exists:marques,id'],
            'type_id'          => ['nullable', 'exists:types,id'],
            'couleur'          => ['nullable', 'string', 'max:255'],
            'provenance'       => ['nullable', 'string', 'max:255'],
            'observation'      => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'numero_chassis.required'   => 'Le numéro de châssis est obligatoire.',
            'numero_chassis.string'     => 'Le numéro de châssis doit être une chaîne de caractères.',
            'numero_chassis.max'        => 'Le numéro de châssis ne doit pas dépasser 255 caractères.',
            'numero_chassis.unique'     => 'Ce numéro de châssis est déjà utilisé.',

            'immatriculation.string'    => 'L\'immatriculation doit être une chaîne de caractères.',
            'immatriculation.max'       => 'L\'immatriculation ne doit pas dépasser 255 caractères.',

            'date_manufacture.required' => 'La date de manufacture est obligatoire.',
            'date_manufacture.date'     => 'La date de manufacture doit être une date valide.',

            'etat.required'             => 'L\'état du véhicule est obligatoire.',
            'etat.string'               => 'L\'état doit être une chaîne de caractères.',
            'etat.max'                  => 'L\'état ne doit pas dépasser 255 caractères.',

            'service_id.exists'         => 'Le service sélectionné est invalide.',
            'modele_id.exists'          => 'Le modèle sélectionné est invalide.',
            'marque_id.exists'          => 'La marque sélectionnée est invalide.',
            'type_id.exists'            => 'Le type sélectionné est invalide.',

            'couleur.string'            => 'La couleur doit être une chaîne de caractères.',
            'couleur.max'               => 'La couleur ne doit pas dépasser 255 caractères.',

            'provenance.string'         => 'La provenance doit être une chaîne de caractères.',
            'provenance.max'            => 'La provenance ne doit pas dépasser 255 caractères.',

            'observation.string'        => 'L\'observation doit être une chaîne de caractères.',
        ];
    }
}
