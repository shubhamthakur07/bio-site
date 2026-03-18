<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
        .header { text-align: center; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
        .footer { font-size: 12px; color: #999; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="color: #3b82f6;">CelebBio</h1>
        </div>

        <div style="margin-top: 20px;">
            {!! nl2br(e($contentBody)) !!}
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} CelebBio. All rights reserved.<br>
            You are receiving this because you subscribed to our biography updates.
        </div>
    </div>
</body>
</html>
