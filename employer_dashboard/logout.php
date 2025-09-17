<?php
session_start();

session_unset(); 

session_destroy();

header("Location: ../employer_onboarding/login.php");
exit();
?>