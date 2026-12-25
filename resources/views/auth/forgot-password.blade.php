<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SIPENA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: linear-gradient(rgba(168, 11, 16, 0.6), rgb(168, 11, 16)), url(https://smb.telkomuniversity.ac.id/wp-content/uploads/2025/12/Banner-Telkom-University-Kampus-Purwokerto_updated.jpg);
            background-size: cover;
            background-position: center;
            padding: 20px;
        }
        .card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 36px 32px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
        }
        .card-title {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 8px;
        }
        .card-subtitle {
            text-align: center;
            font-size: 13px;
            color: #666;
            margin-bottom: 24px;
        }
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }
        .input-wrapper { position: relative; }
        .form-input {
            width: 100%;
            padding: 12px 40px 12px 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-input:focus { border-color: #e51b24; }
        .input-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }
        .hint-text {
            font-size: 11px;
            color: #777;
            margin-top: 4px;
        }
        .alert-error {
            background-color: #fdecea;
            color: #c0392b;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #e51b24;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }
        .btn-submit:hover { background-color: #c8141c; }
        .form-footer {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #555;
        }
        .form-footer a {
            color: #e51b24;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2 class="card-title">Lupa Password</h2>
        <p class="card-subtitle">Masukkan username dan email terdaftar untuk membuat password baru.</p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="input-wrapper">
                    <input type="text" name="username" class="form-input" value="{{ old('username') }}" placeholder="Username" required>
                    <i class="fa-regular fa-circle-user input-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <div class="input-wrapper">
                    <input type="email" name="email" class="form-input" value="{{ old('email') }}" placeholder="nama@telkomuniversity.ac.id" required>
                    <i class="fa-regular fa-envelope input-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <div class="input-wrapper">
                    <input type="password" name="password" id="newPassword" class="form-input" placeholder="Password Baru" required>
                    <i class="fa-solid fa-eye input-icon toggle-pass" data-target="newPassword" style="cursor: pointer;" title="Lihat Password"></i>
                </div>
                <div class="hint-text">Minimal 8 karakter, kombinasi huruf besar, huruf kecil, angka, dan simbol.</div>
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password Baru</label>
                <div class="input-wrapper">
                    <input type="password" name="password_confirmation" id="confirmPassword" class="form-input" placeholder="Ulangi Password Baru" required>
                    <i class="fa-solid fa-eye input-icon toggle-pass" data-target="confirmPassword" style="cursor: pointer;" title="Lihat Password"></i>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Reset Password <i class="fa-solid fa-key"></i>
            </button>

            <div class="form-footer">
                Kembali ke <a href="{{ route('login') }}">Login</a>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('.toggle-pass').forEach(icon => {
            icon.addEventListener('click', function () {
                const input = document.getElementById(this.getAttribute('data-target'));
                if (!input) return;
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                this.classList.toggle('fa-eye', !isPassword);
                this.classList.toggle('fa-eye-slash', isPassword);
            });
        });
    </script>
</body>
</html>
