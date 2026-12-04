<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login | Best Play Gaming</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/bestplay-logo.jpg') }}" type="image/jpeg">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Font dan ikon (sama dengan halaman lain) -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background-color: #f8f9fa;
            background-image:
                radial-gradient(circle at 12% 15%, rgba(59, 130, 246, 0.12), transparent 42%),
                radial-gradient(circle at 88% 85%, rgba(229, 72, 77, 0.10), transparent 40%);
            background-attachment: fixed;
            color: #212529;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        /* ---------- KARTU ---------- */
        .login-card {
            width: 100%;
            max-width: 900px;
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow:
                0 1px 3px rgba(15, 23, 42, 0.06),
                0 24px 60px rgba(15, 23, 42, 0.14);
        }

        /* ---------- SISI KIRI (LOGO) ---------- */
        .brand-panel {
            position: relative;
            background: #11100e;   /* sama dengan warna latar logo */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 22px;
            padding: 48px 32px;
            text-align: center;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(229, 72, 77, 0.28), transparent 68%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -58%);
            pointer-events: none;
        }

        .brand-logo {
            position: relative;
            width: 100%;
            max-width: 225px;       /* ukuran asli gambar, supaya tetap tajam */
            height: auto;
            display: block;
        }

        .brand-text {
            position: relative;
            color: #a8a29e;
            font-size: 14px;
            line-height: 1.6;
            max-width: 240px;
            margin: 0;
        }

        .brand-line {
            position: relative;
            width: 42px;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, #e5484d, #3b82f6);
        }

        /* ---------- SISI KANAN (FORM) ---------- */
        .form-panel {
            padding: 52px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #0f172a;
            margin: 0 0 6px;
        }

        .form-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin: 0 0 30px;
        }

        .field-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .field-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #94a3b8;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-wrap .form-control {
            height: 48px;
            padding-left: 44px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
            font-size: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .input-wrap .form-control::placeholder {
            color: #a0aec0;
        }

        .input-wrap .form-control:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.14);
        }

        .input-wrap .form-control:focus ~ .field-icon {
            color: #3b82f6;
        }

        .input-wrap .has-toggle {
            padding-right: 46px;
        }

        .toggle-password {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: #94a3b8;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .toggle-password:hover {
            background: #eef2f7;
            color: #475569;
        }

        .btn-login {
            height: 50px;
            border: 0;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            background: linear-gradient(135deg, #3b82f6, #2f6fed);
            box-shadow: 0 8px 20px rgba(47, 111, 237, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }

        .btn-login:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 12px 26px rgba(47, 111, 237, 0.36);
            color: #ffffff;
        }

        .btn-login:disabled {
            opacity: 0.75;
            cursor: not-allowed;
        }

        .login-error {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 14px;
            font-size: 13px;
            color: #dc3545;
            text-align: center;
        }

        .login-footer {
            margin-top: 30px;
            font-size: 12px;
            color: #9ca3af;
            text-align: center;
        }

        /* ---------- LAYAR KECIL ---------- */
        @media (max-width: 767px) {
            .login-card {
                grid-template-columns: 1fr;
                max-width: 440px;
            }

            .brand-panel {
                padding: 28px 24px 24px;
                gap: 14px;
            }

            .brand-logo { max-width: 150px; }
            .brand-text { display: none; }

            .form-panel { padding: 32px 26px 28px; }
            .form-title { font-size: 22px; }
        }
    </style>
</head>

<body>

<div class="login-page">

    <div class="login-card">

        <!-- SISI KIRI: LOGO -->
        <div class="brand-panel">
            <img
                src="{{ asset('assets/images/bestplay-logo.jpg') }}"
                alt="Best Play Gaming"
                class="brand-logo"
            >
            <div class="brand-line"></div>
            <p class="brand-text">
                Sistem Informasi Rental PlayStation
            </p>
        </div>

        <!-- SISI KANAN: FORM LOGIN -->
        <div class="form-panel">

            <h1 class="form-title">Selamat Datang</h1>
            <p class="form-subtitle">Masuk ke akun Anda untuk melanjutkan.</p>

            <form id="loginForm" autocomplete="on">

                <div class="mb-3">
                    <label class="field-label" for="username">Username</label>

                    <div class="input-wrap">
                        <input
                            type="text"
                            name="username"
                            id="username"
                            class="form-control"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            autofocus
                            required
                        >
                        <i class="ti ti-user field-icon"></i>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="field-label" for="password">Password</label>

                    <div class="input-wrap">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control has-toggle"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <i class="ti ti-lock field-icon"></i>

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                            title="Tampilkan password"
                        >
                            <i class="ti ti-eye" id="iconMata"></i>
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="btn btn-login w-100"
                    id="btnLogin"
                >
                    Login
                </button>

                <!-- PESAN ERROR LOGIN -->
                <div
                    id="loginError"
                    class="login-error"
                    role="alert"
                >
                    <i class="ti ti-alert-circle"></i>
                    <span id="loginErrorText"></span>
                </div>

            </form>

            <div class="login-footer">
                &copy; {{ date('Y') }} Best Play Gaming
            </div>

        </div>

    </div>

</div>

<script>
    const loginError = document.getElementById("loginError");
    const loginErrorText = document.getElementById("loginErrorText");
    const btnLogin = document.getElementById("btnLogin");

    function showLoginError(message) {
        loginErrorText.textContent = message;
        loginError.style.display = "flex";
    }

    function hideLoginError() {
        loginError.style.display = "none";
    }

    // Sembunyikan error saat user mengetik lagi
    document.getElementById("username").addEventListener("input", hideLoginError);
    document.getElementById("password").addEventListener("input", hideLoginError);

    // Tampilkan / sembunyikan password
    document.getElementById("togglePassword").addEventListener("click", function () {
        const input = document.getElementById("password");
        const ikon = document.getElementById("iconMata");
        const tampil = input.type === "password";

        input.type = tampil ? "text" : "password";
        ikon.className = tampil ? "ti ti-eye-off" : "ti ti-eye";
        this.setAttribute("aria-label", tampil ? "Sembunyikan password" : "Tampilkan password");
        this.title = tampil ? "Sembunyikan password" : "Tampilkan password";
    });

    document.getElementById("loginForm").addEventListener("submit", async function (e) {
        e.preventDefault();

        hideLoginError();

        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value;

        btnLogin.disabled = true;
        btnLogin.textContent = "Memproses...";

        try {
            const response = await fetch("/login", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ username: username, password: password })
            });

            const data = await response.json();

            if (!response.ok) {
                showLoginError(data.message || "Login gagal.");
                btnLogin.disabled = false;
                btnLogin.textContent = "Login";
                return;
            }

            // Halaman lain masih membaca role dan username dari localStorage
            localStorage.setItem("role", data.role);
            localStorage.setItem("username", data.username);

            window.location.href = data.redirect;
        } catch (err) {
            showLoginError("Tidak dapat terhubung ke server.");
            btnLogin.disabled = false;
            btnLogin.textContent = "Login";
        }
    });
</script>

</body>
</html>