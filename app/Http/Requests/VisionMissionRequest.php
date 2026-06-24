<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisionMissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'university_vision' => 'nullable|string|max:2000',
            'upps_vision' => 'nullable|string|max:2000',
            'program_vision' => 'nullable|string|max:2000',
            'university_mission' => 'nullable|string|max:2000',
            'upps_mission' => 'nullable|string|max:2000',
        ];
    }
}
