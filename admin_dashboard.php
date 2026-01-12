<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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

        /* Navigation menu */
        ul {
            list-style-type: none;
            padding: 0;
            text-align: center;
        }

        ul li {
            display: inline-block;
            margin: 10px 20px;
        }

        ul li a {
            text-decoration: none;
            font-size: 18px;
            color: #2d3e50;
            background-color: #e9ecef;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s, color 0.3s;
        }

        /* Hover effect for links */
        ul li a:hover {
            background-color: #4e73df;
            color: white;
        }

        /* Container for the main content */
        .container {
            width: 80%;
            margin: 0 auto;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            ul li {
                display: block;
                margin: 10px 0;
            }

            ul li a {
                font-size: 16px;
                padding: 10px 15px;
            }

            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <h1>Admin Dashboard</h1>
    <ul>
        <li><a href="manage_users.php">Manage Users</a></li>
        <li><a href="manage_products.php">Manage Products</a></li>
        <li><a href="manage_orders.php">Manage Orders</a></li>
    </ul>

</body>
</html>
