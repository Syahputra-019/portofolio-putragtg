@extends('layouts.app')

@section('title', 'Login')
@section('robots', 'noindex, nofollow')
@section('content')
    <section class="max-w-sm mx-auto px-6 pt-16 pb-20">
        <p class="font-mono text-xs text-cyan tracking-wider">// admin</p>
        <h1 class="text-3xl font-bold mt-2 tracking-tight">Login</h1>

        <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-4">
            @csrf

            <div>
                <label for="email" class="font-mono text-xs text-muted">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">
                @error('email')
                    <p class="text-amber text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="font-mono text-xs text-muted">Password</label>
                <input id="password" type="password" name="password" required class="w-full mt-1 bg-panel border border-line rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-cyan">
                @error('password')
                    <p class="text-amber text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 font-mono text-xs text-muted">
                <input type="checkbox" name="remember" class="accent-cyan">
                ingat saya
            </label>

            <button type="submit" class="w-full bg-cyan text-ink px-6 py-3 rounded-lg font-medium hover:bg-cyan/90 transition">Masuk</button>
        </form>
    </section>
@endsection