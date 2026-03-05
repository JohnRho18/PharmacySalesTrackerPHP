<?php
session_start();
include 'includes/db_connect.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'user') { header("Location: sales_history.php"); exit(); }

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM sales WHERE id = $id");
$data = mysqli_fetch_assoc($res);

if (isset($_POST['update_sale'])) {
    $n = $_POST['name']; $p = $_POST['price']; $ap = $_POST['paid']; $cg = $ap - $p;
    mysqli_query($conn, "UPDATE sales SET medicine_name='$n', price_each='$p', amount_paid='$ap', change_given='$cg' WHERE id=$id");
    header("Location: sales_history.php");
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
        body { height: 100vh; display: flex; align-items: center; justify-content: center; }
        .edit-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-radius: 25px; width: 420px; padding: 40px; }
    </style>
</head>
<body>
    <video autoplay muted loop id="bg-video"><source src="videos/videoplayback.mp4" type="video/mp4"></video>
    <div class="overlay"></div>
    <div class="edit-card shadow-lg">
        <h4 class="fw-bold text-primary mb-4 text-center"><i class="fas fa-edit me-2"></i>Edit Transaction</h4>
        <form method="POST">
            <div class="mb-3">
                <label class="small fw-bold">Medicine Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo $data['medicine_name']; ?>">
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Price per Unit (₱)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $data['price_each']; ?>">
            </div>
            <div class="mb-4">
                <label class="small fw-bold">Total Cash Paid (₱)</label>
                <input type="number" step="0.01" name="paid" class="form-control" value="<?php echo $data['amount_paid']; ?>">
            </div>
            <button name="update_sale" class="btn btn-primary w-100 rounded-pill fw-bold py-2 shadow-sm">SAVE UPDATE</button>
            <a href="sales_history.php" class="btn btn-link w-100 text-muted mt-2 text-decoration-none small">Back to Records</a>
        </form>
    </div>
</body>
</html>