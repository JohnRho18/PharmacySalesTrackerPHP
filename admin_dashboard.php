<?php
session_start();
include 'includes/db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

if(isset($_POST['add'])) {
    $n = $_POST['name']; $p = $_POST['price']; $s = $_POST['stock']; $e = $_POST['expiry'];
    mysqli_query($conn, "INSERT INTO medicines (name, price, stock, expiry_date) VALUES ('$n', '$p', '$s', '$e')");
    header("Location: admin_dashboard.php");
}
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM medicines WHERE id = $id");
    header("Location: admin_dashboard.php");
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
        body { padding: 40px 0; font-family: 'Poppins', sans-serif; }
        .admin-glass { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); border-radius: 30px; border: 1px solid rgba(255,255,255,0.4); box-shadow: 0 20px 50px rgba(0,0,0,0.15); }
        .form-control { border-radius: 12px; border: 1px solid #87CEEB; background: rgba(255,255,255,0.9); }
        .btn-update { background: #00BFFF; color: white; border-radius: 10px; padding: 5px 15px; text-decoration: none; font-size: 0.9rem; font-weight: bold; }
        .btn-update:hover { background: #1E90FF; color: white; }
        .table thead { background: #87CEEB; color: white; }
    </style>
</head>
<body>
    <video autoplay muted loop id="bg-video"><source src="videos/videoplayback.mp4" type="video/mp4"></video>
    <div class="overlay"></div>
    <div class="container">
        <div class="admin-glass p-5">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="fw-bold text-primary"><i class="fas fa-user-shield me-2"></i>ADMIN <span class="text-info">PORTAL</span></h2>
                <div>
                    <a href="sales_history.php" class="btn btn-info text-white rounded-pill px-4 me-2"><i class="fas fa-history me-2"></i>User Transactions</a>
                    <a href="logout.php" class="btn btn-danger rounded-pill px-4"><i class="fas fa-power-off me-2"></i>Logout</a>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-5" style="background: rgba(135, 206, 235, 0.1);">
                <h5 class="fw-bold mb-3 text-secondary"><i class="fas fa-plus-circle me-2"></i>Add New Medicine</h5>
                <form method="POST" class="row g-3">
                    <div class="col-md-3">
                        <label class="small fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Paracetamol" required>
                    </div>
                    <div class="col-md-2">
                        <label class="small fw-bold">Price (₱)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="col-md-2">
                        <label class="small fw-bold">Stock</label>
                        <input type="number" name="stock" class="form-control" placeholder="Qty" required>
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold">Expiry Date</label>
                        <input type="date" name="expiry" class="form-control" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button name="add" class="btn btn-primary w-100 fw-bold rounded-3 py-2"><i class="fas fa-save me-2"></i>ADD</button>
                    </div>
                </form>
            </div>

            <table class="table align-middle table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-capsules me-2"></i>Medicine</th>
                        <th><i class="fas fa-tag me-2"></i>Price</th>
                        <th><i class="fas fa-boxes me-2"></i>Stock</th>
                        <th><i class="fas fa-calendar-alt me-2"></i>Expiry</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM medicines");
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                                <td class='fw-bold text-dark'>{$row['name']}</td>
                                <td class='text-primary fw-bold'>₱" . number_format($row['price'], 2) . "</td>
                                <td><span class='badge bg-info'>{$row['stock']} pcs</span></td>
                                <td class='text-muted'>{$row['expiry_date']}</td>
                                <td class='text-center'>
                                    <a href='edit_medicine.php?id={$row['id']}' class='btn-update me-2'><i class='fas fa-sync-alt me-1'></i>Update</a>
                                    <a href='admin_dashboard.php?delete_id={$row['id']}' class='btn btn-sm btn-outline-danger border-0' onclick='return confirm(\"Remove this item?\")'><i class='fas fa-trash'></i></a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>