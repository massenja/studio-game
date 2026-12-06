<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Toge Studio</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>

<body class="bg-light min-vh-100 d-flex align-items-center py-5">
    <main class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-7 col-lg-5 col-xl-4">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/Toge-Pixel-Long.jpg') }}" alt="Toge Productions" class="rounded mb-3" style="max-width: 220px;">
                    <p class="text-uppercase small fw-semibold text-secondary mb-1">Admin Website</p>
                    <h1 class="h3 fw-bold">Masuk Admin</h1>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                        @endif

                        <form action="{{ route('admin.login.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="username" required autofocus>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button class="btn btn-warning w-100 py-2" type="submit">Login</button>
                        </form>
                    </div>
                </div>

                <p class="text-center small mt-4">
                    <a href="{{ route('project.index') }}" class="text-secondary text-decoration-none">Kembali ke website</a>
                </p>
            </div>
        </div>
    </main>
</body>

</html>