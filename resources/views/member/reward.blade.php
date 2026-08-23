@extends('layout.mastermember')

@section('title', 'Reward - FAR KOPI')

@section('content')

<div class="mb-4">

    <h4 class="font-weight-bold text-gray-800 mb-1">
        Reward 🎁
    </h4>

    <p class="text-muted mb-0">
        Tukarkan poinmu dengan berbagai hadiah menarik.
    </p>

</div>


<!-- Poin Member -->

<div class="card border-0 shadow-sm mb-4"
     style="
        border-radius:18px;
        background:linear-gradient(135deg,#4e73df,#224abe);
        color:white;
     ">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <small>
                    POIN ANDA
                </small>

                <h2 class="font-weight-bold mb-0">
                    1.250
                </h2>

            </div>

            <i class="fas fa-star fa-2x"></i>

        </div>

    </div>

</div>


<!-- Reward -->

<h6 class="font-weight-bold text-gray-800 mb-3">
    Pilih Reward
</h6>


<div class="row">

    <!-- Reward 1 -->

    <div class="col-6 mb-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body text-center p-3">

                <div class="mb-3">
                    <i class="fas fa-coffee fa-3x text-primary"></i>
                </div>

                <h6 class="font-weight-bold">
                    Gratis Kopi
                </h6>

                <p class="small text-muted">
                    1 Kopi Gratis
                </p>

                <span class="badge badge-primary mb-3">
                    500 Poin
                </span>

                <button
                    class="btn btn-primary btn-sm btn-block"
                    data-toggle="modal"
                    data-target="#redeemModal">

                    Redeem

                </button>

            </div>

        </div>

    </div>


    <!-- Reward 2 -->

    <div class="col-6 mb-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body text-center p-3">

                <div class="mb-3">
                    <i class="fas fa-cookie-bite fa-3x text-warning"></i>
                </div>

                <h6 class="font-weight-bold">
                    Gratis Snack
                </h6>

                <p class="small text-muted">
                    1 Snack Gratis
                </p>

                <span class="badge badge-warning mb-3">
                    750 Poin
                </span>

                <button
                    class="btn btn-warning btn-sm btn-block text-white"
                    data-toggle="modal"
                    data-target="#redeemModal">

                    Redeem

                </button>

            </div>

        </div>

    </div>


    <!-- Reward 3 -->

    <div class="col-6 mb-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body text-center p-3">

                <div class="mb-3">
                    <i class="fas fa-ticket-alt fa-3x text-success"></i>
                </div>

                <h6 class="font-weight-bold">
                    Voucher
                </h6>

                <p class="small text-muted">
                    Voucher Rp20.000
                </p>

                <span class="badge badge-success mb-3">
                    1.500 Poin
                </span>

                <button
                    class="btn btn-success btn-sm btn-block"
                    data-toggle="modal"
                    data-target="#redeemModal">

                    Redeem

                </button>

            </div>

        </div>

    </div>


    <!-- Reward 4 -->

    <div class="col-6 mb-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body text-center p-3">

                <div class="mb-3">
                    <i class="fas fa-crown fa-3x text-warning"></i>
                </div>

                <h6 class="font-weight-bold">
                    Premium Reward
                </h6>

                <p class="small text-muted">
                    Special Member
                </p>

                <span class="badge badge-dark mb-3">
                    2.500 Poin
                </span>

                <button
                    class="btn btn-dark btn-sm btn-block"
                    data-toggle="modal"
                    data-target="#redeemModal">

                    Redeem

                </button>

            </div>

        </div>

    </div>

</div>


<!-- Modal -->

<div class="modal fade"
     id="redeemModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title font-weight-bold">
                    Konfirmasi Redeem
                </h5>

                <button
                    type="button"
                    class="close"
                    data-dismiss="modal">

                    <span>&times;</span>

                </button>

            </div>

            <div class="modal-body text-center">

                <i class="fas fa-gift fa-4x text-primary mb-3"></i>

                <h5 class="font-weight-bold">
                    Gratis Kopi
                </h5>

                <p class="text-muted">
                    Tukarkan 500 poin untuk reward ini?
                </p>

                <div class="alert alert-info">

                    Poin saat ini:
                    <strong>1.250</strong>

                </div>

            </div>

            <div class="modal-footer">

                <button
                    class="btn btn-secondary"
                    data-dismiss="modal">

                    Batal

                </button>

                <button class="btn btn-primary">

                    <i class="fas fa-check mr-1"></i>

                    Konfirmasi

                </button>

            </div>

        </div>

    </div>

</div>

@endsection