@extends('layouts.admin')

@section('title', 'Profil')

@section('content')
    @php
        $input = 'w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan';
    @endphp

    <p class="font-mono text-xs text-cyan tracking-wider">// admin</p>
    <h1 class="text-2xl font-bold mt-1 tracking-tight">Profil</h1>

    <form action="{{ route('admin.profile.update') }}" method="POST" class="mt-8 max-w-lg space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="font-mono text-xs text-muted">Nama</label>
            <input id="name" type="text" name="name" value="{{ old('name', $profile->name) }}" required class="{{ $input }}">
            @error('name')
                <p class="text-amber text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="headline" class="font-mono text-xs text-muted">Headline (teks kecil di atas nama)</label>
            <input id="headline" type="text" name="headline" value="{{ old('headline', $profile->headline) }}" class="{{ $input }}">
            @error('headline')
                <p class="text-amber text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="bio" class="font-mono text-xs text-muted">Bio</label>
            <textarea id="bio" name="bio" rows="6" class="{{ $input }}">{{ old('bio', $profile->bio) }}</textarea>
            @error('bio')
                <p class="text-amber text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="font-mono text-xs text-muted">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $profile->email) }}" class="{{ $input }}">
            @error('email')
                <p class="text-amber text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="phone" class="font-mono text-xs text-muted">Telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="{{ $input }}">
                @error('phone')
                    <p class="text-amber text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="location" class="font-mono text-xs text-muted">Lokasi</label>
                <input id="location" type="text" name="location" value="{{ old('location', $profile->location) }}" class="{{ $input }}">
                @error('location')
                    <p class="text-amber text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="resume_url" class="font-mono text-xs text-muted">Link CV (misal Google Drive)</label>
            <input id="resume_url" type="url" name="resume_url" value="{{ old('resume_url', $profile->resume_url) }}" placeholder="https://" class="{{ $input }}">
            @error('resume_url')
                <p class="text-amber text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="github" class="font-mono text-xs text-muted">GitHub</label>
            <input id="github" type="url" name="social_links[github]" value="{{ old('social_links.github', $profile->social_links['github'] ?? '') }}" placeholder="https://github.com/..." class="{{ $input }}">
            @error('social_links.github')
                <p class="text-amber text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="linkedin" class="font-mono text-xs text-muted">LinkedIn</label>
            <input id="linkedin" type="url" name="social_links[linkedin]" value="{{ old('social_links.linkedin', $profile->social_links['linkedin'] ?? '') }}" placeholder="https://linkedin.com/in/..." class="{{ $input }}">
            @error('social_links.linkedin')
                <p class="text-amber text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2">
            <button type="submit" class="bg-cyan text-ink px-6 py-3 rounded-lg font-medium hover:bg-cyan/90 transition">Simpan</button>
        </div>
    </form>
@endsection