<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGradeRequest extends FormRequest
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
        'libelleGrade' => 'required|string|max:255|unique:grades,libelleGrade,' . $id,
        'nomGrade' => 'required|string|max:255|unique:grades,nomGrade,' . $id,
    ];
}

    public function messages(): array
    {
        return [
            'libelleGrade.required' => 'Le champ libellé est obligatoire.',
            'libelleGrade.string'   => 'Le champ libellé doit être une chaîne de caractères.',
            'libelleGrade.max'      => 'Le champ libellé ne peut pas dépasser 255 caractères.',
            'libelleGrade.unique'   => 'Ce libellé est déjà utilisé.',

            'nomGrade.required' => 'Le champ nom Grade (nomGrade) est obligatoire.',
            'nomGrade.string'   => 'Le champ nom Grade doit être une chaîne de caractères.',
            'nomGrade.max'      => 'Le champ nom Grade ne peut pas dépasser 255 caractères.',
            'nomGrade.unique'   => 'Ce nom Grade est déjà utilisé.',
        ];
    }
}
