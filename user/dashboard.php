<?php
session_start();

include("../config/database.php");

// Check whether user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Get request statistics for this user
$total_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total 
     FROM waste_requests 
     WHERE user_id = '$user_id'"
);

$total = mysqli_fetch_assoc($total_query)['total'];

$pending_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS pending 
     FROM waste_requests 
     WHERE user_id = '$user_id' 
     AND status = 'Pending'"
);

$pending = mysqli_fetch_assoc($pending_query)['pending'];

$approved_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS approved 
     FROM waste_requests 
     WHERE user_id = '$user_id' 
     AND status = 'Approved'"
);

$approved = mysqli_fetch_assoc($approved_query)['approved'];

$collected_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS collected 
     FROM waste_requests 
     WHERE user_id = '$user_id' 
     AND status = 'Collected'"
);

$collected = mysqli_fetch_assoc($collected_query)['collected'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - Smart Waste</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7f6;
        }

        .welcome-section {
            padding: 35px 70px;
            background: linear-gradient(120deg, #d4f8df, #e8fff3);
        }

        .welcome-section h1 {
            color: #087f5b;
            font-size: 40px;
            margin: 0 0 10px;
        }

        .welcome-section p {
            font-size: 20px;
            margin: 0;
        }

        .stats-container {
            display: flex;
            justify-content: center;
            gap: 25px;
            padding: 40px;
            flex-wrap: wrap;
        }

        .stat-card {
            width: 220px;
            padding: 30px;
            border-radius: 20px;
            color: white;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .stat-card h2 {
            font-size: 20px;
        }

        .stat-card p {
            font-size: 40px;
            font-weight: bold;
            margin: 10px;
        }

        .blue {
            background: linear-gradient(135deg, #1976d2, #42a5f5);
        }

        .orange {
            background: linear-gradient(135deg, #ef6c00, #ffa726);
        }

        .green {
            background: linear-gradient(135deg, #008f68, #20c997);
        }

        .purple {
            background: linear-gradient(135deg, #673ab7, #9575de);
        }

        .action-container {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            padding: 20px 40px 50px;
        }

        .action-card {
            width: 280px;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            color: white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .action-card h2 {
            font-size: 22px;
        }

        .action-card p {
            font-size: 17px;
            line-height: 1.5;
        }

        .action-card a {
            display: inline-block;
            margin-top: 15px;
            padding: 12px 25px;
            border-radius: 25px;
            background: white;
            color: #087f5b;
            text-decoration: none;
            font-weight: bold;
        }

        .action-card a:hover {
            background: #e8fff3;
        }

        .navbar {
            background: linear-gradient(90deg, #087f5b, #20c997);
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 26px;
            font-weight: bold;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            margin-left: 25px;
            font-size: 17px;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>

    <!-- Navigation Bar -->

    <nav class="navbar">

        <div class="logo">
            ♻️ Smart Waste
        </div>

        <div class="nav-links">

            <a href="dashboard.php">Dashboard</a>

            <a href="request-waste.php">
                Request Collection
            </a>

            <a href="my-requests.php">
                My Requests
            </a>

            <a href="feedback.php">
                Feedback
            </a>

            <a href="../logout.php">
                Logout
            </a>

        </div>

    </nav>


    <!-- Welcome Section -->

    <section class="welcome-section">

        <h1>
            Welcome, <?php echo htmlspecialchars($user_name); ?>! 👋
        </h1>

        <p>
            Manage your waste collection requests easily.
        </p>

    </section>


    <!-- Statistics -->

    <section class="stats-container">

        <div class="stat-card blue">

            <h2>📋 Total Requests</h2>

            <p>
                <?php echo $total; ?>
            </p>

        </div>


        <div class="stat-card orange">

            <h2>⏳ Pending</h2>

            <p>
                <?php echo $pending; ?>
            </p>

        </div>


        <div class="stat-card green">

            <h2>✅ Approved</h2>

            <p>
                <?php echo $approved; ?>
            </p>

        </div>


        <div class="stat-card purple">

            <h2>♻️ Collected</h2>

            <p>
                <?php echo $collected; ?>
            </p>

        </div>

    </section>


    <!-- Quick Actions -->

    <section class="action-container">


        <div class="action-card green">

            <h2>♻️</h2>

            <h2>
                Request Waste Collection
            </h2>

            <p>
                Submit a new waste collection request.
            </p>

            <a href="request-waste.php">
                Create Request
            </a>

        </div>


        <div class="action-card blue">

            <h2>📋</h2>

            <h2>
                My Requests
            </h2>

            <p>
                View and track your waste requests.
            </p>

            <a href="my-requests.php">
                View Requests
            </a>

        </div>


        <div class="action-card orange">

            <h2>💬</h2>

            <h2>
                Give Feedback
            </h2>

            <p>
                Share your experience and help us improve.
            </p>

            <a href="feedback.php">
                Give Feedback
            </a>

        </div>


    </section>

</body>

</html>