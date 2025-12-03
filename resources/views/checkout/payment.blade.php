@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center">
                <div class="card-body">
                    <h3>Pembayaran</h3>
                    <p>Order Number: <strong>{{ $order->order_number }}</strong></p>
                    <p>Total: <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></p>
                    
                    <button id="pay-button" class="btn btn-success btn-lg">
                        Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                window.location.href = '/payment/success?order_id={{ $order->order_number }}';
            },
            onPending: function(result) {
                window.location.href = '/payment/pending?order_id={{ $order->order_number }}';
            },
            onError: function(result) {
                alert('Pembayaran gagal!');
            },
            onClose: function() {
                alert('Anda menutup popup tanpa menyelesaikan pembayaran');
            }
        });
    });
</script>
@endpush
@endsection