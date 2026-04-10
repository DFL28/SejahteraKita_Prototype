@extends('layouts.app')

@section('content')
<div class="py-16 bg-gray-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4">
        <a href="/" class="text-green-600 font-medium mb-8 inline-block">← Kembali ke Beranda</a>
        
        <div class="card-glass p-8 shadow-2xl">
            <div class="flex justify-between items-start mb-12">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Status Pekerjaan</h1>
                    <p class="text-gray-500">ID Tracking: <span class="font-bold text-green-600">{{ $submission->tracking_code }}</span></p>
                </div>
                <div class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wider">
                    {{ str_replace('_', ' ', $submission->status) }}
                </div>
            </div>

            <div class="border-t border-gray-100 pt-8 mb-8 grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Judul Buku</p>
                    <p class="font-semibold text-gray-900">{{ $submission->title }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Penulis</p>
                    <p class="font-semibold text-gray-900">{{ $submission->author_name }}</p>
                </div>
            </div>

            {{-- Timeline --}}
            <div class="space-y-12">
                @php
                    $steps = [
                        ['id' => 'pending', 'label' => 'Naskah Diterima', 'desc' => 'Naskah Anda telah masuk ke sistem kami.'],
                        ['id' => 'reviewing', 'label' => 'Dalam Review', 'desc' => 'Tim editorial sedang meninjau draf naskah.'],
                        ['id' => 'design_approval', 'label' => 'Desain & Layout', 'desc' => 'Proses pembuatan cover dan tata letak isi.'],
                        ['id' => 'printing', 'label' => 'Sedang Cetak', 'desc' => 'Buku Anda sedang dalam proses mesin cetak.'],
                        ['id' => 'completed', 'label' => 'Selesai', 'desc' => 'Buku siap dikirim ke alamat Anda.'],
                    ];
                    
                    $currentStatusIndex = array_search($submission->status, array_column($steps, 'id'));
                @endphp

                @foreach($steps as $index => $step)
                <div class="relative pl-10">
                    {{-- Connector line --}}
                    @if(!$loop->last)
                    <div class="absolute left-4 top-8 w-0.5 h-full {{ $index < $currentStatusIndex ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                    @endif

                    {{-- Dot --}}
                    <div class="absolute left-0 top-1 w-8 h-8 rounded-full border-4 border-white shadow-sm flex items-center justify-center 
                        {{ $index <= $currentStatusIndex ? 'bg-green-500' : 'bg-gray-200' }}">
                        @if($index < $currentStatusIndex)
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        @elseif($index == $currentStatusIndex)
                            <div class="w-2 h-2 rounded-full bg-white animate-pulse"></div>
                        @endif
                    </div>

                    <div class="pb-2">
                        <h3 class="font-bold {{ $index <= $currentStatusIndex ? 'text-gray-900' : 'text-gray-400' }}">{{ $step['label'] }}</h3>
                        <p class="text-sm {{ $index <= $currentStatusIndex ? 'text-gray-500' : 'text-gray-300' }}">{{ $step['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Fitur 4: Portal Review Link --}}
            @if($submission->status == 'design_approval')
            <div class="mt-12 p-6 bg-yellow-50 rounded-2xl border border-yellow-200">
                <h4 class="font-bold text-yellow-800">Review Desain Diperlukan!</h4>
                <p class="text-sm text-yellow-700 mb-4">Desain cover sudah tersedia. Silakan lihat dan beri persetujuan.</p>
                <a href="/portal-review/{{ $submission->tracking_code }}" class="inline-block bg-yellow-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-yellow-700 transition-all">Buka Portal Review</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
