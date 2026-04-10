<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskStatusRequest extends FormRequest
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
            'status' => 'required|in:completed,non_compliant',
            'corrective_action' => 'required_if:status,non_compliant|nullable|string|max:500'
        ];
    }

    public function messages()
    {
        return [
            'corrective_action.required_if' => 'Corrective action is required.',
        ];
    }

    

}
