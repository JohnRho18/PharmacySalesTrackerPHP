<?php
include 'includes/db_connect.php';
if (isset($_POST['register'])) {
    $u = $_POST['username']; $p = $_POST['password']; $r = $_POST['role'];
    mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$u', '$p', '$r')");
    header("Location: login.php?msg=success");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        #bg-video { position: fixed; top: 50%; left: 50%; min-width: 100%; min-height: 100%; z-index: -100; transform: translate(-50%, -50%); object-fit: cover; }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(135, 206, 235, 0.4); z-index: -50; }
        body { height: 100vh; display: flex; align-items: center; justify-content: center; }
        .glass-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); border-radius: 25px; padding: 40px; width: 400px; border: 1px solid rgba(255,255,255,0.3); }
    </style>
</head>
<body>
    <video autoplay muted loop id="bg-video"><source src="videos/videoplayback.mp4" type="video/mp4"></video>
    <div class="overlay"></div>
    <div class="glass-card shadow-lg">
        <h3 class="text-center text-primary fw-bold mb-4"><i class="fas fa-user-plus me-2"></i>Sign Up</h3>
        <form method="POST">
            <div class="input-group mb-3">
                <span class="input-group-text bg-info text-white border-0"><i class="fas fa-user"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text bg-info text-white border-0"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="input-group mb-4">
                <span class="input-group-text bg-info text-white border-0"><i class="fas fa-user-tag"></i></span>
                <select name="role" class="form-control">
                    <option value="user">Staff/User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button name="register" class="btn btn-info text-white w-100 fw-bold py-2 shadow-sm">CREATE ACCOUNT</button>
        </form>
        <div class="mt-4 text-center">
            <a href="login.php" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i> Already have an account?</a>
        </div>
    </div>
</body>
</html>