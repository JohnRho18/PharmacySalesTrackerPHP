<?php
session_start();
include 'includes/db_connect.php';
if($_SESSION['role'] != 'user') header("Location: login.php");
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Staff - Inventory View</h2>
    <table class="table table-striped">
        <thead><tr><th>Name</th><th>Price</th><th>Stock</th></tr></thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM medicines");
            while($r = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$r['name']}</td><td>{$r['price']}</td><td>{$r['stock']}</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</body>
</html>