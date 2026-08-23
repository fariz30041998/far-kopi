@extends('layout.mastermember')

@section('title', 'Member Card - FAR KOPI')

@section('content')

<div class="mb-4">

    <h4 class="font-weight-bold text-gray-800 mb-1">
        Kartu Member 💳
    </h4>

    <p class="text-muted mb-0">
        Kartu member digital FAR KOPI Anda.
    </p>

</div>


<!-- =========================
     MEMBER CARD
========================= -->

<div class="card border-0 shadow-lg mb-4"
     style="
        border-radius:22px;
        overflow:hidden;
        background:
        linear-gradient(135deg,#111827,#374151);
        color:white;
     ">

    <div class="card-body p-4">

        <!-- Header -->

        <div class="d-flex justify-content-between align-items-start">

            <div>

                <h4 class="font-weight-bold mb-0">
                    FAR KOPI
                </h4>

                <small>
                    MEMBER CARD
                </small>

            </div>

            <img
                src="{{ asset('img/far-kopi-logo.png') }}"
                alt="FAR KOPI"
                class="rounded-circle"
                style="
                    width:50px;
                    height:50px;
                    object-fit:cover;
                    background:white;
                "
            >

        </div>


        <!-- Chip -->

        <div class="mt-4">

            <i class="fas fa-microchip fa-2x"
               style="opacity:.8;"></i>

        </div>


        <!-- Member -->

        <div class="mt-4">

            <small style="opacity:.7;">
                MEMBER NAME
            </small>

            <h4 class="font-weight-bold mb-1">
                BUDI SANTOSO
            </h4>

            <small>
                #M00125
            </small>

        </div>


        <!-- Footer Card -->

        <div class="d-flex justify-content-between mt-4">

            <div>

                <small style="opacity:.7;">
                    POINT
                </small>

                <div class="font-weight-bold">
                    1.250
                </div>

            </div>


            <div class="text-right">

                <small style="opacity:.7;">
                    MEMBER SINCE
                </small>

                <div class="font-weight-bold">
                    2026
                </div>

            </div>

        </div>

    </div>

</div>


<!-- Informasi -->

<div class="card border-0 shadow-sm mb-3">

    <div class="card-body">

        <h6 class="font-weight-bold">
            <i class="fas fa-info-circle text-primary mr-2"></i>
            Informasi Member
        </h6>

        <hr>

        <div class="d-flex justify-content-between mb-3">

            <span class="text-muted">
                Nama
            </span>

            <strong>
                Budi Santoso
            </strong>

        </div>


        <div class="d-flex justify-content-between mb-3">

            <span class="text-muted">
                Member ID
            </span>

            <strong>
                #M00125
            </strong>

        </div>


        <div class="d-flex justify-content-between mb-3">

            <span class="text-muted">
                Total Poin
            </span>

            <strong class="text-primary">
                1.250
            </strong>

        </div>


        <div class="d-flex justify-content-between">

            <span class="text-muted">
                Status
            </span>

            <span class="badge badge-success">
                Aktif
            </span>

        </div>

    </div>

</div>


<!-- QR Code -->

<div class="card border-0 shadow-sm text-center">

    <div class="card-body">

        <h6 class="font-weight-bold">
            QR Member
        </h6>

        <p class="small text-muted">
            Tunjukkan QR ini saat melakukan transaksi.
        </p>

        <div class="py-3">

            <i class="fas fa-qrcode fa-6x text-dark"></i>

        </div>

        <small class="text-muted">
            #M00125
        </small>

    </div>

</div>

@endsection