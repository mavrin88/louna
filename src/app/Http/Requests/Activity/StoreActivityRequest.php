<?php

namespace App\Http\Requests\Activity;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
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
            'name' => 'required|string',
            'parent_id' => 'nullable|integer|exists:activities,id',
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
            'name.required' => 'Поле "Название деятельности" обязательно для заполнения.',
            'name.string' => 'Поле "Название деятельности" должно быть строкой.',
            'parent_id.integer' => 'Поле "Родительская категория" должно быть целым числом.',
            'parent_id.exists' => 'Указанная родительская категория не найдена.',
        ];
    }

    /**
     * Чистое получение свойств.
     *
     * @return <string, string>
     */
    public function geActivityName(): string
    {
        return $this->input('name');
    }
    public function geParentId(): ?int
    {
        return $this->input('parent_id');
    }
}
