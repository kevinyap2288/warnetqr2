<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
<style>
    body {
        background: linear-gradient(135deg, #0d0d16, #1a1a2e);
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .login-card {
        background: #111122;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0px 4px 25px rgba(0,0,0,0.6);
        width: 350px;
        color: white;
        text-align: left;
    }

    .login-card h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #e0e0ff;
    }

    .login-card label {
        display: block;
        margin-top: 10px;
        margin-bottom: 5px;
        font-size: 14px;
    }

    .login-card input[type="email"],
    .login-card input[type="password"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 12px;
        border-radius: 6px;
        border: none;
        outline: none;
        background: #1f1f33;
        color: #fff;
    }

    .login-card input:focus {
        box-shadow: 0 0 5px #6a0dad, 0 0 10px #00f7ff;
    }

    /* ✅ Checkbox biar jelas */
    .login-card input[type="checkbox"] {
        accent-color: #9d4edd; /* Ungu neon */
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    .login-card button {
        width: 100%;
        padding: 10px;
        background: linear-gradient(90deg, #6a0dad, #9d4edd);
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
    }

    .login-card button:hover {
        opacity: 0.9;
    }

    .extra-links {
        margin-top: 10px;
        font-size: 12px;
        text-align: center;
    }

    .extra-links a {
        color: #00c3ff;
        text-decoration: none;
    }

    .extra-links a:hover {
        text-decoration: underline;
    }
</style>

</head>
<body>
    <div class="login-card">
        <h2>Login</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" type="email" name="email" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>

            <div style="margin-bottom: 12px;">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="font-size: 12px;">Remember me</label>
            </div>

            <button type="submit">START</button>

            <div class="extra-links">
                <a href="{{ route('password.request') }}">Forgot your password?</a>
            </div>
        </form>
    </div>
</body>
</html>
