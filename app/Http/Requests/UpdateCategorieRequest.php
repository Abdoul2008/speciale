<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategorieRequest extends FormRequest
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
        'libelleCategorie' => 'required|string|max:255|unique:categories,libelleCategorie,' . $id,
        'nomCategorie' => 'required|string|max:255|unique:categories,nomCategorie,' . $id,
    ];
}

    public function messages(): array
    {
        return [
            'libelleCategorie.required' => 'Le champ libellé est obligatoire.',
            'libelleCategorie.string'   => 'Le champ libellé doit être une chaîne de caractères.',
            'libelleCategorie.max'      => 'Le champ libellé ne peut pas dépasser 255 caractères.',
            'libelleCategorie.unique'   => 'Ce libellé est déjà utilisé.',

            'nomCategorie.required' => 'Le champ nom Categorie (nomCategorie) est obligatoire.',
            'nomCategorie.string'   => 'Le champ nom Categorie doit être une chaîne de caractères.',
            'nomCategorie.max'      => 'Le champ nom Categorie ne peut pas dépasser 255 caractères.',
            'nomCategorie.unique'   => 'Ce nom Categorie est déjà utilisé.',
        ];
    }
}
