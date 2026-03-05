<?php
session_start();
include 'includes/db_connect.php';
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$u'");
    $row = mysqli_fetch_assoc($res);
    if ($row && $p == $row['password']) {
        $_SESSION['role'] = $row['role'];
        header($row['role'] == 'admin' ? "Location: admin_dashboard.php" : "Location: user_dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #bg-video { position: fixed; top: 50%; left: 50%; min-width: 100%; min-height: 100%; width: auto; height: auto; z-index: -100; transform: translate(-50%, -50%); object-fit: cover; }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(135, 206, 235, 0.5), rgba(0, 191, 255, 0.3)); z-index: -50; }
        body { height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.4); border-radius: 25px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); padding: 40px; width: 400px; }
        .btn-sky { background-color: #87CEEB; color: white; border: none; border-radius: 10px; font-weight: bold; }
        .btn-sky:hover { background-color: #00BFFF; color: white; transform: translateY(-2px); transition: 0.3s; }
        input.form-control { border-radius: 10px; border: none; background: rgba(255, 255, 255, 0.8); }
    </style>
</head>
<body>
    <video autoplay muted loop id="bg-video">
        <source src="videos/videoplayback.mp4" type="video/mp4">
    </video>
    <div class="overlay"></div>

    <div class="glass-card">
        <h2 class="text-center mb-4" style="color: #008B8B; font-weight: 800;">PST LOGIN</h2>
        <?php if(isset($error)) echo "<div class='alert alert-danger py-2 small'>$error</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="mb-4">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <button name="login" class="btn btn-sky w-100 py-2 shadow-sm">LOG IN</button>
        </form>
        <div class="text-center mt-4">
            <a href="register.php" class="text-decoration-none small text-secondary">Create new account</a>
        </div>
    </div>
</body>
</html>