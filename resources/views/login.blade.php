<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WillRead</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-page">
    <div class="mesh-gradient"></div>
    <div class="glass-shape shape-1"></div>
    <div class="glass-shape shape-2"></div>
    <div class="glass-shape shape-3"></div>
    <div class="login-container">
        <form action="/login" method="POST">
            @csrf
            <h2 style="color: #4B3D2D; font-weight: 800; font-size: 36px; margin-bottom: 10px;">WillRead</h2>
            <p class="subtitle" style="color: #A67C4D; margin-bottom: 30px;">Sign in to continue to your library</p>

            <div class="input-group">
                <label for="email" style="color: #4B3D2D; font-weight: 600; display: block; text-align: left; margin-bottom: 8px;">Email Address</label>
                <input type="email" id="email" name="email" required autofocus style="border: 2px solid #D9CBA0; padding: 15px; border-radius: 10px; width: 100%; box-sizing: border-box;">
            </div>

            <div class="input-group">
                <label for="password" style="color: #4B3D2D; font-weight: 600; display: block; text-align: left; margin-bottom: 8px;">Password</label>
                <input type="password" id="password" name="password" required style="border: 2px solid #D9CBA0; padding: 15px; border-radius: 10px; width: 100%; box-sizing: border-box;">
            </div>

            <div style="text-align: right; margin-top: 10px;">
                <a href="#" style="color: #A67C4D; text-decoration: none; font-size: 14px;">Forgot Password?</a>
            </div>

            <button type="submit" style="background-color: #8B5B29; color: white; padding: 15px; border-radius: 10px; border: none; font-weight: bold; width: 100%; margin-top: 20px; cursor: pointer; font-size: 16px;">Sign In</button>
        </form>

        <div style="margin-top: 25px; color: #4B3D2D; font-size: 14px;">
            Don't have an account? <a href="#" style="color: #8B5B29; font-weight: 600; text-decoration: none;">Register here</a>
        </div>
    </div>
</body>
</html>
