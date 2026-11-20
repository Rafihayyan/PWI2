@extends('layouts.master')

@section('content')
<h1>Detail Produk</h1>
<hr>

<div class="card mb-3" style="max-width: 720px;">
    <div class="row g-0">
        <div class="col-md-5">
            <img src="https://placehold.co/400" class="img-fluid rounded-start h-100 object-fit-cover" alt="{{ $detail_produk->name_product }}">
        </div>
        <div class="col-md-7">
            <div class="card-body">
                <h4 class="card-title fw-bold text-primary">{{ $detail_produk->name_product }}</h4>
                <h5 class="text-success fw-semibold">Rp. {{ number_format($detail_produk->price_product, 0, ',', '.') }}</h5>
                <hr>
                <p class="card-text mb-1">
                    <strong>Stok:</strong> {{ $detail_produk->stock_product }} pcs
                </p>
                <p class="card-text mb-2">
                    <strong>Tipe Saus:</strong> {{ $detail_produk->desc_product }}
                </p>
                <p class="card-text">
                    <small class="text-muted">Terakhir diperbarui: {{ $detail_produk->updated_at ? $detail_produk->updated_at->format('d M Y H:i') : '-' }}</small>
                </p>
                <a href="/product" class="btn btn-primary mt-2">Kembali ke product</a>
            </div>
        </div>
    </div>
</div>
@endsection
