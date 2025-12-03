<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BanggaiSpectrum - @yield('title', 'Toko Cat Online')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="text-2xl font-bold">BanggaiSpectrum</a>
                
                <div class="flex items-center space-x-6">
                    <a href="{{ route('products.index') }}" class="hover:text-blue-200">Produk</a>
                    
                    @if(Feature::isActive('promotions'))
                    <a href="{{ route('promotions.index') }}" class="hover:text-blue-200">Promosi</a>
                    @endif
                    
                    @auth
                        <a href="{{ route('cart') }}" class="hover:text-blue-200">
                            Keranjang 
                            @if(count(session('cart', [])) > 0)
                                <span class="bg-red-500 text-white rounded-full px-2 py-1 text-xs">
                                    {{ count(session('cart', [])) }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('orders.index') }}" class="hover:text-blue-200">Pesanan</a>
                        
                        @can('admin-dashboard')
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-200">Admin</a>
                        @endcan
                        
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="hover:text-blue-200">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-blue-200">Login</a>
                        <a href="{{ route('register') }}" class="bg-white text-blue-600 px-4 py-2 rounded hover:bg-gray-100">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} BanggaiSpectrum. All rights reserved.</p>
            <p class="mt-2">Toko Cat Online Terpercaya</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>