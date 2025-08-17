<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nombre'     => ['required','string','max:100'],
            'contrasena' => ['required','string','min:3'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'     => 'El nombre es obligatorio.',
            'contrasena.required' => 'La contraseña es obligatoria.',
        ];
    }
}

