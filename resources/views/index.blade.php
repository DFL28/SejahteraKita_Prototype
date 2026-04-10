@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 mt-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative mb-6">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

    <div class="relative overflow-hidden bg-white pb-32 pt-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
            <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-6xl">
                    Wujudkan Buku Impianmu <span class="text-primary-gradient">Bersama SejahteraKita</span>
                </h1>
                <p class="mt-6 text-lg text-gray-500">
                    Layanan cetak buku berkualitas, pengurusan ISBN instan, dan distribusi karya ke seluruh Indonesia. Mulailah perjalanan menulismu hari ini.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#kalkulator" class="btn-primary text-white text-center py-3 rounded-2xl font-semibold px-8 transition-all">Hitung Biaya Cetak</a>
                    <a href="#naskah" class="bg-white border-2 border-green-600 text-green-700 hover:bg-green-50 text-center py-3 rounded-2xl font-semibold px-8 transition-all">Kirim Naskah Sekarang</a>
                </div>
            </div>
            <div class="mt-12 lg:mt-0 lg:col-span-6">
                <div class="bg-primary-gradient p-1 rounded-3xl shadow-2xl transform hover:rotate-2 transition-transform duration-500">
                    <div class="bg-[#F8FAFC] rounded-[1.4rem] overflow-hidden p-8">
                        <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&q=80&w=1000" alt="Buku" class="rounded-xl shadow-lg w-full h-auto object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Section: Layanan --}}
<section id="layanan" class="py-24 bg-white border-y border-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-extrabold text-gray-900">Layanan Unggulan Kami</h2>
            <p class="mt-4 text-lg text-gray-500">Solusi lengkap untuk penulis dan penerbit mandiri.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="card-glass p-8 text-center hover:bg-green-50 transition-colors">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Cetak High Quality</h3>
                <p class="text-gray-500">Cetak satuan (POD) hingga oplah ribuan dengan kualitas mesin terbaik.</p>
            </div>
            <div class="card-glass p-8 text-center hover:bg-teal-50 transition-colors">
                <div class="w-16 h-16 bg-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Pengurusan ISBN</h3>
                <p class="text-gray-500">Kami bantu urus legalitas buku Anda langsung ke Perpusnas RI.</p>
            </div>
            <div class="card-glass p-8 text-center hover:bg-blue-50 transition-colors">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Distribusi & Royalti</h3>
                <p class="text-gray-500">Pasarkan buku Anda di website kami dan dapatkan royalti transparan.</p>
            </div>
        </div>
    </div>
</section>

{{-- Section: Kalkulator --}}
<section id="kalkulator" class="py-24 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900">Kalkulator Estimasi Biaya</h2>
            <p class="text-gray-500 mt-2">Dapatkan rincian biaya cetak secara instan</p>
        </div>
        <div class="card-glass p-8 shadow-2xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ukuran Buku</label>
                    <select id="size" class="w-full border-gray-200 rounded-xl focus:ring-green-500 focus:border-green-500 p-3 bg-white">
                        <option value="A5">A5 (14.8 x 21 cm)</option>
                        <option value="B5">B5 (17.6 x 25 cm)</option>
                        <option value="UNESCO">UNESCO (15.5 x 23 cm)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Halaman</label>
                    <input type="number" id="pages" value="100" class="w-full border-gray-200 rounded-xl p-3 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kertas</label>
                    <select id="paper" class="w-full border-gray-200 rounded-xl p-3 bg-white">
                        <option value="HVS70">HVS 70gr (Putih)</option>
                        <option value="BOOK60">Bookpaper 60gr (Kuning Gading)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Oplah (Buku)</label>
                    <input type="number" id="qty" value="50" class="w-full border-gray-200 rounded-xl p-3">
                </div>
            </div>
            
            <div class="mt-8 p-6 bg-green-50 rounded-2xl border border-green-100 flex justify-between items-center">
                <div>
                    <span class="text-gray-600 font-medium">Total Estimasi</span>
                    <h3 id="total_price" class="text-3xl font-bold text-green-700">Rp 0</h3>
                </div>
                <button class="btn-primary py-3 px-6 rounded-xl text-white font-bold">Pesan Sekarang</button>
            </div>
        </div>
    </div>
</section>

{{-- Fitur 2: Form Pengajuan --}}
<section id="naskah" class="py-24 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900">Form Pengajuan Penerbitan</h2>
            <p class="text-gray-500 mt-2">Kirimkan draf karyamu untuk kami proses pengurusan ISBN dan cetakannya</p>
        </div>
        <form action="/submit-naskah" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @csrf
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Penulis / Nama Pena</label>
                    <input type="text" name="author_name" required class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Buku</label>
                    <input type="text" name="title" required class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category" class="w-full border-gray-200 rounded-xl p-3 bg-gray-50">
                        <option>Novel / Fiksi</option>
                        <option>Pendidikan / Buku Ajar</option>
                        <option>Pengembangan Diri</option>
                        <option>Kumpulan Puisi</option>
                    </select>
                </div>
            </div>
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Upload Draf Naskah (PDF/Docx)</label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center hover:border-green-500 transition-all cursor-pointer">
                        <input type="file" name="manuscript" class="hidden" id="file_naskah">
                        <label for="file_naskah">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="mt-2 text-sm text-gray-600">Klik untuk pilih file naskah</p>
                        </label>
                    </div>
                </div>
                <button type="submit" class="w-full btn-primary text-white py-4 rounded-2xl font-bold text-lg">Daftar Sekarang</button>
            </div>
        </form>
    </div>
</section>

{{-- Fitur 3: Tracking ISBN --}}
<section id="tracking" class="py-24 bg-gray-50">
    <div class="max-w-xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Cek Status ISBN & Cetak</h2>
        <div class="flex gap-2">
            <input type="text" id="tracking_input" placeholder="Masukkan Nomor Resi / Tracking Code" class="flex-1 border-gray-200 rounded-xl p-4 shadow-sm">
            <button onclick="trackCode()" class="btn-primary text-white px-8 rounded-xl font-bold">Cek</button>
        </div>
        <p class="mt-4 text-sm text-gray-500">Contoh: SK-2024-8839</p>
    </div>
</section>

<script>
    function trackCode() {
        const code = document.getElementById('tracking_input').value;
        if(code) {
            window.location.href = '/track/' + code;
        } else {
            alert('Silakan masukkan nomor resi.');
        }
    }

    // Logic Kalkulator (Fitur 1)
    const forms = ['size', 'pages', 'paper', 'qty'];
    forms.forEach(id => {
        document.getElementById(id).addEventListener('input', calculate);
    });

    function calculate() {
        const size = document.getElementById('size').value;
        const pages = parseInt(document.getElementById('pages').value) || 0;
        const paper = document.getElementById('paper').value;
        const qty = parseInt(document.getElementById('qty').value) || 0;

        // Simplified prices
        const pricePerPage = size === 'A5' ? 100 : 150;
        const paperMultiplier = paper === 'BOOK60' ? 1.2 : 1.0;
        const bindingCost = 15000;

        const costPerBook = (pages * pricePerPage * paperMultiplier) + bindingCost;
        let total = costPerBook * qty;

        // Quantity discount
        if (qty >= 100) total *= 0.9;
        if (qty >= 500) total *= 0.8;

        document.getElementById('total_price').innerText = 'Rp ' + Math.ceil(total).toLocaleString('id-ID');
    }

    calculate(); // Initial run
</script>
@endsection
