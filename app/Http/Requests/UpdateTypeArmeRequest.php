<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTypeArmeRequest extends FormRequest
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
        'libelleTypearme' => 'required|string|max:255|unique:typearmes,libelleTypearme,' . $id,
        'nomTypearme' => 'required|string|max:255|unique:typearmes,nomTypearme,' . $id,
    ];
}

    public function messages(): array
    {
        return [
            'libelleTypearme.required' => 'Le champ libellé est obligatoire.',
            'libelleTypearme.string'   => 'Le champ libellé doit être une chaîne de caractères.',
            'libelleTypearme.max'      => 'Le champ libellé ne peut pas dépasser 255 caractères.',
            'libelleTypearme.unique'   => 'Ce libellé est déjà utilisé.',

            'nomTypearme.required' => 'Le champ nom Type arme (nomTypearme) est obligatoire.',
            'nomTypearme.string'   => 'Le champ nom Type arme doit être une chaîne de caractères.',
            'nomTypearme.max'      => 'Le champ nom Type arme ne peut pas dépasser 255 caractères.',
            'nomTypearme.unique'   => 'Ce nom Type arme est déjà utilisé.',
        ];
    }
}
