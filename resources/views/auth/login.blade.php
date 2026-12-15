<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JoyBite</title>
    <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
    <style>
        .page-login * { box-sizing: border-box; margin: 0; padding: 0; }

        .page-login {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            max-width: 1000px;
            width: 100%;
            align-items: center;
        }

        .login-left h1 {
            font-size: clamp(2.4rem, 4vw, 3.5rem);
            line-height: 1.1;
            letter-spacing: -0.03em;
            color: var(--joy-text);
            font-weight: 800;
        }

        .login-left p {
            margin-top: 1.25rem;
            color: var(--joy-muted);
            line-height: 1.7;
            max-width: 380px;
        }

        .login-right {
            display: flex;
            justify-content: flex-end;
        }

        .login-card {
            background: var(--joy-white);
            border: 1px solid var(--joy-border);
            padding: 3rem 2rem;
            border-radius: 22px;
            box-shadow: 0 12px 32px rgba(180, 140, 20, 0.1);
            width: 100%;
            max-width: 420px;
        }

        .login-card h2 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1.8rem;
            color: var(--joy-text);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            overflow: hidden;
            clip: rect(0 0 0 0);
            white-space: nowrap;
            border: 0;
        }

        .login-card input {
            width: 100%;
            padding: 1rem;
            background: var(--joy-soft);
            border: 2px solid transparent;
            border-radius: 12px;
            outline: none;
            font: inherit;
            font-size: 1rem;
            color: var(--joy-text);
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .login-card input:focus {
            border-color: var(--joy-amber);
            background: var(--joy-white);
        }

        .login-card button {
            width: 100%;
            background: var(--joy-yellow);
            color: var(--joy-text);
            font: inherit;
            font-weight: 800;
            font-size: 1.05rem;
            padding: 1rem;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
            box-shadow: var(--joy-shadow-button);
        }

        .login-card button:hover {
            background: var(--joy-yellow-hover);
            transform: translateY(-1px);
        }

        .error-msg {
            color: var(--joy-danger);
            background: var(--joy-danger-soft);
            border: 1px solid #F5C6C0;
            border-radius: 10px;
            text-align: center;
            margin-top: 1rem;
            padding: 10px 12px;
            font-size: 0.9rem;
            font-weight: 600;
            display: none;
        }

        .demo-accounts {
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px dashed var(--joy-border);
            color: var(--joy-muted);
            font-size: 0.8rem;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2rem;
            }

            .login-left h1 {
                font-size: 2.4rem;
            }

            .login-left p {
                margin-inline: auto;
            }

            .login-right {
                justify-content: center;
            }

            .login-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>

<body class="page-login">

    <div class="login-wrapper">
        <div class="login-left">
            <h1>Selamat Datang<br>di JoyBite!</h1>
        </div>

        <div class="login-right">
            <div class="login-card">
                <h2>Login</h2>
                <form id="formLogin">
                    <div class="form-group">
                        <label class="sr-only" for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Email" autocomplete="email" required>
                    </div>
                    <div class="form-group">
                        <label class="sr-only" for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password" required>
                    </div>
                    <button type="submit">Masuk</button>
                    <p class="error-msg" id="pesanError" role="alert"></p>
                </form>
                <div class="demo-accounts">
                    Demo: admin1@joybite.test / penjual1@joybite.test / pembeli1@joybite.test<br>
                    Password semua akun: <strong>password123</strong>
                </div>
            </div>
        </div>
    </div>

    <script>
        const baseURL = "{{ url('/') }}";

        function redirectByRole(role) {
            if (role === 'admin') {
                window.location.href = "{{ url('/admin/validasi.php') }}";
            } else if (role === 'penjual') {
                window.location.href = "{{ url('/penjual/index.html') }}";
            } else {
                window.location.href = "{{ url('/pembeli/menu.php') }}";
            }
        }

        if (localStorage.getItem("isLoggedIn") === "true") {
            redirectByRole(localStorage.getItem("role"));
        }

        document.getElementById('formLogin').addEventListener('submit', function (e) {
            e.preventDefault();

            fetch(`${baseURL}/login.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: document.getElementById('email').value,
                    password: document.getElementById('password').value
                })
            })
                .then(response => response.json())
                .then(hasil => {
                    if (hasil.status !== "success") {
                        const pesanError = document.getElementById('pesanError');
                        pesanError.innerText = hasil.message;
                        pesanError.style.display = "block";
                        return;
                    }

                    localStorage.setItem("isLoggedIn", "true");
                    localStorage.setItem("role", hasil.data.role);
                    localStorage.setItem("id_user", hasil.data.id_user);
                    localStorage.setItem("username", hasil.data.nama);
                    localStorage.setItem("email", hasil.data.email);

                    if (hasil.data.id_pembeli) {
                        localStorage.setItem("id_pembeli", hasil.data.id_pembeli);
                    } else {
                        localStorage.removeItem("id_pembeli");
                    }

                    if (hasil.data.id_penjual) {
                        localStorage.setItem("id_penjual", hasil.data.id_penjual);
                        localStorage.setItem("nama_toko", hasil.data.nama_toko || hasil.data.nama);
                    } else {
                        localStorage.removeItem("id_penjual");
                    }

                    redirectByRole(hasil.data.role);
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
</body>

</html>