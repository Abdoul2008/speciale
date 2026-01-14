<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConducteurRequest extends FormRequest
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
            'inco_conduc'     => ['required', 'string', 'max:255'],
            'nom_conduc'      => ['required', 'string', 'max:255'],
            'prenom_conduc'   => ['required', 'string'],
            'grade_id'        => ['nullable', 'exists:grades,id'],
            'service_id'      => ['nullable', 'exists:services,id'],
            'permi_id'        => ['nullable', 'exists:permis,id'],
            'observe_conduc'  => ['nullable', 'string'],
            'autre'           => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'inco_conduc.required' => 'Le champ "inco_conduc" est obligatoire.',
            'nom_conduc.required' => 'Le nom est obligatoire.',
            'prenom_conduc.required' => 'Le prénom est obligatoire.',
            'grade_id.exists' => 'Le grade sélectionné est invalide.',
            'service_id.exists' => 'Le service sélectionné est invalide.',
            'permi_id.exists' => 'Le permis sélectionné est invalide.',
        ];
    }
}
