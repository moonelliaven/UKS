<div class="header">
    <div class="header-left">
        <i class="fa-solid fa-grip-lines menu-toggle"></i>

        <div class="header-title">
            <span>UKS Management</span>
            <small>Health Management System</small>
        </div>
    </div>

    <div class="header-right">
        <div class="datetime-icon">
            <i class="fa-regular fa-calendar-days"></i>
        </div>

        <div class="datetime-info">
            <span id="current-date">Memuat tanggal...</span>
            <strong id="current-time">00:00:00</strong>
        </div>
    </div>
</div>

<script>
    function updateDateTime() {
        const now = new Date();

        const tanggal = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(now);

        const waktu = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }).format(now);

        document.getElementById('current-date').textContent = tanggal;
        document.getElementById('current-time').textContent = waktu;
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>