<?php

include("config.php");

$query = "SELECT * FROM orders";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Header styling */
        h1 {
            text-align: center;
            color: #333;
            padding: 20px;
            background-color: #2d3e50;
            color: white;
            margin-bottom: 30px;
        }

        /* Link styling */
        a {
            text-decoration: none;
            color: #4e73df;
            padding: 5px 10px;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }

        /* Hover effect for links */
        a:hover {
            background-color: #4e73df;
            color: white;
        }

        /* Table Styling */
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #ffffff;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #2d3e50;
            color: white;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            table {
                width: 100%;
            }

            table th, table td {
                font-size: 14px;
                padding: 8px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <h1>Manage Orders</h1>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Email</th>
            <th>Product</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($order = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $order['orderID']; ?></td>
                <td><?php echo $order['email']; ?></td>
                <td><?php echo $order['proID']; ?></td>
                <td><?php echo $order['status']; ?></td>
                <td>
                    <a href="accept_order.php?id=<?php echo $order['orderID']; ?>">Accept</a> |
                    <a href="deny_order.php?id=<?php echo $order['orderID']; ?>">Deny</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>
