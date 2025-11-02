<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .code-box {
            background-color: #f4f4f4;
            border: 2px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Reset Request</h2>
        
        <p>Hello,</p>
        
        <p>You have requested to reset your password. Please use the verification code below:</p>
        
        <div class="code-box">
            {{ $code }}
        </div>
        
        <p>This code will expire in 15 minutes.</p>
        
        <p>If you did not request a password reset, please ignore this email.</p>
        
        <div class="footer">
            <p>Best regards,<br>N-MAS Team</p>
        </div>
    </div>
</body>
</html>
