<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


<div class="head-menu">

    <div class="head">
        <h1>Admin UKS</h1>
    </div>

    <!-- main path -->
    <div class="main-menu">
        <li>
            <i class="fa-solid fa-house"></i>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li>
            <i class="fa-regular fa-user"></i>
            <a href="{{ route('admin.siswa.index') }}">Siswa</a>
        </li>
        <li>
            <i class="fa-solid fa-pills"></i>
            <a href="{{ route('admin.obat.index') }}">Obat</a>
        </li>
        <li>
            <i class="fa-regular fa-rectangle-list"></i>
            <a href="#">Kunjungan</a>
            
        </li>
    </div>

</div>
