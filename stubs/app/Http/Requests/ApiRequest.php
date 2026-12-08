<?php

namespace App\Http\Requests;

use App\Classes\ResponseMaker;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            $this->error()
                ->code(422)
                ->message('Los datos enviados no son validos.')
                ->errors($validator->errors())
                ->get()
        );
    }

    protected function error(): ResponseMaker
    {
        return ResponseMaker::error();
    }

    public function messages()
    {
        return [
            '*.required' => 'Este dato es requerido.',
            '*.min' => 'Este campo debe tener al menos :min caracteres',
            '*.max' => 'Este campo no debe superar los :max caracteres',
            '*.digits_between' => 'Este campo debe tener entre :min y :max números',
            '*.confirmed' => 'Las contraseñas no coinciden',
            '*.email' => 'El formato del correo no es válido',
            '*.string' => 'El formato no es válido',
            'email.exists' => 'El correo indicado no existe en nuestro sistema',
            'email.unique' => 'Este correo electrónico ya se encuentra registrado',
        ];
    }
}
