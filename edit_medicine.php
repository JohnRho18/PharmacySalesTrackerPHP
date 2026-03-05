<?php
session_start();
include 'includes/db_connect.php';
if($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM medicines WHERE id = $id");
$data = mysqli_fetch_assoc($res);

if (isset($_POST['update'])) {
    $n = $_POST['name']; $p = $_POST['price']; $s = $_POST['stock']; $e = $_POST['expiry'];
    mysqli_query($conn, "UPDATE medicines SET name='$n', price='$p', stock='$s', expiry_date='$e' WHERE id=$id");
    header("Location: admin_dashboard.php");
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
        .glass-card { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); border-radius: 20px; padding: 30px; width: 450px; border: 1px solid rgba(255,255,255,0.3); }
    </style>
</head>
<body>
    <video autoplay muted loop id="bg-video"><source src="videos/videoplayback.mp4" type="video/mp4"></video>
    <div class="overlay"></div>
    <div class="glass-card shadow-lg">
        <h3 class="mb-4 text-primary"><i class="fas fa-edit me-2"></i>Edit Product</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="small fw-bold">Medicine Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo $data['name']; ?>">
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="small fw-bold">Price (₱)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $data['price']; ?>">
                </div>
                <div class="col-6 mb-3">
                    <label class="small fw-bold">Stock</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo $data['stock']; ?>">
                </div>
            </div>
            <div class="mb-4">
                <label class="small fw-bold">Expiry Date</label>
                <input type="date" name="expiry" class="form-control" value="<?php echo $data['expiry_date']; ?>">
            </div>
            <div class="d-flex gap-2">
                <button name="update" class="btn btn-info text-white w-100 fw-bold">Update Stock</button>
                <a href="admin_dashboard.php" class="btn btn-secondary w-100">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>