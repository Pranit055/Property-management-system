<?php
include('../includes/connection.php');

// Handle order status update
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $update_query = "UPDATE orders SET order_status = '$new_status' WHERE order_id = $order_id";
    mysqli_query($con, $update_query);
    echo "<script>alert('Order status updated!'); window.location.href='admin_orders.php';</script>";
}

// Handle status filter
$status_filter = "";
if (isset($_GET['status']) && $_GET['status'] !== 'all') {
    $status_filter = "WHERE order_status = '" . $_GET['status'] . "'";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4 text-center">All Orders</h2>

    <!-- Filter Dropdown -->
    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-4 offset-md-4">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="all" <?= (!isset($_GET['status']) || $_GET['status'] == 'all') ? 'selected' : '' ?>>All</option>
                    <option value="Pending" <?= (isset($_GET['status']) && $_GET['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                    <option value="Delivered" <?= (isset($_GET['status']) && $_GET['status'] == 'Delivered') ? 'selected' : '' ?>>Delivered</option>
                    <option value="Cancelled" <?= (isset($_GET['status']) && $_GET['status'] == 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
        </div>
    </form>

    <!-- Orders Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Payment Mode</th>
                <th>Date</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Items</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $order_query = "SELECT * FROM orders $status_filter ORDER BY order_id DESC";
            $order_result = mysqli_query($con, $order_query);

            if (mysqli_num_rows($order_result) > 0) {
                while ($order = mysqli_fetch_assoc($order_result)) {
                    $order_id = $order['order_id'];
                    $customer_name = $order['first_name'] . " " . $order['last_name'];
                    $order_status = $order['order_status'];
                    $payment_mode = $order['payment_mode'];
                    $order_date = $order['order_date'];
                    $address = "{$order['address1']}, {$order['address2']}, {$order['city']}, {$order['state']} - {$order['postcode']}";
                    $phone = $order['phone'];
                    $email = $order['email'];

                    // Fetch order items
                    $items = [];
                    $item_query = "SELECT oi.*, p.product_name FROM order_items oi 
                                   JOIN products p ON oi.product_id = p.product_id 
                                   WHERE oi.order_id = $order_id";
                    $item_result = mysqli_query($con, $item_query);

                    while ($item = mysqli_fetch_assoc($item_result)) {
                        $items[] = "{$item['product_name']} (x{$item['quantity']}) - ₹" . number_format($item['price'] * $item['quantity'], 2);
                    }
                    $item_list = implode("<br>", $items);

                    echo "<tr>
                            <td>{$order_id}</td>
                            <td>{$customer_name}</td>
                            <td>{$order_status}</td>
                            <td>{$payment_mode}</td>
                            <td>{$order_date}</td>
                            <td>{$address}</td>
                            <td>{$phone}</td>
                            <td>{$email}</td>
                            <td>{$item_list}</td>
                            <td>
                                <form method='POST' class='d-inline-block'>
                                    <input type='hidden' name='order_id' value='{$order_id}'>
                                    <input type='hidden' name='status' value='Delivered'>
                                    <button type='submit' name='update_status' class='btn btn-sm btn-success'>Delivered</button>
                                </form>
                                <form method='POST' class='d-inline-block'>
                                    <input type='hidden' name='order_id' value='{$order_id}'>
                                    <input type='hidden' name='status' value='Cancelled'>
                                    <button type='submit' name='update_status' class='btn btn-sm btn-danger'>Cancel</button>
                                </form>
                            </td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='10' class='text-center'>No orders found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>
</body>
</html>
