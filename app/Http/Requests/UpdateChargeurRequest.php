<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateChargeurRequest extends FormRequest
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
            'materiau'           => ['nullable', 'string'],
            'capacite'           => ['required', 'integer', 'max:255'],
            'quant_chargeur'           => ['required', 'integer'],
            'etat'               => ['required', 'string'],
            'date_aqui'          => ['required', 'date'],
            'calibre_id'         => ['nullable', 'exists:calibres,id'],
            'service_id'         => ['nullable', 'exists:services,id'],
            'observe_chargeur'   => ['nullable', 'string'],
            'autre'              => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'capacite.required'        => 'La capacité est obligatoire.',
            'capacite.integer'         => 'La capacité doit être un nombre entier.',
            'quant_chargeur.integer'         => 'La quantité de chargeur doit être un nombre entier.',
            'capacite.max'             => 'La capacité ne peut pas dépasser 255.',
            'etat.required'            => 'L\'état est obligatoire.',
            'date_aqui.required'       => 'La date d\'acquisition est obligatoire.',
            'date_aqui.date'           => 'La date d\'acquisition doit être une date valide.',
            'calibre_id.exists'        => 'Le calibre sélectionné est invalide.',
            'service_id.exists'        => 'Le service sélectionné est invalide.',
            'autre.max'                => 'Le champ "autre" ne peut pas dépasser 255 caractères.',
        ];
    }
}
