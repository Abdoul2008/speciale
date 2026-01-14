<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTypeInfoRequest extends FormRequest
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
            'nomtypeinfo' => 'required|string|max:255|unique:type_infos,nomtypeinfo,' . $id,
            'obstypeinfo' => 'nullable|string|max:255',
        ];
    }
    
        public function messages(): array
        {
            return [
                'nomtypeinfo.required' => 'Le champ libellé est obligatoire.',
                'nomtypeinfo.string'   => 'Le champ libellé doit être une chaîne de caractères.',
                'nomtypeinfo.max'      => 'Le champ libellé ne peut pas dépasser 255 caractères.',
                'nomtypeinfo.unique'   => 'Ce libellé est déjà utilisé.',
    
                'obstypeinfo.string'   => 'Le champ nom doit être une chaîne de caractères.',
                'obstypeinfo.max'      => 'Le champ nom ne peut pas dépasser 255 caractères.',
            ];
        }
}
