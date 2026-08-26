@extends('layout.master')

@section('content')

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Rekap Transaksi
    </h1>

    {{-- FILTER TANGGAL --}}
    <div class="card shadow mb-4">

        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-primary">
                Filter Rekap
            </h6>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.rekap') }}" method="GET">

    <div class="form-row">

        <div class="col-md-4">

            <label>
                Dari Tanggal
            </label>

            <input
                type="date"
                name="tanggal_mulai"
                class="form-control"
                value="{{ request('tanggal_mulai') }}"
            >

        </div>


        <div class="col-md-4">

            <label>
                Sampai Tanggal
            </label>

            <input
                type="date"
                name="tanggal_selesai"
                class="form-control"
                value="{{ request('tanggal_selesai') }}"
            >

        </div>


        <div class="col-md-4 d-flex align-items-end">

            <button
                type="submit"
                class="btn btn-primary mr-2">

                <i class="fas fa-search"></i>
                Tampilkan

            </button>


            <a
                href="{{ route('admin.rekap') }}"
                class="btn btn-secondary">

                Reset

            </a>

        </div>

    </div>

</form>

        </div>

    </div>


    {{-- HASIL REKAP --}}
    <div class="row">

        {{-- JUMLAH TRANSAKSI --}}
        <div class="col-md-6 mb-4">

            <div class="card shadow border-left-primary">

                <div class="card-body">

                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Jumlah Transaksi
                    </div>

                    <div class="h4 mb-0 font-weight-bold text-gray-800">

                        {{ $jumlahTransaksi }}

                    </div>

                </div>

            </div>

        </div>


        {{-- TOTAL PENDAPATAN --}}
        <div class="col-md-6 mb-4">

            <div class="card shadow border-left-success">

                <div class="card-body">

                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Total Pendapatan
                    </div>

                    <div class="h4 mb-0 font-weight-bold text-gray-800">

                        Rp {{ number_format(
                            $totalPendapatan,
                            0,
                            ',',
                            '.'
                        ) }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection