<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMarqueRequest extends FormRequest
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
        'nomM' => 'required|string|max:255|unique:marques,nomM,' . $id,
        'obsM' => 'nullable|string|max:255',
    ];
}

    public function messages(): array
    {
        return [
            'nomM.required' => 'Le champ libellé est obligatoire.',
            'nomM.string'   => 'Le champ libellé doit être une chaîne de caractères.',
            'nomM.max'      => 'Le champ libellé ne peut pas dépasser 255 caractères.',
            'nomM.unique'   => 'Ce libellé est déjà utilisé.',

            'obsM.string'   => 'Le champ nom doit être une chaîne de caractères.',
            'obsM.max'      => 'Le champ nom ne peut pas dépasser 255 caractères.',
        ];
    }
}
