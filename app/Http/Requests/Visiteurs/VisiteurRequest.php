<?php

namespace App\Http\Requests\Visiteurs;

use Illuminate\Foundation\Http\FormRequest;

class VisiteurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required',
            'type_piece' => 'required',
            'numero_piece' => 'required|unique:visiteurs'
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom est obligatoire',
            'numero_piece.unique' => 'Ce numéro de pièce existe déjà'
        ];
    }
}
