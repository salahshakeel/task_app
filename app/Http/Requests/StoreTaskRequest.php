<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],

            'description' => ['nullable', 'string', 'max:500'],

            'due_date' => ['nullable', 'date', 'after_or_equal:today'],

            'assigned_user' => [
                'nullable',
                'exists:users,id'
            ],

            'priority' => [
                'required',
                Rule::in(['low', 'medium', 'high'])
            ],

          
        ];
    }

    public function messages(): array
    {
        return [
            'due_date.after_or_equal' => 'The due date cannot be in the past.',
            'assigned_user.exists' => 'Selected user does not exist.',
            'corrective_action.required_if' => 'Corrective action is required for non-compliant tasks.',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $response = redirect()->back()
            ->withErrors($validator)
            ->withInput(array_merge(request()->all(), [
                'task_id' => $this->route('task')?->id ?? null
            ]));

        throw new \Illuminate\Validation\ValidationException($validator, $response);
    }
}