<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisionMission extends Model
{
    protected $fillable = [
        'university_vision',
        'upps_vision',
        'program_vision',
        'university_mission',
        'upps_mission',
    ];

    protected $casts = [
        'university_vision' => 'string',
        'upps_vision' => 'string',
        'program_vision' => 'string',
        'university_mission' => 'string',
        'upps_mission' => 'string',
    ];
}
