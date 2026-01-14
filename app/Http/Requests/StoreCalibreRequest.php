<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalibreRequest extends FormRequest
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
            'nomCalibrearme' => 'required|string|max:255|unique:calibres,nomCalibrearme',
            'obsCalibrearme'    => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'nomCalibrearme.required' => 'Le champ Calibre est obligatoire.',
            'nomCalibrearme.string'   => 'Le champ Calibre doit être une chaîne de caractères.',
            'nomCalibrearme.max'      => 'Le champ Calibre ne peut pas dépasser 255 caractères.',
            'nomCalibrearme.unique'   => 'Ce Calibre est déjà utilisé.',

            'obsCalibrearme.string'   => 'Le champ observation doit être une chaîne de caractères.',
            'obsCalibrearme.max'      => 'Le champ observation ne peut pas dépasser 255 caractères.',
        ];
    }
}
