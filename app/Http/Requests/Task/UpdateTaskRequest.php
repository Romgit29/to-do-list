<?php

namespace App\Http\Requests\Task;

use App\Http\Enums\Task\Status;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'max:255',
            'description' => 'string',
            'status' => [
                Rule::in(Status::values())
            ]
        ];
    }
}
