<?php

session_start();

include("../config/database.php");


// ==========================================
// CHECK LOGIN
// ==========================================

if (!isset($_SESSION['user_id'])) {

    header("Location: ../login.php");

    exit();

}


// ==========================================
// CHECK COLLECTOR ROLE
// ==========================================

if ($_SESSION['user_role'] != 'collector') {

    header("Location: ../login.php");

    exit();

}


$collector_id = $_SESSION['user_id'];

$collector_name = $_SESSION['user_name'];


// ==========================================
// COUNT ASSIGNED REQUESTS
// ==========================================

$assigned_sql = "

    SELECT COUNT(*) AS total

    FROM waste_requests

    WHERE collector_id = '$collector_id'

    AND status = 'Assigned'

";


$assigned_result = mysqli_query(

    $conn,

    $assigned_sql

);


$assigned_data = mysqli_fetch_assoc(

    $assigned_result

);


$assigned_requests = $assigned_data['total'];


// ==========================================
// COUNT PENDING COLLECTIONS
// ==========================================

$pending_sql = "

    SELECT COUNT(*) AS total

    FROM waste_requests

    WHERE collector_id = '$collector_id'

    AND status = 'Assigned'

";


$pending_result = mysqli_query(

    $conn,

    $pending_sql

);


$pending_data = mysqli_fetch_assoc(

    $pending_result

);


$pending_collections = $pending_data['total'];


// ==========================================
// COUNT COMPLETED COLLECTIONS
// ==========================================

$completed_sql = "

    SELECT COUNT(*) AS total

    FROM waste_requests

    WHERE collector_id = '$collector_id'

    AND status = 'Collected'

";


$completed_result = mysqli_query(

    $conn,

    $completed_sql

);


$completed_data = mysqli_fetch_assoc(

    $completed_result

);


$completed_collections = $completed_data['total'];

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

        Collector Dashboard - Smart Waste

    </title>


    <style>


        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

            font-family: Arial, sans-serif;

        }


        body {

            background: #f1f8f6;

        }


        /* =========================
           NAVBAR
        ========================= */


        .navbar {

            background:

            linear-gradient(

                90deg,

                #087f5b,

                #20c997

            );

            color: white;

            padding: 20px 50px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .logo {

            font-size: 28px;

            font-weight: bold;

        }


        .nav-links {

            display: flex;

            gap: 30px;

        }


        .nav-links a {

            color: white;

            text-decoration: none;

            font-weight: bold;

            font-size: 16px;

        }


        .nav-links a:hover {

            color: #d8f3dc;

        }


        /* =========================
           HERO SECTION
        ========================= */


        .hero {

            padding: 60px;

            background:

            linear-gradient(

                135deg,

                #d8f3dc,

                #b7e4c7

            );

        }


        .hero h1 {

            color: #087f5b;

            font-size: 42px;

            margin-bottom: 15px;

        }


        .hero p {

            font-size: 20px;

        }


        /* =========================
           MAIN CONTAINER
        ========================= */


        .container {

            padding: 50px;

        }


        /* =========================
           CARDS
        ========================= */


        .cards {

            display: grid;

            grid-template-columns:

                repeat(3, 1fr);

            gap: 30px;

        }


        .card {

            padding: 35px;

            border-radius: 20px;

            color: white;

            text-align: center;

            box-shadow:

                0 10px 20px

                rgba(

                    0,

                    0,

                    0,

                    0.15

                );

            transition: 0.3s;

        }


        .card:hover {

            transform: translateY(-8px);

        }


        .card h2 {

            font-size: 40px;

            margin: 15px 0;

        }


        .card p {

            font-size: 20px;

        }


        /* =========================
           CARD COLORS
        ========================= */


        .green {

            background:

            linear-gradient(

                135deg,

                #087f5b,

                #20c997

            );

        }


        .blue {

            background:

            linear-gradient(

                135deg,

                #1971c2,

                #4dabf7

            );

        }


        .orange {

            background:

            linear-gradient(

                135deg,

                #e8590c,

                #ff922b

            );

        }


        /* =========================
           WELCOME BOX
        ========================= */


        .welcome {

            margin-top: 40px;

            background: white;

            padding: 30px;

            border-radius: 20px;

            box-shadow:

                0 5px 15px

                rgba(

                    0,

                    0,

                    0,

                    0.1

                );

        }


        .welcome h2 {

            color: #087f5b;

            margin-bottom: 15px;

        }


        .welcome p {

            font-size: 17px;

            line-height: 1.6;

        }


        /* =========================
           RESPONSIVE
        ========================= */


        @media (max-width: 800px) {


            .cards {

                grid-template-columns: 1fr;

            }


            .navbar {

                flex-direction: column;

                gap: 20px;

            }


            .hero {

                padding: 35px;

            }


            .hero h1 {

                font-size: 30px;

            }


            .container {

                padding: 25px;

            }


        }


    </style>

</head>


<body>


    <!-- =========================
         NAVBAR
    ========================= -->


    <div class="navbar">


        <div class="logo">

            🚛 Smart Waste Collector

        </div>


        <div class="nav-links">


            <a href="dashboard.php">

                Dashboard

            </a>


            <a href="requests.php">

                My Requests

            </a>


            <a href="../logout.php">

                Logout

            </a>


        </div>


    </div>


    <!-- =========================
         HERO SECTION
    ========================= -->


    <div class="hero">


        <h1>

            Welcome,

            <?php

            echo htmlspecialchars(

                $collector_name

            );

            ?>

            👋

        </h1>


        <p>

            Manage and collect assigned

            waste requests efficiently.

        </p>


    </div>


    <!-- =========================
         MAIN CONTENT
    ========================= -->


    <div class="container">


        <div class="cards">


            <!-- ASSIGNED REQUESTS -->


            <div class="card green">


                <div

                    style="font-size: 50px;"

                >

                    🚛

                </div>


                <h2>

                    <?php

                    echo $assigned_requests;

                    ?>

                </h2>


                <p>

                    Assigned Requests

                </p>


            </div>


            <!-- PENDING COLLECTIONS -->


            <div class="card blue">


                <div

                    style="font-size: 50px;"

                >

                    ⏳

                </div>


                <h2>

                    <?php

                    echo $pending_collections;

                    ?>

                </h2>


                <p>

                    Pending Collections

                </p>


            </div>


            <!-- COMPLETED COLLECTIONS -->


            <div class="card orange">


                <div

                    style="font-size: 50px;"

                >

                    ✅

                </div>


                <h2>

                    <?php

                    echo $completed_collections;

                    ?>

                </h2>


                <p>

                    Completed Collections

                </p>


            </div>


        </div>


        <!-- WELCOME MESSAGE -->


        <div class="welcome">


            <h2>

                Collector Responsibilities

            </h2>


            <p>

                As a waste collector, you can

                view assigned waste collection

                requests, collect waste from the

                given address, and update the

                collection status after completing

                the task.

            </p>


        </div>


    </div>


</body>

</html>