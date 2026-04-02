<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Agency Approved</title>
</head>
<body>
    <h2>Hello {{ $agency->name }},</h2>
    <p>Your agency account has been approved by the admin.</p>
    <p>You can now log in and start using the system.</p>
    <p>
        <a href="{{ url('/login') }}"
           style="background:#38a169; color:#fff; padding:10px 20px; text-decoration:none; border-radius:5px;">
           Login Now
        </a>
    </p>
    <p>Thank you for registering with us!</p>
    <p style="margin-top:20px;">— The NepalTrails Team</p>
</body>
</html>
