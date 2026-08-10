<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    @vite(['resources/css/app.css'])
</head>
<body>

<div class="login-page">

    <div class="login-card">

        <div class="login-logo">
            🏫
        </div>

        <h1>Sistem Manajemen TK</h1>

        <p class="login-subtitle">
            Masuk ke akun Anda untuk melanjutkan
        </p>

        <form action="/login" method="POST">
            @csrf

            @if(session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="form-group">
                <label>Username</label>

                <input
                    type="username"
                    name="username"
                    placeholder="Nafisa"
                >
            </div>

            <div class="form-group">
                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="********"
                >
            </div>

            <button type="submit" class="btn-primary">
                Masuk
            </button>

        </form>

    </div>

</div>

</body>
</html>