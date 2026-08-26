@extends('layout.master')

@section('content')

<div class="container-fluid">

    {{-- =========================
         HEADER
    ========================== --}}
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800">
            Transaksi
        </h1>

        <button
            class="btn btn-primary mb-3"
            data-toggle="modal"
            data-target="#modalTambahTransaksi">

            <i class="fas fa-plus"></i>
            Tambah Transaksi

        </button>

    </div>


    {{-- =========================
         PESAN SUCCESS
    ========================== --}}
    @if (session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="fas fa-check-circle mr-2"></i>

            {{ session('success') }}

            <button
                type="button"
                class="close"
                data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif


    {{-- =========================
         PESAN ERROR
    ========================== --}}
    @if (session('error'))

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="fas fa-exclamation-circle mr-2"></i>

            {{ session('error') }}

            <button
                type="button"
                class="close"
                data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif


    {{-- =========================
         VALIDATION ERROR
    ========================== --}}
    @if ($errors->any())

        <div class="alert alert-danger">

            <strong>
                Terjadi kesalahan:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- =========================
         CARD DATA TRANSAKSI
    ========================== --}}
    <div class="card shadow mb-4">

        <div class="card-header py-3">

            <h6 class="m-0 font-weight-bold text-primary">
                Data Transaksi
            </h6>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table
                    class="table table-bordered table-hover"
                    width="100%"
                    cellspacing="0">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Invoice</th>

                            <th>Tanggal</th>

                            <th>Produk & Qty</th>

                            <th>Member</th>

                            <th>Total</th>

                            <th>Metode Pembayaran</th>

                            <th>Status</th>

                            <th>Kasir</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse ($transaksis as $transaksi)

                            <tr>

                                {{-- NO --}}
                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                {{-- INVOICE --}}
                                <td>

                                    <span class="font-weight-bold text-primary">

                                        {{ $transaksi->kode_transaksi }}

                                    </span>

                                </td>


                                {{-- TANGGAL --}}
                                <td>

                                    {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y') }}

                                </td>


                                {{-- PRODUK + QTY --}}
                                
                                <td>

                                    @forelse ($transaksi->detailTransaksi as $detail)
                                    

                                        @if ($detail->produk)

                                            <strong>
                                                {{ $detail->produk->nama }}
                                            </strong>

                                            <br>

                                            <small class="text-muted">

                                                Rp
                                                {{ number_format(
                                                    $detail->harga,
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }}

                                                ×

                                                {{ $detail->satuan }}

                                            </small>

                                        @else

                                            <span class="text-danger">
                                                Produk tidak ditemukan
                                            </span>

                                        @endif

                                        @if (!$loop->last)
                                            <hr class="my-1">
                                        @endif

                                    @empty

                                        <span class="text-danger">
                                            Tidak ada produk
                                        </span>

                                    @endforelse

                                </td>

                                {{-- MEMBER --}}
                                <td>

                                    @if ($transaksi->member)

                                        <strong>
                                            {{ $transaksi->member->nama }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">

                                            {{ $transaksi->member->no_hp }}

                                        </small>

                                    @else

                                        <span class="text-muted">

                                            Non-Member

                                        </span>

                                    @endif

                                </td>


                                {{-- TOTAL --}}
                                <td>

                                    <strong>

                                        Rp
                                        {{ number_format(
                                            $transaksi->total,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </strong>

                                </td>


                                {{-- PEMBAYARAN --}}
                                <td>

                                    @if ($transaksi->metode_pembayaran == 'Tunai')

                                        <span class="badge badge-success">

                                            <i class="fas fa-money-bill-wave mr-1"></i>

                                            Tunai

                                        </span>

                                    @elseif ($transaksi->metode_pembayaran == 'QRIS')

                                        <span class="badge badge-info">

                                            <i class="fas fa-qrcode mr-1"></i>

                                            QRIS

                                        </span>

                                    @elseif ($transaksi->metode_pembayaran == 'Debit')

                                        <span class="badge badge-primary">

                                            <i class="fas fa-credit-card mr-1"></i>

                                            Debit

                                        </span>

                                    @else

                                        <span class="badge badge-secondary">

                                            Belum diatur

                                        </span>

                                    @endif

                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @if ($transaksi->status == 'Lunas')

                                        <span class="badge badge-success">

                                            Lunas

                                        </span>

                                    @elseif ($transaksi->status == 'Pending')

                                        <span class="badge badge-warning">

                                            Pending

                                        </span>

                                    @elseif ($transaksi->status == 'Batal')

                                        <span class="badge badge-danger">

                                            Batal

                                        </span>

                                    @else

                                        <span class="badge badge-secondary">

                                            {{ $transaksi->status }}

                                        </span>

                                    @endif

                                </td>


                                {{-- KASIR --}}
                                <td>

                                    @if ($transaksi->kasir)

                                        <strong>

                                            {{ $transaksi->kasir->name }}

                                        </strong>

                                    @else

                                        <span class="text-muted">

                                            Belum tercatat

                                        </span>

                                    @endif

                                </td>


                                {{-- AKSI --}}
                                <td>

                                    <button
                                        type="button"
                                        class="btn btn-info btn-sm"
                                        title="Detail">

                                        <i class="fas fa-eye"></i>

                                    </button>


                                    <button
                                        type="button"
                                        class="btn btn-warning btn-sm"
                                        title="Edit">

                                        <i class="fas fa-edit"></i>

                                    </button>


                                    <form action="{{ route('admin.transaksi.destroy', $transaksi->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok akan dikembalikan.');">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm"
                                        title="Hapus">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="10"
                                    class="text-center">

                                    <i
                                        class="fas fa-receipt fa-2x text-gray-400 mb-2">
                                    </i>

                                    <br>

                                    Belum ada data transaksi

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>



{{-- =====================================================
     MODAL TAMBAH TRANSAKSI
===================================================== --}}

<div
    class="modal fade"
    id="modalTambahTransaksi"
    tabindex="-1"
    role="dialog"
    aria-labelledby="modalTambahTransaksiLabel"
    aria-hidden="true">

    <div
        class="modal-dialog modal-lg modal-dialog-centered"
        role="document">

        <div class="modal-content">


            {{-- HEADER MODAL --}}
            <div class="modal-header">

                <h5
                    class="modal-title font-weight-bold"
                    id="modalTambahTransaksiLabel">

                    <i class="fas fa-receipt mr-2 text-primary"></i>

                    Tambah Transaksi

                </h5>


                <button
                    type="button"
                    class="close"
                    data-dismiss="modal"
                    aria-label="Close">

                    <span aria-hidden="true">
                        &times;
                    </span>

                </button>

            </div>



            {{-- FORM --}}
            <form
                action="{{ route('admin.transaksi.store') }}"
                method="POST">

                @csrf

                <div class="modal-body">


                    {{-- TANGGAL --}}
                    <div class="form-group">

                        <label for="tanggal">
                            Tanggal
                        </label>

                        <input
                            type="date"
                            id="tanggal"
                            class="form-control"
                            value="{{ now()->format('Y-m-d') }}"
                            readonly>

                    </div>



                    {{-- MEMBER --}}
                    <div class="form-group">

                        <label for="member_id">

                            Member

                        </label>

                        <select
                            name="member_id"
                            id="member_id"
                            class="form-control">

                            <option value="">

                                -- Non-Member / Umum --

                            </option>


                            @foreach ($members as $member)

                                <option
                                    value="{{ $member->id }}">

                                    {{ $member->nama }}

                                    -
                                    {{ $member->no_hp }}

                                </option>

                            @endforeach

                        </select>

                        <small class="form-text text-muted">

                            Kosongkan jika pelanggan bukan member.

                        </small>

                    </div>



                    {{-- PRODUK --}}
<div class="form-group">

    <label>
        Pilih Produk
    </label>

    <div class="input-group">

        <select
            id="produk_id"
            class="form-control">

            <option value="">
                -- Pilih Produk --
            </option>

            @foreach ($produks as $produk)

                <option
                    value="{{ $produk->id }}"
                    data-nama="{{ $produk->nama }}"
                    data-harga="{{ $produk->harga }}"
                    data-stok="{{ $produk->stok }}">

                    {{ $produk->nama }}
                    -
                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    (Stok: {{ $produk->stok }})

                </option>

            @endforeach

        </select>

        <input
            type="number"
            id="jumlah_produk"
            class="form-control"
            min="1"
            placeholder="Qty">

        <div class="input-group-append">

            <button
                type="button"
                class="btn btn-primary"
                id="btnTambahProduk">

                <i class="fas fa-plus"></i>

            </button>

        </div>

    </div>

    <small
        id="infoStok"
        class="form-text text-muted">

        Pilih produk terlebih dahulu.

    </small>

</div>



<div class="table-responsive">

    <table class="table table-bordered">

        <thead>

            <tr>

                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody id="keranjang">

            <tr id="keranjangKosong">

                <td
                    colspan="5"
                    class="text-center text-muted">

                    Belum ada produk

                </td>

            </tr>

        </tbody>

    </table>

</div>


<div class="text-right mb-3">

    <h5>

        Total:

        <strong id="totalTransaksi">
            Rp 0
        </strong>

    </h5>

</div>


<div id="inputProduk"></div>


                  

                    {{-- METODE PEMBAYARAN --}}
                    <div class="form-group">

                        <label for="metode_pembayaran">

                            Metode Pembayaran

                        </label>

                        <select
                            name="metode_pembayaran"
                            id="metode_pembayaran"
                            class="form-control"
                            required>

                            <option value="">

                                -- Pilih Pembayaran --

                            </option>

                            <option value="Tunai">

                                Tunai

                            </option>

                            <option value="QRIS">

                                QRIS

                            </option>

                            <option value="Debit">

                                Debit

                            </option>

                        </select>

                    </div>


                </div>



                {{-- FOOTER MODAL --}}
                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        Batal

                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-save mr-1"></i>

                        Simpan Transaksi

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>



{{-- =====================================================
     JAVASCRIPT
===================================================== --}}

<script>



document.addEventListener('DOMContentLoaded', function () {

    const produkSelect =
        document.getElementById('produk_id');

    const jumlahInput =
        document.getElementById('jumlah_produk');

    const btnTambah =
        document.getElementById('btnTambahProduk');

    const keranjang =
        document.getElementById('keranjang');

    const inputProduk =
        document.getElementById('inputProduk');

    const totalTransaksi =
        document.getElementById('totalTransaksi');

    const infoStok =
        document.getElementById('infoStok');


    let keranjangData = [];


    // ==========================================
    // PILIH PRODUK
    // ==========================================

    produkSelect.addEventListener('change', function () {

        const option =
            this.options[this.selectedIndex];

        const stok =
            parseInt(
                option.dataset.stok
            ) || 0;

        if (stok > 0) {

            infoStok.textContent =
                'Stok tersedia: ' + stok;

            infoStok.className =
                'form-text text-success';

        } else {

            infoStok.textContent =
                'Stok habis.';

            infoStok.className =
                'form-text text-danger';

        }

    });


    // ==========================================
    // TAMBAH PRODUK
    // ==========================================

    btnTambah.addEventListener('click', function () {

        const option =
            produkSelect.options[
                produkSelect.selectedIndex
            ];

        const produkId =
            produkSelect.value;

        const jumlah =
            parseInt(jumlahInput.value);

        if (!produkId) {

            alert('Pilih produk terlebih dahulu.');

            return;

        }

        if (!jumlah || jumlah < 1) {

            alert('Masukkan jumlah produk.');

            return;

        }


        const nama =
            option.dataset.nama;

        const harga =
            parseFloat(option.dataset.harga);

        const stok =
            parseInt(option.dataset.stok);


        // Cek stok
        if (jumlah > stok) {

            alert(
                'Jumlah melebihi stok tersedia.'
            );

            return;

        }


        // Cek apakah produk sudah ada
        const produkLama =
            keranjangData.find(
                item => item.id == produkId
            );


        if (produkLama) {

            if (
                produkLama.jumlah + jumlah >
                stok
            ) {

                alert(
                    'Jumlah produk melebihi stok.'
                );

                return;

            }

            produkLama.jumlah += jumlah;

        } else {

            keranjangData.push({

                id: produkId,

                nama: nama,

                harga: harga,

                jumlah: jumlah

            });

        }


        renderKeranjang();


        produkSelect.value = '';

        jumlahInput.value = '';

        infoStok.textContent =
            'Pilih produk terlebih dahulu.';

        infoStok.className =
            'form-text text-muted';

    });


    // ==========================================
    // TAMPILKAN KERANJANG
    // ==========================================

    function renderKeranjang() {

        keranjang.innerHTML = '';

        inputProduk.innerHTML = '';

        let total = 0;


        if (keranjangData.length === 0) {

            keranjang.innerHTML = `

                <tr>

                    <td
                        colspan="5"
                        class="text-center text-muted">

                        Belum ada produk

                    </td>

                </tr>

            `;

            totalTransaksi.textContent =
                'Rp 0';

            return;

        }


        keranjangData.forEach(
            function (item, index) {

                const subtotal =
                    item.harga *
                    item.jumlah;

                total += subtotal;


                keranjang.innerHTML += `

                    <tr>

                        <td>
                            ${item.nama}
                        </td>

                        <td>
                            Rp ${formatRupiah(item.harga)}
                        </td>

                        <td>
                            ${item.jumlah}
                        </td>

                        <td>
                            Rp ${formatRupiah(subtotal)}
                        </td>

                        <td>

                            <button
                                type="button"
                                class="btn btn-danger btn-sm"
                                onclick="hapusProduk(${index})">

                                <i class="fas fa-trash"></i>

                            </button>

                        </td>

                    </tr>

                `;


                inputProduk.innerHTML += `

                    <input
                        type="hidden"
                        name="produk_id[]"
                        value="${item.id}">

                    <input
                        type="hidden"
                        name="satuan[]"
                        value="${item.jumlah}">

                `;

            }
        );


        totalTransaksi.textContent =
            'Rp ' + formatRupiah(total);

    }


    // ==========================================
    // HAPUS PRODUK
    // ==========================================

    window.hapusProduk = function (index) {

        keranjangData.splice(index, 1);

        renderKeranjang();

    };


    // ==========================================
    // FORMAT RUPIAH
    // ==========================================

    function formatRupiah(angka) {

        return new Intl.NumberFormat(
            'id-ID'
        ).format(angka);

    }

});

</script>

@endsection