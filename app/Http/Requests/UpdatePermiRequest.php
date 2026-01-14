<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePermiRequest extends FormRequest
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
            'nomPermi' => 'required|string|max:255|unique:permis,nomPermi,' . $id,
            'obsPermi' => 'nullable|string|max:255',
        ];
    }
    
        public function messages(): array
        {
            return [
                'nomPermi.required' => 'Le champ libellé est obligatoire.',
                'nomPermi.string'   => 'Le champ libellé doit être une chaîne de caractères.',
                'nomPermi.max'      => 'Le champ libellé ne peut pas dépasser 255 caractères.',
                'nomPermi.unique'   => 'Ce libellé est déjà utilisé.',
    
                'obsPermi.string'   => 'Le champ nom doit être une chaîne de caractères.',
                'obsPermi.max'      => 'Le champ nom ne peut pas dépasser 255 caractères.',
            ];
        }
}
