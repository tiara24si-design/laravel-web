<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Politeknik Caltex Riau</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }


        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #f4f7fb;
            position: relative;
            overflow-x: hidden;
            padding: 20px;
        }


        /* Dekorasi lingkaran lembut di sudut layar */
        body::before {
            content: '';
            position: fixed;
            top: -120px;
            left: -120px;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(219, 232, 250, 0.85) 0%, rgba(244, 247, 251, 0) 70%);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }


        body::after {
            content: '';
            position: fixed;
            bottom: -150px;
            right: -100px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(219, 232, 250, 0.85) 0%, rgba(244, 247, 251, 0) 70%);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }


        .wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 430px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }


        /* Bagian Logo PCR */
        .logo-container {
            margin-bottom: 22px;
            text-align: center;
        }


        .logo-container img {
            width: 125px;
            height: 125px;
            object-fit: contain;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            background-color: #ffffff;
        }


        /* Card Utama */
        .login-card {
            width: 100%;
            background: #ffffff;
            border-radius: 14px;
            padding: 36px 32px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }


        .login-header {
            text-align: center;
            margin-bottom: 26px;
        }


        .login-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }


        .login-header p {
            font-size: 13px;
            color: #94a3b8;
        }


        /* Pesan Error Validasi */
        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            font-size: 13px;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
        }


        .alert-error ul {
            margin-left: 16px;
        }


        /* Input Group */
        .form-group {
            position: relative;
            margin-bottom: 16px;
        }


        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            display: flex;
            align-items: center;
            pointer-events: none;
        }


        .form-control {
            width: 100%;
            height: 46px;
            padding: 10px 42px 10px 42px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            color: #334155;
            background-color: #ffffff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }


        .form-control::placeholder {
            color: #94a3b8;
        }


        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }


        /* Tombol Show/Hide Password */
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            padding: 4px;
        }


        .toggle-password:hover {
            color: #1e293b;
        }


        /* Pilihan Jenis Pengguna (Hanya Mahasiswa & Dosen) */
        .role-section {
            margin-top: 18px;
            margin-bottom: 24px;
        }


        .role-label-title {
            display: block;
            font-size: 13px;
            color: #475569;
            margin-bottom: 12px;
        }


        .role-options {
            display: flex;
            align-items: center;
            gap: 48px;
        }


        .radio-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 14px;
            color: #334155;
            user-select: none;
        }


        .radio-item input[type="radio"] {
            appearance: none;
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border: 1.8px solid #94a3b8;
            border-radius: 50%;
            display: grid;
            place-content: center;
            cursor: pointer;
            transition: border-color 0.2s;
        }


        .radio-item input[type="radio"]::before {
            content: "";
            width: 9px;
            height: 9px;
            border-radius: 50%;
            transform: scale(0);
            transition: transform 0.15s ease-in-out;
            background-color: #2563eb;
        }


        .radio-item input[type="radio"]:checked {
            border-color: #2563eb;
        }


        .radio-item input[type="radio"]:checked::before {
            transform: scale(1);
        }


        /* Tombol Masuk */
        .btn-submit {
            width: 100%;
            height: 46px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }


        .btn-submit:hover {
            background-color: #1d4ed8;
        }


        .btn-submit:active {
            transform: scale(0.99);
        }


        /* Footer */
        .footer-text {
            margin-top: 32px;
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
        }
    </style>
</head>
<body>


    <div class="wrapper">
        <!-- Logo Politeknik Caltex Riau -->
        <div class="logo-container">
            <img src="{{ asset('images/logo-pcr.webp') }}" alt="Logo Politeknik Caltex Riau">
        </div>


        <!-- Card Login -->
        <div class="login-card">
            <div class="login-header">
                <h1>Selamat Datang</h1>
                <p>Silakan masuk untuk melanjutkan ke sistem</p>
            </div>


            <!-- Menampilkan error jika input kosong / salah -->
            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <form action="{{ route('login.process') }}" method="POST">
                @csrf


                <!-- Input Email atau Username -->
                <div class="form-group">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        name="identity"
                        class="form-control"
                        placeholder="Email atau Username"
                        value="{{ old('identity') }}"
                        required
                    >
                </div>


                <!-- Input Password -->
                <div class="form-group">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                        </svg>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Password"
                        required
                    >
                    <button type="button" class="toggle-password" onclick="togglePassword()" title="Lihat/Sembunyikan Password">
                        <svg id="eye-icon" width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                        </svg>
                    </button>
                </div>


                <!-- Pilihan Jenis Pengguna (Admin Sudah Dihapus) -->
                <div class="role-section">
                    <span class="role-label-title">Pilih Jenis Pengguna</span>
                    <div class="role-options">
                        <label class="radio-item">
                            <input type="radio" name="role" value="mahasiswa" {{ old('role', 'mahasiswa') == 'mahasiswa' ? 'checked' : '' }}>
                            <span>Mahasiswa</span>
                        </label>


                        <label class="radio-item">
                            <input type="radio" name="role" value="dosen" {{ old('role') == 'dosen' ? 'checked' : '' }}>
                            <span>Dosen</span>
                        </label>
                    </div>
                </div>


                <!-- Tombol Masuk -->
                <button type="submit" class="btn-submit">Masuk</button>
            </form>
        </div>


        <!-- Footer -->
        <div class="footer-text">
            Politeknik Caltex Riau | Sistem Informasi Akademik
        </div>
    </div>


    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');


            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.style.color = '#2563eb';
            } else {
                passwordInput.type = 'password';
                eyeIcon.style.color = '#64748b';
            }
        }
    </script>


</body>
</html>