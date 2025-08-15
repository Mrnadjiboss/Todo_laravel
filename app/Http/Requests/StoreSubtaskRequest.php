<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Task;

class StoreSubtaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $task = Task::find($this->input('task_id'));
        return auth()->check() && $task && auth()->id() === $task->user_id;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'task_id' => ['required', 'exists:tasks,id'],
            'title' => ['required', 'string', 'min:1', 'max:255'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'task_id.required' => 'Parent task ID is required.',
            'task_id.exists' => 'Parent task does not exist.',
            'title.required' => 'Subtask title is required.',
            'title.min' => 'Subtask title must have at least 1 character.',
            'title.max' => 'Subtask title cannot exceed 255 characters.',
        ];
    }
}
