@extends('layouts.app')

@section('title', 'Chat — Bloomify')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="font-serif-luxury text-3xl font-bold text-[#4A1942] mb-6">Pesan &amp; Konsultasi</h1>

    <div class="card-pastel rounded-3xl overflow-hidden grid md:grid-cols-3 min-h-[450px]">
        <div class="border-r border-pink-100 p-4 space-y-2 bg-white/40">
            <p class="text-xs font-bold uppercase tracking-wider text-[#6D3B63] mb-3">Kontak</p>
            @foreach($contacts as $contact)
                <a href="{{ route('chat.index', ['with' => $contact->id]) }}"
                   class="block p-3 rounded-2xl text-sm {{ $activeContact && $activeContact->id === $contact->id ? 'bg-white shadow-sm font-bold text-[#4A1942]' : 'hover:bg-white/60 text-[#6D3B63]' }}">
                    {{ $contact->name }}
                    <span class="block text-[11px] uppercase text-[#9D5C8E]">{{ $contact->role }}</span>
                </a>
            @endforeach
        </div>

        <div class="md:col-span-2 flex flex-col justify-between p-6">
            @if($activeContact)
                <div class="space-y-3 overflow-y-auto max-h-80 mb-4">
                    @forelse($messages as $msg)
                        <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-xs px-4 py-2.5 rounded-2xl text-sm {{ $msg->sender_id === auth()->id() ? 'btn-mauve' : 'bg-white text-[#4A1942] border border-pink-100' }}">
                                {{ $msg->message }}
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-xs text-[#6D3B63] py-12">Mulai percakapan dengan {{ $activeContact->name }}.</p>
                    @endforelse
                </div>

                <form action="{{ route('chat.send') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $activeContact->id }}">
                    <input type="text" name="message" required placeholder="Tulis pesan..."
                           class="flex-1 px-4 py-2.5 rounded-full bg-white/80 border border-pink-200 text-sm focus:outline-none">
                    <button type="submit" class="btn-mauve px-6 py-2.5 text-sm font-semibold">Kirim</button>
                </form>
            @else
                <p class="text-center text-sm text-[#6D3B63] my-auto">Belum ada kontak tersedia.</p>
            @endif
        </div>
    </div>
</div>
@endsection
