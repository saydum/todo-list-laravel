<?php

namespace App\Http\Requests;

use App\StatusTask;
use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:' . implode(',', array_column(StatusTask::cases(), 'value')),
        ];
    }


    public function messages(): array
    {
        return [
            'title.required' => 'Заголовок задачи обязателен.',
            'title.max' => 'Заголовок не должен быть длиннее 255 символов.',
            'status.required' => 'Статус задачи обязателен.',
            'status.in' => 'Статус задачи должен быть одним из: pending, in_progress, done.',
        ];
    }
}
