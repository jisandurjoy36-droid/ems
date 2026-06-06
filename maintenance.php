<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode - <?php echo APP_NAME; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #fff;
        }
        .maintenance-container {
            text-align: center;
            padding: 40px;
            max-width: 600px;
        }
        .maintenance-icon {
            font-size: 100px;
            margin-bottom: 30px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        h1 { font-size: 48px; margin-bottom: 20px; }
        p { font-size: 18px; line-height: 1.6; margin-bottom: 15px; }
        .contact-info {
            margin-top: 30px;
            padding: 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }
        .contact-info p { font-size: 16px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="maintenance-container">
        <div class="maintenance-icon">🔧</div>
        <h1>Under Maintenance</h1>
        <p>We're currently performing scheduled maintenance to improve your experience.</p>
        <p>We'll be back online shortly. Thank you for your patience!</p>
        
        <div class="contact-info">
            <p><strong>Need immediate assistance?</strong></p>
            <p>📞 <?php echo BUSINESS_PHONE; ?></p>
            <p>📧 <?php echo BUSINESS_EMAIL; ?></p>
        </div>
    </div>
</body>
</html>
