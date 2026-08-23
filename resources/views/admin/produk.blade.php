@extends('layout.master')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Data Produk
    </h1>
    <button class="btn btn-primary mb-3"
        data-toggle="modal"
        data-target="#modalTambahProduk">
    <i class="fas fa-plus"></i>
    Tambah Produk
    </button>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($produks as $produk)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $produk->nama }}</td>
                            <td>
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </td>
                            <td>{{ $produk->stok }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada data produk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
<div class="modal fade" id="modalTambahProduk" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Tambah Produk
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <form action="{{ route('admin.produk.store') }}" method="POST">

                @csrf

                <div class="modal-body">

                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Harga</label>
                        <input type="number"
                               name="harga"
                               class="form-control"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number"
                               name="stok"
                               class="form-control"
                               value=""
                               required>
                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

        </div>

    </div>

</div>

@endsection