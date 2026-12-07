<?php
require "common.php";

// End the session and go back to the login page
session_destroy();
header("Location: login.php");
exit;
