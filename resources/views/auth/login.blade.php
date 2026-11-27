<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk · Fachri Laundry</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
<main class="login-screen">
    <section class="login-story" aria-label="Tentang Fachri Laundry">
        <a class="brand" href="{{ route('login') }}">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"></rect><path d="M4 8h16"></path><circle cx="12" cy="14" r="3.5"></circle><path d="M7 6h.01M9 6h.01"></path></svg></span>
            <span class="brand-copy"><span class="brand-name">Fachri Laundry</span><span class="brand-caption">Operasional harian</span></span>
        </a>
        <div class="story-copy">
            <p class="story-overline">Ruang kerja laundry</p>
            <h1 class="story-heading">Pekerjaan rapi, dari awal.</h1>
            <p class="story-description">Catat cucian masuk, pantau prosesnya, dan jaga setiap pesanan tetap teratur.</p>
        </div>
        <p class="story-foot">Fachri Laundry <span aria-hidden="true">·</span> Sistem kasir dan operasional</p>
    </section>

    <section class="login-side">
        <div class="login-box">
            <a class="brand" href="{{ route('login') }}">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"></rect><path d="M4 8h16"></path><circle cx="12" cy="14" r="3.5"></circle><path d="M7 6h.01M9 6h.01"></path></svg></span>
                <span class="brand-copy"><span class="brand-name">Fachri Laundry</span><span class="brand-caption">Masuk ke akun toko</span></span>
            </a>
            <h2 class="login-heading">Selamat bekerja.</h2>
            <p class="login-description">Masukkan akun Anda untuk membuka ruang kerja.</p>

            @if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif

            <form class="login-form" method="POST" action="{{ route('login.process') }}">
                @csrf
                <div><label class="form-label" for="username">Username</label><input class="form-control" id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus required></div>
                <div><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
                <label class="remember-row"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
                <button class="btn btn-primary login-submit" type="submit">Masuk ke ruang kerja</button>
            </form>
            <p class="login-foot">Gunakan akun yang diberikan oleh pengelola toko. Jika ada kendala, hubungi administrator.</p>
        </div>
    </section>
</main>
</body>
</html>
