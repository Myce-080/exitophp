<?php
session_start()
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="/exito_backend/css/design.css">
</head>
<body>
    <header class="land-header">
        <a class="home" href="/exito_backend/landing.php"><img class="logo" src="exito_frontend/img/exitologo.png" alt=""></a>

    </header>
    <center>
    <?php include('../errors.php') ?>
    <section class="signupform">
        <div class="sign">
            <h1 class="he1">Register</h1>
            <div class="button-container">
                <button  type="button" class="regbutton" ><a style="text-decoration: none; " href="/exito_backend/employer_onboarding/signup.php">Recruiter</a></button>
                <button  type="button" class="regbutton2" ><a style="text-decoration: none;" href="/exito_backend/employee_onboarding/signup.php">Job Seeker</a></button>
            </div>
            <form class="signform" action="employer_signup_process.php" method="post" enctype="multipart/form-data">
                <label class="post-joblabel" for="">Company Name <br>
                    <input type="text" name="company_name" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Company Email <br>
                    <input type="email" name="email" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">company Address <br>
                    <input type="text" name="address" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Company Description <br>
                    <textarea name="company_description" id="" required></textarea>
                </label>
                <label class="post-joblabel" for="">Company Logo <br>
                    <input type="file" name="profile_pic" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Password <br>
                    <input type="password" name="password" class="post-jobinput" id="password" required>
                </label>
                <label class="post-joblabel" for="">onfirm Password <br>
                    <input type="password" name="cpassword" class="post-jobinput" id="password" required>
                </label>
                <!-- <label class="post-joblabel" for="">Repeat Password <br>
                    <input type="password" name="cpassword" class="post-jobinput" id="cpassword" required>
                </label>
                <div class="btn btn-flat btn-danger hide-me"  id="passwordError">password mismatch</div> -->
                <div class="signform-extra"> <label style="display: flex; gap: 5px; justify-content: center; align-items: center;" for="rem-check"><input id="rem-check" type="checkbox"> Remember me on this device</label> <a href="/exito_backend/express-login.php">Have an account? Signin</a></div>
                <button  style="color: white; text-transform: capitalize;">register</button>
            </form>
        </div>
    </section>
    </center>
    <center><a href="/exito_backend/express-signup.php">Go Back</a></center>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>