
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa | UKS</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f3f4f8;
            color: #31344b;
            min-height: 100vh;
        }

        header {
            background: #1e2133;
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 19px;
        }

        header p {
            font-size: 12px;
            color: #bfc3d4;
            margin-top: 5px;
        }

        .logout {
            background: #41455e;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        main {
            padding: 40px 6%;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #85899a;
            font-size: 13px;
        }

        .content {
            display: flex;
            gap: 20px;
        }

        .column {
            flex: 1;
            min-width: 0;
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
        }

        .column h3 {
            font-size: 16px;
            margin-bottom: 22px;
        }

        .info {
            padding: 14px 0;
            border-bottom: 1px solid #eeeef2;
        }

        .info:last-child {
            border-bottom: none;
        }

        .info label {
            display: block;
            color: #9295a3;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .info p {
            font-size: 14px;
            font-weight: 600;
        }

        .stat {
            background: #f3f4f8;
            padding: 20px;
            border-radius: 9px;
            margin-bottom: 15px;
        }

        .stat label {
            font-size: 12px;
            color: #85899a;
        }

        .stat h2 {
            font-size: 26px;
            margin-top: 8px;
        }

        @media (max-width: 700px) {
            .content {
                flex-direction: column;
            }

            header {
                padding: 18px 5%;
            }

            main {
                padding: 25px 5%;
            }
        }
    </style>
</head>
<body>

    <header>
        <div>
            <h2>UKS Management System</h2>
            <p>Portal Siswa</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button onclick="return confirm('Apakah anda yakin ingin logout?')"class="logout" type="submit">Logout</button>
        </form>
    </header>

    <main>
        <div class="welcome">
            <h1>Halo, {{ $siswa->nama }}!</h1>
            <p>Selamat datang di portal kesehatan siswa.</p>
        </div>

        <div class="content">

            <!-- KOLOM KIRI -->
            <section class="column">
                <h3>Tentang Siswa</h3>

                <div class="info">
                    <label>Nama Lengkap</label>
                    <p>{{ $siswa->nama }}</p>
                </div>

                <div class="info">
                    <label>NISN</label>
                    <p>{{ $siswa->nisn }}</p>
                </div>

                <div class="info">
                    <label>Kelas</label>
                    <p>{{ $siswa->kelas }}</p>
                </div>

                <div class="info">
                    <label>Jurusan</label>
                    <p>{{ $siswa->jurusan }}</p>
                </div>

                <div class="info">
                    <label>Jenis Kelamin</label>
                    <p>{{ ucfirst($siswa->jenis_kelamin) }}</p>
                </div>

                <div class="info">
                    <label>Nomor HP</label>
                    <p>{{ $siswa->no_hp ?? '-' }}</p>
                </div>
            </section>

            <!-- KOLOM KANAN -->
            <section class="column">
                <h3>Data Kesehatan</h3>

                <div class="stat">
                    <label>Total Kunjungan UKS</label>
                    <h2>{{ $totalKunjungan }}</h2>
                </div>

                <div class="info">
                    <label>Kunjungan Terakhir</label>
                    <p>
                        {{ $kunjunganTerakhir
                            ? $kunjunganTerakhir->tanggal_keluhan
                            : 'Belum ada kunjungan' }}
                    </p>
                </div>
            </section>

        </div>
    </main>

</body>
</html>
