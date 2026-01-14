<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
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
                    'destinataire_id' => 'required|array',
                    'destinataire_id.*' => 'exists:users,id',
                    'sujet' => 'required|string|max:255',
                    'contenu' => 'required|string',
                    'attachment' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip,rar|max:10240', // 10MB max
                ];
            }

    public function messages()
    {
        return [
            'destinataire_id.required' => 'Vous devez sélectionner au moins un destinataire.',
            'destinataire_id.array' => 'Le destinataire doit être une liste.',
            'destinataire_id.*.exists' => 'Un ou plusieurs destinataires sélectionnés sont invalides.',
            'sujet.required' => 'Le sujet est obligatoire.',
            'contenu.required' => 'Le contenu du message est obligatoire.',
        ];
    }
}
