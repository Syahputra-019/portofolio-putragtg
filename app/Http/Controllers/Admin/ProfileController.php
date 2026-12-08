<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('admin.profile.edit', [
            'profile' => Profile::firstOrFail(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'headline' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:100'],
            'resume_url' => ['nullable', 'url:http,https', 'max:255'],
            'social_links' => ['nullable', 'array'],
            'social_links.github' => ['nullable', 'url:http,https', 'max:255'],
            'social_links.linkedin' => ['nullable', 'url:http,https', 'max:255'],
        ]);

        $data['social_links'] = array_filter($data['social_links'] ?? []);

        Profile::firstOrFail()->update($data);

        return redirect()->route('admin.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}