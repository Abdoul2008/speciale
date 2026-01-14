<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMaterielspecifiqueRequest extends FormRequest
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
        'num_serie' => 'required|string|max:255|unique:materielspecifiques,num_serie,' . $id,
        'nomMat' => 'nullable|string|max:255',
    ];
}

    public function messages(): array
    {
        return [
            'num_serie.required' => 'Le champ numero de serie est obligatoire.',
            'num_serie.string'   => 'Le champ numero de serie doit être une chaîne de caractères.',
            'num_serie.max'      => 'Le champ numero de serie ne peut pas dépasser 255 caractères.',
            'num_serie.unique'   => 'Cette numero de serie est déjà utilisé.',
            'nomMat.string'   => 'Le champ nom materiel doit être une chaîne de caractères.',
            'nomMat.max'      => 'Le champ nom materiel ne peut pas dépasser 255 caractères.',
        ];
    }
}
