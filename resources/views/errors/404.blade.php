@extends('layouts.app')

@section('title', 'Halaman tidak ditemukan')

@section('content')
    <section class="max-w-5xl mx-auto px-6 md:px-12 pt-24 pb-32">
        <p class="font-mono text-xs text-cyan tracking-wider">// error 404</p>
        <h1 class="text-4xl md:text-6xl font-bold mt-4 tracking-tight">Halaman tidak ditemukan</h1>
        <p class="text-muted mt-4 max-w-md leading-relaxed">Alamat yang kamu buka nggak ada, atau sudah dipindah.</p>
        <a href="{{ route('home') }}" class="inline-block mt-8 bg-cyan text-ink px-6 py-3 rounded-lg font-medium hover:bg-cyan/90 transition">Kembali ke beranda</a>
    </section>
@endsection