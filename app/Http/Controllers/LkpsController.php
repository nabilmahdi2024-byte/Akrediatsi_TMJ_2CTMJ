<?php

namespace App\Http\Controllers;

use App\Http\Requests\LkpsEntryRequest;
use App\Models\LkpsEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LkpsController extends Controller
{
    public function index()
    {
        $sections = LkpsEntry::sectionConfig();
        return view('lkps.index', compact('sections'));
    }

    public function sectionIndex(string $section)
    {
        $sections = LkpsEntry::sectionConfig();
        if (! isset($sections[$section])) {
            abort(404);
        }

        $sectionConfig = $sections[$section];
        $entries = LkpsEntry::where('section_slug', $section)->orderBy('created_at', 'desc')->get();

        return view('lkps.section', compact('section', 'sectionConfig', 'entries'));
    }

    public function create(string $section)
    {
        $sections = LkpsEntry::sectionConfig();
        if (! isset($sections[$section])) {
            abort(404);
        }

        $sectionConfig = $sections[$section];
        return view('lkps.form', ['section' => $section, 'sectionConfig' => $sectionConfig, 'entry' => new LkpsEntry()]);
    }

    public function store(LkpsEntryRequest $request, string $section): RedirectResponse
    {
        $sections = LkpsEntry::sectionConfig();
        if (! isset($sections[$section])) {
            abort(404);
        }

        $validated = $request->validated();
        $sectionConfig = $sections[$section];
        $data = $this->buildLkpsData($sectionConfig['fields'], $validated, $request);

        $entry = new LkpsEntry();
        $entry->section_slug = $section;
        $entry->section_title = $sectionConfig['title'];
        $entry->entry_title = $validated['entry_title'] ?? null;
        $entry->data = $data;
        $entry->save();

        return redirect()->route('lkps.section.index', $section)->with('success', 'Data LKPS berhasil disimpan.');
    }

    public function edit(string $section, LkpsEntry $entry)
    {
        $sections = LkpsEntry::sectionConfig();
        if (! isset($sections[$section]) || $entry->section_slug !== $section) {
            abort(404);
        }

        $sectionConfig = $sections[$section];
        return view('lkps.form', compact('section', 'sectionConfig', 'entry'));
    }

    public function update(LkpsEntryRequest $request, string $section, LkpsEntry $entry): RedirectResponse
    {
        $sections = LkpsEntry::sectionConfig();
        if (! isset($sections[$section]) || $entry->section_slug !== $section) {
            abort(404);
        }

        $validated = $request->validated();
        $sectionConfig = $sections[$section];
        $entry->entry_title = $validated['entry_title'] ?? $entry->entry_title;
        $entry->data = $this->buildLkpsData($sectionConfig['fields'], $validated, $request, $entry);
        $entry->save();

        return redirect()->route('lkps.section.index', $section)->with('success', 'Data LKPS berhasil diperbarui.');
    }

    public function destroy(string $section, LkpsEntry $entry): RedirectResponse
    {
        if ($entry->section_slug !== $section) {
            abort(404);
        }

        if (is_array($entry->data)) {
            foreach ($entry->data as $value) {
                if (is_array($value) && isset($value['path']) && Storage::disk('local')->exists($value['path'])) {
                    Storage::disk('local')->delete($value['path']);
                }
            }
        }

        $entry->delete();

        return redirect()->route('lkps.section.index', $section)->with('success', 'Data LKPS berhasil dihapus.');
    }

    private function buildLkpsData(array $fields, array $validated, Request $request, ?LkpsEntry $entry = null): array
    {
        $data = [];

        foreach ($fields as $field => $meta) {
            if ($meta['type'] === 'file') {
                if ($request->hasFile($field)) {
                    if ($entry && is_array($entry->data) && isset($entry->data[$field]['path']) && Storage::disk('local')->exists($entry->data[$field]['path'])) {
                        Storage::disk('local')->delete($entry->data[$field]['path']);
                    }

                    $file = $request->file($field);
                    $path = $file->store('lkps', 'local');

                    $data[$field] = [
                        'name' => $file->getClientOriginalName(),
                        'path' => $path,
                        'type' => $file->getClientOriginalExtension(),
                        'size' => $file->getSize(),
                    ];
                } elseif ($entry && is_array($entry->data) && array_key_exists($field, $entry->data)) {
                    $data[$field] = $entry->data[$field];
                }

                continue;
            }

            if (array_key_exists($field, $validated)) {
                $data[$field] = $validated[$field];
            }
        }

        return $data;
    }
}
