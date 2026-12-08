@extends('layouts.admin')

@section('title', 'Pesan dari ' . $message->name)

@section('content')
    <a href="{{ route('admin.messages.index') }}" class="font-mono text-xs text-muted hover:text-cyan transition">← semua pesan</a>

    <div class="mt-6 max-w-2xl">
        <h1 class="text-2xl font-bold tracking-tight">{{ $message->name }}</h1>
        <p class="font-mono text-xs text-muted mt-2">
            <a href="mailto:{{ $message->email }}" class="text-cyan hover:underline">{{ $message->email }}</a>
            · {{ $message->created_at->locale('id')->translatedFormat('d F Y, H:i') }}
        </p>

        <div class="mt-8 bg-panel border border-line rounded-xl p-6 leading-relaxed whitespace-pre-line">{{ $message->message }}</div>

        <div class="flex items-center gap-4 mt-8">
            <a href="mailto:{{ $message->email }}" class="bg-cyan text-ink px-6 py-3 rounded-lg font-medium hover:bg-cyan/90 transition">Balas via email</a>

            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="font-mono text-xs text-amber hover:underline">hapus</button>
            </form>
        </div>
    </div>
@endsection