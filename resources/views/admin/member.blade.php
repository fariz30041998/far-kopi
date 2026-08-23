@extends('layout.master')

@section('content')

<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="h3 mb-1 text-gray-800">
                Data Member
            </h1>

            <p class="text-muted mb-0">
                Kelola data member FAR KOPI
            </p>
        </div>


        <!-- Tombol Tambah -->
        <button
            type="button"
            class="btn btn-primary"
            data-toggle="modal"
            data-target="#tambahMemberModal">

            <i class="fas fa-plus mr-1"></i>

            Tambah Member

        </button>

    </div>


    <!-- Card Data Member -->

    <div class="card shadow mb-4">

        <div class="card-header py-3">

            <h6 class="m-0 font-weight-bold text-primary">
                Daftar Member
            </h6>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead>

                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Poin</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>


                    <tbody>
                    @forelse($members as $member)

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $member->nama }}</td>
                            <td>{{ $member->no_hp }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->point }}</td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data member
                            </td>
                        </tr>
                     @endforelse
                                <button
                                    class="btn btn-sm btn-warning">

                                    <i class="fas fa-edit"></i>

                                </button>


                                <button
                                    class="btn btn-sm btn-danger">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- ================================================= -->
<!-- MODAL TAMBAH MEMBER -->
<!-- ================================================= -->

<div class="modal fade"
     id="tambahMemberModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="tambahMemberModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">

        <div class="modal-content">


            <!-- Header Modal -->

            <div class="modal-header">

                <h5 class="modal-title font-weight-bold"
                    id="tambahMemberModalLabel">

                    <i class="fas fa-user-plus mr-2 text-primary"></i>

                    Tambah Member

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


            <!-- Form -->

            <form
                action="{{ route('admin.member.store') }}"
                method="POST">

                @csrf


                <div class="modal-body">

                    <!-- Nama -->

                    <div class="form-group">

                        <label>
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            required>

                    </div>


                    <!-- No HP -->

                    <div class="form-group">

                        <label>
                            Nomor HP
                        </label>

                        <input
                            type="text"
                            name="no_hp"
                            class="form-control"
                            placeholder="Masukkan nomor HP"
                            required>

                    </div>


                    <!-- Email -->

                    <div class="form-group">

                        <label>
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email">

                    </div>


                    <!-- Alamat -->

                    <div class="form-group">

                        <label>
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan alamat"></textarea>

                    </div>

                </div>


                <!-- Footer -->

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

                        Simpan Member

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection