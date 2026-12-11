
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bloomify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(255, 192, 224, 0.7) 0%, transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(223, 130, 200, 0.35) 0%, transparent 50%),
                linear-gradient(180deg, #fdfbf9 0%, #f7f1ee 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 920px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(18px);
            border: 1.5px solid rgba(197, 160, 125, 0.35);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 24px 55px rgba(219, 112, 168, 0.22);
        }

        .login-container {
            width: 100%;
            padding: 42px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-banner {
            position: relative;
            background: #ffe3f1;
            min-height: 540px;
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
                max-width: 430px;
            }
            .auth-banner {
                display: none;
            }
        }

        .logo {
            text-align: center;
            color: #e66cc5;
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .logo span {
            color: #a84e94;
        }

        h2 {
            text-align: center;
            color: #e76ac6;
            font-size: 25px;
            margin: 0 0 35px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 7px;
            color: #444;
        }

        input {
            width: 100%;
            height: 48px;
            border: 1.5px solid #f5d5ed;
            outline: none;
            border-radius: 14px;
            background: #fff8fc;
            padding: 0 16px;
            font-family: inherit;
            font-size: 13px;
            color: #4a2341;
            transition: all 0.2s ease;
        }

        input:focus {
            border-color: #e57bb2;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(229, 123, 178, 0.15);
        }

        .login-button {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, #e57bb2, #8c4a7b);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 22px rgba(140, 74, 123, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 26px rgba(140, 74, 123, 0.28);
        }
            height: 45px;
            border: none;
            border-radius: 10px;
            background: #f5a0d9;
            color: #542447;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            margin-top: 20px;
        }

        .login-button:hover {
            background: #e978c8;
            color: white;
        }

        .register-text {
            text-align: center;
            font-size: 12px;
            margin-top: 25px;
        }

        .register-text a {
            color: #ed65c4;
            text-decoration: none;
            font-weight: 600;
        }

        .social-text {
            text-align: center;
            font-size: 11px;
            color: #777;
            margin: 25px 0 12px;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .social-icons span {
            width: 32px;
            height: 32px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            background: white;
            box-shadow: 0 2px 8px #00000015;
            font-size: 16px;
        }

        .message {
            display: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .message.error {
            display: block;
            background: #ffe3e3;
            color: #b42318;
        }

        .message.success {
            display: block;
            background: #e5f8e9;
            color: #237a38;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #9d6290;
            text-decoration: none;
        }

        @media(max-width: 480px) {
            body {
                padding: 12px;
            }

            .login-container {
                min-height: 590px;
                padding: 30px 24px;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">
<div class="login-container">

    <div class="logo">
        Bloomify <span>✿</span>
    </div>

    <h2>Login</h2>

    <div id="message" class="message"></div>

    <form id="loginForm">

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                id="email"
                placeholder="Masukkan email Anda"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                id="password"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="login-button" id="loginButton">
            Masuk
        </button>

    </form>

    <p class="social-text">Atau masuk dengan</p>

   

    <div class="register-text">
        Belum punya akun?
        <a href="/register">Daftar</a>
    </div>

    <a href="/" class="back">← Kembali ke Beranda</a>

</div>

<div class="auth-banner">
    <img src="{{ asset('images/banner.jpg') }}" alt="Bloomify Aesthetic Flowers">
    <div class="auth-banner-overlay">
        <span style="display:inline-block; font-size:11px; font-weight:700; color:#8c4a7b; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:6px;">🌸 Bloomify</span>
        <h3 style="margin:0 0 6px; font-size:18px; color:#4a2341;">Fresh Blooms, Good Vibes Only</h3>
        <p style="margin:0; font-size:12.5px; color:#6c4f65; line-height:1.6;">Masuk untuk mulai memilih buket bunga estetik favoritmu dan kirimkan ke orang tersayang.</p>
    </div>
</div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const button = document.getElementById('loginButton');
    const message = document.getElementById('message');

    button.disabled = true;
    button.textContent = 'Memproses...';

    message.className = 'message';
    message.textContent = '';

    try {
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Login gagal.');
        }

        localStorage.setItem('bloomify_token', data.token);
        localStorage.setItem('bloomify_user', JSON.stringify(data.user));

        message.textContent = 'Login berhasil! Mengalihkan halaman...';
        message.className = 'message success';

        const targetUrl = (data.user && data.user.role === 'buyer') ? '/katalog' : '/dashboard';
        setTimeout(() => {
            window.location.href = targetUrl;
        }, 700);

        setTimeout(() => {
            window.location.href = '/dashboard';
        }, 700);

    } catch (error) {
        message.textContent = error.message;
        message.className = 'message error';

        button.disabled = false;
        button.textContent = 'Masuk';
    }
});
</script>

</body>
</html>
