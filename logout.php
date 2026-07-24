<?php

session_start();

// Clear the session
session_unset();
session_destroy();

// Go to the first Smart Waste homepage
header("Location: index.php");
exit();

?>