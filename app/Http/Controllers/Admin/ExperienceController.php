<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExperienceController extends Controller
{
    private const TYPES = [
        'education' => 'Pendidikan',
        'work' => 'Pekerjaan',
        'organization' => 'Organisasi',
    ];

    public function index()
    {
        $experiences = Experience::orderByDesc('start_date')->get();

        return view('admin.experiences.index', [
            'experiences' => $experiences,
            'types' => self::TYPES,
        ]);
    }

    public function create()
    {
        return view('admin.experiences.create', [
            'experience' => new Experience(),
            'types' => self::TYPES,
        ]);
    }

    public function store(Request $request)
    {
        Experience::create($this->validatedData($request));

        return redirect()->route('admin.experiences.index')->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', [
            'experience' => $experience,
            'types' => self::TYPES,
        ]);
    }

    public function update(Request $request, Experience $experience)
    {
        $experience->update($this->validatedData($request));

        return redirect()->route('admin.experiences.index')->with('success', 'Pengalaman berhasil diperbarui.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();

        return redirect()->route('admin.experiences.index')->with('success', 'Pengalaman berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'type' => ['required', Rule::in(array_keys(self::TYPES))],
            'title' => ['required', 'string', 'max:150'],
            'institution' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
    }
}