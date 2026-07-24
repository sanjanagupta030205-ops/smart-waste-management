<?php

session_start();

include("../config/database.php");


// ==========================================
// CHECK ADMIN LOGIN
// ==========================================

if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['user_role'] != 'admin'
) {

    header("Location: ../login.php");

    exit();

}


// ==========================================
// APPROVE REQUEST
// ==========================================

if (isset($_POST['approve_request'])) {

    $request_id = intval($_POST['request_id']);

    $sql = "

        UPDATE waste_requests

        SET status = 'Approved'

        WHERE id = '$request_id'

        AND status = 'Pending'

    ";

    mysqli_query($conn, $sql);

    header("Location: requests.php");

    exit();

}


// ==========================================
// ASSIGN COLLECTOR
// ==========================================

if (isset($_POST['assign_collector'])) {

    $request_id = intval($_POST['request_id']);

    $collector_id = intval($_POST['collector_id']);


    $sql = "

        UPDATE waste_requests

        SET

            collector_id = '$collector_id',

            status = 'Assigned'

        WHERE id = '$request_id'

    ";


    mysqli_query($conn, $sql);

    header("Location: requests.php");

    exit();

}


// ==========================================
// GET ALL COLLECTORS
// ==========================================

$collector_sql = "

    SELECT id, name

    FROM users

    WHERE role = 'collector'

    ORDER BY name ASC

";


$collector_result = mysqli_query(

    $conn,

    $collector_sql

);


// ==========================================
// GET ALL WASTE REQUESTS
// ==========================================

$request_sql = "

    SELECT

        waste_requests.*,

        users.name AS user_name,

        users.email AS user_email,

        collectors.name AS collector_name

    FROM waste_requests


    LEFT JOIN users

    ON waste_requests.user_id = users.id


    LEFT JOIN users AS collectors

    ON waste_requests.collector_id = collectors.id


    ORDER BY waste_requests.id DESC

";


