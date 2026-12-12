<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CvEntry;
use App\Models\CvProfile;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CvController extends Controller
{
    public function index(Request $request): View
    {
        $profile = CvProfile::first() ?? new CvProfile([
            'full_name' => 'Salistiao Alfaya Cardoso',
            'headline' => 'IT Consultant • AI & Software Engineer • Network & Cybersecurity Specialist',
        ]);

        $sectionFilter = $request->query('section');
        $query = CvEntry::orderBy('section_type')->orderBy('sort_order')->orderBy('id');
        if ($sectionFilter && array_key_exists($sectionFilter, CvEntry::SECTIONS)) {
            $query->where('section_type', $sectionFilter);
        }
        $entries = $query->get();

        return view('admin.cv.index', compact('profile', 'entries', 'sectionFilter'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:160'],
            'headline' => ['required', 'string', 'max:240'],
            'location' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:160'],
            'website' => ['nullable', 'url', 'max:200'],
            'years_experience' => ['nullable', 'string', 'max:40'],
            'countries_experience' => ['nullable', 'string', 'max:160'],
            'summary' => ['nullable', 'string', 'max:2500'],
        ]);

        // Parse Languages (one per line: Name: Level)
        $languages = [];
        foreach (preg_split('/\r\n|\r|\n/', trim((string) $request->input('languages_lines', ''))) as $line) {
            if (str_contains($line, ':')) {
                [$name, $level] = array_map('trim', explode(':', $line, 2));
                if ($name !== '' && $level !== '') {
                    $languages[] = ['name' => $name, 'level' => $level];
                }
            }
        }
        $data['languages'] = $languages;

        $profile = CvProfile::first();
        if ($profile) {
            $profile->update($data);
        } else {
            $profile = CvProfile::create($data);
        }

        AuditService::record('cv_profile.updated', 'CvProfile', $profile->id);

        return back()->with('success', 'CV Profile updated successfully.');
    }

    public function create(): View
    {
        $section = request()->query('section', 'experience');
        if (! array_key_exists($section, CvEntry::SECTIONS)) {
            $section = 'experience';
        }
        $nextOrder = (CvEntry::where('section_type', $section)->max('sort_order') ?? 0) + 1;

        return view('admin.cv.form', [
            'entry' => new CvEntry([
                'section_type' => $section,
                'sort_order' => $nextOrder,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEntry($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $entry = CvEntry::create($data);
        AuditService::record('cv_entry.created', 'CvEntry', $entry->id, ['title' => $entry->title]);

        return redirect()->route('admin.cv.index', ['section' => $entry->section_type])->with('success', 'CV entry added.');
    }

    public function edit(CvEntry $cv): View
    {
        return view('admin.cv.form', ['entry' => $cv]);
    }

    public function update(Request $request, CvEntry $cv): RedirectResponse
    {
        $data = $this->validateEntry($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $cv->update($data);
        AuditService::record('cv_entry.updated', 'CvEntry', $cv->id, ['title' => $cv->title]);

        return redirect()->route('admin.cv.index', ['section' => $cv->section_type])->with('success', 'CV entry updated.');
    }

    public function destroy(CvEntry $cv): RedirectResponse
    {
        $section = $cv->section_type;
        $id = $cv->id;
        $cv->delete();
        AuditService::record('cv_entry.deleted', 'CvEntry', $id);

        return redirect()->route('admin.cv.index', ['section' => $section])->with('success', 'CV entry deleted.');
    }

    protected function validateEntry(Request $request): array
    {
        return $request->validate([
            'section_type' => ['required', 'in:experience,education,certification,publication,organization'],
            'title' => ['required', 'string', 'max:220'],
            'organization' => ['nullable', 'string', 'max:220'],
            'period' => ['nullable', 'string', 'max:80'],
            'location' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
