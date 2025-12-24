@extends('layouts.app')

@section('title', 'Dashboard | Bersenandung')
@section('body-class', 'dashboard-page')

@section('content')
<!-- NAVBAR -->
@include('partials.navbar')

<main class="container">
    <h1 class="page-title">Dashboard</h1>

    <!-- ================= USER DASHBOARD ================= -->
    <section id="userDashboard" class="role-section">
        <!-- HERO -->
        <section class="dash-hero">
            <div class="dash-hero-overlay"></div>
            <div class="dash-hero-content">
                <h1>Selamat Datang di <span>Bersenandung</span></h1>
                <p>Studio musik profesional untuk latihan, rekaman, dan kebutuhan pertunjukan Anda.</p>
                <div class="dash-actions">
                    <a href="{{ url('/sewa') }}" class="btn-primary">Sewa Alat</a>
                    <a href="{{ url('/alat') }}" class="btn-secondary">Lihat Alat</a>
                </div>
            </div>
        </section>

        <!-- ALAT MUSIK -->
        <section class="instrument-showcase">
            <h2>Alat Musik yang Kami Sediakan</h2>
            <div class="instrument-grid">
                <div class="instrument-item">
                    <img src="{{ asset('assets/guitar.jpg') }}">
                    <p>Gitar</p>
                </div>
                <div class="instrument-item">
                    <img src="{{ asset('assets/drum.jpg') }}">
                    <p>Drum</p>
                </div>
                <div class="instrument-item">
                    <img src="{{ asset('assets/piano1.jpg') }}">
                    <p>Piano</p>
                </div>
                <div class="instrument-item">
                    <img src="{{ asset('assets/sound1.jpg') }}">
                    <p>Sound System</p>
                </div>
            </div>
        </section>

        <!-- RINGKASAN -->
        <section class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Total Alat</span>
                <h3 class="stat-number" id="userTotalAlat">-</h3>
            </div>
            <div class="stat-card">
                <span class="stat-label">Alat Disewa</span>
                <h3 class="stat-number" id="userAlatDisewa">-</h3>
            </div>
            <div class="stat-card">
                <span class="stat-label">Riwayat Sewa</span>
                <h3 class="stat-number" id="userRiwayat">-</h3>
            </div>
        </section>
    </section>
    <!-- ================= END USER DASHBOARD ================= -->

    <!-- ================= ADMIN DASHBOARD ================= -->
    <section id="adminDashboard" class="admin-section role-section">
        <!-- HEADER -->
        <div class="admin-header">
            <div>
                <h2>Dashboard Admin</h2>
                <p>Kelola data alat musik dan transaksi penyewaan</p>
            </div>
            <a href="{{ url('/alat') }}" class="btn-primary">+ Tambah Alat</a>
        </div>

        <!-- STATISTIK -->
        <section class="stats-grid admin-stats">
            <div class="stat-card admin">
                <span class="stat-label">Total Alat</span>
                <h3 class="stat-number" id="adminTotalAlat">-</h3>
            </div>
            <div class="stat-card admin">
                <span class="stat-label">Sewa Aktif</span>
                <h3 class="stat-number" id="adminSewaAktif">-</h3>
            </div>
            <div class="stat-card admin">
                <span class="stat-label">Total Transaksi</span>
                <h3 class="stat-number" id="adminTotalTransaksi">-</h3>
            </div>
        </section>

        <!-- TABEL -->
        <section class="admin-table">
            <div class="table-header">
                <h3>Transaksi Terbaru</h3>
                <a href="{{ url('/riwayat') }}" class="link-more">Lihat Semua</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Alat</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="recentTransaksi">
                    <tr><td colspan="4" style="text-align:center">Loading...</td></tr>
                </tbody>
            </table>
        </section>
    </section>
    <!-- ================= END ADMIN DASHBOARD ================= -->
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Check auth
    if (!token) {
        alert('Anda harus login terlebih dahulu.');
        window.location.href = '/';
        return;
    }
    
    // Show appropriate section
    const userSection = document.getElementById('userDashboard');
    const adminSection = document.getElementById('adminDashboard');
    
    if (role === 'admin') {
        if (adminSection) adminSection.classList.add('active');
        loadAdminDashboard();
    } else {
        if (userSection) userSection.classList.add('active');
        loadUserDashboard();
    }
});

async function loadUserDashboard() {
    try {
        // Get alat count
        const alatRes = await fetch(`${API_URL}/alat`);
        const alatData = await alatRes.json();
        document.getElementById('userTotalAlat').textContent = alatData.length || 0;
        
        // Get user history
        const historyRes = await fetch(`${API_URL}/transaksi/history`, {
            headers: { 'Authorization': `Bearer ${token}` }
        });
        const historyData = await historyRes.json();
        document.getElementById('userRiwayat').textContent = historyData.length || 0;
        
        const activeRentals = historyData.filter(t => t.status === 'lunas' || t.status === 'pending').length;
        document.getElementById('userAlatDisewa').textContent = activeRentals;
    } catch (err) {
        console.error('Error loading user dashboard:', err);
    }
}

async function loadAdminDashboard() {
    try {
        // Get alat count
        const alatRes = await fetch(`${API_URL}/alat`);
        const alatData = await alatRes.json();
        document.getElementById('adminTotalAlat').textContent = alatData.length || 0;
        
        // Get all transaksi
        const transaksiRes = await fetch(`${API_URL}/transaksi/all`, {
            headers: { 'Authorization': `Bearer ${token}` }
        });
        const transaksiData = await transaksiRes.json();
        
        document.getElementById('adminTotalTransaksi').textContent = transaksiData.length || 0;
        const activeRentals = transaksiData.filter(t => t.status === 'lunas' || t.status === 'pending').length;
        document.getElementById('adminSewaAktif').textContent = activeRentals;
        
        // Render recent transaksi
        const tbody = document.getElementById('recentTransaksi');
        tbody.innerHTML = '';
        
        const recent = transaksiData.slice(0, 5);
        if (recent.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" style="text-align:center">Belum ada transaksi</td></tr>';
        } else {
            recent.forEach(trx => {
                const date = trx.created_at ? new Date(trx.created_at).toLocaleDateString('id-ID') : '-';
                const badgeClass = trx.status === 'pending' ? 'pending' : (trx.status === 'selesai' ? 'selesai' : 'aktif');
                tbody.innerHTML += `
                    <tr>
                        <td>${trx.nama_penyewa || trx.user?.name || 'User'}</td>
                        <td>${trx.alat?.nama || 'Alat'}</td>
                        <td>${date}</td>
                        <td><span class="badge ${badgeClass}">${trx.status}</span></td>
                    </tr>
                `;
            });
        }
    } catch (err) {
        console.error('Error loading admin dashboard:', err);
    }
}
</script>
@endpush
