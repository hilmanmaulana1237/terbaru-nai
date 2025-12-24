@extends('layouts.app')

@section('title', 'Login | Bersenandung')
@section('body-class', 'auth-page')

@section('content')
<div class="auth-wrapper">
    <!-- BRAND / SAMBUTAN -->
    <div class="auth-brand">
        <img src="{{ asset('assets/logo-bersenandung.png') }}" class="auth-logo">
        <h1>Bersenandung</h1>
        <p class="tagline">Sistem Informasi Penyewaan Alat Studio Musik</p>
        <p class="desc">
            Bersenandung menyediakan layanan penyewaan alat musik profesional
            seperti gitar, drum, piano, bass, dan sound system untuk kebutuhan
            latihan, rekaman, dan pertunjukan.
        </p>
    </div>

    <!-- FORM LOGIN -->
    <div class="auth-box">
        <h2>Login</h2>
        <input type="email" id="email" placeholder="Email">
        <div class="password-container">
            <input type="password" id="password" placeholder="Password">
            <button type="button" class="toggle-password" onclick="togglePassword('password')">👁️</button>
        </div>
        <button id="loginBtn">Masuk</button>
        <p>Belum punya akun? <a href="{{ url('/register') }}">Daftar sekarang</a></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
const getValue = (id) => document.getElementById(id)?.value;

document.getElementById('loginBtn').addEventListener('click', async (e) => {
    e.preventDefault();
    const email = getValue('email');
    const password = getValue('password');

    if (!email || !password) {
        alert('Mohon isi email dan password');
        return;
    }

    try {
        const response = await fetch(`${API_URL}/auth/login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });

        const data = await response.json();

        if (response.ok) {
            localStorage.setItem('token', data.token);
            localStorage.setItem('user', JSON.stringify(data.user));
            localStorage.setItem('role', data.user.role);
            localStorage.setItem('isLoggedIn', 'true');
            alert('Login berhasil!');
            window.location.href = '{{ url("/dashboard") }}';
        } else {
            alert('Login gagal: ' + (data.message || 'Email atau password salah'));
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
