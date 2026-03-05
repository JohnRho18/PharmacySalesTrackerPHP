<?php
session_start();
include 'includes/db_connect.php';
if(!isset($_SESSION['role'])) { header("Location: login.php"); exit(); }

$role = $_SESSION['role'];
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

if ($role == 'user' && isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM sales WHERE id = $id");
    header("Location: sales_history.php");
}

$total_query = mysqli_query($conn, "SELECT SUM(price_each) as total_revenue FROM sales WHERE medicine_name LIKE '%$search%'");
$total_data = mysqli_fetch_assoc($total_query);
$grand_total = $total_data['total_revenue'] ?? 0;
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
        .glass-panel { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(15px); border-radius: 30px; border: 1px solid rgba(255,255,255,0.4); }
        .sales-summary { background: linear-gradient(135deg, #00BFFF, #87CEEB); color: white; border-radius: 20px; padding: 20px; box-shadow: 0 10px 20px rgba(0,191,255,0.2); }
        .table thead { background: #4682B4; color: white; }
    </style>
</head>
<body>
    <video autoplay muted loop id="bg-video"><source src="videos/videoplayback.mp4" type="video/mp4"></video>
    <div class="overlay"></div>

    <div class="container">
        <div class="glass-panel p-5 shadow-lg">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h2 class="text-primary fw-bold m-0"><i class="fas fa-file-invoice-dollar me-2"></i>Sales Records</h2>
                <div>
                    <?php if($role == 'admin'): ?>
                        <a href="admin_dashboard.php" class="btn btn-outline-primary rounded-pill me-2 fw-bold"><i class="fas fa-arrow-left me-2"></i>Inventory</a>
                    <?php else: ?>
                        <a href="user_dashboard.php" class="btn btn-outline-primary rounded-pill me-2 fw-bold"><i class="fas fa-shopping-basket me-2"></i>Store</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-danger rounded-pill"><i class="fas fa-power-off"></i></a>
                </div>
            </div>

            <div class="row mb-4 align-items-center">
                <div class="col-md-7">
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control rounded-pill px-4" placeholder="Filter by medicine name..." value="<?php echo $search; ?>">
                        <button class="btn btn-primary rounded-pill px-4 ms-2"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="col-md-5">
                    <div class="sales-summary text-center">
                        <p class="small text-uppercase mb-0 fw-bold">Total Sales (Revenue)</p>
                        <h3 class="fw-bold m-0">₱<?php echo number_format($grand_total, 2); ?></h3>
                    </div>
                </div>
            </div>

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Medicine</th>
                        <th>Price</th>
                        <th>Paid</th>
                        <th>Change</th>
                        <?php if($role == 'user'): ?><th class="text-center">Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM sales WHERE medicine_name LIKE '%$search%' ORDER BY sale_date DESC";
                    $res = mysqli_query($conn, $query);
                    while($row = mysqli_fetch_assoc($res)) {
                        echo "<tr>
                                <td class='small text-muted'>{$row['sale_date']}</td>
                                <td class='fw-bold text-dark'>{$row['medicine_name']}</td>
                                <td class='text-primary fw-bold'>₱" . number_format($row['price_each'], 2) . "</td>
                                <td>₱" . number_format($row['amount_paid'], 2) . "</td>
                                <td class='text-success fw-bold'>₱" . number_format($row['change_given'], 2) . "</td>";
                        
                        if($role == 'user') {
                            echo "<td class='text-center'>
                                    <a href='edit_sale.php?id={$row['id']}' class='btn btn-sm btn-info text-white me-2'><i class='fas fa-pen'></i> Update</a>
                                    <a href='sales_history.php?delete_id={$row['id']}' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Delete this record?\")'><i class='fas fa-trash'></i></a>
                                  </td>";
                        }
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>