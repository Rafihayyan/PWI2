@extends('layouts.master')

@section('content')
<h1>Daftar Kategori Produk</h1>
<hr>

@if (session('message'))
<div class="alert alert-success">{{session('message')}}</div>
@endif

<div class="card">
    <div class="card-header">
        Kategori Produk
    </div>
    <div class="card-body">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th scope="col" style="width: 80px;">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategori as $item)
                <tr>
                    <th scope="row">{{($kategori->perPage() * ($kategori->currentPage() - 1)) + $loop->iteration}}</th>
                    <td>{{$item->category_name}}</td>
                    <td>{{$item->description}}</td>
                    <td>
                        <button type="button" class="btn btn-warning">Edit</button>
                        <button type="button" class="btn btn-danger">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Data yang anda cari tidak ada</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div>
            {{ $kategori->links('pagination::bootstrap-5') }}
            <p class="mt-2 text-muted">
                Halaman: {{ $kategori->currentPage() }} <br>
                Jumlah Data: {{ $kategori->total() }} <br>
                Data Per Halaman: {{ $kategori->perPage() }}
            </p>
        </div>
    </div>
</div>
@endsection
