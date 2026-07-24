<?php

session_start();

include("../config/database.php");

/* Check Admin Login */

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {

    header("Location: ../login.php");

    exit();

}


/* TOTAL USERS */

$user_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users"
);

$user_data = mysqli_fetch_assoc($user_query);

$total_users = $user_data['total'];


/* TOTAL REQUESTS */

$request_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM waste_requests"
);

$request_data = mysqli_fetch_assoc($request_query);

$total_requests = $request_data['total'];


/* PENDING REQUESTS */

$pending_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM waste_requests
     WHERE status = 'Pending'"
);

$pending_data = mysqli_fetch_assoc($pending_query);

$pending_requests = $pending_data['total'];


/* APPROVED REQUESTS */

$approved_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM waste_requests
     WHERE status = 'Approved'"
);

$approved_data = mysqli_fetch_assoc($approved_query);

$approved_requests = $approved_data['total'];


/* ASSIGNED REQUESTS */

$assigned_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM waste_requests
     WHERE status = 'Assigned'"
);

$assigned_data = mysqli_fetch_assoc($assigned_query);

$assigned_requests = $assigned_data['total'];


/* COLLECTED REQUESTS */

$collected_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM waste_requests
     WHERE status = 'Collected'"
);

$collected_data = mysqli_fetch_assoc($collected_query);

$collected_requests = $collected_data['total'];


/* TOTAL FEEDBACK */

$feedback_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM feedback"
);

$feedback_data = mysqli_fetch_assoc($feedback_query);

