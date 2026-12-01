<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('sort_order')->get();

        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skills.create', [
            'skill' => new Skill(),
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request)
    {
        Skill::create($this->validatedData($request));

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.edit', [
            'skill' => $skill,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, Skill $skill)
    {
        $skill->update($this->validatedData($request));

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:50'],
            'proficiency' => ['required', 'integer', 'between:0,100'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);
    }

    private function categories()
    {
        return Skill::whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
    }
}