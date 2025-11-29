@extends('marketing/templates/main')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data Pengajuan Kredit</h1>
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
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($requests as $i => $item)
                                            <tr>
                                                <td>{{ $i + 1 }}</td>
                                                <td>
                                                    @switch($item->status)
                                                        @case('Pending')
                                                            <span class="badge badge-primary">Pending</span>
                                                        @break

                                                        @case('Rejected')
                                                            <span class="badge badge-danger">Ditolak</span>
                                                        @break
                                                    @endswitch
                                                </td>
                                                <td>{{ $item->note ?? '-' }}</td>
                                                <td>{{ $item->approved_by_name ?? '-' }}</td>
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
                                                <td>
                                                    @if ($item->status == 'Pending')
                                                        <a href="{{ url('marketing/creditrequest/approve/' . $item->id) }}"
                                                            onclick="return confirm('Yakin ingin menyetujui pengajuan ini?')"
                                                            class="btn btn-sm btn-success m-1">
                                                            Setuju
                                                        </a>
                                                        <button class="btn btn-sm btn-danger m-1" data-toggle="modal"
                                                            data-target="#rejectModal{{ $item->id }}">
                                                            Tolak
                                                        </button>
                                                        <div class="modal fade" id="rejectModal{{ $item->id }}"
                                                            tabindex="-1" role="dialog"
                                                            aria-labelledby="rejectModalLabel{{ $item->id }}"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <form
                                                                    action="{{ url('marketing/creditrequest/reject/' . $item->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    <div class="modal-content">
                                                                        <div class="modal-header bg-danger">
                                                                            <h5 class="modal-title"
                                                                                id="rejectModalLabel{{ $item->id }}">
                                                                                Tolak Pengajuan</h5>
                                                                            <button type="button" class="close"
                                                                                data-dismiss="modal" aria-label="Tutup">
                                                                                <span aria-hidden="true">&times;</span>
                                                                            </button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="form-group">
                                                                                <label for="note">Catatan
                                                                                    Penolakan</label>
                                                                                <textarea name="note" class="form-control" required rows="3" placeholder="Masukkan alasan penolakan..."></textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer justify-content-between">
                                                                            <button type="button" class="btn btn-default"
                                                                                data-dismiss="modal">Batal</button>
                                                                            <button type="submit" class="btn btn-danger"
                                                                                onclick="return confirm('Apakah ingin menolak pengajuan ini?')">
                                                                                Tolak Pengajuan
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="21" class="text-center">Belum ada pengajuan kredit.</td>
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
