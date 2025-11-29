@extends('marketing/templates/main')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Merek Kendaraan</h1>
                </div><!-- /.col -->
                <div class="col-sm-6 text-right">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addvehiclebrandmodal">
                        <i class="fas fa-user-plus"></i> Tambah Merek Kendaraan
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
                                        <th>Logo</th>
                                        <th>Nama</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($vehiclebrands as $i => $vehiclebrand)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>
                                                <img src="{{ asset('uploads/vehiclebrands/' . $vehiclebrand->logo) }}"
                                                    alt="{{ $vehiclebrand->name }} Logo" style="height: 80px;">
                                            </td>
                                            <td>{{ $vehiclebrand['name'] }}</td>
                                            <td>
                                                <a href="{{ url('marketing/vehiclebrand/delete/' . $vehiclebrand['id']) }}"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin ingin menghapus merek kendaraan ini?')">Hapus</a>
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

    <div class="modal fade" id="addvehiclebrandmodal" tabindex="-1" aria-labelledby="addvehiclebrandmodalLabel"
        aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('marketing/vehiclebrand/store') }}" method="POST" autocomplete="off"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addvehiclebrandmodalLabel">Tambah Merek Kendaraan Baru</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            onclick="document.querySelector('#addvehiclebrandmodal form').reset()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama</label>
                            <input name="name" type="text" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Gambar (PNG/JPG/JPEG/WEBP)</label>
                            <input name="logo" type="file" class="form-control-file" accept=".png,.jpg,.jpeg,.webp"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            onclick="document.querySelector('#addvehiclebrandmodal form').reset()">Batal</button>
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
