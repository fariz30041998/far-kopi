@extends('layout.master')

@section('content')

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800">
            Rekap
        </h1>

        <button class="btn btn-primary btn-sm">
            <i class="fas fa-print fa-sm"></i>
            Cetak Rekap
        </button>

    </div>

    <!-- Filter -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Filter Rekap
            </h6>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4">
                    <label>Tanggal Mulai</label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>Tanggal Akhir</label>
                    <input type="date" class="form-control">
                </div>

                <div class="col-md-4">
                    <label>&nbsp;</label>
                    <button class="btn btn-primary form-control">
                        <i class="fas fa-search"></i>
                        Tampilkan
                    </button>
                </div>

            </div>

        </div>

    </div>

    <!-- Ringkasan -->
    <div class="row">

        <div class="col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Transaksi
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        0
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Total Pendapatan
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp 0
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabel Rekap -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Rekap Transaksi
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jumlah Transaksi</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>-</td>
                            <td>0</td>
                            <td>Rp 0</td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection