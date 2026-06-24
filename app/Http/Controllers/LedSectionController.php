<?php

namespace App\Http\Controllers;

use App\Http\Requests\LedSectionRequest;
use App\Models\LedSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class LedSectionController extends Controller
{
    public function index()
    {
        $titles = $this->sectionTitles();
        $sections = LedSection::orderBy('criterion_number')->get()->keyBy('criterion_number');
        return view('led.index', compact('titles', 'sections'));
    }

    public function edit(int $criterion)
    {
        $titles = $this->sectionTitles();
        if (! isset($titles[$criterion])) {
            abort(404);
        }

        $section = LedSection::firstOrNew(['criterion_number' => $criterion]);
        $section->title = $titles[$criterion];
        return view('led.edit', compact('section', 'titles'));
    }

    public function update(LedSectionRequest $request, int $criterion): RedirectResponse
    {
        $titles = $this->sectionTitles();
        if (! isset($titles[$criterion])) {
            abort(404);
        }

        $data = $request->validated();
        $section = LedSection::updateOrCreate(
            ['criterion_number' => $criterion],
            [
                'title' => $titles[$criterion],
                'content' => $data['content'] ?? null,
            ]
        );

        if ($request->hasFile('file')) {
            if ($section->file_path && Storage::disk('local')->exists($section->file_path)) {
                Storage::disk('local')->delete($section->file_path);
            }
            $file = $request->file('file');
            $path = $file->store('led', 'local');
            $section->file_name = $file->getClientOriginalName();
            $section->file_path = $path;
            $section->file_type = $file->getClientOriginalExtension();
            $section->file_size = $file->getSize();
            $section->save();
        }

        return redirect()->route('led.index')->with('success', 'Sub poin LED berhasil disimpan.');
    }

    public function destroy(int $criterion): RedirectResponse
    {
        $section = LedSection::where('criterion_number', $criterion)->firstOrFail();
        if ($section->file_path && Storage::disk('local')->exists($section->file_path)) {
            Storage::disk('local')->delete($section->file_path);
        }
        $section->delete();

        return redirect()->route('led.index')->with('success', 'Sub poin LED berhasil dihapus.');
    }

    private function sectionTitles(): array
    {
        return [
            1 => 'Kriteria 1',
            2 => 'Kriteria 2',
            3 => 'Kriteria 3',
            4 => 'Kriteria 4',
            5 => 'Kriteria 5',
            6 => 'Kriteria 6',
        ];
    }
}
