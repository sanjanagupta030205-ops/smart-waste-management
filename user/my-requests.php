<?php

session_start();

include("../config/database.php");

if (!isset($_SESSION['user_id'])) {

    header("Location: ../login.php");

    exit();

}

$user_id = $_SESSION['user_id'];


// Cancel request

if (isset($_GET['cancel_id'])) {

    $cancel_id = $_GET['cancel_id'];

    $cancel_sql = "UPDATE waste_requests
                   SET status='Cancelled'
                   WHERE id='$cancel_id'
                   AND user_id='$user_id'
                   AND status='Pending'";

    mysqli_query($conn, $cancel_sql);

    header("Location: my-requests.php");

    exit();

}


// Get user's requests

$sql = "SELECT * FROM waste_requests
        WHERE user_id='$user_id'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Waste Requests</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>


    <!-- Navigation -->

    <nav class="dashboard-navbar">

        <div class="dashboard-logo">

            ♻ Smart Waste

        </div>

        <div class="dashboard-links">

            <a href="dashboard.php">
                Dashboard
            </a>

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


    <!-- Page Heading -->

    <div class="requests-page">

        <h1>
            My Waste Collection Requests 📋
        </h1>

        <p>
            View and track all your waste collection requests.
        </p>


        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Waste Type</th>

                        <th>Quantity</th>

                        <th>Address</th>

                        <th>Date</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    if (mysqli_num_rows($result) > 0) {

                        while ($row = mysqli_fetch_assoc($result)) {

                    ?>

                        <tr>

                            <td>

                                <?php

                                echo $row['id'];

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['waste_type']
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['quantity']
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['address']
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo $row['request_date'];

                                ?>

                            </td>


                            <td>

                                <?php

                                $status = $row['status'];

                                if ($status == "Pending") {

                                    echo "<span class='status pending'>
                                          Pending
                                          </span>";

                                }

                                elseif ($status == "Approved") {

                                    echo "<span class='status approved'>
                                          Approved
                                          </span>";

                                }

                                elseif ($status == "Collected") {

                                    echo "<span class='status collected'>
                                          Collected
                                          </span>";

                                }

                                else {

                                    echo "<span class='status cancelled'>
                                          Cancelled
                                          </span>";

                                }

                                ?>

                            </td>


                            <td>

                                <?php

                                if ($status == "Pending") {

                                ?>

                                    <a
                                        href="my-requests.php?cancel_id=<?php echo $row['id']; ?>"
                                        class="cancel-btn"
                                        onclick="return confirm('Are you sure you want to cancel this request?');">

                                        Cancel

                                    </a>

                                <?php

                                }

                                else {

                                    echo "—";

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

                            <td colspan="7">

                                No waste requests found.

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>