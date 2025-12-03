@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="mb-4">
                        <i class="fas fa-clock text-warning" style="font-size: 5rem;"></i>
                    </div>
                    <h2>Pembayaran Pending</h2>
                    <p>Order Number: <strong>{{ $order->order_number }}</strong></p>
                    <p>Silakan selesaikan pembayaran Anda</p>
                    <a href="{{ route('home') }}" class="btn btn-primary mt-3">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection