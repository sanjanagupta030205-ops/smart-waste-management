<?php

session_start();

include("../config/database.php");

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT * FROM users ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Users - Smart Waste Admin</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
        }

        .navbar {
            background: linear-gradient(90deg, #087f5b, #20c997);
            padding: 22px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 28px;
            font-weight: bold;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            margin-left: 25px;
        }

        .container {
            width: 90%;
            margin: 40px auto;
        }

        h1 {
            color: #087f5b;
            margin-bottom: 25px;
        }

        .table-box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #087f5b;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1fff8;
        }

        .role {
            padding: 7px 14px;
            border-radius: 20px;
            font-weight: bold;
        }

        .admin {
            background: #ffe0e0;
            color: red;
        }

        .user {
            background: #d9fbe5;
            color: #087f5b;
        }

    </style>

</head>

<body>


    <nav class="navbar">

        <div class="logo">

            ♻️ Smart Waste Admin

        </div>

        <div class="nav-links">

            <a href="dashboard.php">Dashboard</a>

            <a href="requests.php">Waste Requests</a>

            <a href="users.php">Users</a>

            <a href="feedback.php">Feedback</a>

            <a href="../logout.php">Logout</a>

        </div>

    </nav>


    <div class="container">

        <h1>👥 Registered Users</h1>

        <div class="table-box">

            <table>

                <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Email</th>

                    <th>Role</th>

                </tr>


                <?php

                if (mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {

                ?>

                        <tr>

                            <td>
                                <?php echo $row['id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['email']); ?>
                            </td>

                            <td>

                                <span class="role
                                <?php echo $row['role']; ?>">

                                    <?php echo ucfirst($row['role']); ?>

                                </span>

                            </td>

                        </tr>

                <?php

                    }

                } else {

                    echo "<tr>
                            <td colspan='4'>
                            No users found
                            </td>
                          </tr>";

                }

                ?>

            </table>

        </div>

    </div>


</body>

</html>