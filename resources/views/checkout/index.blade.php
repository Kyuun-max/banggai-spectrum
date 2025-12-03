@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Checkout</h2>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5>Data Pembeli</h5>
                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Nama Lengkap</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="customer_email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>No. Telepon</label>
                            <input type="text" name="customer_phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="3" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Lanjut Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5>Ringkasan Belanja</h5>
                    <hr>
                    @php $total = 0; @endphp
                    @foreach(session('cart', []) as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item['name'] }} ({{ $item['quantity'] }}x)</span>
                            <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                        @php $total += $item['price'] * $item['quantity']; @endphp
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Ongkir</span>
                        <span>Rp 10.000</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong>Rp {{ number_format($total + 10000, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection