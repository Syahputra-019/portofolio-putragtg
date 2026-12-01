<form action="{{ $skill->exists ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" method="POST" class="mt-8 max-w-lg space-y-4">
    @csrf
    @if ($skill->exists)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="font-mono text-xs text-muted">Nama</label>
        <input id="name" type="text" name="name" value="{{ old('name', $skill->name) }}" required class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">
        @error('name')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category" class="font-mono text-xs text-muted">Kategori</label>
        <input id="category" type="text" name="category" list="category-list" value="{{ old('category', $skill->category) }}" required class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">
        <datalist id="category-list">
            @foreach ($categories as $category)
                <option value="{{ $category }}">
            @endforeach
        </datalist>
        @error('category')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div x-data="{ value: {{ (int) old('proficiency', $skill->proficiency ?? 50) }} }">
        <label for="proficiency" class="font-mono text-xs text-muted">Level: <span x-text="value"></span>%</label>
        <input id="proficiency" type="range" name="proficiency" min="0" max="100" x-model="value" class="w-full mt-2 accent-cyan">
        @error('proficiency')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sort_order" class="font-mono text-xs text-muted">Urutan tampil</label>
        <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $skill->sort_order ?? 0) }}" required class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">
        <p class="text-muted text-xs mt-1">Angka kecil tampil duluan.</p>
        @error('sort_order')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-4 pt-2">
        <button type="submit" class="bg-cyan text-ink px-6 py-3 rounded-lg font-medium hover:bg-cyan/90 transition">Simpan</button>
        <a href="{{ route('admin.skills.index') }}" class="font-mono text-xs text-muted hover:text-cyan transition">batal</a>
    </div>
</form>