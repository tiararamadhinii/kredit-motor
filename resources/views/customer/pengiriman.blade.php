@extends('marketing/templates/main')

@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Pengiriman</h1>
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
                                            <th>#</th>
                                            <th>Nama Pengaju Kredit</th>
                                            <th>NIK</th>
                                            <th>ID Pengiriman</th>
                                            <th>No Invoice</th>
                                            <th>Status Kirim</th>
                                            <th>Tanggal Kirim</th>
                                            <th>Tanggal Tiba</th>
                                            <th>Nama Kurir</th>
                                            <th>Telepon Kurir</th>
                                            <th>Keterangan</th>
                                            <th>Bukti Foto</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($pengirimen as $index => $pengiriman)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $pengiriman->creditApplication->name ?? '-' }}</td>
                                                <td>{{ $pengiriman->creditApplication->nik ?? '-' }}</td>
                                                <td>{{ $pengiriman->id }}</td>
                                                <td>{{ $pengiriman->no_invoice }}</td>
                                                <td>
                                                    @php
                                                        $status = strtolower($pengiriman->status_kirim);
                                                    @endphp
                                                    @if($status == 'pending')
                                                        <span class="badge badge-warning">{{ $pengiriman->status_kirim }}</span>
                                                    @elseif($status == 'dikirim' || $status == 'on delivery')
                                                        <span class="badge badge-info">{{ $pengiriman->status_kirim }}</span>
                                                    @elseif($status == 'sampai' || $status == 'delivered')
                                                        <span class="badge badge-success">{{ $pengiriman->status_kirim }}</span>
                                                    @else
                                                        <span class="badge badge-secondary">{{ $pengiriman->status_kirim }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $pengiriman->tgl_kirim ?? '-' }}</td>
                                                <td>{{ $pengiriman->tgl_tiba ?? '-' }}</td>
                                                <td>{{ $pengiriman->nama_kurir ?? '-' }}</td>
                                                <td>{{ $pengiriman->telpon_kurir ?? '-' }}</td>
                                                <td>{{ $pengiriman->keterangan ?? '-' }}</td>
                                                <td>
                                                @if ($pengiriman->bukti_foto)
                                                    <img src="{{ asset('uploads/pengiriman/' . $pengiriman->bukti_foto) }}" style="height: 80px;">
                                                @else
                                                    -
                                                @endif
                                                <td>
                                                    <form action="{{ route('pengiriman.tiba', $pengiriman->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success"
                                                            onclick="return confirm('Apakah Anda yakin pesanan telah tiba?')">Pesanan Tiba</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12" class="text-center">Tidak ada data pengiriman.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div> <!-- /.table-responsive -->
                        </div> <!-- /.card-body -->
                    </div> <!-- /.card -->
                </div> <!-- /.col-12 -->
            </div> <!-- /.row -->
        </div> <!-- /.container-fluid -->
    </section>
</div>
@endsection
