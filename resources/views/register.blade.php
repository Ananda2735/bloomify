
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Bloomify</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
            font-family: 'Poppins', sans-serif;
            padding: 25px;
            color: #333;
        }

        .register-container {
            width: 100%;
            max-width: 390px;
        }

        .logo {
            text-align: center;
            color: #e879cf;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .logo span {
            color: #bd64a9;
        }

        h1 {
            text-align: center;
            color: #e879cf;
            font-size: 22px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-size: 11px;
            margin-bottom: 6px;
            font-weight: 500;
        }

        .input-box {
            display: flex;
            align-items: center;
            background: #fce4f4;
            border-radius: 9px;
            padding: 0 12px;
            box-shadow: 0 2px 3px #00000020;
        }

        .input-box span {
            margin-right: 10px;
            font-size: 15px;
        }

        input {
            width: 100%;
            padding: 12px 0;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 11px;
        }

        .toggle {
            cursor: pointer;
        }

        .register-button {
            display: block;
            width: 145px;
            margin: 24px auto 0;
            padding: 12px;
            background: #f5a5dc;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 3px 4px #00000025;
        }

        .register-button:hover {
            background: #ed8dce;
        }

        .register-button:disabled {
            opacity: .6;
            cursor: wait;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }

        a {
            color: #e879cf;
            text-decoration: none;
        }

        .social-title {
            text-align: center;
            font-size: 11px;
            margin-top: 20px;
            color: #777;
        }

        .socials {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 12px;
        }

        .socials span {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 2px 5px #00000020;
            font-weight: bold;
        }

        .message {
            display: none;
            padding: 11px;
            border-radius: 8px;
            font-size: 11px;
            margin-bottom: 15px;
        }

        .error {
            background: #ffe8e8;
            color: #b42318;
        }

        .success {
            background: #e6f8ec;
            color: #16803c;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 940px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(18px);
            border: 1.5px solid #ffd1e8;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 24px 55px rgba(219, 112, 168, 0.22);
        }

        .auth-banner {
            position: relative;
            background: #ffe3f1;
            min-height: 580px;
            display: flex;
            align-items: flex-end;
            padding: 32px;
        }

        .auth-banner img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .auth-banner-overlay {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(12px);
            border: 1px solid #ffd6eb;
            border-radius: 20px;
            padding: 20px 22px;
            color: #4a2341;
        }

        @media (max-width: 768px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
                max-width: 450px;
            }
            .auth-banner {
                display: none;
            }
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
        }
    </style>
</head>

<body>

<div class="auth-wrapper">
<div class="register-container">

    <div class="logo">
        Bloomify <span>✿</span>
    </div>

    <h1>Daftar</h1>

    <div id="message" class="message"></div>

    <form id="registerForm">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <div class="input-box">
                <span>♙</span>
                <input
                    type="text"
                    id="name"
                    placeholder="Harap Masukkan Nama Lengkap..."
                    required
                    maxlength="255"
                >
            </div>
        </div>

        <div class="form-group">
            <label>Email</label>
            <div class="input-box">
                <span>✉</span>
                <input
                    type="email"
                    id="email"
                    placeholder="Masukkan Email Anda"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-box">
                <span>♙</span>
                <input
                    type="password"
                    id="password"
                    placeholder="Buat Kata Sandi"
                    minlength="8"
                    required
                >
                <span class="toggle" data-target="password">◉</span>
            </div>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <div class="input-box">
                <span>♙</span>
                <input
                    type="password"
                    id="password_confirmation"
                    placeholder="Masukkan Ulang Sandi"
                    minlength="8"
                    required
                >
                <span class="toggle" data-target="password_confirmation">◉</span>
            </div>
        </div>

        <div class="form-group">
            <label>Kode Referral (Opsional)</label>
            <div class="input-box">
                <span>♧</span>
                <input
                    type="text"
                    id="referral"
                    placeholder="Kode Referral (Opsional)"
                >
            </div>
        </div>

        <button type="submit" class="register-button" id="registerButton">
            Daftar
        </button>

    </form>

    <p class="social-title">Atau daftar menggunakan</p>

    <div class="socials">
        <span style="color:#4285F4">G</span>
        <span style="color:#1877F2">f</span>
        <span style="color:#E1306C">◎</span>
        <span style="color:#111">♪</span>
    </div>

    <p class="login-link">
        Sudah punya akun?
        <a href="/login">Masuk</a>
    </p>

    <a href="/" class="back">← Kembali ke Beranda</a>

</div>

<div class="auth-banner">
    <img src="{{ asset('images/banner.jpg') }}" alt="Bloomify Aesthetic Bouquet">
    <div class="auth-banner-overlay">
        <span style="display:inline-block; font-size:11px; font-weight:700; color:#8c4a7b; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:6px;">🎀 Join Bloomify</span>
        <h3 style="margin:0 0 6px; font-size:18px; color:#4a2341;">Curated Blooms For Every Moment</h3>
        <p style="margin:0; font-size:12.5px; color:#6c4f65; line-height:1.6;">Daftar sekarang dan nikmati kemudahan pesan buket bunga segar dengan desain kekinian.</p>
    </div>
</div>
</div>

<script>
    const form = document.getElementById('registerForm');
    const button = document.getElementById('registerButton');
    const message = document.getElementById('message');

    document.querySelectorAll('.toggle').forEach(item => {
        item.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);

            input.type = input.type === 'password'
                ? 'text'
                : 'password';
        });
    });

    function showMessage(text, type = 'error') {
        message.textContent = text;
        message.className = 'message ' + type;
        message.style.display = 'block';
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        message.style.display = 'none';

        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('password_confirmation').value;

        if (password.length < 8) {
            showMessage('Password minimal 8 karakter.');
            return;
        }

        if (password !== confirmation) {
            showMessage('Konfirmasi password tidak sama.');
            return;
        }

        button.disabled = true;
        button.textContent = 'Memproses...';

        try {
            const response = await fetch('/api/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: name,
                    email: email,
                    password: password,
                    password_confirmation: confirmation,
                    role: 'buyer'
                })
            });

            const data = await response.json();

            if (!response.ok) {
                if (data.errors) {
                    const firstError = Object.values(data.errors)[0][0];
                    throw new Error(firstError);
                }

                throw new Error(data.message || 'Registrasi gagal.');
            }

            if (!data.token || !data.user) {
                throw new Error('Respons registrasi tidak lengkap.');
            }

            localStorage.setItem('bloomify_token', data.token);

            localStorage.setItem(
                'bloomify_user',
                JSON.stringify(data.user)
            );

            showMessage('Registrasi berhasil! Selamat datang di Bloomify.', 'success');

            setTimeout(() => {
                window.location.href = '/dashboard';
            }, 1000);

        } catch (error) {
            showMessage(error.message);
        } finally {
            button.disabled = false;
            button.textContent = 'Daftar';
        }
    });
</script>

</body>
</html>
