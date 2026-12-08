@php
    $input = 'w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan';
@endphp

<form action="{{ $experience->exists ? route('admin.experiences.update', $experience) : route('admin.experiences.store') }}" method="POST" class="mt-8 max-w-lg space-y-4">
    @csrf
    @if ($experience->exists)
        @method('PUT')
    @endif

    <div>
        <label for="type" class="font-mono text-xs text-muted">Tipe</label>
        <select id="type" name="type" required class="{{ $input }}">
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $experience->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="title" class="font-mono text-xs text-muted">Judul / posisi</label>
        <input id="title" type="text" name="title" value="{{ old('title', $experience->title) }}" required class="{{ $input }}">
        @error('title')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="institution" class="font-mono text-xs text-muted">Institusi / perusahaan</label>
        <input id="institution" type="text" name="institution" value="{{ old('institution', $experience->institution) }}" required class="{{ $input }}">
        @error('institution')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="start_date" class="font-mono text-xs text-muted">Mulai</label>
            <input id="start_date" type="date" name="start_date" value="{{ old('start_date', $experience->start_date?->format('Y-m-d')) }}" required class="{{ $input }}">
            @error('start_date')
                <p class="text-amber text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="end_date" class="font-mono text-xs text-muted">Selesai</label>
            <input id="end_date" type="date" name="end_date" value="{{ old('end_date', $experience->end_date?->format('Y-m-d')) }}" class="{{ $input }}">
            @error('end_date')
                <p class="text-amber text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>
    <p class="text-muted text-xs -mt-2">Kosongin tanggal selesai kalau masih berlangsung.</p>

    <div>
        <label for="description" class="font-mono text-xs text-muted">Deskripsi (opsional)</label>
        <textarea id="description" name="description" rows="4" class="{{ $input }}">{{ old('description', $experience->description) }}</textarea>
        @error('description')
            <p class="text-amber text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-4 pt-2">
        <button type="submit" class="bg-cyan text-ink px-6 py-3 rounded-lg font-medium hover:bg-cyan/90 transition">Simpan</button>
        <a href="{{ route('admin.experiences.index') }}" class="font-mono text-xs text-muted hover:text-cyan transition">batal</a>
    </div>
</form>