@extends('layout.mastermember')

@section('title', 'Profil - FAR KOPI')

@section('content')

<div class="mb-4">

    <h4 class="font-weight-bold text-gray-800 mb-1">
        Profil 👤
    </h4>

    <p class="text-muted mb-0">
        Kelola informasi akun Anda.
    </p>

</div>


<!-- Profile Card -->

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body text-center p-4">

        <img
            src="{{ asset('img/far-kopi-logo.png') }}"
            alt="FAR KOPI"
            class="rounded-circle shadow-sm"
            style="
                width:90px;
                height:90px;
                object-fit:cover;
            "
        >

        <h5 class="font-weight-bold mt-3 mb-1">
            Budi Santoso
        </h5>

        <p class="text-muted mb-0">
            Member FAR KOPI
        </p>

        <span class="badge badge-primary mt-2">
            #M00125
        </span>

    </div>

</div>


<!-- Data Profile -->

<div class="card border-0 shadow-sm mb-3">

    <div class="card-body">

        <h6 class="font-weight-bold mb-4">
            Informasi Pribadi
        </h6>


        <!-- Nama -->

        <div class="form-group">

            <label class="small font-weight-bold">
                Nama Lengkap
            </label>

            <input
                type="text"
                class="form-control"
                value="Budi Santoso"
            >

        </div>


        <!-- Email -->

        <div class="form-group">

            <label class="small font-weight-bold">
                Email
            </label>

            <input
                type="email"
                class="form-control"
                value="budi@email.com"
            >

        </div>


        <!-- No HP -->

        <div class="form-group">

            <label class="small font-weight-bold">
                Nomor HP
            </label>

            <input
                type="text"
                class="form-control"
                value="081234567890"
            >

        </div>


        <!-- Alamat -->

        <div class="form-group">

            <label class="small font-weight-bold">
                Alamat
            </label>

            <textarea
                class="form-control"
                rows="3">Jl. Contoh No. 10</textarea>

        </div>


        <button class="btn btn-primary btn-block">

            <i class="fas fa-save mr-2"></i>

            Simpan Perubahan

        </button>

    </div>

</div>


<!-- Keamanan -->

<div class="card border-0 shadow-sm mb-3">

    <div class="card-body">

        <h6 class="font-weight-bold mb-3">
            Keamanan
        </h6>

        <a href="#"
           class="btn btn-light btn-block text-left">

            <i class="fas fa-lock mr-3 text-primary"></i>

            Ubah Password

            <i class="fas fa-chevron-right float-right mt-1"></i>

        </a>

    </div>

</div>


<!-- Logout -->

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <button
            class="btn btn-outline-danger btn-block">

            <i class="fas fa-sign-out-alt mr-2"></i>

            Logout

        </button>

    </div>

</div>

@endsection