<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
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

            'due_date' => ['nullable', 'date'],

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
            'assigned_user.exists' => 'Selected user does not exist.',
            'corrective_action.required_if' => 'Corrective action is required for non-compliant tasks.',
        ];
    }
}