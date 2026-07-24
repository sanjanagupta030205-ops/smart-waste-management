<?php

include("config/database.php");

$message = "";

if (isset($_POST['register'])) {

    // Get form data
    $name = trim($_POST['name']);

    $email = trim($_POST['email']);

    $password = $_POST['password'];


    // Validate name

    if (strlen($name) < 3) {

        $message = "Name must be at least 3 characters long.";

    }


    // Validate email

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    }


    // Validate password

    elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters long.";

    }


    else {

        // Check if email already exists

        $check_sql = "SELECT * FROM users
                      WHERE email='$email'";

        $check_result = mysqli_query(
            $conn,
            $check_sql
        );


        if (mysqli_num_rows($check_result) > 0) {

            $message = "Email already registered!";

        }


        else {

            // Securely hash the password

            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            // New users are normal users

            $role = "user";


            // Insert new user

            $sql = "INSERT INTO users
                    (name, email, password, role)
                    VALUES
                    ('$name',
                     '$email',
                     '$hashed_password',
                     '$role')";


            if (mysqli_query($conn, $sql)) {

                $message =
                "Registration successful! You can now login.";

            }

            else {

                $message =
                "Registration failed!";

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register - Smart Waste</title>

    <link rel="stylesheet"
          href="assets/css/style.css">

</head>

<body>

    <div class="form-container">

        <h2>Create Account ♻</h2>


        <?php

        if ($message != "") {

            echo "<p class='success-message'>";

            echo htmlspecialchars($message);

            echo "</p>";

        }

        ?>


        <form method="POST">


            <input
                type="text"
                name="name"
                placeholder="Enter your name"
                required
            >


            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >


            <input
                type="password"
                name="password"
                placeholder="Create a password"
                required
            >


            <button
                type="submit"
                name="register">

                Register

            </button>

        </form>


        <p>

            Already have an account?

            <a href="login.php">

                Login

            </a>

        </p>

    </div>

</body>

</html>