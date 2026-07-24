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


// ==========================================
// MARK REQUEST AS COLLECTED
// ==========================================

if (isset($_POST['mark_collected'])) {

    $request_id = intval($_POST['request_id']);

    $update_sql = "

        UPDATE waste_requests

        SET status = 'Collected'

        WHERE id = '$request_id'

        AND collector_id = '$collector_id'

    ";

    mysqli_query($conn, $update_sql);

    header("Location: requests.php");

    exit();

}


// ==========================================
// DELETE ONLY COLLECTED REQUEST
// ==========================================

if (isset($_POST['delete_request'])) {

    $request_id = intval($_POST['request_id']);

    $delete_sql = "

        DELETE FROM waste_requests

        WHERE id = '$request_id'

        AND collector_id = '$collector_id'

        AND status = 'Collected'

    ";

    mysqli_query($conn, $delete_sql);

    header("Location: requests.php");

    exit();

}


// ==========================================
// GET ALL ASSIGNED REQUESTS
// ==========================================

$sql = "

    SELECT

        waste_requests.*,

        users.name AS user_name,

        users.email AS user_email

    FROM waste_requests

    LEFT JOIN users

    ON waste_requests.user_id = users.id

    WHERE waste_requests.collector_id = '$collector_id'

    ORDER BY waste_requests.id ASC

";


$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Collection Requests</title>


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


        .navbar {

            background: linear-gradient(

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

            font-size: 26px;

            font-weight: bold;

        }


        .nav-links {

            display: flex;

            gap: 25px;

        }


        .nav-links a {

            color: white;

            text-decoration: none;

            font-weight: bold;

        }


        .nav-links a:hover {

            color: #d8f3dc;

        }


        .container {

            max-width: 1400px;

            margin: auto;

            padding: 40px;

        }


        h1 {

            color: #087f5b;

            margin-bottom: 30px;

        }


        /* EACH REQUEST IS SHOWN SEPARATELY */

        .request-card {

            background: white;

            padding: 30px;

            margin-bottom: 25px;

            border-radius: 18px;

            box-shadow:

                0 5px 15px

                rgba(0, 0, 0, 0.10);

        }


        .request-card h2 {

            color: #087f5b;

            margin-bottom: 20px;

        }


        .details {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 15px;

        }


        .detail {

            background: #f1f8f6;

            padding: 16px;

            border-radius: 10px;

            line-height: 1.6;

        }


        .detail strong {

            color: #087f5b;

        }


        .status {

            display: inline-block;

            padding: 8px 18px;

            border-radius: 20px;

            background: #fff3bf;

            color: #e67700;

            font-weight: bold;

        }


        .collected {

            background: #d3f9d8;

            color: #2b8a3e;

        }


        button {

            margin-top: 20px;

            padding: 13px 22px;

            border: none;

            border-radius: 8px;

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

        }


        .collect-button {

            background: #087f5b;

        }


        .collect-button:hover {

            background: #056b4d;

        }


        .delete-button {

            background: #dc3545;

        }


        .delete-button:hover {

            background: #b02a37;

        }


        .no-request {

            background: white;

            padding: 50px;

            text-align: center;

            border-radius: 18px;

            font-size: 20px;

            color: #666;

        }


        @media (max-width: 700px) {


            .details {

                grid-template-columns: 1fr;

            }


            .navbar {

                flex-direction: column;

                gap: 15px;

                padding: 20px;

            }


            .container {

                padding: 20px;

            }


        }

    </style>

</head>


<body>


    <!-- NAVBAR -->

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


    <!-- MAIN CONTENT -->

    <div class="container">


        <h1>

            📋 My Assigned Waste Requests

        </h1>


        <?php


        if (mysqli_num_rows($result) > 0) {


            while ($row = mysqli_fetch_assoc($result)) {


        ?>


        <!-- ONE REQUEST CARD -->

        <div class="request-card">


            <h2>

                ♻️ Waste Request #

                <?php

                echo htmlspecialchars(

                    $row['id']

                );

                ?>

            </h2>


            <div class="details">


                <div class="detail">

                    <strong>

                        👤 User Name

                    </strong>

                    <br>

                    <?php

                    echo htmlspecialchars(

                        $row['user_name']

                    );

                    ?>

                </div>


                <div class="detail">

                    <strong>

                        📧 Email

                    </strong>

                    <br>

                    <?php

                    echo htmlspecialchars(

                        $row['user_email']

                    );

                    ?>

                </div>


                <div class="detail">

                    <strong>

                        ♻️ Waste Type

                    </strong>

                    <br>

                    <?php

                    echo htmlspecialchars(

                        $row['waste_type']

                    );

                    ?>

                </div>


                <div class="detail">

                    <strong>

                        ⚖️ Quantity

                    </strong>

                    <br>

                    <?php

                    echo htmlspecialchars(

                        $row['quantity']

                    );

                    ?>

                </div>


                <div class="detail">

                    <strong>

                        📍 Address

                    </strong>

                    <br>

                    <?php

                    echo htmlspecialchars(

                        $row['address']

                    );

                    ?>

                </div>


                <div class="detail">

                    <strong>

                        📝 Description

                    </strong>

                    <br>

                    <?php

                    echo htmlspecialchars(

                        $row['description']

                    );

                    ?>

                </div>


            </div>


            <br>


            <strong>

                Status:

            </strong>


            <span class="status

                <?php

                if (

                    $row['status'] == 'Collected'

                ) {

                    echo ' collected';

                }

                ?>

            ">


                <?php

                echo htmlspecialchars(

                    $row['status']

                );

                ?>


            </span>


            <?php


            if (

                $row['status'] != 'Collected'

            ) {


            ?>


                <!-- MARK AS COLLECTED -->

                <form method="POST">


                    <input

                        type="hidden"

                        name="request_id"

                        value="<?php

                        echo $row['id'];

                        ?>"

                    >


                    <button

                        type="submit"

                        name="mark_collected"

                        class="collect-button"

                    >

                        ✅ Mark as Collected

                    </button>


                </form>


            <?php


            } else {


            ?>


                <!-- DELETE COLLECTED REQUEST -->

                <form

                    method="POST"

                    onsubmit="return confirm(

                        'Are you sure you want to delete this collected request?'

                    );"

                >


                    <input

                        type="hidden"

                        name="request_id"

                        value="<?php

                        echo $row['id'];

                        ?>"

                    >


                    <button

                        type="submit"

                        name="delete_request"

                        class="delete-button"

                    >

                        🗑️ Delete Collected Request

                    </button>


                </form>


            <?php


            }


            ?>


        </div>


        <?php


            }


        } else {


        ?>


            <div class="no-request">

                📭 No waste requests assigned to you yet.

            </div>


        <?php


        }


        ?>


    </div>


</body>

</html>