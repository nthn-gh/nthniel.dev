<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Checks the Add Project and Edit Project forms
class ProjectRequest extends FormRequest
{
    // Only the portfolio owner can add or edit projects
    public function authorize(): bool
    {
        return $this->user()->can('manage-portfolio');
    }

    // The rules for each field
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:120',
            'description' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:60',
            'project_url' => 'nullable|url:http,https|max:255',
        ];
    }

    // Custom error messages
    public function messages(): array
    {
        return [
            'title.required' => 'Please give your project a title.',
            'project_url.url' => 'The project link must start with http:// or https://',
        ];
    }
}
