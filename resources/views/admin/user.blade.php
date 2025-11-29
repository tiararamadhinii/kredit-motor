@extends('admin/templates/main')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Pengguna</h1>
                </div><!-- /.col -->
                <div class="col-sm-6 text-right">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addusermodal">
                        <i class="fas fa-user-plus"></i> Tambah Pengguna
                    </button>
                </div>
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="datatable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Username</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $i => $user)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $user['username'] }}</td>
                                            <td>{{ $user['name'] }}</td>
                                            <td>{{ $user['email'] }}</td>
                                            <td>
                                                @if ($user['role'] == 1)
                                                    Admin
                                                @elseif ($user['role'] == 2)
                                                    CEO
                                                @elseif ($user['role'] == 3)
                                                    Marketing
                                                @else
                                                    Customer
                                                @endif
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary m-1"
                                                    data-toggle="modal" data-target="#modalPassword{{ $user['id'] }}">
                                                    Ganti Password
                                                </button>
                                                <div class="modal fade" id="modalPassword{{ $user['id'] }}" tabindex="-1"
                                                    aria-labelledby="modalPasswordLabel{{ $user['id'] }}"
                                                    aria-hidden="true" data-backdrop="static">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form
                                                                action="{{ url('admin/user/updatepassword/' . $user['id']) }}"
                                                                method="POST" autocomplete="off">
                                                                @csrf
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="modalPasswordLabel{{ $user['id'] }}">Ganti
                                                                        Password - {{ $user['username'] }}</h5>
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal" aria-label="Close"
                                                                        onclick="document.querySelector('#modalPassword{{ $user['id'] }} form').reset()">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>

                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label>Password Baru</label>
                                                                        <input type="password" name="password"
                                                                            class="form-control" required
                                                                            autocomplete="new-password">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Konfirmasi Password</label>
                                                                        <input type="password" name="password_confirmation"
                                                                            class="form-control" required
                                                                            autocomplete="new-password">
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal"
                                                                        onclick="document.querySelector('#modalPassword{{ $user['id'] }} form').reset()">Batal</button>

                                                                    <button type="submit"
                                                                        class="btn btn-primary">Simpan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                <button class="btn btn-sm btn-warning m-1" data-toggle="modal"
                                                    data-target="#modalEditName{{ $user['id'] }}">
                                                    Edit
                                                </button>
                                                <div class="modal fade" id="modalEditName{{ $user['id'] }}"
                                                    tabindex="-1" aria-labelledby="modalEditNameLabel{{ $user['id'] }}"
                                                    aria-hidden="true" data-backdrop="static">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form
                                                                action="{{ url('admin/user/userupdate/' . $user['id']) }}"
                                                                method="POST" autocomplete="off">
                                                                @csrf
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="modalEditNameLabel{{ $user['id'] }}">Edit
                                                                        Nama - {{ $user['username'] }}</h5>
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal" aria-label="Close"
                                                                        onclick="this.closest('form').reset();">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label>Nama</label>
                                                                        <input type="text" name="name"
                                                                            class="form-control"
                                                                            value="{{ $user['name'] }}" required
                                                                            autocomplete="off">
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-dismiss="modal"
                                                                        onclick="this.closest('form').reset();">Batal</button>
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Simpan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                @if ($user['username'] != Auth::user()->username)
                                                    <a href="{{ url('admin/user/delete/' . $user['id']) }}"
                                                        class="btn btn-sm btn-danger m-1"
                                                        onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>

                                                    @if ($user['status'] == 1)
                                                        <a href="{{ url('admin/user/nonactivated/' . $user['id']) }}"
                                                            class="btn btn-sm btn-secondary m-1"
                                                            onclick="return confirm('Yakin ingin menonaktifkan user ini?')">Nonaktifkan</a>
                                                    @endif
                                                    @if ($user['status'] == 0)
                                                        <a href="{{ url('admin/user/activated/' . $user['id']) }}"
                                                            class="btn btn-sm btn-success m-1"
                                                            onclick="return confirm('Yakin ingin mengaktifkan user ini?')">Aktifkan</a>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->

    <!-- Modal Tambah User -->
    <div class="modal fade" id="addusermodal" tabindex="-1" aria-labelledby="addusermodalLabel" aria-hidden="true"
        data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('admin/user/store') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addusermodalLabel">Tambah User Baru</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            onclick="document.querySelector('#addusermodal form').reset()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Username</label>
                            <input name="username" type="text" class="form-control" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Nama</label>
                            <input name="name" type="text" class="form-control" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input name="email" type="email" class="form-control" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input name="password" type="password" class="form-control" required
                                autocomplete="new-password">
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" class="form-control" required autocomplete="off">
                                <option value="1">Admin</option>
                                <option value="2">CEO</option>
                                <option value="3">Marketing</option>
                                <option value="4">Customer</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            onclick="document.querySelector('#addusermodal form').reset()">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal menyimpan data',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonText: 'OK'
            });
        </script>
    @endif

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endsection
