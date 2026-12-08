@php
    $checkedSkills = old() ? old('skills', []) : $selectedSkills;
    $isFeatured = old() ? (bool) old('is_featured') : (bool) $project->is_featured;
@endphp

<form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="mt-8 max-w-lg space-y-4">
    @csrf
    @if ($project->exists)
        @method('PUT')
    @endif

    <div>
        <label for="title" class="font-mono text-xs text-muted">Judul</label>
        <input id="title" type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">
        @error('title')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="font-mono text-xs text-muted">Deskripsi</label>
        <textarea id="description" name="description" rows="6" class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">{{ old('description', $project->description) }}</textarea>
        @error('description')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="thumbnail" class="font-mono text-xs text-muted">Thumbnail (jpg/png/webp, maks 2 MB)</label>
        @if ($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="" class="w-40 rounded-lg border border-line mt-2">
            <p class="text-muted text-xs mt-1">Upload file baru kalau mau mengganti.</p>
        @endif
        <input id="thumbnail" type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" class="w-full mt-2 text-sm text-muted file:mr-4 file:rounded-lg file:border-0 file:bg-panel file:px-4 file:py-2 file:text-cyan">
        @error('thumbnail')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="demo_url" class="font-mono text-xs text-muted">Link demo (opsional)</label>
        <input id="demo_url" type="url" name="demo_url" value="{{ old('demo_url', $project->demo_url) }}" placeholder="https://" class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">
        @error('demo_url')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="github_url" class="font-mono text-xs text-muted">Link GitHub (opsional)</label>
        <input id="github_url" type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}" placeholder="https://" class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">
        @error('github_url')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <span class="font-mono text-xs text-muted">Skills yang dipakai</span>
        <div class="flex flex-wrap gap-3 mt-2">
            @forelse ($skills as $skill)
                <label class="flex items-center gap-2 font-mono text-xs bg-panel border border-line rounded-lg px-3 py-2 cursor-pointer">
                    <input type="checkbox" name="skills[]" value="{{ $skill->id }}" class="accent-cyan" @checked(in_array($skill->id, $checkedSkills))>
                    {{ $skill->name }}
                </label>
            @empty
                <p class="text-muted text-xs">Belum ada skill. Tambahin dulu di menu Skills.</p>
            @endforelse
        </div>
        @error('skills')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_featured" value="1" class="accent-cyan" @checked($isFeatured)>
        Tampilkan sebagai projek unggulan (muncul di homepage)
    </label>

    <div>
        <label for="sort_order" class="font-mono text-xs text-muted">Urutan tampil</label>
        <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $project->sort_order ?? 0) }}" required class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">
        @error('sort_order')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-4 pt-2">
        <button type="submit" class="bg-cyan text-ink px-6 py-3 rounded-lg font-medium hover:bg-cyan/90 transition">Simpan</button>
        <a href="{{ route('admin.projects.index') }}" class="font-mono text-xs text-muted hover:text-cyan transition">batal</a>
    </div>
</form>