<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\In;

class StoreProjectRequest extends FormRequest
{
    /** @return array<string, list<string|Closure|In>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['bail', 'nullable', 'string', function (string $attribute, string $value, Closure $fail) {
                if (strlen($value) > 65535) {
                    $fail('The description exceeds the maximum size of 65,535 bytes.');
                }
            }],
            'icon' => ['nullable', 'string', Rule::in(array_keys(File::json(resource_path('data/project-icons.json'))))],
        ];
    }
}
