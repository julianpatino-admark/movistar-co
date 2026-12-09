<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TigoLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = $this->input('phone');
        $name = $this->input('name');

        if (is_string($phone)) {
            $phone = preg_replace('/[\s()+-]+/', '', $phone);
            if (strlen($phone) === 12 && str_starts_with($phone, '57')) {
                $phone = substr($phone, 2);
            }
            $this->merge(['phone' => $phone]);
        }
        if (is_string($name)) {
            $this->merge(['name' => trim(preg_replace('/\s+/u', ' ', $name))]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:64'],
            'phone' => ['required', 'string', 'regex:/^3[0-9]{9}$/'],
            'legal' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Escribe tu nombre y apellido.',
            'name.string' => 'Escribe un nombre válido.',
            'name.min' => 'Escribe al menos 2 caracteres.',
            'name.max' => 'El nombre debe tener máximo 64 caracteres.',
            'phone.required' => 'Escribe tu número de celular.',
            'phone.string' => 'Escribe un número de celular válido.',
            'phone.regex' => 'Escribe un celular de Colombia: 10 dígitos que comiencen por 3.',
            'legal.accepted' => 'Debes aceptar el tratamiento de tus datos para continuar.',
        ];
    }
}
