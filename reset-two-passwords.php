<?php

include("config/database.php");


// ==============================
// ADMIN PASSWORD
// ==============================

$admin_email = "YOUR_ADMIN_EMAIL_HERE";

$admin_new_password = "YOUR_ADMIN_PASSWORD_HERE";

$admin_hashed_password = password_hash(
    $admin_new_password,
    PASSWORD_DEFAULT
);

$admin_sql = "UPDATE users
              SET password='$admin_hashed_password'
              WHERE email='$admin_email'";


// ==============================
// TEST USER PASSWORD
// ==============================

$test_email = "YOUR_TEST_USER_EMAIL_HERE";

$test_new_password = "YOUR_TEST_USER_PASSWORD_HERE";

$test_hashed_password = password_hash(
    $test_new_password,
    PASSWORD_DEFAULT
);

$test_sql = "UPDATE users
             SET password='$test_hashed_password'
             WHERE email='$test_email'";


// ==============================
// UPDATE BOTH PASSWORDS
// ==============================

$admin_result = mysqli_query($conn, $admin_sql);

$test_result = mysqli_query($conn, $test_sql);


if ($admin_result && $test_result) {

    echo "Admin password updated successfully.<br>";

    echo "Test user password updated successfully.<br>";

    echo "<br>";

    echo "You can now login with the new passwords.";

}

else {

    echo "Error updating passwords.";

}

?>