<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login Admin</title>

    {{-- Import Bootstrap dan Google Fonts --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet" />

    {{-- Import Bootstrap Icons (untuk icon mata password) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />

    <style>
        /* Background dan layout utama halaman */
        body {
            background: linear-gradient(135deg, #36ACEA, #4db7e8);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        /* Container utama login */
        .login-container {
            background-color: #fff;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            width: 90%;
            max-width: 850px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        /* Bagian kiri: gambar ilustrasi */
        .login-image {
            flex: 1;
            background-color: #f0f8ff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        /* Gambar ilustrasi */
        .login-image img {
            width: 100%;
            max-width: 300px;
        }

        /* Bagian kanan: form login */
        .login-form {
            flex: 1;
            background-color: #FF4B8E;
            color: white;
            padding: 40px 30px;
        }

        .login-form h2 {
            font-weight: 600;
        }

        /* Styling form */
        .form-label {
            font-weight: 500;
        }

        .form-control {
            border-radius: 10px;
        }

        /* Tombol login */
        .btn-login {
            background-color: #36ACEA;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .btn-login:hover {
            background-color: #2896cc;
        }

        /* Tombol icon toggle password */
        .btn-toggle-pass {
            background: transparent;
            border: none;
            color: white;
            cursor: pointer;
            padding: 0 16px;
            display: flex;
            align-items: center;
            user-select: none;
            transition: color 0.3s ease;
            min-width: 48px;
            justify-content: center;
            font-size: 20px;
        }

        .btn-toggle-pass:hover {
            color: #ffccd9;
        }

        /* Styling untuk icon toggle password */
        .input-group-text {
            background: transparent;
            border: none;
            padding-left: 0;
            padding-right: 0;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="login-container">
        {{-- Kolom kiri: ilustrasi --}}
        <div class="login-image">
            <img src="{{ asset('images/login-concept-illustration_114360-739.avif') }}" alt="Login Illustration" />
        </div>

        {{-- Kolom kanan: form login --}}
        <div class="login-form">
            <h2 class="mb-4 text-center">Login Admin</h2>

            {{-- Menampilkan error dari session jika login gagal --}}
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- Form login admin --}}
            <form method="POST" action="{{ route('admin.login') }}">
                @csrf {{-- Token CSRF untuk keamanan --}}
                
                {{-- Input Username --}}
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required />
                </div>

                {{-- Input Password + Toggle eye --}}
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        />
                        {{-- Tombol untuk menampilkan/menyembunyikan password --}}
                        <button
                            type="button"
                            class="btn-toggle-pass input-group-text"
                            aria-label="Toggle password visibility"
                            onclick="togglePassword()"
                            title="Tampilkan / sembunyikan password"
                        >
                            <i id="eyeIcon" class="bi bi-eye-fill"></i>
                        </button>
                    </div>
                </div>

                {{-- Tombol Login --}}
                <button type="submit" class="btn btn-login w-100">Login</button>
            </form>
        </div>
    </div>

    {{-- Script untuk toggle password --}}
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.remove('bi-eye-fill');
                eyeIcon.classList.add('bi-eye-slash-fill');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('bi-eye-slash-fill');
                eyeIcon.classList.add('bi-eye-fill');
            }
        }
    </script>
</body>
</html>
