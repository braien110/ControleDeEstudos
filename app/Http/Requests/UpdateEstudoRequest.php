<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEstudoRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tema_id' => ['required', 'exists:temas,id'],
            'dia_estudo' => ['required', 'date'],
            'duracao_minutos' => ['required', 'integer', 'min:1'],
            'tipo' => ['required', 'string', 'max:50'],
            'descricao' => ['nullable', 'string'],
        ];
    }
}
