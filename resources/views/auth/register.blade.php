<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | {{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            min-height: 100vh;
        }
        .auth-card {
            border-radius: 1rem;
            box-shadow: 0 20px 40px rgba(0,0,0,.15);
            border: none;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-6 col-lg-4">
        <div class="card auth-card p-4">
            <h4 class="fw-bold text-center mb-2">Register</h4>
            <p class="text-muted text-center mb-4">
                Buat akun baru
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Sebagai</label>
                    <select name="jenis_peminjam"
                        class="form-control @error('jenis_peminjam') is-invalid @enderror"
                        required>
                        <option value="">-- Pilih --</option>
                        <option value="guru" {{ old('jenis_peminjam')=='guru' ? 'selected' : '' }}>
                            Guru
                        </option>
                        <option value="siswa" {{ old('jenis_peminjam')=='siswa' ? 'selected' : '' }}>
                            Siswa
                        </option>
                        <option value="umum" {{ old('jenis_peminjam')=='umum' ? 'selected' : '' }}>
                            Umum
                        </option>
                    </select>

                    @error('jenis_peminjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control"
                           required>
                </div>

                <button class="btn btn-primary w-100">
                    Register
                </button>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="small text-decoration-none">
                        Sudah punya akun? Login
                    </a>
                </div>
            </form>
        </div>

        <p class="text-center text-white mt-4 small opacity-75">
            © {{ date('Y') }} Exel Andre Rhazade
        </p>
    </div>
</div>

</body>
</html>
