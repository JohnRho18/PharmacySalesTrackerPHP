<?php
session_start();
include 'includes/db_connect.php';
$id = $_GET['id'];
$paid = $_GET['paid'];
$res = mysqli_query($conn, "SELECT * FROM medicines WHERE id = $id");
$item = mysqli_fetch_assoc($res);
$change = $paid - $item['price'];
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="fonts/css/all.min.css">
    <style>
        body { background: #e0f7fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .receipt { background: white; border-radius: 20px; width: 380px; padding: 40px; position: relative; border-top: 8px solid #87CEEB; }
        .dashed { border-top: 2px dashed #ddd; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="receipt shadow-lg text-center">
        <i class="fas fa-check-circle text-success fa-4x mb-3"></i>
        <h4 class="fw-bold">Payment Success</h4>
        <p class="text-muted small">Transaction Reference: #<?php echo time(); ?></p>
        <div class="dashed"></div>
        <div class="d-flex justify-content-between mb-2"><span>Item:</span><strong><?php echo $item['name']; ?></strong></div>
        <div class="d-flex justify-content-between mb-2"><span>Price:</span><strong>₱<?php echo number_format($item['price'], 2); ?></strong></div>
        <div class="dashed"></div>
        <div class="d-flex justify-content-between mb-2 text-primary"><span>Amount Paid:</span><strong>₱<?php echo number_format($paid, 2); ?></strong></div>
        <div class="d-flex justify-content-between mb-4 text-success"><span>Change:</span><strong>₱<?php echo number_format($change, 2); ?></strong></div>
        <button onclick="window.print()" class="btn btn-info text-white w-100 rounded-pill mb-2"><i class="fas fa-print me-2"></i>Print Receipt</button>
        <a href="user_dashboard.php" class="btn btn-outline-secondary w-100 rounded-pill">Back to Store</a>
    </div>
</body>
</html>