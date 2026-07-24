<?php

session_start();

include("../config/database.php");

if (!isset($_SESSION['user_id'])) {

    header("Location: ../login.php");

    exit();

}

$user_id = $_SESSION['user_id'];

$message = "";

if (isset($_POST['submit_request'])) {

    $waste_type = $_POST['waste_type'];

    $quantity = $_POST['quantity'];

    $address = $_POST['address'];

    $description = $_POST['description'];

    $request_date = date("Y-m-d");

    $status = "Pending";


    $sql = "INSERT INTO waste_requests
            (user_id, waste_type, quantity, address,
             description, request_date, status)

            VALUES
            ('$user_id', '$waste_type', '$quantity',
             '$address', '$description',
             '$request_date', '$status')";


    if (mysqli_query($conn, $sql)) {

        $message = "Waste collection request submitted successfully!";

    } else {

        $message = "Error: " . mysqli_error($conn);

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Request Waste Collection</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>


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


    <div class="form-container">

        <h2>
            Request Waste Collection ♻
        </h2>


        <?php

        if ($message != "") {

            echo "<p class='success-message'>
                  $message
                  </p>";

        }

        ?>


        <form method="POST">


            <label>
                Waste Type
            </label>

            <input
                type="text"
                name="waste_type"
                placeholder="Example: Plastic Waste"
                required
            >


            <label>
                Quantity
            </label>

            <input
                type="text"
                name="quantity"
                placeholder="Example: 5kg"
                required
            >


            <label>
                Address
            </label>

            <textarea
                name="address"
                placeholder="Enter your complete address"
                required
            ></textarea>


            <label>
                Description
            </label>

            <textarea
                name="description"
                placeholder="Describe the waste"
            ></textarea>


            <button
                type="submit"
                name="submit_request">

                Submit Request

            </button>


        </form>

    </div>


</body>

</html>