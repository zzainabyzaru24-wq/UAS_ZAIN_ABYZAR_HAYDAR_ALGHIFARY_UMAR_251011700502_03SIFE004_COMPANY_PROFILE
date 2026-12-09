
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Admin | jelajah.id</title>

    <link rel="stylesheet"
          href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        body {
            background: linear-gradient(135deg, #082c5c, #087fe5);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 18px;
        }

        .brand {
            color: #082c5c;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card login-card shadow-lg mx-auto">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <h2 class="fw-bold brand">jelajah.id</h2>
                <p class="text-secondary">Administrator Login</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.process') }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Email Admin
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-primary w-100 py-2">
                    Login
                </button>

            </form>

            <div class="text-center mt-4">
                <a href="{{ route('home') }}"
                   class="text-decoration-none">
                    Kembali ke Website
                </a>
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}">
</script>

</body>
</html>
