<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body>
    <h2>Hello,</h2>
    <p>Click the link below to reset your password:</p>
    <a href="{{ url(route('password.reset', ['token' => $token, 'email' => $email])) }}">
        Reset Password
    </a>
    <p>If you did not request a password reset, please ignore this email.</p>
</body>
</html>
