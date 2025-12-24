<nav class="navbar">
    <div class="nav-logo">Bersenandung <span id="roleLabel" style="font-size:0.8rem"></span></div>
    
    <div class="burger" onclick="toggleMenu()">☰</div>
    
    <ul class="nav-menu" id="navMenu">
        <li id="nav-dashboard"></li>
        <li id="nav-alat"></li>
        <li id="nav-riwayat"></li>
        <li><a href="#" id="logoutBtn">Logout</a></li>
    </ul>
</nav>

<script>
(function() {
    const role = localStorage.getItem('role');
    document.getElementById('roleLabel').textContent = `(${role === 'admin' ? 'Admin' : 'User'})`;
    
    if (role === 'admin') {
        document.getElementById('nav-dashboard').innerHTML = '<a href="/dashboard">Dashboard</a>';
        document.getElementById('nav-alat').innerHTML = '<a href="/alat">Kelola Alat</a>';
        document.getElementById('nav-riwayat').innerHTML = '<a href="/riwayat">Transaksi</a>';
    } else {
        document.getElementById('nav-dashboard').innerHTML = '<a href="/dashboard">Beranda</a>';
        document.getElementById('nav-alat').innerHTML = '<a href="/alat">Sewa Alat</a>';
        document.getElementById('nav-riwayat').innerHTML = '<a href="/riwayat">Riwayat Saya</a>';
    }
    
    document.getElementById('logoutBtn').addEventListener('click', (e) => {
        e.preventDefault();
        localStorage.clear();
        window.location.href = '/';
    });
})();

function toggleMenu() {
    document.getElementById('navMenu').classList.toggle('active');
}
</script>
