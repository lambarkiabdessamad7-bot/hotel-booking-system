<?php

require_once "includes/security_headers.php";

require_once "includes/session_init.php";

session_unset();

session_destroy();

header("Location: login.php");

exit;

?>