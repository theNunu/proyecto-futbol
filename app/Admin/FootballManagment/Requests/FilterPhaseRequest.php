<?php

namespace App\Admin\FootballManagment\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilterPhaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tournamentId' => ['present', 'nullable', 'integer', 'exists:tournaments,tournament_id'],
            'name' => ['present', 'nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'tournamentId.present' => 'El parámetro tournamentId debe estar presente en la URL.',
            'tournamentId.integer' => 'El tournamentId debe ser un número entero.',
            'tournamentId.exists' => 'El torneo seleccionado no existe.',
            'name.present' => 'El parámetro name debe estar presente en la URL.',
            'name.string' => 'El name debe ser una cadena de texto.',
        ];
    }
}