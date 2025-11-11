<?php
// Assuming you have a connection file
require_once "../connection/database_connection.php";

// Query to fetch order and user data
$query = "
    SELECT 
        o.Id AS orderId, 
        o.orderDate, 
        o.payment_method, 
        o.orderStatus, 
        o.total_amount, 
        o.Oid, 
        u.FullName, 
        u.address, 
        u.shippingState
    FROM 
        orders o
    JOIN 
        users u ON o.id = u.id 
    ORDER BY 
        o.orderDate DESC
"; // Customize the table name and query as needed

$result = mysqli_query($con, $query);

// Check if the query was successful
if (!$result) {
    die("Query failed: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order List</title>
    <style>
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

 
 
<h2 style="text-align: center;">Order List</h2>

<table>
    <thead>
        <tr>
            <th>Order Id</th>
            <th>Full Name</th>
            <th>Address</th>
            <th>User Shipping State</th>
            <th>Order Date</th>
            <th>Payment Method</th>
            <th>Order Status</th>
            <th>Total Amount</th>
            <th>Order ID (Oid)</th>
            <th>Action</th>
         
        </tr>
    </thead>
    <tbody>
        <?php
        // Fetch and display the data
        while ($res = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($res['orderId']) . "</td>";
            echo "<td>" . htmlspecialchars($res['FullName']) . "</td>";
            echo "<td>" . htmlspecialchars($res['address']) . "</td>";
            echo "<td>" . htmlspecialchars($res['shippingState']) . "</td>";
            echo "<td>" . htmlspecialchars($res['orderDate']) . "</td>";
            echo "<td>" . htmlspecialchars($res['payment_method']) . "</td>";
            echo "<td>" . htmlspecialchars($res['orderStatus']) . "</td>";
            echo "<td>" . htmlspecialchars($res['total_amount']) . "</td>";
            echo "<td>" . htmlspecialchars($res['Oid']) . "</td>";
            echo "<td><a href=\"delete_transaction.php?Oid={$res['Oid']}\" onClick=\"return confirm('Are you sure you want to delete?')\">Delete</a></td>";
          
          
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
