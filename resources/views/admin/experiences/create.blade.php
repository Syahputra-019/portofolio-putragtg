@extends('layouts.admin')

@section('title', 'Tambah Pengalaman')

@section('content')
    <a href="{{ route('admin.experiences.index') }}" class="font-mono text-xs text-muted hover:text-cyan transition">← semua pengalaman</a>
    <h1 class="text-2xl font-bold mt-4 tracking-tight">Tambah pengalaman</h1>

    @include('admin.experiences._form')
@endsection