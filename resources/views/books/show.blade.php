@extends('layouts.app')

@section('content')
<div class="py-16 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4">
        <a href="/katalog" class="text-green-600 font-medium mb-8 inline-block hover:underline">← Kembali ke Katalog</a>
        
        <div class="lg:flex lg:gap-16">
            {{-- Image Section --}}
            <div class="lg:w-1/3 mb-10 lg:mb-0">
                <div class="sticky top-24">
                    <div class="card-glass p-2 shadow-2xl rounded-3xl overflow-hidden bg-primary-gradient">
                        <img src="{{ $book['cover'] }}" alt="{{ $book['title'] }}" class="w-full h-auto rounded-2xl shadow-inner">
                    </div>
                </div>
            </div>

            {{-- Info Section --}}
            <div class="lg:w-2/3">
                <div class="mb-8">
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest mb-4 inline-block">Buku Berkualitas</span>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-4">{{ $book['title'] }}</h1>
                    <p class="text-xl text-gray-500 font-medium">oleh <span class="text-green-600">{{ $book['author'] }}</span></p>
                </div>

                <div class="flex items-baseline gap-4 mb-10">
                    <span class="text-4xl font-black text-gray-900">Rp {{ number_format($book['price'], 0, ',', '.') }}</span>
                    <span class="text-gray-400 line-through">Rp {{ number_format($book['price'] * 1.2, 0, ',', '.') }}</span>
                </div>

                <div class="card-glass p-8 mb-10">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Sinopsis Buku</h3>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        {{ $book['description'] }}
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                    <div class="p-4 bg-gray-50 rounded-2xl">
                        <p class="text-xs text-gray-400 font-bold uppercase mb-1">ISBN</p>
                        <p class="text-sm font-bold text-gray-900">{{ $book['isbn'] }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-2xl">
                        <p class="text-xs text-gray-400 font-bold uppercase mb-1">Halaman</p>
                        <p class="text-sm font-bold text-gray-900">{{ $book['pages'] }} Hal</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-2xl">
                        <p class="text-xs text-gray-400 font-bold uppercase mb-1">Bahasa</p>
                        <p class="text-sm font-bold text-gray-900">Indonesia</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-2xl">
                        <p class="text-xs text-gray-400 font-bold uppercase mb-1">Penerbit</p>
                        <p class="text-sm font-bold text-gray-900">SejahteraKita</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="https://wa.me/628123456789?text=Halo%20SejahteraKita,%20saya%20ingin%20membeli%20buku%20{{ $book['title'] }}" target="_blank" class="btn-primary text-white text-center py-4 rounded-2xl font-bold px-8 flex-1 flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        Beli via WhatsApp
                    </a>
                    <button class="bg-gray-100 text-gray-900 border-2 border-gray-200 px-8 py-4 rounded-2xl font-bold hover:bg-gray-200 transition-all">
                        Simpan ke Wishlist
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
