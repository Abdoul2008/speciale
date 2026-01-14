<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCalibreRequest extends FormRequest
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
        'nomCalibrearme' => 'required|string|max:255|unique:calibres,nomCalibrearme,' . $id,
        'obsCalibrearme' => 'nullable|string|max:255',
    ];
}

    public function messages(): array
    {
        return [
            'nomCalibrearme.required' => 'Le champ calibre est obligatoire.',
            'nomCalibrearme.string'   => 'Le champ calibre doit être une chaîne de caractères.',
            'nomCalibrearme.max'      => 'Le champ calibre ne peut pas dépasser 255 caractères.',
            'nomCalibrearme.unique'   => 'Cette calibre est déjà utilisé.',
            'obsCalibrearme.string'   => 'Le champ observation doit être une chaîne de caractères.',
            'obsCalibrearme.max'      => 'Le champ observation ne peut pas dépasser 255 caractères.',
        ];
    }
}
