<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Kantin Go</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;800&family=Nunito+Sans:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        :root { --hijau: #14463a; --kuning: #ffc53d; --cabai: #d9432f; --nasi: #fbfaf6; --teks: #1f2a27; --garis: #d8ddd5; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito Sans', Arial, sans-serif; color: var(--teks); background: var(--nasi); min-height: 100vh; display: grid; grid-template-columns: 1.1fr 1fr; }
        h1, h2, .merek { font-family: 'Baloo 2', Arial, sans-serif; }

        .papan { background: var(--hijau); color: #fff; padding: 48px 56px; display: flex; flex-direction: column; justify-content: space-between; gap: 32px; }
        .merek { font-size: 30px; font-weight: 800; }
        .merek i { color: var(--kuning); margin-right: 10px; }
        .papan h1 { font-size: 46px; line-height: 1.12; max-width: 12em; }
        .papan p { margin-top: 14px; font-size: 17px; max-width: 30em; opacity: .85; }
        .peran { list-style: none; border-top: 2px dashed rgba(255,255,255,.3); }
        .peran li { display: flex; gap: 16px; align-items: center; padding: 16px 0; border-bottom: 2px dashed rgba(255,255,255,.3); }
        .peran i { width: 28px; text-align: center; color: var(--kuning); font-size: 20px; }
        .peran b { width: 80px; }

        .isi { display: flex; align-items: center; justify-content: center; padding: 40px 24px; }
        .form { width: 100%; max-width: 380px; }
        h2 { font-size: 32px; }
        .waktu { margin: 2px 0 28px; color: #5d6b66; min-height: 22px; }
        label.judul { display: block; font-weight: 700; margin-bottom: 6px; }
        .kotak { position: relative; margin-bottom: 18px; }
        .kotak input { width: 100%; font: inherit; padding: 13px 46px 13px 14px; border: 2px solid var(--garis); border-radius: 10px; background: #fff; }
        .kotak input:focus { outline: none; border-color: var(--hijau); box-shadow: 0 0 0 4px rgba(20,70,58,.15); }
        .mata { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); border: 0; background: none; padding: 8px; cursor: pointer; color: #5d6b66; }
        .baris { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; font-size: 14px; }
        a { color: var(--hijau); font-weight: 700; }
        .tombol { width: 100%; font: 700 16px 'Nunito Sans', Arial, sans-serif; padding: 14px; border: 0; border-radius: 10px; background: var(--kuning); color: var(--teks); cursor: pointer; }
        .tombol:hover { background: #f5b41f; }
        button:focus-visible, a:focus-visible { outline: 3px solid var(--hijau); outline-offset: 2px; }
        .daftar { text-align: center; margin-top: 20px; }
        .salah { color: var(--cabai); font-size: 14px; margin: -10px 0 16px; }
        .info { background: #e3f1e8; padding: 10px 14px; border-radius: 8px; margin-bottom: 18px; }

        @media (max-width: 800px) {
            body { grid-template-columns: 1fr; }
            .papan { padding: 28px 24px; }
            .papan h1 { font-size: 30px; }
            .peran { display: none; }
        }
    </style>
</head>
<body>
    <section class="papan">
        <div class="merek"><i class="fas fa-utensils"></i>Kantin Go</div>

        <div>
            <h1>Pesan makan di kantin tanpa antre</h1>
            <p>Lihat menu yang tersedia hari ini, pesan, lalu ambil saat sudah siap.</p>
        </div>

        <ul class="peran">
            <li><i class="fas fa-user"></i><b>Pembeli</b><span>Pesan makanan dan lihat riwayat belanja</span></li>
            <li><i class="fas fa-store"></i><b>Penjual</b><span>Atur menu dan proses pesanan masuk</span></li>
            <li><i class="fas fa-user-shield"></i><b>Admin</b><span>Kelola kantin dan pantau laporan</span></li>
        </ul>
    </section>

    <main class="isi">
        <div class="form">
            <h2>Masuk ke akun</h2>
            <div class="waktu" id="waktu"></div>

            @if (session('status'))
                <div class="info">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label class="judul" for="email">Email</label>
                <div class="kotak">
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@kantingo.test" required autofocus autocomplete="username">
                </div>
                @error('email')
                    <div class="salah">{{ $message }}</div>
                @enderror

                <label class="judul" for="password">Kata sandi</label>
                <div class="kotak">
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                    <button type="button" class="mata" id="mata" aria-label="Tampilkan kata sandi"><i class="fas fa-eye"></i></button>
                </div>
                @error('password')
                    <div class="salah">{{ $message }}</div>
                @enderror

                <div class="baris">
                    <label><input type="checkbox" name="remember"> Ingat saya</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    @endif
                </div>

                <button type="submit" class="tombol">Masuk</button>
            </form>

            @if (Route::has('register'))
                <p class="daftar">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pembeli</a></p>
            @endif
        </div>
    </main>

    <script>
        const sandi = document.getElementById('password');
        const mata = document.getElementById('mata');
        mata.addEventListener('click', () => {
            const tampil = sandi.type === 'password';
            sandi.type = tampil ? 'text' : 'password';
            mata.innerHTML = '<i class="fas ' + (tampil ? 'fa-eye-slash' : 'fa-eye') + '"></i>';
            mata.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });

        function jam() {
            document.getElementById('waktu').textContent = new Date().toLocaleString('id-ID', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
            });
        }
        jam();
        setInterval(jam, 1000);
    </script>
</body>
</html>