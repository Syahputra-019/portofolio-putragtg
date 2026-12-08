@extends('layouts.admin')

@section('title', 'Projek')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <p class="font-mono text-xs text-cyan tracking-wider">// admin</p>
            <h1 class="text-2xl font-bold mt-1 tracking-tight">Projek</h1>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="bg-cyan text-ink px-4 py-2 rounded-lg text-sm font-medium hover:bg-cyan/90 transition">+ Tambah</a>
    </div>

    <div class="mt-8 overflow-x-auto border border-line rounded-xl">
        <table class="w-full text-sm">
            <thead class="font-mono text-xs text-muted text-left border-b border-line">
                <tr>
                    <th class="px-4 py-3 font-normal">Judul</th>
                    <th class="px-4 py-3 font-normal">Skills</th>
                    <th class="px-4 py-3 font-normal">Unggulan</th>
                    <th class="px-4 py-3 font-normal">Urutan</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($projects as $project)
                    <tr class="border-b border-line last:border-0">
                        <td class="px-4 py-3">{{ $project->title }}</td>
                        <td class="px-4 py-3 text-muted">{{ $project->skills->pluck('name')->join(', ') }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-amber">{{ $project->is_featured ? '★' : '' }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-muted">{{ $project->sort_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-4 font-mono text-xs">
                                <a href="{{ route('projects.show', $project) }}" target="_blank" class="text-muted hover:text-cyan">lihat</a>
                                <a href="{{ route('admin.projects.edit', $project) }}" class="text-cyan hover:underline">edit</a>
                                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus projek ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-amber hover:underline">hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-muted">Belum ada projek.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection