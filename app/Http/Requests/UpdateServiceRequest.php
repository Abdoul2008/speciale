<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

public function rules(): array
{

    $id = $this->route('id');

    return [
        'libelle' => 'required|string|max:255|unique:services,libelle,' . $id,
        'nom' => 'required|string|max:255|unique:services,nom,' . $id,
    ];
}

    public function messages(): array
    {
        return [
            'libelle.required' => 'Le champ libellé est obligatoire.',
            'libelle.string'   => 'Le champ libellé doit être une chaîne de caractères.',
            'libelle.max'      => 'Le champ libellé ne peut pas dépasser 255 caractères.',
            'libelle.unique'   => 'Ce libellé est déjà utilisé.',

            'name.required' => 'Le champ nom (name) est obligatoire.',
            'name.string'   => 'Le champ nom doit être une chaîne de caractères.',
            'name.max'      => 'Le champ nom ne peut pas dépasser 255 caractères.',
            'name.unique'   => 'Ce nom est déjà utilisé.',
        ];
    }
}
