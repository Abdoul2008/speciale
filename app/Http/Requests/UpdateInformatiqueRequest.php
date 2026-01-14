<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInformatiqueRequest extends FormRequest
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
        $id = $this->route('id');
        return [
            'numero_serie' => 'required|string|max:255|unique:informatiques,numero_serie,' . $id,
            'designation' => 'nullable|string|max:255',
            'dateinfo' => 'required|date',
            'tailecran' => 'nullable|integer|min:1',
            'modelecran' => 'nullable|string|max:100',
            'etat' => 'required|string',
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
            'numero_serie.unique' => 'Ce numéro de série est déjà utilisé par un autre équipement.',
            'dateinfo.required' => 'La date d\'acquisition est requise.',
            'dateinfo.date' => 'Format de date invalide.',
            'tailecran.integer' => 'La taille doit être un nombre entier.',
            'tailecran.min' => 'La taille ne peut pas être négative.',
            'etat.required' => 'Veuillez spécifier l\'état de l\'équipement.',
            'etat.in' => 'État sélectionné invalide.',
            'photoinfo.image' => 'Le fichier doit être une image valide.',
            'photoinfo.mimes' => 'Formats d\'image acceptés : jpeg, png, jpg, gif.',
            'photoinfo.max' => 'L\'image ne doit pas dépasser 2Mo.',
            'typeinfo_id.exists' => 'Le type sélectionné n\'existe pas dans notre base.',
        ];
    }
    }
