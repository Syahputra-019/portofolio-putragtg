@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <p class="font-mono text-xs text-cyan tracking-wider">// admin</p>
    <h1 class="text-2xl font-bold mt-1 tracking-tight">Dashboard</h1>
    <p class="text-muted text-sm mt-3">Halo, {{ auth()->user()->name }}.</p>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
        @foreach (['Skills' => $skillCount, 'Projek' => $projectCount, 'Pengalaman' => $experienceCount, 'Pesan baru' => $unreadCount] as $label => $count)
            <div class="bg-panel border border-line rounded-xl p-5">
                <p class="font-mono text-xs text-muted">{{ $label }}</p>
                <p class="text-3xl font-bold mt-2">{{ $count }}</p>
            </div>
        @endforeach
    </div>
@endsection