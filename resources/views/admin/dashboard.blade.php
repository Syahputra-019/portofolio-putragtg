@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="max-w-5xl mx-auto px-6 md:px-12 pt-12 pb-20">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-mono text-xs text-cyan tracking-wider">// admin</p>
                <h1 class="text-3xl font-bold mt-2 tracking-tight">Dashboard</h1>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="font-mono text-xs text-muted hover:text-cyan transition">logout →</button>
            </form>
        </div>

        <p class="text-muted text-sm mt-4">Halo, {{ auth()->user()->name }}.</p>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-10">
            @foreach (['Skills' => $skillCount, 'Projek' => $projectCount, 'Pengalaman' => $experienceCount, 'Pesan baru' => $unreadCount] as $label => $count)
                <div class="bg-panel border border-line rounded-xl p-5">
                    <p class="font-mono text-xs text-muted">{{ $label }}</p>
                    <p class="text-3xl font-bold mt-2">{{ $count }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection