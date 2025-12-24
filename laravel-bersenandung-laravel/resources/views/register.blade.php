@extends('layouts.app')

@section('title', 'Register | Bersenandung')
@section('body-class', 'auth-page')

@section('content')
<div class="auth-wrapper">
    <div class="auth-brand">
        <img src="{{ asset('assets/logo-bersenandung.png') }}" class="auth-logo">
        <h1>Bersenandung</h1>
        <p class="tagline">Sistem Informasi Penyewaan Alat Studio Musik</p>
    </div>

    <div class="auth-box">
        <h2>Daftar Akun</h2>
        <input type="text" id="name" placeholder="Nama Lengkap">
        <input type="email" id="email" placeholder="Email">
        <div class="password-container">
            <input type="password" id="password" placeholder="Password">
            <button type="button" class="toggle-password" onclick="togglePassword('password')">👁️</button>
        </div>
        <button id="registerBtn">Daftar</button>
        <p>Sudah punya akun? <a href="{{ url('/') }}">Login</a></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
const getValue = (id) => document.getElementById(id)?.value;

document.getElementById('registerBtn').addEventListener('click', async (e) => {
    e.preventDefault();
    const name = getValue('name');
    const email = getValue('email');
    const password = getValue('password');

    if (!name || !email || !password) {
        alert('Mohon isi semua field');
        return;
    }

    try {
        const response = await fetch(`${API_URL}/auth/register`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username: name, email, password })
        });

        const data = await response.json();

        if (response.ok) {
            alert('Registrasi berhasil! Silakan login.');
            window.location.href = '{{ url("/") }}';
        } else {
            alert('Registrasi gagal: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan koneksi.');
    }
});

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    input.type = input.type === "password" ? "text" : "password";
}
</script>
@endpush
