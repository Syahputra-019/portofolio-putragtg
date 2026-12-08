@extends('layouts.admin')

@section('title', 'Tambah Projek')

@section('content')
    <a href="{{ route('admin.projects.index') }}" class="font-mono text-xs text-muted hover:text-cyan transition">← semua projek</a>
    <h1 class="text-2xl font-bold mt-4 tracking-tight">Tambah projek</h1>

    @include('admin.projects._form')
@endsection