@extends('marketing/templates/main')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Kendaraan</h1>
                </div><!-- /.col -->
                <div class="col-sm-6 text-right">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addvehiclemodal">
                        <i class="fas fa-user-plus"></i> Tambah Data Kendaraan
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
                                        <th>Brand</th>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>Deskripsi</th>
                                        <th>CC</th>
                                        <th>Harga Cash</th>
                                        <th>Minimal DP</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($vehicles as $i => $vehicle)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $vehicle->brand_name }}</td>
                                            <td>
                                                <img src="{{ asset('uploads/vehicles/' . $vehicle->pict) }}"
                                                    alt="{{ $vehicle->name }} Picture" style="height: 80px;">
                                            </td>
                                            <td>{{ $vehicle->name }}</td>
                                            <td>{{ $vehicle->description }}</td>
                                            <td>{{ $vehicle->cc }}</td>
                                            <td>{{ $vehicle->price }}</td>
                                            <td>{{ $vehicle->min_dp }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-warning m-1" data-toggle="modal"
                                                    data-target="#modalEditVehicle{{ $vehicle->id }}">
                                                    Edit
                                                </button>

                                                <div class="modal fade" id="modalEditVehicle{{ $vehicle->id }}"
                                                    tabindex="-1"
                                                    aria-labelledby="modalEditVehicleLabel{{ $vehicle->id }}"
                                                    aria-hidden="true" data-backdrop="static">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form
                                                                action="{{ url('marketing/vehicle/update/' . $vehicle->id) }}"
                                                                method="POST" enctype="multipart/form-data"
                                                                autocomplete="off">
                                                                @csrf
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title"
                                                                        id="modalEditVehicleLabel{{ $vehicle->id }}">
                                                                        Edit Kendaraan - {{ $vehicle->name }}
                                                                    </h5>
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal" aria-label="Close"
                                                                        onclick="this.closest('form').reset();">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="form-group">
                                                                        <label>Merek Kendaraan</label>
                                                                        <select name="id_brand" class="form-control"
                                                                            required>
                                                                            @foreach ($vehiclebrands as $brand)
                                                                                <option value="{{ $brand->id }}"
                                                                                    {{ $brand->id == $vehicle->id_brand ? 'selected' : '' }}>
                                                                                    {{ $brand->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Nama Kendaraan</label>
                                                                        <input type="text" name="name"
                                                                            class="form-control"
                                                                            value="{{ $vehicle->name }}" required>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Deskripsi</label>
                                                                        <textarea name="description" class="form-control" rows="3" required>{{ $vehicle->description }}</textarea>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>CC (Kapasitas Mesin)</label>
                                                                        <input name="cc" type="number"
                                                                            class="form-control"
                                                                            value="{{ $vehicle->cc }}" required>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Harga (Rp)</label>
                                                                        <input name="price" type="number"
                                                                            class="form-control"
                                                                            value="{{ $vehicle->price }}" required>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Minimal DP (Rp)</label>
                                                                        <input name="min_dp" type="number"
                                                                            class="form-control"
                                                                            value="{{ $vehicle->min_dp }}" required>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Gambar (PNG/JPG/JPEG/WEBP)</label><br>
                                                                        <img src="{{ asset('uploads/vehicles/' . $vehicle->pict) }}"
                                                                            alt="Foto" width="100">
                                                                        <input name="pict" type="file"
                                                                            class="form-control-file mt-2"
                                                                            accept=".png,.jpg,.jpeg,.webp">
                                                                        <small class="form-text text-muted">Biarkan kosong
                                                                            jika tidak ingin mengubah gambar.</small>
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

                                                <a href="{{ url('marketing/vehicle/delete/' . $vehicle->id) }}"
                                                    class="btn btn-sm btn-danger m-1"
                                                    onclick="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                                    Hapus
                                                </a>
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

    <div class="modal fade" id="addvehiclemodal" tabindex="-1" aria-labelledby="addvehiclemodalLabel" aria-hidden="true"
        data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ url('marketing/vehicle/store') }}" method="POST" autocomplete="off"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addvehiclemodalLabel">Tambah Data Kendaraan Baru</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                            onclick="document.querySelector('#addvehiclemodal form').reset()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Merek Kendaraan</label>
                            <select name="id_brand" class="form-control" required>
                                @foreach ($vehiclebrands as $brand)
                                    <option value="{{ $brand['id'] }}">{{ $brand['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nama Kendaraan</label>
                            <input name="name" type="text" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>CC (Kapasitas Mesin)</label>
                            <input name="cc" type="number" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input name="price" type="number" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Minimal DP (Rp)</label>
                            <input name="min_dp" type="number" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Gambar (PNG/JPG/JPEG/WEBP)</label>
                            <input name="pict" type="file" class="form-control-file"
                                accept=".png,.jpg,.jpeg,.webp" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"
                            onclick="document.querySelector('#addvehiclemodal form').reset()">Batal</button>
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