$total_feedback = $feedback_data['total'];

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>

        Admin Dashboard - Smart Waste

    </title>


    <style>

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }


        body {

            font-family: Arial, sans-serif;

            background: #f4f7f6;

            color: #222;

        }


        /* NAVBAR */

        .navbar {

            background:

                linear-gradient(

                    90deg,

                    #087f5b,

                    #20c997

                );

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

            margin-left: 30px;

        }


        .nav-links a:hover {

            color: #d9fbe5;

        }


        /* HEADER */

        .hero {

            padding: 65px 60px;

            background:

                linear-gradient(

                    120deg,

                    #d9fbe5,

                    #effff5

                );

        }


        .hero h1 {

            color: #087f5b;

            font-size: 44px;

            margin-bottom: 15px;

        }


        .hero p {

            font-size: 21px;

        }


        /* DASHBOARD CARDS */

        .dashboard-container {

            padding: 55px 4%;

        }


        .cards {

            display: grid;

            grid-template-columns:

                repeat(4, 1fr);

            gap: 28px;

        }


        .card {

            min-height: 280px;

            border-radius: 22px;

            padding: 35px 20px;

            text-align: center;

            color: white;

            box-shadow:

                0 10px 25px

                rgba(0, 0, 0, 0.18);

            display: flex;

            flex-direction: column;

            justify-content: center;

            align-items: center;

            transition: 0.3s;

        }


        .card:hover {

            transform: translateY(-8px);

        }


        .card-icon {

            font-size: 58px;

            margin-bottom: 18px;

        }


        .card h2 {

            font-size: 23px;

            margin-bottom: 18px;

        }


        .number {

            font-size: 42px;

            font-weight: bold;

            margin-bottom: 20px;

        }


        .card a {

            text-decoration: none;

            background: white;

            color: #087f5b;

            padding: 13px 30px;

            border-radius: 30px;

            font-size: 17px;

            font-weight: bold;

        }


        .card a:hover {

            background: #d9fbe5;

        }


        /* CARD COLORS */

        .users {

            background:

                linear-gradient(

                    135deg,

                    #087f5b,

                    #20c997

                );

        }


        .requests {

            background:

                linear-gradient(

                    135deg,

                    #1976d2,

                    #42a5f5

                );

        }


        .pending {

            background:

                linear-gradient(

                    135deg,

                    #f4511e,

                    #ffb347

                );

        }


        .approved {

            background:

                linear-gradient(

                    135deg,

                    #087f5b,

                    #20c997

                );

        }


        .assigned {

            background:

                linear-gradient(

                    135deg,

                    #6f42c1,

                    #9b59b6

                );

        }


        .collected {

            background:

                linear-gradient(

                    135deg,

                    #1976d2,

                    #42a5f5

                );

        }


        .feedback {

            background:

                linear-gradient(

                    135deg,

                    #f4511e,

                    #ffb347

                );

        }


        /* RESPONSIVE DESIGN */

        @media (max-width: 1000px) {

            .cards {

                grid-template-columns:

                    repeat(2, 1fr);

            }

        }


        @media (max-width: 600px) {

            .navbar {

                flex-direction: column;

                gap: 20px;

                text-align: center;

            }


            .nav-links a {

                margin: 8px;

                display: inline-block;

            }


            .hero {

                padding: 40px 25px;

                text-align: center;

            }


            .hero h1 {

                font-size: 32px;

            }


            .cards {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>


<body>


    <!-- NAVIGATION BAR -->

    <nav class="navbar">


        <div class="logo">

            ♻️ Smart Waste Admin

        </div>


        <div class="nav-links">


            <a href="dashboard.php">

                Dashboard

            </a>


            <a href="requests.php">

                Waste Requests

            </a>


            <a href="users.php">

                Users

            </a>


            <a href="feedback.php">

                Feedback

            </a>


            <a href="../logout.php">

                Logout

            </a>


        </div>


    </nav>


    <!-- HEADER -->

    <section class="hero">


        <h1>

            Welcome to Admin Dashboard 👋

        </h1>


        <p>

            Manage your Smart Waste Management System.

        </p>


    </section>


    <!-- DASHBOARD -->

    <section class="dashboard-container">


        <div class="cards">


            <!-- TOTAL USERS -->

            <div class="card users">


                <div class="card-icon">

                    👥

                </div>


                <h2>

                    Total Users

                </h2>


                <div class="number">

                    <?php

                    echo $total_users;

                    ?>

                </div>


                <a href="users.php">

                    View Users

                </a>


            </div>


            <!-- TOTAL REQUESTS -->

            <div class="card requests">


                <div class="card-icon">

                    ♻️

                </div>


                <h2>

                    Total Requests

                </h2>


                <div class="number">

                    <?php

                    echo $total_requests;

                    ?>

                </div>


                <a href="requests.php">

                    View Requests

                </a>


            </div>


            <!-- PENDING REQUESTS -->

            <div class="card pending">


                <div class="card-icon">

                    ⏳

                </div>


                <h2>

                    Pending Requests

                </h2>


                <div class="number">

                    <?php

                    echo $pending_requests;

                    ?>

                </div>


            </div>


            <!-- APPROVED REQUESTS -->

            <div class="card approved">


                <div class="card-icon">

                    ✅

                </div>


                <h2>

                    Approved Requests

                </h2>


                <div class="number">

                    <?php

                    echo $approved_requests;

                    ?>

                </div>


            </div>


            <!-- ASSIGNED REQUESTS -->

            <div class="card assigned">


                <div class="card-icon">

                    🚛

                </div>


                <h2>

                    Assigned Requests

                </h2>


                <div class="number">

                    <?php

                    echo $assigned_requests;

                    ?>

                </div>


                <a href="requests.php">

                    View Assignments

                </a>


            </div>


            <!-- COLLECTED REQUESTS -->

            <div class="card collected">


                <div class="card-icon">

                    🚛

                </div>


                <h2>

                    Collected Requests

                </h2>


                <div class="number">

                    <?php

                    echo $collected_requests;

                    ?>

                </div>


            </div>


            <!-- TOTAL FEEDBACK -->

            <div class="card feedback">


                <div class="card-icon">

                    💬

                </div>


                <h2>

                    Total Feedback

                </h2>


                <div class="number">

                    <?php

                    echo $total_feedback;

                    ?>

                </div>


                <a href="feedback.php">

                    View Feedback

                </a>


            </div>


        </div>


    </section>


</body>

</html>