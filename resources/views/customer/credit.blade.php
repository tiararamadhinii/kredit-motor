@extends('customer/templates/main')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Kredit Saya</h1>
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
                            <div class="table-responsive">
                                <table id="datatable" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Status</th>
                                            <th>Bulan Bejalan</th>
                                            <th>Sisa Kredit</th>
                                            <th>Catatan</th>
                                            <th>Penanggung Jawab</th>
                                            <th>NIK</th>
                                            <th>Nama Pengaju</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Alamat</th>
                                            <th>Telepon</th>
                                            <th>Email</th>
                                            <th>Pekerjaan</th>
                                            <th>Perusahaan</th>
                                            <th>Pendapatan Per Bulan</th>
                                            <th>Foto Kendaraan</th>
                                            <th>Nama Kendaraan</th>
                                            <th>Merek Kendaraan</th>
                                            <th>CC Kendaraan</th>
                                            <th>Harga Kendaraan</th>
                                            <th>DP</th>
                                            <th>Tenor</th>
                                            <th>Angsuran Per Bulan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($requests as $i => $item)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>
                                                    @switch($item->status)
                                                        @case('Approved')
                                                            <span class="badge badge-primary">Sedang Berjalan</span>
                                                        @break

                                                        @case('Success')
                                                            <span class="badge badge-success">Selesai</span>
                                                        @break

                                                        @case('Stopped')
                                                            <span class="badge badge-danger">Gagal</span>
                                                        @break
                                                    @endswitch
                                                </td>
                                                <td>{{ $item->month_progress . '/' . $item->tenor }}</td>
                                                <td>Rp {{ number_format($item->remaining_credit, 0, ',', '.') }}</td>
                                                <td>{{ $item->note ?? '-' }}</td>
                                                <td>{{ $item->approved_by_name }}</td>
                                                <td>{{ $item->nik }}</td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->birthdate }}</td>
                                                <td>{{ $item->address }}</td>
                                                <td>{{ $item->phone }}</td>
                                                <td>{{ $item->email }}</td>
                                                <td>{{ $item->job }}</td>
                                                <td>{{ $item->company_name }}</td>
                                                <td>Rp {{ number_format($item->salary, 0, ',', '.') }}</td>
                                                <td>
                                                    <img src="{{ asset('uploads/vehicles/' . $item->vehicle_pict) }}"
                                                        alt="{{ $item->vehicle_name }} Picture" style="height: 80px;">
                                                </td>
                                                <td>{{ $item->vehicle_name }}</td>
                                                <td>{{ $item->brand_name }}</td>
                                                <td>{{ $item->cc }}</td>
                                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                                <td>Rp {{ number_format($item->dp, 0, ',', '.') }}</td>
                                                <td>{{ $item->tenor }} bulan</td>
                                                <td>Rp {{ number_format($item->installment_per_month, 0, ',', '.') }}</td>
                                            </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="21" class="text-center">Belum ada data kredit.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>

                                    </table>
                                </div>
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
