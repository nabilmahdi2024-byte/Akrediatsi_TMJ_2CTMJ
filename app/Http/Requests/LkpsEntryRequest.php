<?php

namespace App\Http\Requests;

use App\Models\LkpsEntry;
use Illuminate\Foundation\Http\FormRequest;

class LkpsEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $section = $this->route('section');
        $sections = LkpsEntry::sectionConfig();
        $rules = [
            'entry_title' => 'nullable|string|max:255',
        ];

        if (! isset($sections[$section])) {
            return $rules;
        }

        foreach ($sections[$section]['fields'] as $field => $meta) {
            if ($meta['type'] === 'file') {
                $rules[$field] = 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png|max:20480';
                continue;
            }

            if (in_array($meta['type'], ['text', 'textarea'])) {
                $rules[$field] = 'nullable|string|max:1000';
                continue;
            }

            if ($meta['type'] === 'date') {
                $rules[$field] = 'nullable|date';
                continue;
            }

            if ($meta['type'] === 'number') {
                $rules[$field] = 'nullable|numeric';
                continue;
            }
        }

        return $rules;
    }
}
