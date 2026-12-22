<?php

session_start();

session_unset();

session_destroy();

// the "Remember me" and "Welcome back" cookies stay until they expire

header("Location: login.php?msg=loggedout");

exit();

?>
