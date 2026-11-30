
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
    @vite(['resources/css/admin/main.css'])
    @vite(['resources/css/admin/crud-form.css'])
</head>
<body>
    <ul class="sidebar">
        @include('admin.sidebar')
    </ul>

    <div class="main-content">
        @include('admin.header')

        <div class="content">
            <button class="btn-sec" onclick="window.location.href='{{ route('admin.siswa.index') }}'">
                <i class="fa-solid fa-arrow-left-long"></i>
                Kembali
            </button>

            <h1>Edit Data Siswa</h1>

            <form action="{{ route('admin.siswa.update', $siswa->id) }}" method="POST">
                @csrf
                @method('PUT')
                <label>NISN</label>
                <input
                    type="text"
                    name="nisn"
                    value="{{ old('nisn', $siswa->nisn) }}"
                    required
                >

                <label>Password Baru</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Kosongkan jika tidak ingin mengganti password">

                <label for="nama">Nama:</label>
                <input type="text" name="nama" id="nama"
                    value="{{ old('nama', $siswa->nama) }}" required>

                <label for="kelas">Kelas:</label>
                <input type="text" name="kelas" id="kelas"
                    value="{{ old('kelas', $siswa->kelas) }}" required>

                <label for="jurusan">Jurusan:</label>
                <input type="text" name="jurusan" id="jurusan"
                    value="{{ old('jurusan', $siswa->jurusan) }}" required>

                <label for="jenis_kelamin">Jenis Kelamin:</label>
                <select name="jenis_kelamin" id="jenis_kelamin" required>
                    <option value="" disabled hidden>Pilih Jenis Kelamin</option>
                    <option value="laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>

                <label for="no_hp">Nomor HP:</label>
                <input type="tel" name="no_hp" id="no_hp"
                    value="{{ old('no_hp', $siswa->no_hp) }}"
                    placeholder="Masukkan nomor HP">

                <button type="submit" class="btn-primary">Update</button>
            </form>
        </div>
    </div>
</body>
</html>
