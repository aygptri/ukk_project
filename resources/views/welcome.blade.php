<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Sistem Peminjaman alat') }}</title>
        <link rel="shortcut icon" href="{{ asset('assets/logo.png') }}" type="image/png">



    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

   <style>
    body {
        font-family: 'Inter', sans-serif;
        min-height: 100vh;
        background: linear-gradient(
            135deg,
            #0d6efd 0%,
            #3b82f6 45%,
            #22c55e 100%
        );
        overflow-x: hidden;
    }

    .hero-glass {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        border-radius: 1.5rem;
        padding: 3rem 2rem;
    }

    .circle-image {
        width: 380px;
        height: 380px;
        border-radius: 50%;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 30px 60px rgba(0,0,0,.25);
        margin: auto;
    }

    .circle-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .form-card {
    border: none;
    border-radius: 1.25rem;
    box-shadow: 0 25px 50px rgba(0,0,0,.15);
}

    .form-card img {
        max-height: 260px;
        object-fit: contain;
    }

    .form-control {
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
    }

    .btn-primary {
        border-radius: 0.75rem;
        padding: 0.75rem;
    }

       
            .img-wrapper {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa; 
    }

    .img-wrapper img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }



</style>

</head>
<body>

<section class="min-vh-100 d-flex align-items-center text-white">
    <div class="container">
        <div class="row align-items-center gy-5">

            <div class="col-lg-6 text-center text-lg-start">
                <h1 class="fw-bold mb-3">
                    Sistem Peminjaman Alat(PENALAT)
                </h1>

                <p class="lead opacity-75">
                    Platform digital untuk mengelola peminjaman dan pengembalian alat
                    secara cepat, tertib, dan efisien.
                </p>

                <p class="opacity-75">
                    silahkan buat akun dan login untuk mengakses sistem peminjaman alat.
                </p>

                <div class="mt-4 opacity-75">
                    <small>Scroll ke bawah untuk masuk</small><br>
                    <i class="bi bi-chevron-down fs-3"></i>
                </div>
            </div>

            <div class="col-lg-6 text-center">
                <div class="circle-image">
                    <img src="{{ asset('assets/welcome.png') }}" alt="Welcome" >
                </div>
            </div>

        </div>
    </div>
</section>


<section class="bg-light py-5">
    <div class="container d-flex justify-content-center">
        <div class="col-lg-8">

            <div class="card form-card overflow-hidden">
                <div class="row g-0">

                   <div class="col-md-5 d-none d-md-flex h-200">
                        <div class="img-wrapper">
                            <img src="{{ asset('assets/penalat.jpeg') }}" alt="Login Illustration">
                        </div>
                    </div>




                    <div class="col-md-7">
                        <div class="p-4 p-lg-5">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <h4 class="fw-bold mb-3 text-center">
                                Login Akun
                            </h4>

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="mb-3">
                                    <input type="email" name="email"
                                            class="form-control"
                                            placeholder="Email"
                                            value="{{ old('email') }}"
                                            required>
                                </div>

                                <div class="mb-3">
                                    <input type="password" name="password"
                                           class="form-control"
                                           placeholder="Password"
                                           required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    Masuk
                                </button>
                            </form>

                            <p class="text-center mt-3 small text-muted">
                                Sudah punya akun?
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}">Daftar di sini</a>
                                @endif
                            </p>

                        </div>
                    </div>

                </div>
            </div>

            <p class="text-center text-black mt-4 small opacity-75">
                © {{ date('Y') }} Exel Andre Rhazade
            </p>

        </div>
    </div>
</section>




<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</body>

</html>
