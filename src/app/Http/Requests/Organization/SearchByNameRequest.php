<?php

namespace App\Http\Requests\Organization;

use Illuminate\Foundation\Http\FormRequest;

class SearchByNameRequest extends FormRequest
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
        return [
            'organizationName' => 'required|string',
        ];
    }

    /**
     * Кастомные сообщения об ошибках валидации.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'organizationName.required' => 'Поле "Название организации" обязательно для заполнения.',
            'organizationName.string'   => 'Поле "Название организации" должно быть строкой.',

        ];
    }

    /**
     * Чистое получение свойств.
     *
     * @return <string, string>
     */
    public function getOrganizationName(): string
    {
        return $this->input('organizationName');
    }
}
