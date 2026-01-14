<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // à adapter selon ta logique d'autorisation
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255',
            'prename'   => 'required|string|max:255',
            'service'   => 'nullable|string|max:255',
            'phone'     => 'required|string|max:20',
            'sexe'      => 'required|in:M,F',
            'date'      => 'nullable|date',
            'statut'    => 'required|in:A,I',
            'email' => 'required|email|max:255|unique:users,email,' . $this->route('id'),
            'password'  => 'nullable|string|min:6|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Le nom est obligatoire.',
            'name.max'           => 'Le nom ne doit pas dépasser 255 caractères.',
            'prename.required'   => 'Le prénom est obligatoire.',
            'prename.max'        => 'Le prénom ne doit pas dépasser 255 caractères.',
            'service.required'   => 'Le service est obligatoire.',
            'service.max'        => 'Le service ne doit pas dépasser 255 caractères.',
            'phone.required'     => 'Le numéro de téléphone est obligatoire.',
            'phone.max'          => 'Le numéro de téléphone ne doit pas dépasser 20 caractères.',
            'sexe.required'      => 'Le sexe est obligatoire.',
            'sexe.in'            => 'Le sexe doit être soit Masculin (M), soit Féminin (F).',
            'date.date'          => 'La date de naissance doit être une date valide.',
            'statut.required'    => 'Le statut est obligatoire.',
            'statut.in'          => 'Le statut doit être Actif (A) ou Inactif (I).',
            'email.required'     => 'L\'adresse email est obligatoire.',
            'email.email'        => 'L\'adresse email doit être valide.',
            'email.max'          => 'L\'adresse email ne doit pas dépasser 255 caractères.',
            'email.unique'       => 'Cette adresse email est déjà utilisée.',
            'password.min'       => 'Le mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }
}
