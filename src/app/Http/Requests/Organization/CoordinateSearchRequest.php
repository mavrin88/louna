<?php

namespace App\Http\Requests\Organization;

use Illuminate\Foundation\Http\FormRequest;

class CoordinateSearchRequest extends FormRequest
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
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'required|numeric|min:0.1|max:100',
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
            'latitude.required' => 'Укажите широту (latitude)',
            'longitude.required' => 'Укажите долготу (longitude)',
            'radius.required' => 'Укажите радиус (в км)',
        ];
    }

    /**
     * Чистое получение свойств.
     *
     * @return <string, string>
     */
    public function getLatitude(): string
    {
        return $this->input('latitude');
    }
    public function getLongitude(): string
    {
        return $this->input('longitude');
    }
    public function getRadius(): string
    {
        return $this->input('radius');
    }
}
