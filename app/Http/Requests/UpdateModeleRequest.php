<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateModeleRequest extends FormRequest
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
        'nomMod' => 'required|string|max:255|unique:modeles,nomMod,' . $id,
        'obsMod' => 'nullable|string|max:255',
    ];
}

    public function messages(): array
    {
        return [
            'nomMod.required' => 'Le champ libellé est obligatoire.',
            'nomMod.string'   => 'Le champ libellé doit être une chaîne de caractères.',
            'nomMod.max'      => 'Le champ libellé ne peut pas dépasser 255 caractères.',
            'nomMod.unique'   => 'Ce libellé est déjà utilisé.',

            'obsMod.string'   => 'Le champ nom doit être une chaîne de caractères.',
            'obsMod.max'      => 'Le champ nom ne peut pas dépasser 255 caractères.',
        ];
    }
}
