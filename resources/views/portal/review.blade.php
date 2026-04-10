@extends('layouts.app')

@section('content')
<div class="py-16 bg-gray-50 min-h-screen">
    <div class="max-w-5xl mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <div>
                <a href="/track/{{ $submission->tracking_code }}" class="text-green-600 font-medium mb-2 inline-block">← Kembali ke Status</a>
                <h1 class="text-3xl font-bold text-gray-900">Portal Persetujuan Desain</h1>
            </div>
            <div class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-bold">
                Menunggu Persetujuan Anda
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Preview Section --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="card-glass overflow-hidden shadow-2xl">
                    <div class="bg-gray-200 p-2 text-center text-xs font-bold text-gray-500 uppercase tracking-widest">Mockup Cover Buku</div>
                    <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&q=80&w=800" alt="Mockup Cover" class="w-full h-auto">
                </div>
                <div class="card-glass p-6">
                    <h3 class="font-bold text-gray-900 mb-4">Catatan Desainer:</h3>
                    <p class="text-gray-600">"Kami menggunakan palet warna minimalis sesuai permintaan. Font menggunakan Serif modern untuk kesan premium. Silakan periksa detail judul dan nama penulis."</p>
                </div>
            </div>

            {{-- Action Section --}}
            <div class="space-y-6">
                <div class="card-glass p-8 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Konfirmasi Desain</h3>
                    
                    <form action="/portal-review/{{ $submission->tracking_code }}/approve" method="POST" class="mb-4">
                        @csrf
                        <button type="submit" class="w-full btn-primary py-4 rounded-2xl font-bold text-lg mb-2">
                            Setujui Desain
                        </button>
                        <p class="text-xs text-center text-gray-500 italic font-medium">Dengan menekan setuju, buku Anda akan segera masuk ke antrean mesin cetak.</p>
                    </form>

                    <div class="border-t border-gray-100 my-6"></div>

                    <form action="/portal-review/{{ $submission->tracking_code }}/revision" method="POST">
                        @csrf
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Revisi (Opsional)</label>
                        <textarea name="note" rows="4" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 mb-4 focus:bg-white" placeholder="Contoh: Tolong warna hijau diganti lebih muda..."></textarea>
                        <button type="submit" class="w-full bg-white border-2 border-red-500 text-red-600 hover:bg-red-50 py-3 rounded-2xl font-bold transition-all">
                            Minta Revisi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
