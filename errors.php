<?php
if (isset($_SESSION['success'])) {
    // Properly output the session variable
    echo '<div style="top:15px;"  class="alert alert-success alert-dismissible fade show" role="alert">' . $_SESSION["success"] . 
         '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    unset($_SESSION['success']); // Clear the session variable after displaying
}

if (isset($_SESSION['error'])) {
    // Properly output the session variable
    echo '<div style="top:15px;"  class="alert alert-danger alert-dismissible fade show" role="alert">' . $_SESSION["error"] . 
         '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    unset($_SESSION['error']); // Clear the session variable after displaying
}
?>
<html>
   
</html>