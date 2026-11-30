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
    @vite(['resources/css/admin/dashboard.css'])
    @vite(['resources/js/admin/dashboard.js'])
</head>
<body>
    <ul class="sidebar">
        @include('admin.sidebar')
    </ul>
    <div class="main-content">
        @include('admin.header')


    <div class="content">

        <!-- GREETING -->
        <div class="welcome-section">
            <div>
                <span class="welcome-label">ADMINISTRATOR</span>
                <h1>Selamat Datang, Admin!</h1>
                <p>Berikut ringkasan aktivitas dan informasi UKS hari ini.</p>
            </div>

            <div class="welcome-icon">
                <i class="fa-solid fa-kit-medical"></i>
            </div>
        </div>

        <!-- STATISTICS -->
        <div class="section-heading">
            <div>
                <h2>Ringkasan Data</h2>
                <p>Informasi keseluruhan sistem UKS</p>
            </div>
        </div>

        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-info">
                    <span>Total Siswa</span>
                    <h2>{{ \App\Models\Siswa::count() }}</h2>
                    <small>Data siswa terdaftar</small>
                </div>
                <div class="stat-icon blue">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Total Obat</span>
                    <h2>{{ \App\Models\Obat::count() }}</h2>
                    <small>Jenis obat tersedia</small>
                </div>
                <div class="stat-icon purple">
                    <i class="fa-solid fa-pills"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Total Kunjungan</span>
                    <h2>{{ \App\Models\Kunjungan::count() }}</h2>
                    <small>Riwayat kunjungan UKS</small>
                </div>
                <div class="stat-icon orange">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <span>Stok Menipis</span>
                    <h2>{{ \App\Models\Obat::where('jumlah_stok', '<=', 10)->count() }}</h2>
                    <small>Obat dengan stok 10 atau kurang</small>
                </div>
                <div class="stat-icon red">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>

        </div>

        <!-- QUICK MENU -->
        <div class="section-heading">
            <div>
                <h2>Akses Cepat</h2>
                <p>Pilih menu untuk mengelola data UKS</p>
            </div>
        </div>

        <div class="quick-grid">

            <a href="{{ route('admin.siswa.index') }}" class="quick-card">
                <div class="quick-icon blue">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <h3>Data Siswa</h3>
                    <p>Kelola informasi siswa</p>
                </div>
                <i class="fa-solid fa-arrow-right arrow"></i>
            </a>

            <a href="{{ route('admin.obat.index') }}" class="quick-card">
                <div class="quick-icon purple">
                    <i class="fa-solid fa-capsules"></i>
                </div>
                <div>
                    <h3>Data Obat</h3>
                    <p>Kelola persediaan obat</p>
                </div>
                <i class="fa-solid fa-arrow-right arrow"></i>
            </a>

            <a href="{{ route('admin.kunjungan.index') }}" class="quick-card">
                <div class="quick-icon orange">
                    <i class="fa-solid fa-notes-medical"></i>
                </div>
                <div>
                    <h3>Data Kunjungan</h3>
                    <p>Lihat riwayat kunjungan</p>
                </div>
                <i class="fa-solid fa-arrow-right arrow"></i>
            </a>

            <a href="{{ route('admin.kunjungan.create') }}" class="quick-card">
                <div class="quick-icon green">
                    <i class="fa-solid fa-plus"></i>
                </div>
                <div>
                    <h3>Tambah Kunjungan</h3>
                    <p>Catat kunjungan baru</p>
                </div>
                <i class="fa-solid fa-arrow-right arrow"></i>
            </a>

        </div>

        <!-- RECENT VISITS -->
        <div class="section-heading recent-heading">
            <div>
                <h2>Kunjungan Terbaru</h2>
                <p>Riwayat kunjungan siswa terakhir</p>
            </div>

            <a href="{{ route('admin.kunjungan.index') }}">
                Lihat Semua <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="recent-table">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse (\App\Models\Kunjungan::with(['siswa', 'detailKunjungans.obat'])->latest()->take(5)->get() as $kunjungan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="student-name">
                                {{ $kunjungan->siswa->nama ?? '-' }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($kunjungan->tanggal_keluhan)->format('d M Y') }}</td>
                            <td>{{ $kunjungan->keluhan }}</td>
                            <td>
                                @if ($kunjungan->detailKunjungans->isNotEmpty())
                                    {{ $kunjungan->detailKunjungans->count() }} jenis obat
                                @else
                                    <span class="no-medicine">Tanpa obat</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-data">
                                <i class="fa-regular fa-folder-open"></i>
                                <p>Belum ada data kunjungan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    </div>
</body>
</html>