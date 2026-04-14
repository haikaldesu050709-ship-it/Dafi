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
    <title>Pilot Login - Red Squadron</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <style>
        body {
            /* Background dengan overlay merah gelap */
            background: linear-gradient(rgba(139, 0, 0, 0.6), rgba(0, 0, 0, 0.8)), 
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
            perspective: 1000px;
        }

        /* --- SQUADRON PESAWAT BERWARNA --- */
        .squadron {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .animated-plane {
            position: absolute;
            font-size: 35px;
            user-select: none;
            animation: flyPath 12s linear infinite;
            filter: drop-shadow(0 0 8px rgba(0,0,0,0.5));
        }

        @keyframes flyPath {
            0% { left: -15%; transform: rotate(10deg); }
            100% { left: 115%; transform: rotate(20deg); }
        }

        /* Identitas Skuadron */
        .plane-red      { top: 15%; color: #ff0000; animation-duration: 10s; }
        .plane-black    { top: 45%; color: #1a1a1a; animation-duration: 14s; animation-delay: 2s; font-size: 45px; }
        .plane-green    { top: 75%; color: #2ecc71; animation-duration: 18s; animation-delay: 5s; }
        .plane-dark-red { top: 30%; color: #8b0000; animation-duration: 12s; animation-delay: 1s; font-size: 25px; }
        .plane-vibrant  { top: 60%; color: #ff4757; animation-duration: 15s; animation-delay: 3s; }

        .plane-card {
            background: rgba(20, 0, 0, 0.85); /* Merah gelap transparan */
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 0 30px rgba(255, 0, 0, 0.3);
            border: 2px solid #8b0000;
            border-left: 10px solid #ff0000; /* Border merah menyala */
            position: relative;
            z-index: 2;
            animation: engineVibration 4s ease-in-out infinite;
        }

        @keyframes engineVibration {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-3px) rotate(0.1deg); }
        }

        .plane-card::before {
            content: "✈";
            position: absolute;
            top: -45px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 60px;
            color: #ff0000;
            text-shadow: 0 0 20px #ff0000;
            animation: planeWobble 3s infinite alternate;
        }

        @keyframes planeWobble {
            from { transform: translateX(-50%) translateY(0); }
            to { transform: translateX(-50%) translateY(-10px); }
        }

        h2 {
            font-family: 'Orbitron', sans-serif;
            color: #ffffff;
            text-align: center;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 30px;
            text-shadow: 2px 2px #8b0000;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid #8b0000;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 20px;
            color: white;
            transition: 0.3s;
        }

        .form-control::placeholder { color: rgba(255,255,255,0.4); }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #ff0000;
            box-shadow: 0 0 15px rgba(255, 0, 0, 0.5);
            color: white;
            transform: scale(1.02);
        }

        .btn-pilot {
            background: linear-gradient(45deg, #8b0000, #ff0000);
            color: white;
            border-radius: 10px;
            padding: 15px;
            width: 100%;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            border: none;
            transition: 0.4s;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(255, 0, 0, 0.3);
        }

        .btn-pilot:hover {
            background: #ff0000;
            box-shadow: 0 0 25px rgba(255, 0, 0, 0.7);
            transform: translateY(-3px);
            color: white;
        }

        .error-msg {
            background: #ff0000;
            color: white;
            padding: 10px;
            border-radius: 10px;
            text-align: center;
            font-size: 0.9rem;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .radar {
            width: 60px; height: 60px;
            border: 2px solid #ff0000;
            border-radius: 50%;
            position: absolute;
            bottom: 15px; right: 15px;
            opacity: 0.6;
            background: rgba(255, 0, 0, 0.1);
        }
        .radar::after {
            content: "";
            width: 100%; height: 2px;
            background: #ff0000;
            position: absolute; top: 50%;
            box-shadow: 0 0 10px #ff0000;
            animation: rotateRadar 2s linear infinite;
        }
        @keyframes rotateRadar { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div class="squadron">
    <div class="animated-plane plane-red">✈</div>
    <div class="animated-plane plane-black">✈</div>
    <div class="animated-plane plane-green">✈</div>
    <div class="animated-plane plane-dark-red">✈</div>
    <div class="animated-plane plane-vibrant">✈</div>
</div>

<div class="plane-card">
    <h2>RED ALERT LOGIN</h2>

    <?php if($error != ""): ?>
        <div class="error-msg"><?= $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-1">
            <label class="small fw-bold text-danger ms-2">CALL SIGN (USERNAME)</label>
            <input type="text" name="username" class="form-control" placeholder="Input ID..." required>
        </div>

        <div class="mb-1">
            <label class="small fw-bold text-danger ms-2">ACCESS CODE (PASSWORD)</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" name="login" class="btn btn-pilot mt-3">ENGAGE (LOGIN)</button>
    </form>

    <div class="radar"></div>
    <p class="text-center mt-4 mb-0 small text-danger fw-bold">RED SQUADRON SYSTEM v2.0</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>