<?php
session_start();

/* Destroy customer session */

unset($_SESSION['user']);

session_destroy();

/* Redirect to homepage */

header("Location: index.php");
exit();

?>