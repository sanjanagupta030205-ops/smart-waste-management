<?php

session_start();

include("../config/database.php");

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['user_role'] != 'admin'
) {

    header("Location: ../login.php");

    exit();

}

if (!isset($_GET['id'])) {

    header("Location: requests.php");

    exit();

}

$request_id = $_GET['id'];

$message = "";


// Update status

if (isset($_POST['update_status'])) {

    $status = $_POST['status'];

    $sql = "UPDATE waste_requests
            SET status='$status'
            WHERE id='$request_id'";

    if (mysqli_query($conn, $sql)) {

        $message = "Request status updated successfully!";

    } else {

        $message = "Error updating request.";

    }

}


// Get request details

$sql = "SELECT
            waste_requests.*,
            users.name,
            users.email
        FROM waste_requests
        INNER JOIN users
        ON waste_requests.user_id = users.id
        WHERE waste_requests.id='$request_id'";

$result = mysqli_query($conn, $sql);

$request = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Update Request - Smart Waste</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>

    <nav class="dashboard-navbar">

        <div class="dashboard-logo">

            ♻ Smart Waste Admin

        </div>

        <div class="dashboard-links">

            <a href="dashboard.php">
                Dashboard
            </a>

            <a href="requests.php">
                Waste Requests
            </a>

            <a href="../logout.php">
                Logout
            </a>

        </div>

    </nav>


    <div class="request-container">

        <h1>
            Update Waste Request 📋
        </h1>


        <?php

        if ($message != "") {

            echo "<p class='success-message'>";

            echo htmlspecialchars($message);

            echo "</p>";

        }

        ?>


        <div class="request-details">

            <p>

                <strong>User:</strong>

                <?php echo htmlspecialchars($request['name']); ?>

            </p>


            <p>

                <strong>Email:</strong>

                <?php echo htmlspecialchars($request['email']); ?>

            </p>


            <p>

                <strong>Waste Type:</strong>

                <?php echo htmlspecialchars($request['waste_type']); ?>

            </p>


            <p>

                <strong>Quantity:</strong>

                <?php echo htmlspecialchars($request['quantity']); ?>

            </p>


            <p>

                <strong>Address:</strong>

                <?php echo htmlspecialchars($request['address']); ?>

            </p>


            <p>

                <strong>Request Date:</strong>

                <?php echo $request['request_date']; ?>

            </p>

        </div>


        <form method="POST">

            <label>
                Update Status
            </label>


            <select name="status" required>

                <option value="Pending"
                    <?php
                    if ($request['status'] == 'Pending') {
                        echo 'selected';
                    }
                    ?>>

                    Pending

                </option>


                <option value="Approved"
                    <?php
                    if ($request['status'] == 'Approved') {
                        echo 'selected';
                    }
                    ?>>

                    Approved

                </option>


                <option value="Collected"
                    <?php
                    if ($request['status'] == 'Collected') {
                        echo 'selected';
                    }
                    ?>>

                    Collected

                </option>

            </select>


            <button
                type="submit"
                name="update_status">

                Update Status

            </button>

        </form>


        <br>


        <a
            href="requests.php"
            class="dashboard-btn">

            ← Back to Requests

        </a>

    </div>

</body>

</html>