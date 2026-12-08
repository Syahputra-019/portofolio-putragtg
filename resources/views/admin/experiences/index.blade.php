@extends('layouts.admin')

@section('title', 'Pengalaman')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <p class="font-mono text-xs text-cyan tracking-wider">// admin</p>
            <h1 class="text-2xl font-bold mt-1 tracking-tight">Pengalaman & pendidikan</h1>
        </div>
        <a href="{{ route('admin.experiences.create') }}" class="bg-cyan text-ink px-4 py-2 rounded-lg text-sm font-medium hover:bg-cyan/90 transition">+ Tambah</a>
    </div>

    <div class="mt-8 overflow-x-auto border border-line rounded-xl">
        <table class="w-full text-sm">
            <thead class="font-mono text-xs text-muted text-left border-b border-line">
                <tr>
                    <th class="px-4 py-3 font-normal">Tipe</th>
                    <th class="px-4 py-3 font-normal">Judul</th>
                    <th class="px-4 py-3 font-normal">Institusi</th>
                    <th class="px-4 py-3 font-normal">Periode</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($experiences as $experience)
                    <tr class="border-b border-line last:border-0">
                        <td class="px-4 py-3 font-mono text-xs text-amber">{{ $types[$experience->type] ?? $experience->type }}</td>
                        <td class="px-4 py-3">{{ $experience->title }}</td>
                        <td class="px-4 py-3 text-muted">{{ $experience->institution }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-muted whitespace-nowrap">
                            {{ $experience->start_date->locale('id')->translatedFormat('M Y') }}
                            —
                            {{ $experience->end_date ? $experience->end_date->locale('id')->translatedFormat('M Y') : 'Sekarang' }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-4 font-mono text-xs">
                                <a href="{{ route('admin.experiences.edit', $experience) }}" class="text-cyan hover:underline">edit</a>
                                <form action="{{ route('admin.experiences.destroy', $experience) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-amber hover:underline">hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-muted">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection