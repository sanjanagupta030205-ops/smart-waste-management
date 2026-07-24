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

$sql = "SELECT
            feedback.*,
            users.name,
            users.email
        FROM feedback
        INNER JOIN users
        ON feedback.user_id = users.id
        ORDER BY feedback.id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Feedback - Smart Waste</title>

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


    <div class="requests-container">

        <h1>
            User Feedback 💬
        </h1>

        <p>
            View feedback submitted by users.
        </p>


        <div class="requests-table-container">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>User Name</th>

                        <th>Email</th>

                        <th>Feedback</th>

                        <th>Date</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    if (mysqli_num_rows($result) > 0) {

                        while ($row = mysqli_fetch_assoc($result)) {

                    ?>

                        <tr>

                            <td>

                                <?php echo $row['id']; ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['name']
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['email']
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo htmlspecialchars(
                                    $row['message']
                                );

                                ?>

                            </td>


                            <td>

                                <?php

                                echo $row['created_at'];

                                ?>

                            </td>

                        </tr>

                    <?php

                        }

                    }

                    else {

                    ?>

                        <tr>

                            <td colspan="5">

                                No feedback found.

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