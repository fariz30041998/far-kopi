@extends('layout.mastermember')

@section('title', 'Dashboard Member - FAR KOPI')

@section('content')

<!-- Greeting -->

<div class="mb-4">

    <small class="text-muted">
        Selamat datang kembali 👋
    </small>

    <h4 class="font-weight-bold text-gray-800 mb-1">
        Budi Santoso
    </h4>

    <p class="text-muted mb-0">
        Yuk kumpulkan lebih banyak poin!
    </p>

</div>


<!-- =========================
     POINT CARD
========================= -->

<div class="card border-0 shadow-sm mb-4"
     style="
        border-radius:18px;
        background:linear-gradient(135deg,#4e73df,#224abe);
        color:white;
     ">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between">

            <div>

                <small>
                    POIN ANDA
                </small>

                <h1 class="font-weight-bold mb-0">
                    1.250
                </h1>

                <small>
                    Point tersedia
                </small>

            </div>

            <div>

                <i class="fas fa-star fa-2x"></i>

            </div>

        </div>


        <button
            class="btn btn-light btn-block mt-4 font-weight-bold">

            <i class="fas fa-gift mr-2"></i>

            Redeem Poin

        </button>

    </div>

</div>


<!-- =========================
     MEMBER CARD
========================= -->

<h6 class="font-weight-bold text-gray-800 mb-3">

    Kartu Member

</h6>


<div class="card border-0 shadow-sm mb-4"
     style="
        border-radius:18px;
        background:linear-gradient(135deg,#171717,#414141);
        color:white;
     ">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between">

            <div>

                <h5 class="font-weight-bold mb-0">
                    FAR KOPI
                </h5>

                <small>
                    MEMBER CARD
                </small>

            </div>

            <i class="fas fa-coffee fa-2x"></i>

        </div>


        <div class="mt-5">

            <small>
                MEMBER
            </small>

            <h5 class="font-weight-bold mb-1">
                BUDI SANTOSO
            </h5>

            <small>
                #M00125
            </small>

        </div>


        <div class="d-flex justify-content-between mt-4">

            <div>

                <small>
                    POINT
                </small>

                <div class="font-weight-bold">
                    1.250
                </div>

            </div>


            <div>

                <small>
                    MEMBER SINCE
                </small>

                <div class="font-weight-bold">
                    2026
                </div>

            </div>

        </div>

    </div>

</div>


<!-- =========================
     REWARD
========================= -->

<div class="d-flex justify-content-between align-items-center mb-3">

    <h6 class="font-weight-bold mb-0">
        Reward
    </h6>

    <a href="#" class="small">
        Lihat semua
    </a>

</div>


<div class="row">


    <!-- Reward 1 -->

    <div class="col-6 mb-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body text-center p-3">

                <i class="fas fa-coffee fa-2x text-primary mb-3"></i>

                <h6 class="font-weight-bold">
                    Gratis Kopi
                </h6>

                <small class="text-muted d-block mb-3">
                    500 Poin
                </small>

                <button
                    class="btn btn-primary btn-sm btn-block">

                    Redeem

                </button>

            </div>

        </div>

    </div>


    <!-- Reward 2 -->

    <div class="col-6 mb-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body text-center p-3">

                <i class="fas fa-ticket-alt fa-2x text-success mb-3"></i>

                <h6 class="font-weight-bold">
                    Voucher
                </h6>

                <small class="text-muted d-block mb-3">
                    1.500 Poin
                </small>

                <button
                    class="btn btn-success btn-sm btn-block">

                    Redeem

                </button>

            </div>

        </div>

    </div>

</div>


<!-- =========================
     INFO
========================= -->

<div class="alert alert-light border-0 shadow-sm mt-2">

    <div class="d-flex">

        <i class="fas fa-info-circle text-primary mr-3 mt-1"></i>

        <small>

            Setiap transaksi di FAR KOPI akan
            memberikan poin yang dapat ditukarkan
            dengan berbagai reward menarik.

        </small>

    </div>

</div>

@endsection