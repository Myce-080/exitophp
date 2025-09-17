<?php
session_start()
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="/exito_backend/css/design.css">
</head>
<body">
    <header class="land-header">
        <a class="home" href="/exito_backend/landing.php"><img class="logo" src="/exito_backend/img/exitologo.png" alt=""></a>

    </header>
    <?php include('errors.php') ?>
    <section class="signupform">
        <div class="sign">
            <h1 class="he1">Login</h1>
            <form class="signform" action="login_proccess.php" method="post">
                <label class="post-joblabel" for="">Email <br>
                    <input name="email" class="post-jobinput" type="email" >
                </label>
                <label class="post-joblabel" for="">Password <br>
                    <input name="password" class="post-jobinput" type="password">
                </label>
                <button type="submit" style="color: white; text-transform: capitalize;">login</button>
            </form>
        </div>
    </section>
    <center><a href="/exito_backend/express-login.php">Go Back</a></center>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>