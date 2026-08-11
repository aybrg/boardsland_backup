<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; text-align: center; }
        .btn { display: inline-block; background-color: #111111; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-top: 20px; }
        h1 { color: #333; }
        p { color: #555; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to BoardsLand, {{ $user->name }}! 🎨</h1>
        <p>Great news! Your artist portfolio has been reviewed and <strong>approved</strong> by our team.</p>
        <p>You can now log in to your Artist Dashboard to start uploading your original artworks, set your prices, and reach art lovers worldwide.</p>
        
        <a href="{{ env('FRONTEND_URL', 'http://localhost:8080') }}/login" class="btn">Login to Your Dashboard</a>
        
        <p style="margin-top: 30px; font-size: 12px; color: #999;">
            If you have any questions, feel free to reply to this email.<br>
            The BoardsLand Team
        </p>
    </div>
</body>
</html>