$request_result = mysqli_query(

    $conn,

    $request_sql

);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Waste Requests - Admin</title>


    <style>


        * {

            box-sizing: border-box;

            font-family: Arial, sans-serif;

        }


        body {

            margin: 0;

            background: #f1f8f6;

        }


        .navbar {

            background:

                linear-gradient(

                    90deg,

                    #087f5b,

                    #20c997

                );

            padding: 20px 40px;

            color: white;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .logo {

            font-size: 25px;

            font-weight: bold;

        }


        .navbar a {

            color: white;

            text-decoration: none;

            margin-left: 25px;

            font-weight: bold;

        }


        .navbar a:hover {

            color: #d8f3dc;

        }


        .container {

            padding: 40px;

        }


        h1 {

            color: #087f5b;

            margin-bottom: 30px;

        }


        .table-box {

            background: white;

            padding: 25px;

            border-radius: 15px;

            box-shadow:

                0 5px 15px

                rgba(0, 0, 0, 0.1);

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 1200px;

        }


        th {

            background: #087f5b;

            color: white;

            padding: 15px;

        }


        td {

            padding: 15px;

            border-bottom: 1px solid #ddd;

            text-align: center;

            vertical-align: middle;

        }


        tr:hover {

            background: #f8fffb;

        }


        select {

            padding: 8px;

            border-radius: 5px;

            border: 1px solid #aaa;

            width: 150px;

        }


        button {

            padding: 9px 15px;

            color: white;

            border: none;

            border-radius: 5px;

            cursor: pointer;

            font-weight: bold;

        }


        .approve-button {

            background: #1971c2;

        }


        .approve-button:hover {

            background: #145da0;

        }


        .assign-button {

            background: #087f5b;

        }


        .assign-button:hover {

            background: #056b4d;

        }


        .status {

            font-weight: bold;

            padding: 7px 12px;

            border-radius: 20px;

            display: inline-block;

        }


        .pending {

            background: #fff3bf;

            color: #e67700;

        }


        .approved {

            background: #d0ebff;

            color: #1864ab;

        }


        .assigned {

            background: #e5dbff;

            color: #6741d9;

        }


        .collected {

            background: #d3f9d8;

            color: #2b8a3e;

        }


        .collector-name {

            color: #087f5b;

            font-weight: bold;

        }


        .no-data {

            text-align: center;

            padding: 30px;

            color: #777;

            font-size: 18px;

        }


    </style>

</head>


<body>


    <!-- NAVBAR -->

    <div class="navbar">


        <div class="logo">

            ♻️ Smart Waste Admin

        </div>


        <div>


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


    </div>


    <!-- MAIN CONTENT -->

    <div class="container">


        <h1>

            📋 Waste Collection Requests

        </h1>


        <div class="table-box">


            <table>


                <tr>


                    <th>

                        ID

                    </th>


                    <th>

                        User

                    </th>


                    <th>

                        Email

                    </th>


                    <th>

                        Waste Type

                    </th>


                    <th>

                        Quantity

                    </th>


                    <th>

                        Address

                    </th>


                    <th>

                        Status

                    </th>


                    <th>

                        Collector

                    </th>


                    <th>

                        Action

                    </th>


                </tr>


                <?php


                if (

                    mysqli_num_rows(

                        $request_result

                    ) > 0

                ) {


                    while (

                        $request =

                        mysqli_fetch_assoc(

                            $request_result

                        )

                    ) {


                ?>


                <tr>


                    <!-- ID -->

                    <td>


                        #

                        <?php

                        echo htmlspecialchars(

                            $request['id']

                        );

                        ?>


                    </td>


                    <!-- USER -->

                    <td>


                        <?php

                        echo htmlspecialchars(

                            $request['user_name']

                        );

                        ?>


                    </td>


                    <!-- EMAIL -->

                    <td>


                        <?php

                        echo htmlspecialchars(

                            $request['user_email']

                        );

                        ?>


                    </td>


                    <!-- WASTE TYPE -->

                    <td>


                        <?php

                        echo htmlspecialchars(

                            $request['waste_type']

                        );

                        ?>


                    </td>


                    <!-- QUANTITY -->

                    <td>


                        <?php

                        echo htmlspecialchars(

                            $request['quantity']

                        );

                        ?>


                    </td>


                    <!-- ADDRESS -->

                    <td>


                        <?php

                        echo htmlspecialchars(

                            $request['address']

                        );

                        ?>


                    </td>


                    <!-- STATUS -->

                    <td>


                        <span class="status

                        <?php


                        if (

                            $request['status']

                            == 'Pending'

                        ) {

                            echo ' pending';

                        }


                        elseif (

                            $request['status']

                            == 'Approved'

                        ) {

                            echo ' approved';

                        }


                        elseif (

                            $request['status']

                            == 'Assigned'

                        ) {

                            echo ' assigned';

                        }


                        elseif (

                            $request['status']

                            == 'Collected'

                        ) {

                            echo ' collected';

                        }


                        ?>

                        ">


                            <?php

                            echo htmlspecialchars(

                                $request['status']

                            );

                            ?>


                        </span>


                    </td>


                    <!-- COLLECTOR -->

                    <td>


                        <?php


                        if (

                            !empty(

                                $request['collector_name']

                            )

                        ) {


                            ?>


                            <span

                                class="collector-name"

                            >


                                🚛


                                <?php

                                echo htmlspecialchars(

                                    $request[

                                        'collector_name'

                                    ]

                                );

                                ?>


                            </span>


                            <?php


                        }


                        else {


                            echo "Not Assigned";


                        }


                        ?>


                    </td>


                    <!-- ACTION -->

                    <td>


                        <?php


                        if (

                            $request['status']

                            == 'Pending'

                        ) {


                        ?>


                            <!-- APPROVE -->

                            <form

                                method="POST"

                            >


                                <input

                                    type="hidden"

                                    name="request_id"

                                    value="<?php

                                    echo $request['id'];

                                    ?>"

                                >


                                <button

                                    type="submit"

                                    name="approve_request"

                                    class="approve-button"

                                >


                                    ✅ Approve


                                </button>


                            </form>


                        <?php


                        }


                        elseif (


                            $request['status']

                            == 'Approved'


                        ) {


                        ?>


                            <!-- ASSIGN COLLECTOR -->

                            <form

                                method="POST"

                            >


                                <input

                                    type="hidden"

                                    name="request_id"

                                    value="<?php

                                    echo $request['id'];

                                    ?>"

                                >


                                <select

                                    name="collector_id"

                                    required

                                >


                                    <option

                                        value=""

                                    >


                                        Select Collector


                                    </option>


                                    <?php


                                    mysqli_data_seek(

                                        $collector_result,

                                        0

                                    );


                                    while (


                                        $collector =

                                        mysqli_fetch_assoc(

                                            $collector_result

                                        )


                                    ) {


                                    ?>


                                        <option

                                            value="<?php

                                            echo $collector['id'];

                                            ?>"

                                        >


                                            <?php

                                            echo htmlspecialchars(

                                                $collector['name']

                                            );

                                            ?>


                                        </option>


                                    <?php


                                    }


                                    ?>


                                </select>


                                <br><br>


                                <button

                                    type="submit"

                                    name="assign_collector"

                                    class="assign-button"

                                >


                                    🚛 Assign


                                </button>


                            </form>


                        <?php


                        }


                        elseif (


                            $request['status']

                            == 'Assigned'

                        ) {


                            echo "🚛 Assigned";


                        }


                        elseif (


                            $request['status']

                            == 'Collected'

                        ) {


                            echo "✅ Completed";


                        }


                        ?>


                    </td>


                </tr>


                <?php


                    }


                }


                else {


                ?>


                    <tr>


                        <td

                            colspan="9"

                            class="no-data"

                        >


                            📭 No waste requests found.


                        </td>


                    </tr>


                <?php


                }


                ?>


            </table>


        </div>


    </div>


</body>

</html>