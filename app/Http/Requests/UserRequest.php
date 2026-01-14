<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $rules = [
            'name' => 'required|string|max:20',
            'activo' => 'nullable|boolean',
        ];

        if ($this->isMethod('post')) {
            // Create: password is required
            $rules['password'] = 'required|min:6';
            $rules['email'] = ['required', 'email', Rule::unique('users', 'email')];
        } else {
            // Update: password is optional
            $rules['email'] = ['required', 'email', Rule::unique('users', 'email')->ignore($this->route('usuario'))];
            $rules['password'] = 'nullable|min:6';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'El campo nombre es obligatorio.',
            'name.string' => 'El nombre debe ser una cadena de texto.',
            'name.max' => 'El nombre no puede tener más de 20 caracteres.',

            'email.required' => 'El campo de correo electrónico es obligatorio',
            'email.email' => 'Debe ingresar un correo eletrónico válido',
            'email.unique' => 'Este correo electrónico ya está registrado',

            'password.required' => 'El campo password es obligatorio',
            'password.min' => 'El campo password debe tener al menos 6 caracteres',
        ];
    }
}
