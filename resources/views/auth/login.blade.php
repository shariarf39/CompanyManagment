<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - FabTech.IT</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6fa; margin: 0; }
        .login-container { max-width: 400px; margin: 80px auto; background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 2px 12px #ccc; }
        h2 { color: #2a3f54; margin-bottom: 30px; }
        input[type="email"], input[type="password"] { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #eaeaea; border-radius: 6px; }
        button { background: #2a3f54; color: #fff; border: none; padding: 12px 28px; border-radius: 6px; font-weight: 500; cursor: pointer; }
        .error { color: #e74c3c; margin-bottom: 20px; }
        @media (max-width: 600px) {
            .login-container { padding: 10px; margin: 20px auto; }
            h2 { font-size: 22px; }
        }
    </style>
</head>
<body>
<div class="login-container">
    <h2>Admin Login</h2>
    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
