
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <title>UKS</title>
    @vite([
        'resources/css/admin/main.css',
        'resources/css/admin/crud-form.css',
        'resources/js/admin-create.js'
    ])
</head>
<body>
    <ul class="sidebar">
        @include('admin.sidebar')
    </ul>

    <div class="main-content">
        @include('admin.header')

        <div class="content">
            <button class="btn-sec" onclick="window.location.href='{{ route('admin.kunjungan.index') }}'">
                <i class="fa-solid fa-arrow-left-long"></i>
                Kembali
            </button>

            <h1>Tambah Data Kunjungan</h1>

            @if ($errors->any())
                <div style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.kunjungan.store') }}" method="POST">
                @csrf

                <label for="siswa_id">Nama Siswa:</label>
                <select name="siswa_id" id="siswa_id" required>
                    <option value="" hidden disabled selected>Pilih Siswa</option>
                    @foreach ($siswas as $siswa)
                        <option value="{{ $siswa->id }}"
                            {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama }} - {{ $siswa->kelas }}
                        </option>
                    @endforeach
                </select>

                <label for="tanggal_keluhan">Tanggal Keluhan:</label>
                <input type="datetime-local"
                    name="tanggal_keluhan"
                    id="tanggal_keluhan"
                    value="{{ old('tanggal_keluhan') }}"
                    required>

                <label for="keluhan">Keluhan:</label>
                <textarea name="keluhan" id="keluhan"
                    placeholder="Masukkan keluhan siswa"
                    required>{{ old('keluhan') }}</textarea>

                <hr>

                <h3>Detail Obat</h3>

                <div id="detail-obat">

                    @if (old('obat_id'))
                        @foreach (old('obat_id') as $index => $oldObat)
                            <div class="obat-item">
                                <select name="obat_id[]">
                                    <option value="" disabled {{ $oldObat == '' ? 'selected' : '' }}>
                                        Pilih Obat
                                    </option>

                                    @foreach ($obats as $obat)
                                        <option value="{{ $obat->id }}"
                                            {{ $oldObat == $obat->id ? 'selected' : '' }}>
                                            {{ $obat->nama_obat }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="quantity-control">
                                    <button type="button" onclick="ubahJumlah(this, -1)">−</button>

                                    <input type="number"
                                        name="jumlah_obat[]"
                                        value="{{ old('jumlah_obat.' . $index, 1) }}"
                                        min="1">

                                    <button type="button" onclick="ubahJumlah(this, 1)">+</button>
                                </div>

                                <button type="button" class="hapus-obat" onclick="hapusObat(this)">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        @endforeach
                    @endif

                    <template id="template-obat">
                        <div class="obat-item">
                            <select name="obat_id[]" required>
                                <option value="" selected disabled>Pilih Obat</option>

                                @foreach ($obats as $obat)
                                    <option value="{{ $obat->id }}">
                                        {{ $obat->nama_obat }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="quantity-control">
                                <button type="button" onclick="ubahJumlah(this, -1)">−</button>
                                <input type="number" name="jumlah_obat[]" value="1" min="1">
                                <button type="button" onclick="ubahJumlah(this, 1)">+</button>
                            </div>

                            <button type="button" class="hapus-obat" onclick="hapusObat(this)">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </template>
                    <button type="button" class="btn-tambah-obat" onclick="tambahObat()">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Obat
                    </button>

                </div>

                <button type="submit" class="btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</body>
</html>
