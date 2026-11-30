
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
            <button class="btn-sec" onclick="window.location.href='{{ route('admin.obat.index') }}'">
                <i class="fa-solid fa-arrow-left-long"></i>
                Kembali
            </button>

            <h1>Tambah Data Obat</h1>

            <form action="{{ route('admin.obat.store') }}" method="POST">
                @csrf

                <label for="nama_obat">Nama Obat:</label>
                <input type="text" name="nama_obat" id="nama_obat" placeholder="Masukkan nama obat" required>

                <label for="kategori">Kategori:</label>
                <input type="text" name="kategori" id="kategori" placeholder="Masukkan kategori obat" required>

                <label for="jumlah_stok">Jumlah Stok:</label>

                <div class="quantity-control">
                    <button type="button" onclick="ubahStok(-1)">−</button>

                    <input type="number"
                        name="jumlah_stok"
                        id="jumlah_stok"
                        value="{{ old('jumlah_stok', 0) }}"
                        min="0"
                        required>

                    <button type="button" onclick="ubahStok(1)">+</button>
                </div>

                <label for="satuan">Satuan:</label>
                <input type="text" name="satuan" id="satuan" placeholder="Contoh: Tablet, Kapsul, Botol" required>

                <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa:</label>
                <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" required>

                <button type="submit" class="btn-primary">Simpan</button>
            </form>
        </div>
    </div>
    <script>
    function ubahStok(perubahan) {
        const input = document.getElementById('jumlah_stok');
        const stok = parseInt(input.value) || 0;

        input.value = Math.max(0, stok + perubahan);
    }
</script>
</body>
</html>
