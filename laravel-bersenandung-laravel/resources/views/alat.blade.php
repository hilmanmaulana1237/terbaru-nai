@extends('layouts.app')

@section('title', 'Manajemen Alat | Bersenandung')
@section('body-class', 'dashboard-page')

@section('content')
<!-- NAVBAR -->
@include('partials.navbar')

<main class="container">
    <h1 class="page-title">Manajemen Alat</h1>

    <!-- ================= USER VIEW ================= -->
    <section id="userDashboard" class="role-section">
        <section class="admin-table">
            <div class="table-header">
                <h3>Daftar Alat Musik</h3>
                <span class="table-desc">Pilih alat musik dan lakukan penyewaan</span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga / Hari</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="userAlatTable">
                    <tr><td colspan="5" style="text-align:center">Loading...</td></tr>
                </tbody>
            </table>
        </section>
    </section>
    <!-- ================= END USER ================= -->

    <!-- ================= ADMIN VIEW ================= -->
    <section id="adminDashboard" class="admin-section role-section">
        <div class="admin-header">
            <div>
                <h2>Kelola Alat Musik</h2>
                <p>Tambah, edit, dan hapus data alat musik</p>
            </div>
        </div>

        <!-- FORM -->
        <section class="form-card">
            <h3>Tambah / Edit Alat</h3>
            <div class="form-grid">
                <input type="text" id="nama" placeholder="Nama Alat">
                <input type="text" id="kategori" placeholder="Kategori">
                <input type="number" id="stok" placeholder="Stok">
                <input type="number" id="harga" placeholder="Harga Sewa">
            </div>
            <button class="btn-primary" onclick="tambahAlat()">Simpan</button>
        </section>

        <!-- TABLE -->
        <section class="admin-table">
            <div class="table-header">
                <h3>Data Alat Musik</h3>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelAlat">
                    <tr><td colspan="5" style="text-align:center">Loading...</td></tr>
                </tbody>
            </table>
        </section>
    </section>
    <!-- ================= END ADMIN ================= -->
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

    const userSection = document.getElementById('userDashboard');
    const adminSection = document.getElementById('adminDashboard');

    if (role === 'admin') {
        if (adminSection) adminSection.classList.add('active');
        renderAdminTable();
    } else {
        if (userSection) userSection.classList.add('active');
        renderUserTable();
    }
});

async function getAlatData() {
    try {
        const response = await fetch(`${API_URL}/alat`);
        return await response.json();
    } catch (error) {
        console.error('Error fetching alat:', error);
        return [];
    }
}

async function renderAdminTable() {
    const data = await getAlatData();
    const tbody = document.getElementById('tabelAlat');
    if (!tbody) return;

    tbody.innerHTML = '';
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center">Belum ada data alat.</td></tr>';
        return;
    }
    
    data.forEach(alat => {
        tbody.innerHTML += `
            <tr>
                <td>${alat.nama}</td>
                <td>${alat.kategori || '-'}</td>
                <td>${alat.stok || 0}</td>
                <td>Rp ${(alat.harga_per_jam || 0).toLocaleString('id-ID')}</td>
                <td>
                    <button class="btn-danger" onclick="deleteAlat(${alat.id})">Hapus</button>
                </td>
            </tr>
        `;
    });
}

async function renderUserTable() {
    const data = await getAlatData();
    const tbody = document.getElementById('userAlatTable');
    if (!tbody) return;

    tbody.innerHTML = '';
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center">Belum ada data alat.</td></tr>';
        return;
    }
    
    data.forEach(alat => {
        tbody.innerHTML += `
            <tr>
                <td>${alat.nama}</td>
                <td>${alat.kategori || '-'}</td>
                <td>${alat.stok || 0}</td>
                <td>Rp ${(alat.harga_per_jam || 0).toLocaleString('id-ID')}</td>
                <td>
                    <button class="btn-primary" onclick="sewaAlat(${alat.id})">Sewa</button>
                </td>
            </tr>
        `;
    });
}

function sewaAlat(id) {
    window.location.href = `/sewa?id=${id}`;
}

async function tambahAlat() {
    const nama = document.getElementById('nama').value;
    const kategori = document.getElementById('kategori').value;
    const stok = document.getElementById('stok').value;
    const harga = document.getElementById('harga').value;

    if (!nama || !harga) return alert('Nama dan Harga wajib diisi');

    try {
        const res = await fetch(`${API_URL}/alat`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify({ nama, kategori, stok, harga_per_jam: harga })
        });

        const data = await res.json();

        if (res.ok) {
            alert('Alat berhasil ditambahkan!');
            location.reload();
        } else {
            alert('Gagal menambah alat: ' + (data.message || JSON.stringify(data)));
        }
    } catch (err) {
        console.error(err);
        alert('Terjadi kesalahan sistem: ' + err.message);
    }
}

async function deleteAlat(id) {
    if (!confirm('Yakin hapus?')) return;

    try {
        await fetch(`${API_URL}/alat/${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': `Bearer ${token}` }
        });
        location.reload();
    } catch (err) {
        console.error(err);
    }
}
</script>
@endpush
