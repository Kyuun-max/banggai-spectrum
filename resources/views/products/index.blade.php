@extends('layouts.app')

@section('title', 'Produk BanggaiSpectrum')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">Katalog Produk Cat</h1>
    <p class="text-gray-600">Pilih cat berkualitas untuk kebutuhan properti Anda</p>
</div>

@if($products->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($products as $product)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <div class="p-4">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ Str::limit($product->description, 100) }}</p>
                    
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="text-sm {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Habis' }}
                        </span>
                    </div>
                    
                    <div class="flex space-x-2">
                        <a href="{{ route('products.show', $product) }}" 
                           class="flex-1 bg-blue-600 text-white py-2 px-4 rounded text-center hover:bg-blue-700 transition">
                            Detail
                        </a>
                        
                        @auth
                            @if($product->isAvailable())
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" 
                                        class="w-full bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition">
                                    + Keranjang
                                </button>
                            </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
@else
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
        Tidak ada produk yang tersedia saat ini.
    </div>
@endif
@endsection