<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LedSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => 'nullable|string|max:5000',
            'file' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:20480',
        ];
    }
}
