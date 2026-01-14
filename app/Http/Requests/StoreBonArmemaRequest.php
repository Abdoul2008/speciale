<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBonArmemaRequest extends FormRequest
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
            'service_id'         => 'required|exists:services,id',
            'nom'                => 'required|string|max:255',
            'prenom'             => 'required|string|max:255',
            'inco'               => 'nullable|string|max:100',
            'grade_id'           => 'required|exists:grades,id',
            'motif'              => 'nullable|string|max:255',
            'date_bon'           => 'required|date',
            'observation'        => 'nullable|string|max:255',

            // Matériel lié
            'armes'              => 'nullable|array',
            'armes.*'            => 'exists:armes,id',

            'materielspecifiques'       => 'nullable|array',
            'materielspecifiques.*'     => 'exists:materielspecifiques,id',

            // Chargeurs: tableau d'objets avec 'chargeur_id' et 'quantite'
            'chargeurs'                 => 'nullable|array',
            'chargeurs.*.chargeur_id'   => 'required|exists:chargeurs,id',
            'chargeurs.*.quant_bonchargeur'      => 'required|integer|min:1',

            // Munitions: tableau d'objets avec munition_id, munition_compte_id et quantite
            'munitions'                     => 'nullable|array',
            'munitions.*.munition_id'       => 'required|exists:munitions,id',
            'munitions.*.munition_compte_id'=> 'required|exists:munition_comptes,id',
            'munitions.*.quant_bonmunition'          => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'service_id.required' => 'Le service est obligatoire.',
            'nom.required'        => 'Le nom est requis.',
            'prenom.required'     => 'Le prénom est requis.',
            'grade_id.required'   => 'Le grade est obligatoire.',
            'date_bon.required'   => 'La date du bon est obligatoire.',
            'date_bon.date'       => 'La date du bon doit être une date valide.',

            'armes.*.exists'      => 'Une arme sélectionnée est invalide.',
            'materielspecifiques.*.exists' => 'Un matériel spécifique sélectionné est invalide.',

            'chargeurs.*.chargeur_id.required'  => 'Un chargeur est obligatoire.',
            'chargeurs.*.chargeur_id.exists'    => 'Un chargeur sélectionné est invalide.',
            'chargeurs.*.quantite.required'     => 'La quantité du chargeur est obligatoire.',
            'chargeurs.*.quantite.integer'      => 'La quantité du chargeur doit être un nombre entier.',
            'chargeurs.*.quantite.min'          => 'La quantité du chargeur doit être au moins 1.',

            'munitions.*.munition_id.required'          => 'Un calibre est obligatoire.',
            'munitions.*.munition_id.exists'            => 'Le calibre sélectionné est invalide.',
            'munitions.*.munition_compte_id.required'   => "L'unité de gestion est obligatoire.",
            'munitions.*.munition_compte_id.exists'     => "L'unité de gestion sélectionnée est invalide.",
            'munitions.*.quantite.required'              => 'La quantité de munition est obligatoire.',
            'munitions.*.quantite.integer'               => 'La quantité de munition doit être un nombre entier.',
            'munitions.*.quantite.min'                   => 'La quantité de munition doit être au moins 1.',
        ];
    }

}
