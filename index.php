<?php
include 'config.php';
session_start();

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); 

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php"); 
        exit();
    } else {
        $error = "Call Sign atau Access Code salah, Kapten!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilot Login - Aero Sales Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('https://images.unsplash.com/photo-1506012733851-4629781d9474?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            font-family: 'Roboto', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        .plane-card {
            background: rgba(245, 246, 250, 0.9);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            border-left: 8px solid #7f8c8d;
            position: relative;
            transform-style: preserve-3d;
            animation: takeoff 1s ease-out;
        }

        @keyframes takeoff {
            from { transform: translateY(100px) rotateX(20deg); opacity: 0; }
            to { transform: translateY(0) rotateX(0); opacity: 1; }
        }

        .plane-card::before {
            content: "✈";
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 50px;
            color: #f5f6fa;
            text-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: #2c3e50;
            text-align: center;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 30px;
        }

        .form-control {
            background: #dcdde1;
            border: none;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .form-control:focus {
            background: #ffffff;
            box-shadow: 0 0 10px rgba(52, 152, 219, 0.5);
            transform: scale(1.02);
        }

        .btn-pilot {
            background: #2c3e50;
            color: white;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            transition: 0.4s;
        }

        .btn-pilot:hover {
            background: #34495e;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            transform: translateY(-2px);
            color: #3498db;
        }

        .error-msg {
            background: #ff7675;
            color: white;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .radar {
            width: 50px; height: 50px;
            border: 2px solid #3498db;
            border-radius: 50%;
            position: absolute;
            bottom: 20px; right: 20px;
            opacity: 0.3;
        }
        .radar::after {
            content: "";
            width: 100%; height: 2px;
            background: #3498db;
            position: absolute; top: 50%;
            animation: rotateRadar 2s linear infinite;
        }
        @keyframes rotateRadar { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div class="plane-card">
    <h2>COCKPIT LOGIN</h2>

    <?php if($error != ""): ?>
        <div class="error-msg"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-1">
            <label class="small fw-bold text-muted ms-2">CALL SIGN (USERNAME)</label>
            <input type="text" name="username" class="form-control" placeholder="Input ID..." required>
        </div>

        <div class="mb-1">
            <label class="small fw-bold text-muted ms-2">ACCESS CODE (PASSWORD)</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" name="login" class="btn btn-pilot mt-3">TAKEOFF (LOGIN)</button>
    </form>

    <div class="radar"></div>
    <p class="text-center mt-4 mb-0 small text-muted">Aero Sales System v1.0</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>