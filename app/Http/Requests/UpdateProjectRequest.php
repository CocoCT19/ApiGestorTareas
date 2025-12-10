<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'sometimes|required|date_format:Y-m-d H:i:s|after:now',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del proyecto es requerido',
            'name.max' => 'El nombre no puede exceder 255 caracteres',
            'deadline.required' => 'La fecha límite es requerida',
            'deadline.date_format' => 'La fecha debe estar en formato Y-m-d H:i:s',
            'deadline.after' => 'La fecha límite debe ser en el futuro',
        ];
    }
}
