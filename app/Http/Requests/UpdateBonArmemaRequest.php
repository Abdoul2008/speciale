<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBonArmemaRequest extends FormRequest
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
            // champs principaux
            'service_id' => 'nullable|exists:services,id',
            'nom'        => 'required|string|max:255',
            'prenom'     => 'nullable|string|max:255',
            'inco'       => 'nullable|string|max:255',
            'grade_id'   => 'nullable|exists:grades,id',
            'motif'      => 'nullable|string|max:500',
            'date_bon'   => 'required|date',
            'observation'=> 'nullable|string|max:1000',

            // armes (select multiple simple : armes[] => [id,id,...])
            'armes'     => 'nullable|array',
            'armes.*'   => 'integer|exists:armes,id',

            // matériels spécifiques (select multiple simple)
            'materielspecifiques'   => 'nullable|array',
            'materielspecifiques.*' => 'integer|exists:materielspecifiques,id',

            // chargeurs (tableau d'objets : chargeurs[i][chargeur_id], chargeurs[i][quant_bonchargeur])
            'chargeurs'                        => 'nullable|array',
            'chargeurs.*.chargeur_id'          => 'nullable:chargeurs|integer|exists:chargeurs,id',
            'chargeurs.*.quant_bonchargeur'    => 'nullable:chargeurs|integer|min:1',

            // munitions (munitions[i][munition_id], munitions[i][munition_compte_id], munitions[i][quant_bonmunition])
            'munitions'                         => 'nullable|array',
            'munitions.*.munition_id'          => 'nullable:munitions|integer|exists:munitions,id',
            'munitions.*.munition_compte_id'   => 'nullable:munitions|integer|exists:munition_comptes,id',
            'munitions.*.quant_bonmunition'    => 'nullable:munitions|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
           // Champs principaux
        'service_id.exists'   => 'Le service sélectionné est invalide.',
        'nom.required'        => 'Le champ nom est obligatoire.',
        'nom.string'          => 'Le nom doit être une chaîne de caractères.',
        'nom.max'             => 'Le nom ne peut pas dépasser 255 caractères.',
        'prenom.string'       => 'Le prénom doit être une chaîne de caractères.',
        'prenom.max'          => 'Le prénom ne peut pas dépasser 255 caractères.',
        'inco.string'         => 'L\'inco doit être une chaîne de caractères.',
        'inco.max'            => 'L\'inco ne peut pas dépasser 255 caractères.',
        'grade_id.exists'     => 'Le grade sélectionné est invalide.',
        'motif.string'        => 'Le motif doit être une chaîne de caractères.',
        'motif.max'           => 'Le motif ne peut pas dépasser 500 caractères.',
        'date_bon.required'   => 'La date du bon est obligatoire.',
        'date_bon.date'       => 'La date du bon doit être une date valide.',
        'observation.string'  => 'L\'observation doit être une chaîne de caractères.',
        'observation.max'     => 'L\'observation ne peut pas dépasser 1000 caractères.',

        // Armes
        'armes.array'         => 'Les armes doivent être envoyées sous forme de liste.',
        'armes.*.integer'     => 'Chaque arme doit être un identifiant valide.',
        'armes.*.exists'      => 'Une ou plusieurs armes sélectionnées sont invalides.',

        // Matériels spécifiques
        'materielspecifiques.array'     => 'Les matériels spécifiques doivent être envoyés sous forme de liste.',
        'materielspecifiques.*.integer' => 'Chaque matériel spécifique doit être un identifiant valide.',
        'materielspecifiques.*.exists'  => 'Un ou plusieurs matériels spécifiques sélectionnés sont invalides.',

        // Chargeurs
        'chargeurs.array'                        => 'Les chargeurs doivent être envoyés sous forme de liste.',
        'chargeurs.*.chargeur_id.required_with'  => 'L\'identifiant du chargeur est requis.',
        'chargeurs.*.chargeur_id.integer'        => 'Chaque identifiant de chargeur doit être un nombre entier.',
        'chargeurs.*.chargeur_id.exists'         => 'Un ou plusieurs chargeurs sélectionnés sont invalides.',
        'chargeurs.*.quant_bonchargeur.required_with' => 'La quantité de chargeur est requise.',
        'chargeurs.*.quant_bonchargeur.integer'  => 'La quantité de chargeur doit être un nombre entier.',
        'chargeurs.*.quant_bonchargeur.min'      => 'La quantité de chargeur doit être au minimum 1.',

        // Munitions
        'munitions.array'                             => 'Les munitions doivent être envoyées sous forme de liste.',
        'munitions.*.munition_id.required_with'       => 'L\'identifiant de la munition est requis.',
        'munitions.*.munition_id.integer'             => 'Chaque identifiant de munition doit être un nombre entier.',
        'munitions.*.munition_id.exists'              => 'Une ou plusieurs munitions sélectionnées sont invalides.',
        'munitions.*.munition_compte_id.required_with'=> 'L\'identifiant du compte munition est requis.',
        'munitions.*.munition_compte_id.integer'      => 'Chaque identifiant de compte munition doit être un nombre entier.',
        'munitions.*.munition_compte_id.exists'       => 'Un ou plusieurs comptes munitions sélectionnés sont invalides.',
        'munitions.*.quant_bonmunition.required_with' => 'La quantité de munition est requise.',
        'munitions.*.quant_bonmunition.integer'       => 'La quantité de munition doit être un nombre entier.',
        'munitions.*.quant_bonmunition.min'           => 'La quantité de munition doit être au minimum 1.',
    ];
    }
}
