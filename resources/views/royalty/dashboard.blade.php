@extends('layouts.app')

@section('content')
<div class="py-16 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-12">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Dashboard Penulis</h1>
                <p class="text-gray-500">Monitor penjualan dan royalti buku Anda secara real-time.</p>
            </div>
            <div class="flex items-center gap-4">
                <button class="bg-white border border-gray-200 px-4 py-2 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-50 transition-all">Download Laporan PDF</button>
                <div class="h-10 w-10 rounded-full bg-primary-gradient flex items-center justify-center text-white font-bold">A</div>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="card-glass p-6">
                <p class="text-sm font-medium text-gray-500 mb-1">Total Buku Terbit</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $stats['books_published'] }} <span class="text-sm font-normal text-gray-400">Judul</span></h3>
            </div>
            <div class="card-glass p-6">
                <p class="text-sm font-medium text-gray-500 mb-1">Total Penjualan</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_sales']) }} <span class="text-sm font-normal text-gray-400">Eks</span></h3>
            </div>
            <div class="card-glass p-6 border-l-4 border-l-green-500">
                <p class="text-sm font-medium text-gray-500 mb-1">Total Royalti</p>
                <h3 class="text-2xl font-bold text-green-600">Rp {{ number_format($stats['total_royalty'], 0, ',', '.') }}</h3>
            </div>
            <div class="card-glass p-6">
                <p class="text-sm font-medium text-gray-500 mb-1">Siap Cair</p>
                <h3 class="text-2xl font-bold text-orange-600">Rp {{ number_format($stats['pending_payment'], 0, ',', '.') }}</h3>
            </div>
        </div>

        {{-- Sales History --}}
        <div class="card-glass overflow-hidden shadow-xl">
            <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-900">Riwayat Penjualan Bulanan</h3>
                <span class="text-xs font-bold text-green-600 uppercase tracking-widest bg-green-50 px-3 py-1 rounded-full">Tahun 2026</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Bulan</th>
                            <th class="px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Buku Terjual</th>
                            <th class="px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Royalti Didapat</th>
                            <th class="px-8 py-4 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($sales_history as $sale)
                        <tr class="hover:bg-gray-50/30 transition-colors">
                            <td class="px-8 py-4 font-semibold text-gray-900">{{ $sale['month'] }}</td>
                            <td class="px-8 py-4 text-gray-600 font-medium">{{ $sale['sales'] }} Eksemplar</td>
                            <td class="px-8 py-4 text-green-600 font-bold">Rp {{ number_format($sale['amount'], 0, ',', '.') }}</td>
                            <td class="px-8 py-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider">Sudah Dibayar</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-8 text-center">
            <button class="btn-primary px-8 py-3 rounded-2xl font-bold">Ajukan Penarikan Dana (Withdraw)</button>
        </div>
    </div>
</div>
@endsection
