@extends('customer/templates/main')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Form Pengajuan Kredit - {{ $vehicle->name }}</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <form action="{{ url('customer/creditrequest/store') }}" method="POST" autocomplete="off">
                @csrf
                <input type="hidden" name="id_vehicle" value="{{ $vehicle->id }}">

                <div class="card">
                    <div class="card-body">
                        <h5>Informasi Pribadi</h5>
                        <div class="form-group">
                            <label>NIK</label>
                            <input type="number" name="nik" class="form-control" value="{{ old('nik') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}"
                                readonly>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="birthdate" class="form-control" value="{{ old('birthdate') }}"
                                required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Nomor HP</label>
                            <input type="number" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}"
                                readonly>
                        </div>

                        <hr>
                        <h5>Informasi Pekerjaan</h5>
                        <div class="form-group">
                            <label>Pekerjaan</label>
                            <input type="text" name="job" class="form-control" value="{{ old('job') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Perusahaan</label>
                            <input type="text" name="company_name" class="form-control"
                                value="{{ old('company_name') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Gaji per Bulan</label>
                            <input type="number" name="salary" class="form-control" value="{{ old('salary') }}" required>
                        </div>

                        <hr>
                        <h5>Detail Kredit</h5>
                        <div class="form-group">
                            <label>Harga Kendaraan (Rp)</label>
                            <input type="text" class="form-control" id="price"
                                value="{{ number_format($vehicle->price, 0, ',', '.') }}" readonly>
                        </div>

                        <div class="form-group">
                            <label>Minimal DP (Rp)</label>
                            <input type="text" class="form-control" id="min_dp"
                                value="{{ number_format($vehicle->min_dp, 0, ',', '.') }}" readonly>
                        </div>

                        <div class="form-group">
                            <label>DP yang Diajukan (Rp)</label>
                            <input type="number" class="form-control" name="dp" id="dp"
                                value="{{ old('dp') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Tenor (bulan)</label>
                            <select class="form-control" name="tenor" id="tenor" required>
                                <option value="">-- Pilih Tenor --</option>
                                @foreach ([12, 24, 36, 48] as $bulan)
                                    <option value="{{ $bulan }}" {{ old('tenor') == $bulan ? 'selected' : '' }}>
                                        {{ $bulan }} bulan
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Angsuran per Bulan (Rp)</label>
                            <input type="text" class="form-control" name="installment_per_month" id="installment"
                                value="{{ old('installment_per_month') }}" readonly>
                        </div>

                        <button type="submit" class="btn btn-primary">Ajukan Kredit</button>
                    </div>
                </div>
            </form>

        </div>
    </section>

    <script>
        const priceInput = document.getElementById('price');
        const dpInput = document.getElementById('dp');
        const tenorInput = document.getElementById('tenor');
        const installmentInput = document.getElementById('installment');

        const interestRate = 0.1;

        function calculateInstallment() {
            const price = parseFloat(priceInput.value.replace(/\./g, ''));
            const dp = parseFloat(dpInput.value);
            const tenor = parseInt(tenorInput.value);

            if (!isNaN(price) && !isNaN(dp) && !isNaN(tenor) && dp < price) {
                const principal = price - dp;
                const totalWithInterest = principal * (1 + interestRate);
                const monthlyInstallment = totalWithInterest / tenor;

                installmentInput.value = Math.round(monthlyInstallment).toLocaleString('id-ID');
            } else {
                installmentInput.value = '';
            }
        }

        dpInput.addEventListener('input', calculateInstallment);
        tenorInput.addEventListener('change', calculateInstallment);
    </script>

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
