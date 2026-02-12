<?php
session_start();
include 'includes/db_connect.php';
if($_SESSION['role'] != 'admin') header("Location: login.php");

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM medicines WHERE id = $id");
    header("Location: admin_dashboard.php?msg=DeletedSuccessfully");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Admin - Medicine Entry</h2>
    <form method="POST" class="row g-2 mb-4">
        <div class="col-4"><input type="text" name="name" class="form-control" placeholder="Medicine"></div>
        <div class="col-3"><input type="number" name="price" class="form-control" placeholder="Price"></div>
        <div class="col-3"><input type="number" name="stock" class="form-control" placeholder="Stock"></div>
        <div class="col-2"><button name="add" class="btn btn-success">Add</button></div>
    </form>
<table class="table table-hover table-bordered">
    <thead class="table-primary">
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th> </tr>
    </thead>
    <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM medicines");
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . number_format($row['price'], 2) . "</td>";
            echo "<td>" . $row['stock'] . "</td>";
            echo "<td>
                    <a href='edit_medicine.php?id=" . $row['id'] . "' class='btn btn-sm btn-warning'>Edit</a>
                    <a href='admin_dashboard.php?delete_id=" . $row['id'] . "' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                  </td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</body>
</html>