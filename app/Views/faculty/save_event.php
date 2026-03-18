<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Published</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4faff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .status-card {
            background: white;
            padding: 50px;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
            max-width: 450px;
            animation: fadeIn 0.8s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: #00A3FF;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 25px;
            box-shadow: 0 10px 20px rgba(0, 163, 255, 0.3);
        }
        .btn-back {
            background: linear-gradient(135deg, #00A3FF 0%, #0061ff 100%);
            color: white;
            border: none;
            padding: 15px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0, 97, 255, 0.2);
        }
        .btn-back:hover {
            transform: scale(1.05);
            color: white;
            box-shadow: 0 8px 20px rgba(0, 97, 255, 0.4);
        }
    </style>
</head>
<body>

    <div class="status-card">
        <div class="success-icon">
            <i class="glyphicon glyphicon-ok">✓</i>
        </div>
        <h2 style="color: #002D80; font-weight: 800; margin-bottom: 15px;">Event Published!</h2>
        <p class="text-muted mb-4">Aapka event successfully create ho gaya hai aur ab ye Student Panel mein live dikhega.</p>
        
        <a href="<?= base_url('faculty/events') ?>" class="btn-back">
            Go Back to Events
        </a>
    </div>

</body>
</html>