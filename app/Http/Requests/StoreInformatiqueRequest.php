<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInformatiqueRequest extends FormRequest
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
    public function rules()
    {
        return [
            'numero_serie' => 'required|string|max:100|unique:informatiques',
            'designation' => 'nullable|string|max:255',
            'dateinfo' => 'required|date',
            'tailecran' => 'nullable|integer',
            'modelecran' => 'nullable|string|max:100',
            'etat' => 'required|string', // Adaptez selon vos besoins
            'photoinfo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'typeinfo_id' => 'nullable|exists:type_infos,id',
            'couleur' => 'nullable|string|max:50',
            'provenance' => 'nullable|string|max:100',
            'observation' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'numero_serie.required' => 'Le numéro de série est obligatoire.',
            'numero_serie.unique' => 'Ce numéro de série est déjà utilisé.',
            'dateinfo.required' => 'La date d\'acquisition est obligatoire.',
            'dateinfo.date' => 'La date doit être au format valide.',
            'etat.required' => 'L\'état de l\'équipement est obligatoire.',
            'etat.in' => 'L\'état sélectionné n\'est pas valide.',
            'photoinfo.image' => 'Le fichier doit être une image.',
            'photoinfo.mimes' => 'L\'image doit être de type :values.',
            'photoinfo.max' => 'L\'image ne doit pas dépasser 2Mo.',
            'typeinfo_id.exists' => 'Le type sélectionné n\'existe pas.',
        ];
    }
}
