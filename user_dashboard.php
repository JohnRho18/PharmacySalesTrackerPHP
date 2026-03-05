<?php
session_start();
include 'includes/db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user') { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="fonts/css/all.min.css">
    <style>
        #bg-video { position: fixed; top: 50%; left: 50%; min-width: 100%; min-height: 100%; z-index: -100; transform: translate(-50%, -50%); object-fit: cover; }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(135, 206, 235, 0.5); z-index: -50; }
        body { min-height: 100vh; padding-top: 50px; font-family: 'Poppins', sans-serif; }
        .glass-panel { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border-radius: 25px; border: 1px solid rgba(255,255,255,0.4); }
        .card { background: rgba(255, 255, 255, 0.9); border: none; }
        .btn-buy { background: #00BFFF; color: white; font-weight: bold; border-radius: 50px; }
        .btn-buy:hover { background: #1E90FF; color: white; }
    </style>
</head>
<body>
    <video autoplay muted loop id="bg-video"><source src="videos/videoplayback.mp4" type="video/mp4"></video>
    <div class="overlay"></div>

    <div class="container">
        <div class="glass-panel p-5 shadow-lg">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="text-primary fw-bold m-0"><i class="fas fa-hand-holding-medical me-2"></i>PharmaStore</h2>
                <div>
                    <a href="sales_history.php" class="btn btn-info text-white rounded-pill px-4 me-2 shadow-sm"><i class="fas fa-receipt me-2"></i>View Transactions</a>
                    <a href="logout.php" class="btn btn-danger rounded-pill px-4 shadow-sm"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                </div>
            </div>

            <div class="row">
                <?php
                $result = mysqli_query($conn, "SELECT * FROM medicines WHERE stock > 0");
                while($row = mysqli_fetch_assoc($result)) {
                    echo "
                    <div class='col-md-4 mb-4'>
                        <div class='card shadow-sm rounded-4 h-100'>
                            <div class='card-body text-center p-4'>
                                <i class='fas fa-pills fa-3x text-info mb-3'></i>
                                <h5 class='card-title fw-bold text-dark'>{$row['name']}</h5>
                                <h4 class='text-primary fw-bold'>₱" . number_format($row['price'], 2) . "</h4>
                                <p class='small text-danger mb-3'><i class='fas fa-calendar-times me-1'></i>Expires: {$row['expiry_date']}</p>
                                <div class='d-flex justify-content-between align-items-center bg-light p-2 rounded-3 mb-4'>
                                    <span class='small fw-bold text-secondary text-uppercase'>Stock</span>
                                    <span class='badge bg-info px-3'>{$row['stock']} left</span>
                                </div>
                                <a href='payment.php?id={$row['id']}' class='btn btn-buy w-100 py-2 shadow-sm'>
                                    <i class='fas fa-shopping-cart me-2'></i>Buy Now
                                </a>
                            </div>
                        </div>
                    </div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>