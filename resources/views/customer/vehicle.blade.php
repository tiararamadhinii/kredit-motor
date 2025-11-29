@extends('customer/templates/main')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Kendaraan</h1>
                </div><!-- /.col -->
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
                                            <td>
                                                <a href="javascript:void(0)" data-toggle="modal"
                                                    data-target="#descModal{{ $vehicle->id }}">
                                                    <i class="fas fa-eye"></i> Lihat Deskripsi
                                                </a>
                                            </td>
                                            <td>{{ $vehicle->cc }}</td>
                                            <td>{{ $vehicle->price }}</td>
                                            <td>{{ $vehicle->min_dp }}</td>
                                            <td>
                                                <a href="{{ url('customer/creditrequest/form/' . $vehicle->id) }}"
                                                    class="btn btn-sm btn-success">
                                                    Ajukan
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

    @foreach ($vehicles as $vehicle)
    <!-- Modal Deskripsi untuk masing-masing kendaraan -->
    <div class="modal fade" id="descModal{{ $vehicle->id }}" tabindex="-1" role="dialog"
        aria-labelledby="descModalLabel{{ $vehicle->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="descModalLabel{{ $vehicle->id }}">
                        Deskripsi - {{ $vehicle->name }}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{ $vehicle->description }}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endforeach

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
