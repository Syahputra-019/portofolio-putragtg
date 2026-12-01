@extends('layouts.admin')

@section('title', 'Tambah Skill')

@section('content')
    <a href="{{ route('admin.skills.index') }}" class="font-mono text-xs text-muted hover:text-cyan transition">← semua skill</a>
    <h1 class="text-2xl font-bold mt-4 tracking-tight">Tambah skill</h1>

    @include('admin.skills._form')
@endsection