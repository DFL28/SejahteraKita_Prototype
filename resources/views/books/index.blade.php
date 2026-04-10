@extends('layouts.app')

@section('content')
<div class="py-16 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Katalog Buku Terbitan</h1>
            <p class="text-lg text-gray-500 max-w-2xl mx-auto">Temukan berbagai karya terbaik dari penulis-penulis berbakat yang diterbitkan melalui SejahteraKita.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($books as $book)
            <a href="{{ route('books.show', $book['slug']) }}" class="group bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
                <div class="aspect-[3/4] overflow-hidden bg-gray-100">
                    <img src="{{ $book['cover'] }}" alt="{{ $book['title'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                </div>
                <div class="p-6">
                    <p class="text-xs font-bold text-green-600 uppercase tracking-widest mb-2">Terbitan Sejahtera</p>
                    <h3 class="font-bold text-gray-900 text-lg mb-1 line-clamp-2 h-14">{{ $book['title'] }}</h3>
                    <p class="text-sm text-gray-500 mb-4">oleh {{ $book['author'] }}</p>
                    <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-50">
                        <span class="text-xl font-bold text-gray-900">Rp {{ number_format($book['price'], 0, ',', '.') }}</span>
                        <div class="bg-primary-gradient text-white p-2 rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection
