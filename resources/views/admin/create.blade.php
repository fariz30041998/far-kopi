@extends('layout.master')

@section('content')

<div class="container">

    <h4 class="font-weight-bold mb-4">
        Tambah Member
    </h4>

    <form action="#" method="POST">

        @csrf

        <div class="form-group">

            <label>Nama Member</label>

            <input
                type="text"
                name="nama"
                class="form-control"
                placeholder="Masukkan nama"
            >

        </div>


        <div class="form-group">

            <label>No HP</label>

            <input
                type="text"
                name="no_hp"
                class="form-control"
                placeholder="Masukkan nomor HP"
            >

        </div>


        <button type="submit"
                class="btn btn-primary">

            Simpan

        </button>

    </form>

</div>

@endsection