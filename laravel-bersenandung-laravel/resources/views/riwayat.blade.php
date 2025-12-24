@extends('layouts.app')

@section('title', 'Riwayat Penyewaan | Bersenandung')
@section('body-class', 'dashboard-page')

@section('content')
<!-- NAVBAR -->
@include('partials.navbar')

<main class="container">
    <h1 class="page-title">Riwayat Penyewaan</h1>

    <!-- ================= ADMIN ONLY ================= -->
    <section id="adminDashboard" class="admin-section role-section">
        <!-- HEADER -->
        <div class="admin-header">
            <div>
                <h2>Riwayat Transaksi</h2>
                <p>Konfirmasi pembayaran dan pantau penyewaan alat</p>
            </div>
        </div>

        <!-- STATISTIK -->
        <section class="stats-grid admin-stats">
            <div class="stat-card admin">
                <span class="stat-label">Total Transaksi</span>
                <h3 class="stat-number" id="statTotal">-</h3>
            </div>
            <div class="stat-card admin">
                <span class="stat-label">Menunggu Konfirmasi</span>
                <h3 class="stat-number" id="statPending">-</h3>
            </div>
            <div class="stat-card admin">
                <span class="stat-label">Selesai</span>
                <h3 class="stat-number" id="statSelesai">-</h3>
            </div>
        </section>
    </section>

    <!-- TABEL RIWAYAT (for both user and admin) -->
    <section class="admin-table">
        <h3>Data Penyewaan</h3>

        <div class="table-responsive">
            <table class="riwayat-table">
                <thead>
                    <tr>
                        <th>Nama Penyewa</th>
                        <th>No HP</th>
                        <th>Alat</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="riwayatTable">
                    <tr><td colspan="8" style="text-align:center">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (!token) {
        alert('Anda harus login terlebih dahulu.');
        window.location.href = '/';
        return;
    }

    if (role === 'admin') {
        document.getElementById('adminDashboard')?.classList.add('active');
    } else {
        document.querySelector('.admin-stats')?.remove();
    }

    fetchRiwayat();
});

async function fetchRiwayat() {
    try {
        const endpoint = role === 'admin' ? '/transaksi/all' : '/transaksi/history';
        const response = await fetch(`${API_URL}${endpoint}`, {
            headers: { 'Authorization': `Bearer ${token}` }
        });
        const data = await response.json();

        // Update stats if admin
        if (role === 'admin') {
            document.getElementById('statTotal').textContent = data.length || 0;
            document.getElementById('statPending').textContent = data.filter(t => t.status === 'pending').length;
            document.getElementById('statSelesai').textContent = data.filter(t => t.status === 'selesai').length;
        }

        renderTable(data);
    } catch (error) {
        console.error('Error fetching riwayat:', error);
    }
}

function renderTable(data) {
    const tbody = document.getElementById('riwayatTable');
    if (!tbody) return;

    tbody.innerHTML = '';

    if (!data || data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;">Belum ada riwayat transaksi.</td></tr>';
        return;
    }

    data.forEach(trx => {
        let aksi = '';
        if (role === 'admin') {
            if (trx.status === 'pending') {
                aksi = `<button class="btn-primary" onclick="updateStatus(${trx.id}, 'lunas')">Konfirmasi</button>`;
            } else if (trx.status === 'lunas') {
                aksi = `<button class="btn-secondary" onclick="updateStatus(${trx.id}, 'selesai')">Selesai</button>`;
            } else {
                aksi = '-';
            }
        } else {
            aksi = `<span class="link-more">-</span>`;
        }

        const badgeClass = trx.status === 'pending' ? 'pending' : (trx.status === 'selesai' ? 'selesai' : 'aktif');

        tbody.innerHTML += `
            <tr>
                <td>${trx.nama_penyewa || trx.user?.name || 'User'}</td>
                <td>${trx.no_hp || '-'}</td>
                <td>${trx.alat?.nama || 'Alat'}</td>
                <td>${trx.durasi} Jam</td>
                <td>Rp ${(trx.total_harga || 0).toLocaleString('id-ID')}</td>
                <td>${trx.bukti_pembayaran ? 'Ada' : '-'}</td>
                <td><span class="badge ${badgeClass}">${trx.status}</span></td>
                <td>${aksi}</td>
            </tr>
        `;
    });
}

async function updateStatus(id, status) {
    if (!confirm(`Ubah status menjadi ${status}?`)) return;

    try {
        const res = await fetch(`${API_URL}/transaksi/${id}/status`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify({ status })
        });

        if (res.ok) {
            alert('Status berhasil diupdate');
            fetchRiwayat();
        } else {
            const data = await res.json();
            alert('Gagal update status: ' + (data.message || 'Unknown error'));
        }
    } catch (err) {
        console.error(err);
        alert('Terjadi kesalahan: ' + err.message);
    }
}
</script>
@endpush
