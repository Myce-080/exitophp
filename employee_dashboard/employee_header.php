<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="/exito_backend/css/design.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Employer Dashboard</title>
</head>

<body class="general-body">
    <div class="lander">
        <div class="land-header">
            <a class="home" href="dashboard.php"><img class="logo" src="/exito_backend/img/exitologo.png" alt=""></a>
            <span style="display: flex; justify-content: center; align-items: center; gap: 20px;" >
                <a href="profile.php"><img class="avatar" src="/exito_backend/img/avatar.png" alt=""></a>
                <label for="ham-sensor" class="ham-tog"><img class="" src="/exito_backend/img/hamburger-toggler.png" alt=""></label>
            </span>
        </div>
    </div>
    <?php include('../errors.php') ?>
    <div class="page">
        <input style="display: none;" id="ham-sensor" type="checkbox">
        <nav style="margin: 0; padding:0; text-align:left; width:auto;" class="header-nav">
            <div style="margin: 0; padding:0; text-align:left; justify-content:left; align-items:left; " class="navbar">
                <span><a href="/exito_backend/employee_dashboard/dashboard.php"><i class='bx bxs-dashboard'></i> dashboard</a></span>
                <span><a href="/exito_backend/employee_dashboard/jobs.php"><i class='bx bxs-edit'></i>Find Jobs</a></span>
                <span><a href="/exito_backend/employee_dashboard/inbox.php"><i class='bx bxs-chat'></i>Inbox</a></span>
                <span><a href="/exito_backend/employee_dashboard/contact.php#contact"><i class='bx bxs-phone'></i>Contact</a></span>
                <span><a href="/exito_backend/employee_dashboard/contact.php"><i class='bx bxs-chat'></i>FAQ's</a></span>
                <span><a href="logout.php">logout</a></span>
            </div>
        </nav>