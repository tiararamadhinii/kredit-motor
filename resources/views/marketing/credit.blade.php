@extends('marketing/templates/main')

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
                                            <th>Aksi</th>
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
                                                <td>
                                                    <a href="{{ url('marketing/creditrequest/success/' . $item->id) }}"
                                                        onclick="return confirm('Yakin pengajuan ini sukses?')"
                                                        class="btn btn-sm btn-success m-1">
                                                        Sukses
                                                    </a>
                                                    <button class="btn btn-sm btn-warning m-1" data-toggle="modal"
                                                        data-target="#noteModal{{ $item->id }}">
                                                        Catatan
                                                    </button>
                                                    <button class="btn btn-sm btn-danger m-1" data-toggle="modal"
                                                        data-target="#stopModal{{ $item->id }}">
                                                        Hentikan
                                                    </button>
                                                    <!-- Tombol Baru -->
                                    <button class="btn btn-sm btn-info m-1" data-toggle="modal" data-target="#pengirimanModal{{ $item->id }}">
                                        Pengiriman
                                    </button>

                                        <!-- Modal Pengiriman -->
                                        <div class="modal fade" id="pengirimanModal{{ $item->id }}" tabindex="-1" role="dialog"
                                            aria-labelledby="pengirimanModalLabel{{ $item->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <form action="{{ route('pengiriman.store') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Form Pengiriman untuk Kredit #{{ $item->id }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <!-- Hidden fields -->
                                                            <input type="hidden" name="id_kredit" value="{{ $item->id }}">
                                                            <input type="hidden" name="no_invoice" value="INV{{ now()->format('YmdHis') }}{{ $item->id }}">

                                                            <div class="form-group">
                                                                <label>Tanggal Kirim</label>
                                                                <input type="date" name="tgl_kirim" class="form-control" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tanggal Tiba</label>
                                                                <input type="date" name="tgl_tiba" class="form-control" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Status Kirim</label>
                                                                <select name="status_kirim" class="form-control" required>
                                                                    <option value="Sedang Dikirim">Sedang Dikirim</option>
                                                                    <option value="Tiba Di Tujuan">Tiba Di Tujuan</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Nama Kurir</label>
                                                                <input type="text" name="nama_kurir" class="form-control" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Telpon Kurir</label>
                                                                <input type="text" name="telpon_kurir" class="form-control" required>
                                                            </div>
                                                            <div>
                                                                <button type="button" id="openCameraBtn" class="btn btn-info mb-3">Buka Kamera</button>
                                                                <video id="video" width="320" height="240" autoplay style="display:none;"></video>
                                                                <button id="snap" style="display:none;">Ambil Foto</button>
                                                                <canvas id="canvas" width="320" height="240" style="display:none;"></canvas>
                                                                <input type="hidden" name="bukti_foto" id="photoInput">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Keterangan (opsional)</label>
                                                                <textarea name="keterangan" class="form-control"></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Lakukan Pengiriman</button>
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                                    <div class="modal fade" id="noteModal{{ $item->id }}"
                                                        tabindex="-1" role="dialog"
                                                        aria-labelledby="noteModalLabel{{ $item->id }}"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <form
                                                                action="{{ url('marketing/creditrequest/note/' . $item->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                <div class="modal-content">
                                                                    <div class="modal-header bg-warning">
                                                                        <h5 class="modal-title"
                                                                            id="noteModalLabel{{ $item->id }}">Tambah
                                                                            Catatan</h5>
                                                                        <button type="button" class="close"
                                                                            data-dismiss="modal" aria-label="Tutup">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="form-group">
                                                                            <label for="note">Catatan Penghentian
                                                                                kredit</label>
                                                                            <textarea name="note" class="form-control" required rows="3" placeholder="Masukkan catatan kredit..."></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer justify-content-between">
                                                                        <button type="button" class="btn btn-default"
                                                                            data-dismiss="modal">Batal</button>
                                                                        <button type="submit" class="btn btn-warning">
                                                                            Tambah Catatan
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>

                                                    <div class="modal fade" id="stopModal{{ $item->id }}"
                                                        tabindex="-1" role="dialog"
                                                        aria-labelledby="stopModalLabel{{ $item->id }}"
                                                        aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <form
                                                                action="{{ url('marketing/creditrequest/stop/' . $item->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                <div class="modal-content">
                                                                    <div class="modal-header bg-danger">
                                                                        <h5 class="modal-title"
                                                                            id="stopModalLabel{{ $item->id }}">Tolak
                                                                            Pengajuan</h5>
                                                                        <button type="button" class="close"
                                                                            data-dismiss="modal" aria-label="Tutup">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="form-group">
                                                                            <label for="note">Catatan Penghentian
                                                                                kredit</label>
                                                                            <textarea name="note" class="form-control" required rows="3"
                                                                                placeholder="Masukkan alasan penghentian kredit..."></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer justify-content-between">
                                                                        <button type="button" class="btn btn-default"
                                                                            data-dismiss="modal">Batal</button>
                                                                        <button type="submit" class="btn btn-danger"
                                                                            onclick="return confirm('Apakah ingin menghentikan pengajuan ini?')">
                                                                            Hentikan
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </td>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('pengirimanModal{{ $item->id }}');
    const video = modal.querySelector('#video');
    const canvas = modal.querySelector('#canvas');
    const snapBtn = modal.querySelector('#snap');
    const openCameraBtn = modal.querySelector('#openCameraBtn');
    const photoInput = modal.querySelector('#photoInput');
    let stream;

    function startCamera() {
        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
                .then(function (s) {
                    stream = s;
                    video.srcObject = stream;
                    video.style.display = 'block';
                    snapBtn.style.display = 'inline-block';
                    video.play();
                })
                .catch(function (err) {
                    alert('Error mengakses kamera: ' + err.message);
                });
        } else {
            alert('Browser tidak mendukung kamera.');
        }
    }

    openCameraBtn.addEventListener('click', function () {
        startCamera();
        openCameraBtn.style.display = 'none'; // sembunyikan tombol buka kamera setelah klik
    });

    snapBtn.addEventListener('click', function (e) {
        e.preventDefault();
        const context = canvas.getContext('2d');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        canvas.style.display = 'block';

        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }
        video.style.display = 'none';
        snapBtn.style.display = 'none';

        photoInput.value = canvas.toDataURL('image/png');
    });

    // Saat modal ditutup, matikan kamera dan reset UI
    $('#pengirimanModal{{ $item->id }}').on('hidden.bs.modal', function () {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }
        video.srcObject = null;
        video.style.display = 'none';
        snapBtn.style.display = 'none';
        canvas.style.display = 'none';
        photoInput.value = '';
        openCameraBtn.style.display = 'inline-block'; // tampilkan lagi tombol buka kamera
    });
});
</script>
