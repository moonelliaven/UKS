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
                <h3>Data Siswa</h3>
                <div class="button-sec">
                    <a href="{{ route('admin.export.siswa') }}" class="export">
                        <i class="fa-solid fa-download"></i> PDF
                    </a>
                    <button onclick="window.location.href = '{{ route('admin.siswa.create') }}'" class="primary-button">
                        + Tambah Siswa
                    </button>
                </div>
            </div>

            <table>
                <thead>
                    <th>No</th>
                    <th>NISN</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Jenis Kelamin</th>
                    <th>Nomor HP</th>
                    <th>Aksi</th>
                </thead>    
                @foreach ($siswas as $siswa)
                    <tbody>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $siswa->nisn }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td>{{ $siswa->kelas }}</td>
                        <td>{{ $siswa->jurusan }}</td>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                        <td>{{ $siswa->no_hp }}</td>
                        <!-- action -->
                        <td class="action">
                            <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="edit">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>

                            <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" style="display: inline;">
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