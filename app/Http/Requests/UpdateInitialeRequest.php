<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInitialeRequest extends FormRequest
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
        return [
            'nom_cdt'     => ['required', 'string', 'max:255'],
            'nom_buro'    => ['required', 'string', 'max:255'],
            'devise'      => ['required', 'string'],
            'minist1'     => ['required', 'string'],
            'minist2'     => ['required', 'string'],
            'corps'       => ['required', 'string'],
            'legion'      => ['required', 'string'],
            'pays'        => ['required', 'string'],
            'decoration'  => ['required', 'string'],
            'ville'       => ['required', 'string'],
            'autre'       => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom_cdt.required'     => 'Le nom du commandant est requis.',
            'nom_cdt.max'          => 'Le nom du commandant ne doit pas dépasser 255 caractères.',
            
            'nom_buro.required'    => 'Le nom du bureau est requis.',
            'nom_buro.max'         => 'Le nom du bureau ne doit pas dépasser 255 caractères.',
            
            'devise.required'      => 'La devise est requise.',
            'minist1.required'     => 'Le premier ministère est requis.',
            'minist2.required'     => 'Le second ministère est requis.',
            'corps.required'       => 'Le corps est requis.',
            'legion.required'      => 'La légion est requise.',
            'pays.required'        => 'Le pays est requis.',
            'decoration.required'  => 'La décoration est requise.',
            'ville.required'       => 'La ville est requise.',
            
            'autre.max'            => 'Le champ "autre" ne doit pas dépasser 255 caractères.',
        ];
    }
}
