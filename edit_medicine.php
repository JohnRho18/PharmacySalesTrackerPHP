<?php
session_start();
include 'includes/db_connect.php';
if($_SESSION['role'] != 'admin') { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM medicines WHERE id = $id");
$data = mysqli_fetch_assoc($res);

if (isset($_POST['update'])) {
    $n = $_POST['name']; $p = $_POST['price']; $s = $_POST['stock'];
    mysqli_query($conn, "UPDATE medicines SET name='$n', price='$p', stock='$s' WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
    <h2>Edit Medicine</h2>
    <form method="POST" class="col-md-6">
        <input type="text" name="name" class="form-control mb-2" value="<?php echo $data['name']; ?>">
        <input type="number" name="price" class="form-control mb-2" value="<?php echo $data['price']; ?>">
        <input type="number" name="stock" class="form-control mb-2" value="<?php echo $data['stock']; ?>">
        <button name="update" class="btn btn-primary">Update Medicine</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>