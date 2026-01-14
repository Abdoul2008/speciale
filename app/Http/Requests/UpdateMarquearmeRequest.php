<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMarquearmeRequest extends FormRequest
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
        'nomMarquearme' => 'required|string|max:255|unique:marquearmes,nomMarquearme,' . $id,
        'obsMarquearme' => 'nullable|string|max:255',
    ];
}

    public function messages(): array
    {
        return [
            'nomMarquearme.required' => 'Le champ marque est obligatoire.',
            'nomMarquearme.string'   => 'Le champ marque doit être une chaîne de caractères.',
            'nomMarquearme.max'      => 'Le champ marque ne peut pas dépasser 255 caractères.',
            'nomMarquearme.unique'   => 'Cette marque est déjà utilisé.',
            'obsMarquearme.string'   => 'Le champ observation doit être une chaîne de caractères.',
            'obsMarquearme.max'      => 'Le champ observation ne peut pas dépasser 255 caractères.',
        ];
    }
}
