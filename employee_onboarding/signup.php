<?php
session_start();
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
        <a class="home" href="/exito_backend/landing.php"><img class="logo" src="/img/exitologo.png" alt=""></a>

    </header>
    <center>
    <?php include('../errors.php') ?>
    <section class="signupform">
        <div class="sign">
            <h1 class="he1">Register</h1>
            <div class="button-container">
                <button  type="button" class="regbutton2" ><a style="text-decoration: none; " href="/exito_backend/employer_onboarding/signup.php">Recruiter</a></button>
                <button  type="button" class="regbutton" ><a style="text-decoration: none;" href="/exito_backend/employee_onboarding/signup.php">Job Seeker</a></button>
            </div>
            <form class="signform" action="employee_signup_process.php" method="post" enctype="multipart/form-data">
                <label class="post-joblabel" for="">First Name <br>
                    <input type="text" name="first_name" class="post-jobinput" required >
                </label>
                <label class="post-joblabel" for="">Last Name <br>
                    <input type="text" name="last_name" class="post-jobinput" required >
                </label>
                <label class="post-joblabel" for="">Email <br>
                    <input type="email" name="email" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Phone no<br>
                    <input type="text" name="phone" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Address <br>
                    <input type="text" name="address" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Date of Birth <br>
                    <input name="dob" class="post-jobinput" type="date" required>
                </label>
                <label class="post-joblabel" for="">Your Professional Picture<br>
                    <input name="profile_pic" class="post-jobinput" type="file" required>
                </label>
                <label class="post-joblabel" for="">Job Specification <br>
                    <select name="jobspecification" class="post-jobinput" id="" required>
                        <option class="options" value=""></option>
                        <option class="options" value="Banking & Finance">Banking & Finance</option>
                        <option class="options" value="IT and new technologies">IT and new technologies</option>
                        <option class="options" value="Teaching">Teaching</option>
                        <option class="options" value="Research and Biology">Research and Biology</option>
                        <option class="options" value="Medicals">Medicals</option>
                        <option class="options" value="Legal Practices">Legal Practices</option>
                        <option class="options" value="Food Nutriton and Catering">Food Nutriton and Catering</option>
                        <option class="options" value="Hospitalities">Hospitalities</option>
                        <option class="options" value="Menial Jobs">Menial Jobs</option>
                    </select>
                </label>
                <label class="post-joblabel" for="">Upload CV <br>
                    <input name="cv" class="post-jobinput" type="file" required>
                </label>
                <label class="post-joblabel" for="">Password <br>
                    <input name="password" class="post-jobinput" type="password" required>
                </label>
                <label class="post-joblabel" for="">Confirrm Password <br>
                    <input name="cpassword" class="post-jobinput" type="password" required>
                </label>
                <div class="signform-extra"> <label style="display: flex; gap: 5px; justify-content: center; align-items: center;" for="rem-check"><input id="rem-check" type="checkbox"> Remember me on this device</label> <a href="/exito_backend/express-login.php">Have an account? Signin</a> <br> </div>
                <button  type="submit" style="color: white; text-transform: capitalize;">register</button>
            </form>
        </div>
    </section>
    </center>
    <center><a href="/exito_backend/onboarding/express-signup.php">Go Back</a></center>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>