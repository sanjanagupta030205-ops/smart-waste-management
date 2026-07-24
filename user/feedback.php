<?php

session_start();

include("../config/database.php");

if (!isset($_SESSION['user_id'])) {

    header("Location: ../login.php");

    exit();

}

$message = "";

if (isset($_POST['submit_feedback'])) {

    $user_id = $_SESSION['user_id'];
    $feedback_message = $_POST['message'];

    $sql = "INSERT INTO feedback (user_id, message)
            VALUES ('$user_id', '$feedback_message')";

    if (mysqli_query($conn, $sql)) {

        $message = "Feedback submitted successfully! Thank you. 😊";

    } else {

        $message = "Feedback submission failed!";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Feedback - Smart Waste</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>

    <nav class="dashboard-navbar">

        <div class="dashboard-logo">

            ♻ Smart Waste

        </div>

        <div class="dashboard-links">

            <a href="dashboard.php">Dashboard</a>

            <a href="request-waste.php">Request Collection</a>

            <a href="my-requests.php">My Requests</a>

            <a href="feedback.php">Feedback</a>

            <a href="../logout.php">Logout</a>

        </div>

    </nav>


    <div class="feedback-container">

        <h1>Share Your Feedback 💬</h1>

        <p>
            Your feedback helps us improve the Smart Waste Management System.
        </p>

        <?php

        if ($message != "") {

            echo "<p class='success-message'>$message</p>";

        }

        ?>

        <form method="POST">

            <label>Your Feedback</label>

            <textarea
                name="message"
                rows="7"
                placeholder="Write your feedback here..."
                required></textarea>

            <button
                type="submit"
                name="submit_feedback">

                Submit Feedback

            </button>

        </form>

    </div>

</body>

</html>