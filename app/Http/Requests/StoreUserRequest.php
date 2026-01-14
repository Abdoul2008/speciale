<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Autoriser cette requête
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'prename' => 'required|string|max:255',
            'service' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20',
            'sexe' => 'required|in:M,F',
            'date' => 'required|date',
            'statut' => 'required|in:A,I',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est requis.',
            'prename.required' => 'Le prénom est requis.',
            'service.required' => 'Le service est requis.',
            'phone.required' => 'Le numéro de téléphone est requis.',
            'sexe.required' => 'Le sexe est requis.',
            'date.required' => 'La date de naissance est requise.',
            'statut.required' => 'Le statut est requis.',
            'email.required' => 'L\'adresse email est requise.',
            'email.email' => 'L\'adresse email est invalide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.required' => 'Le mot de passe est requis.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ];
    }
}
