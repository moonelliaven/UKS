<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
        
    <title>UKS</title>
    @vite(['resources/css/admin/main.css'])
    @vite(['resources/css/admin/second.css'])
</head>
<body>
    <ul class="sidebar">
        @include('admin.sidebar')
    </ul>
    <div class="main-content">
        @include('admin.header')

        <div class="content">
            <div class="top">
                <h3>Data Obat</h3>
                <div class="button-sec">
                    <a href="{{ route('admin.export.obat') }}" class="export">
                        <i class="fa-solid fa-download"></i> PDF
                    </a>

                    <button onclick="window.location.href = '{{ route('admin.obat.create') }}'" class="primary-button">
                        + Tambah obat
                    </button>
                </div>
            </div>

            <table>
                <thead>
                    <th>No</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Jumlah Stok</th>
                    <th>Jenis Satuan</th>
                    <th>Tanggal Kadaluarsa</th>
                    <th>Aksi</th>
                </thead>    
                @foreach ($obats as $obat)
                    <tbody>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $obat->nama_obat }}</td>
                        <td>{{ $obat->kategori }}</td>
                        <td>{{ $obat->jumlah_stok }}</td>
                        <td>{{ $obat->satuan }}</td>
                        <td>{{ $obat->tanggal_kadaluarsa }}</td>
                        <td class="action">
                            <a href="{{ route('admin.obat.edit', $obat->id) }}" class="edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>

                            <form action="{{ route('admin.obat.destroy', $obat->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')" class="delete">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tbody>
                @endforeach
            </table>
        </div>
    </div>
</body>
</html>