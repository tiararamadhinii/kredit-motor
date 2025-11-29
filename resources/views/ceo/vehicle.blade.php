@extends('ceo/templates/main')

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
@endsection
