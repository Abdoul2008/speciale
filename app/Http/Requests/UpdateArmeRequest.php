<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArmeRequest extends FormRequest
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
            'numero_serie' => 'required|string|max:255|unique:armes,numero_serie,' . $id,
            'date_creation' => ['required', 'date'],
            'etat'             => ['required', 'string', 'max:255'],
            'service_id'       => ['nullable', 'exists:services,id'],
            'categorie_id'        => ['nullable', 'exists:categories,id'],
            'marquearme_id'        => ['nullable', 'exists:marquearmes,id'],
            'typearme_id'          => ['nullable', 'exists:typearmes,id'],
            'calibre_id'          => ['nullable', 'exists:calibres,id'],
            'couleur'          => ['nullable', 'string', 'max:255'],
            'provenance'       => ['nullable', 'string', 'max:255'],
            'observation'      => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'numero_serie.required'   => 'Le numéro de serie est obligatoire.',
            'numero_serie.string'     => 'Le numéro de serie doit être une chaîne de caractères.',
            'numero_serie.max'        => 'Le numéro de serie ne doit pas dépasser 255 caractères.',
            'numero_serie.unique'   => 'Ce numéro de serie est déjà utilisé.',

            'date_creation.required' => 'La date de creation est obligatoire.',
            'date_creation.date'     => 'La date de creation doit être une date valide.',

            'etat.required'             => 'L\'état du véhicule est obligatoire.',
            'etat.string'               => 'L\'état doit être une chaîne de caractères.',
            'etat.max'                  => 'L\'état ne doit pas dépasser 255 caractères.',

            'service_id.exists'         => 'Le service sélectionné est invalide.',
            'categorie_id.exists'         => 'La categorie sélectionné est invalide.',
            'marquearme_id.exists'          => 'La marque sélectionné est invalide.',
            
            'typearme_id.exists'            => 'Le type sélectionné est invalide.',
            'calibre_id.exists'          => 'Le calibrearme sélectionnée est invalide.',

            'couleur.string'            => 'La couleur doit être une chaîne de caractères.',
            'couleur.max'               => 'La couleur ne doit pas dépasser 255 caractères.',

            'provenance.string'         => 'La provenance doit être une chaîne de caractères.',
            'provenance.max'            => 'La provenance ne doit pas dépasser 255 caractères.',

            'observation.string'        => 'L\'observation doit être une chaîne de caractères.',
        ];
    }
}
