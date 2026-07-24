<?php

session_start();

include("../includes/db.php");

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM app_users
            WHERE email='$email'
            AND password='$password'";

    $result = $conn->query($sql);

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['user_name'] = $user['name'];

        header("Location: dashboard.php");

        exit();

    } else {

        $message = "Invalid email or password";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>User Login</title>

</head>

<body>

    <h1>User Login</h1>

    <p><?php echo $message; ?></p>

    <form method="POST">

        <input type="email"
               name="email"
               placeholder="Enter your email"
               required>

        <br><br>

        <input type="password"
               name="password"
               placeholder="Enter your password"
               required>

        <br><br>

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <br>

    <a href="register.php">
        Create a new account
    </a>

</body>

</html>