
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <title>UKS - Data Kunjungan</title>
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
                <h3>Data Kunjungan</h3>
                <div class="button-sec">
                    <a href="{{ route('admin.export.kunjungan') }}" class="export">
                        <i class="fa-solid fa-download"></i> PDF
                    </a>
                    <button onclick="window.location.href = '{{ route('admin.kunjungan.create') }}'" class="primary-button">
                        + Tambah Kunjungan
                    </button>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Total Obat</th>
                        <th>Tanggal Keluhan</th>
                        <th>Keluhan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>


                <tbody>
                    @foreach ($kunjungans as $kunjungan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $kunjungan->siswa->nama ?? '-' }}</td>

                            <td>
                                @foreach ($kunjungan->detailKunjungans as $detail)
                                    <div>
                                        {{ $detail->obat->nama_obat ?? 'Tidak Pakai Obat' }}
                                        x {{ $detail->jumlah_obat }}
                                    </div>
                                @endforeach
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($kunjungan->tanggal_keluhan)->format('d-m-Y H:i') }}
                            </td>

                            <td>{{ $kunjungan->keluhan }}</td>

                            <td class="action">
                                <a href="{{ route('admin.kunjungan.edit', $kunjungan->id) }}" class="edit">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>

                                <form action="{{ route('admin.kunjungan.destroy', $kunjungan->id) }}"
                                    method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus data kunjungan ini?')"
                                        class="delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</body>
</html>