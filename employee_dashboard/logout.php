<?php
session_start();

session_unset(); 

session_destroy();

header("Location: ../employee_onboarding/login.php");
exit();
?>