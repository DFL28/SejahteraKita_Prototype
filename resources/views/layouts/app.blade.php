<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejahtera Kita - Percetakan & Penerbitan Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .bg-primary-gradient { background: linear-gradient(135deg, #16a34a 0%, #0d9488 100%); }
        .text-primary-gradient { 
            background: linear-gradient(135deg, #059669 0%, #0d9488 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .btn-primary {
            background: linear-gradient(135deg, #16a34a 0%, #0d9488 100%);
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(16, 185, 129, 0.3);
        }
    </style>
</head>
<body class="bg-[#F8FAFC]">
    <nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-primary-gradient">SejahteraKita</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="/" class="text-gray-600 hover:text-green-600 font-medium transition-colors">Beranda</a>
                    <a href="/#layanan" class="text-gray-600 hover:text-green-600 font-medium transition-colors">Layanan</a>
                    <a href="/katalog" class="text-gray-600 hover:text-green-600 font-medium transition-colors">Katalog</a>
                    <a href="/#tracking" class="text-gray-600 hover:text-green-600 font-medium transition-colors">Cek ISBN</a>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="/royalti" class="text-gray-600 font-medium hover:text-green-600">Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-500 font-medium hover:text-red-700 ml-4">Keluar</button>
                        </form>
                    @else
                        <a href="/login" class="text-gray-600 font-medium hover:text-green-600">Masuk</a>
                        <a href="/register" class="btn-primary text-white px-5 py-2 rounded-xl text-sm font-medium">Mulai Menulis</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-white py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-gray-400">&copy; 2026 SejahteraKita.com. Solusi Penerbitan Buku Impian Anda.</p>
        </div>
    </footer>
</body>
</html>
