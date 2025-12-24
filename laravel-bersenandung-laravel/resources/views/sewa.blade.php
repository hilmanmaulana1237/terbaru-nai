@extends('layouts.app')

@section('title', 'Sewa Alat | Bersenandung')
@section('body-class', 'dashboard-page')

@section('content')
<!-- NAVBAR -->
@include('partials.navbar')

<main class="container">
    <h1 class="page-title">Form Penyewaan</h1>

    <section class="form-card">
        <h3>Detail Penyewaan</h3>
        
        <div class="sewa-info">
            <p><strong>Alat:</strong> <span id="namaAlat">Loading...</span></p>
            <p><strong>Harga per Jam:</strong> Rp <span id="hargaAlat">0</span></p>
        </div>

        <div class="form-grid">
            <input type="text" id="nama" placeholder="Nama Penyewa" readonly>
            <input type="text" id="hp" placeholder="No HP">
            <input type="number" id="durasi" placeholder="Durasi (Jam)" min="1">
        </div>

        <div class="sewa-total">
            <p>Total: Rp <span id="totalHarga">0</span></p>
        </div>

        <button class="btn-primary" onclick="kirimPenyewaan()">Kirim Penyewaan</button>
        <a href="{{ url('/alat') }}" class="btn-secondary" style="display:inline-block; margin-left:10px;">Kembali</a>
    </section>
</main>
@endsection

@push('scripts')
<script>
// Pre-fill user data
document.getElementById('nama').value = user.username || '';
document.getElementById('hp').focus();

// Get Alat ID from URL
const urlParams = new URLSearchParams(window.location.search);
const alatId = urlParams.get('id');
let hargaPerJam = 0;

if (alatId) {
    fetch(`${API_URL}/alat/${alatId}`)
        .then(res => res.json())
        .then(alat => {
            document.getElementById('namaAlat').textContent = alat.nama;
            document.getElementById('hargaAlat').textContent = (alat.harga_per_jam || 0).toLocaleString('id-ID');
            hargaPerJam = alat.harga_per_jam || 0;
        })
        .catch(err => {
            alert('Alat tidak ditemukan');
            window.location.href = '/alat';
        });
} else {
    alert('ID Alat tidak ditemukan');
    window.location.href = '/alat';
}

// Calculate total on durasi change
document.getElementById('durasi').addEventListener('input', function() {
    const durasi = parseInt(this.value) || 0;
    const total = durasi * hargaPerJam;
    document.getElementById('totalHarga').textContent = total.toLocaleString('id-ID');
});

async function kirimPenyewaan() {
    const durasi = document.getElementById('durasi').value;
    const hp = document.getElementById('hp').value;
    const nama = document.getElementById('nama').value;

    if (!durasi || !hp || !alatId) {
        return alert('Mohon lengkapi data');
    }

    const total = parseInt(durasi) * hargaPerJam;

    try {
        const res = await fetch(`${API_URL}/transaksi`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            },
            body: JSON.stringify({
                alatId: parseInt(alatId),
                durasi: parseInt(durasi),
                total_harga: total,
                nama_penyewa: nama,
                no_hp: hp
            })
        });

        if (res.ok) {
            alert('Penyewaan berhasil dikirim! Menunggu konfirmasi admin.');
            window.location.href = '/riwayat';
        } else {
            const data = await res.json();
            alert('Gagal mengirim penyewaan: ' + (data.message || 'Unknown error'));
        }
    } catch (err) {
        console.error(err);
        alert('Terjadi kesalahan: ' + err.message);
    }
}
</script>
@endpush
