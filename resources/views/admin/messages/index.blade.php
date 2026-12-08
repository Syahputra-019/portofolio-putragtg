@extends('layouts.admin')

@section('title', 'Pesan')

@section('content')
    <p class="font-mono text-xs text-cyan tracking-wider">// admin</p>
    <h1 class="text-2xl font-bold mt-1 tracking-tight">Pesan masuk</h1>

    <div class="mt-8 overflow-x-auto border border-line rounded-xl">
        <table class="w-full text-sm">
            <tbody>
                @forelse ($messages as $message)
                    <tr class="border-b border-line last:border-0 hover:bg-panel/60 transition">
                        <td class="pl-4 py-3 w-4">
                            @unless ($message->is_read)
                                <span class="block w-2 h-2 rounded-full bg-cyan"></span>
                            @endunless
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap {{ $message->is_read ? 'text-muted' : 'font-semibold' }}">
                            <a href="{{ route('admin.messages.show', $message) }}">{{ $message->name }}</a>
                        </td>
                        <td class="px-4 py-3 text-muted">
                            <a href="{{ route('admin.messages.show', $message) }}">{{ Str::limit($message->message, 60) }}</a>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-muted whitespace-nowrap">
                            {{ $message->created_at->locale('id')->diffForHumans() }}
                        </td>
                        <td class="px-4 py-3">
                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')" class="text-right">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-mono text-xs text-amber hover:underline">hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-4 py-6 text-center text-muted">Belum ada pesan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $messages->links('pagination.simple') }}
    </div>
@endsection