<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTypeRequest extends FormRequest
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
            'nomT' => 'required|string|max:255|unique:types,nomT,' . $id,
            'obsT' => 'nullable|string|max:255',
        ];
    }
    
        public function messages(): array
        {
            return [
                'nomT.required' => 'Le champ libellé est obligatoire.',
                'nomT.string'   => 'Le champ libellé doit être une chaîne de caractères.',
                'nomT.max'      => 'Le champ libellé ne peut pas dépasser 255 caractères.',
                'nomT.unique'   => 'Ce libellé est déjà utilisé.',
    
                'obsT.string'   => 'Le champ nom doit être une chaîne de caractères.',
                'obsT.max'      => 'Le champ nom ne peut pas dépasser 255 caractères.',
            ];
        }
}
