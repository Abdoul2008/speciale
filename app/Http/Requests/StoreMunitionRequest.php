<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMunitionRequest extends FormRequest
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
            'cat_munition'     => ['required', 'string', 'max:255'],
            'lot_fabrication'  => ['required', 'date'],
            'calibre_id'       => ['nullable', 'exists:calibres,id'],
            'marquearme_id'    => ['nullable', 'exists:marquearmes,id'],
            'service_id'       => ['nullable', 'exists:services,id'],
            'observe_numition' => ['nullable', 'string'],
            'autre'            => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'cat_munition.required'    => 'La catégorie de munition est obligatoire.',
            'cat_munition.string'      => 'La catégorie doit être une chaîne de caractères.',
            'cat_munition.max'         => 'La catégorie ne peut pas dépasser 255 caractères.',
            
            'lot_fabrication.required' => 'La date de fabrication est obligatoire.',
            'lot_fabrication.date'     => 'La date de fabrication doit être une date valide.',
            
            'calibre_id.exists'        => 'Le calibre sélectionné est invalide.',
            'marquearme_id.exists'     => 'La marque sélectionnée est invalide.',
            'service_id.exists'        => 'Le service sélectionné est invalide.',
            
            'observe_numition.string'  => 'L’observation doit être une chaîne de caractères.',
            'autre.string'             => 'Le champ autre doit être une chaîne de caractères.',
            'autre.max'                => 'Le champ autre ne peut pas dépasser 255 caractères.',
        ];
    }
}
