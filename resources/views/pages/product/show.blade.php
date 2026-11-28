@extends('layouts.master')

@section('content')
<h1>Daftar produk kami</h1>
<hr>
<a href="/product/addProduct" class="btn btn-primary mb-3">Tambah Data</a>
@if (session('message'))
<div class="alert alert-success">{{session('message')}}</div>
@endif
<div class="card">
    <div class="card-header">
        Produk Kami
    </div>
    <div class="alert alert-primary">
        <b>Nama Toko : </b> {{$data_toko['nama_toko']}}
        <br>
        <b>Alamat Toko : </b> {{$data_toko['alamat_toko']}}
        <br>
        <b>Status Toko : </b> {{$data_toko['status_toko']}}
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Produk</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_produk as $item)
                <tr>
                    <th scope="row">{{($data_produk->perPage() * ($data_produk->currentPage()-1)) +
                        $loop->iteration}}</th>
                    <td>{{$item->name_product}}</td>
                    <td>{{$item->stock_product}}</td>
                    <td>Rp. {{number_format($item->price_product, 0, ',', '.')}}</td>
                    <td>{{$item->desc_product}}</td>
                    <td>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#hapus{{$item->id_product}}">Hapus</button>
                        <a href="/product/{{$item->id_product}}/edit" class="btn btn-warning">Edit</a>
                        <a href="/product/{{$item->id_product}}" class="btn btn-info">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div>
            {{ $data_produk->links('pagination::bootstrap-5') }}
            <p class="mt-2 text-muted">
                Halaman: {{ $data_produk->currentPage() }} |
                Jumlah Data: {{ $data_produk->total() }} |
                Data Per Halaman: {{ $data_produk->perPage() }}
            </p>
        </div>
    </div>
</div>

{{-- Modal Konfirmasi Hapus untuk setiap produk --}}
@foreach ($data_produk as $item)
<div class="modal fade" id="hapus{{$item->id_product}}" tabindex="-1" aria-labelledby="modalLabel{{$item->id_product}}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger fw-bold" id="modalLabel{{$item->id_product}}">KONFIRMASI ULANG !!!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus produk <strong>{{$item->name_product}}</strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="/product/{{$item->id_product}}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
