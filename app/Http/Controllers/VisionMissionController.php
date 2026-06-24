<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisionMissionRequest;
use App\Models\VisionMission;
use Illuminate\Http\RedirectResponse;

class VisionMissionController extends Controller
{
    public function edit()
    {
        $visionMission = VisionMission::first();
        if (! $visionMission) {
            $visionMission = new VisionMission();
        }

        return view('vision_mission.edit', compact('visionMission'));
    }

    public function update(VisionMissionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $visionMission = VisionMission::updateOrCreate([], $data);

        return redirect()->route('vision-mission.edit')->with('success', 'Visi dan Misi berhasil disimpan.');
    }
}
