<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        h2 { margin-bottom: 8px; color: #222; }
        .subtitle { color: #777; margin-bottom: 25px; font-size: 14px; }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 7px;
            outline: none;
            font-size: 14px;
        }
        input:focus { border-color: #2563eb; }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        button:disabled { background: #93b4f5; cursor: not-allowed; }

        #message { margin-top: 15px; font-size: 14px; text-align: center; min-height: 18px; }
        #message.error { color: #dc2626; }
        #message.success { color: #16a34a; }

        .register-link { text-align: center; margin-top: 20px; font-size: 14px; color: #777; }
        .register-link a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>

<div class="login-container">

    <h2>Masuk</h2>
    <p class="subtitle">Silakan login untuk melanjutkan ke Hibrizi Store.</p>

    <form id="loginForm">

        <input type="email" id="email" placeholder="Email" required autocomplete="username">

        <input type="password" id="password" placeholder="Password" required autocomplete="current-password">

        <button type="submit" id="submitBtn">Login</button>

    </form>

    <p id="message"></p>

    <div class="register-link">
        Belum punya akun?
        <a href="index.php?action=register">Daftar</a>
    </div>

</div>

<script>
    const form = document.getElementById('loginForm');
    const message = document.getElementById('message');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        message.className = '';
        message.textContent = '';
        submitBtn.disabled = true;

        try {
            const response = await fetch('index.php?action=authenticate', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: document.getElementById('email').value.trim(),
                    password: document.getElementById('password').value
                })
            });

            const result = await response.json();

            message.textContent = result.message;

            if (result.success) {
                message.className = 'success';

                // Admin diarahkan ke dashboard, pelanggan ke beranda
                const target = result.user.role === 'admin' ? 'dashboard' : 'beranda';

                setTimeout(() => {
                    window.location.href = 'index.php?action=' + target;
                }, 600);
            } else {
                message.className = 'error';
                submitBtn.disabled = false;
            }
        } catch (error) {
            message.className = 'error';
            message.textContent = 'Tidak dapat terhubung ke server.';
            submitBtn.disabled = false;
        }
    });
</script>

</body>
</html>
