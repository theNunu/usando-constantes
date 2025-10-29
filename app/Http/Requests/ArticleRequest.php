<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // esto debe ser VERDADERO
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',

            'year' => 'required|integer|min:1990',
            'month' => 'required|integer|between:1,12',
        ];
    }

    public function messages(): array
    {
        return [
            // 'title.required' => 'El campo título es obligatorio.',
            // 'description.required' => 'La descripción es obligatoria.',
            'year.required' => 'El campo año es obligatorio.',
            'year.min' => 'El año debe ser mayor o igual a 1990.',
            'month.required' => 'El campo mes es obligatorio.',
            'month.between' => 'El mes debe estar entre 1 y 12.',
        ];
    }
}
