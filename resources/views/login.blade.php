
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
            background: #f5d5ed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-container {
            width: 100%;
            max-width: 390px;
            min-height: 620px;
            background: white;
            border-radius: 25px;
            padding: 35px 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 8px 30px #b76c9b22;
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
            height: 47px;
            border: none;
            outline: none;
            border-radius: 10px;
            background: #fbe3f3;
            padding: 0 15px;
            font-family: inherit;
            font-size: 12px;
        }

        input:focus {
            box-shadow: 0 0 0 2px #ed8bd2;
        }

        .login-button {
            width: 100%;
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
