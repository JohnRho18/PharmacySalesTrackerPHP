<?php
session_start();
include 'includes/db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user') { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM medicines WHERE id = $id");
$item = mysqli_fetch_assoc($res);

if (isset($_POST['pay'])) {
    $paid = $_POST['amount_paid'];
    if ($paid >= $item['price']) {
        $name = $item['name'];
        $price = $item['price'];
        $change = $paid - $price;
        
        mysqli_query($conn, "INSERT INTO sales (medicine_name, price_each, amount_paid, change_given) VALUES ('$name', '$price', '$paid', '$change')");
        mysqli_query($conn, "UPDATE medicines SET stock = stock - 1 WHERE id = $id");
        
        header("Location: receipt.php?id=$id&paid=$paid");
        exit();
    } else {
        $error = "Insufficient amount!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="fonts/css/all.min.css">
    <style>
        #bg-video { position: fixed; top: 50%; left: 50%; min-width: 100%; min-height: 100%; z-index: -100; transform: translate(-50%, -50%); object-fit: cover; }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(135, 206, 235, 0.4); z-index: -50; }
        body { height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Poppins', sans-serif; }
        .payment-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border-radius: 30px; width: 450px; padding: 40px; border: 1px solid rgba(255,255,255,0.3); }
    </style>
</head>
<body>
    <video autoplay muted loop id="bg-video"><source src="videos/videoplayback.mp4" type="video/mp4"></video>
    <div class="overlay"></div>

    <div class="payment-card shadow-lg text-center">
        <h3 class="fw-bold text-primary mb-4"><i class="fas fa-cash-register me-2"></i>Checkout</h3>
        
        <div class="bg-light p-3 rounded-4 mb-4 border">
            <h6 class="text-secondary text-uppercase small fw-bold">Item Selected</h6>
            <h5 class="fw-bold text-dark"><?php echo $item['name']; ?></h5>
            <h2 class="text-info fw-bold m-0">₱<?php echo number_format($item['price'], 2); ?></h2>
        </div>

        <?php if(isset($error)) echo "<div class='alert alert-danger py-2 mb-3'>$error</div>"; ?>

        <form method="POST">
            <div class="text-start mb-4">
                <label class="small fw-bold mb-2">Cash Amount Received (PHP)</label>
                <div class="input-group">
                    <span class="input-group-text bg-info text-white border-0">₱</span>
                    <input type="number" step="0.01" name="amount_paid" class="form-control form-control-lg" placeholder="0.00" required autofocus>
                </div>
            </div>

            <button name="pay" class="btn btn-primary w-100 py-3 fw-bold rounded-pill shadow-sm mb-3">
                <i class="fas fa-check-circle me-2"></i>CONFIRM PAYMENT
            </button>
            
            <a href="user_dashboard.php" class="text-decoration-none text-muted small">
                <i class="fas fa-arrow-left me-1"></i> Cancel and Go Back
            </a>
        </form>
    </div>
</body>
</html>