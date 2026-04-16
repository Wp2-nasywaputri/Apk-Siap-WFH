<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login - Absensi Bawaslu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 40%, #f5f7fb 40%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border-radius: 0.75rem;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card login-card border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1 text-center">Absensi Bawaslu</h1>
                    <p class="text-muted text-center mb-4" style="font-size: 0.9rem;">Silakan masuk untuk mengakses dashboard</p>

                    <form method="post" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">NIP / NIK / Email</label>
                            <input type="text" name="identity" value="{{ old('identity') }}" class="form-control" required autofocus>
                            <div class="form-text">Anda dapat login menggunakan NIP, NIK, atau email yang terdaftar.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger py-2" style="font-size: 0.85rem;">
                                {{ $errors->first('identity') }}
                            </div>
                        @endif

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Masuk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
