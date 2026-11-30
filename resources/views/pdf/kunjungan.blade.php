<!DOCTYPE html>
<html>
<head>
    <title>Data Kunjungan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h2>Data Kunjungan UKS</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Tanggal Keluhan</th>
                <th>Keluhan</th>
                <th>Obat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kunjungans as $kunjungan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $kunjungan->siswa->nama ?? '-' }}</td>
                    <td>{{ $kunjungan->tanggal_keluhan }}</td>
                    <td>{{ $kunjungan->keluhan }}</td>
                    <td>
                        @forelse ($kunjungan->detailKunjungans as $detail)
                            {{ $detail->obat->nama_obat ?? '-' }}
                            ({{ $detail->jumlah_obat }})<br>
                        @empty
                            -
                        @endforelse
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>