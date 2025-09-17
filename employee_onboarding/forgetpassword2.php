<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget Password</title>
    <link rel="stylesheet" href="/css/design.css">
</head>
<body">
    <header class="land-header">
        <a class="home" href="/landing.html"><img class="logo" src="/img/exitologo.png" alt=""></a>

    </header>
    <center>
    <section class="signupform">
        <div class="sign">
            <h1 class="he1">Forget Password</h1>
            <div class="button-container">
                <button  type="button" class="regbutton2" ><a style="text-decoration: none; " href="c:/onboarding/forgetpassword.html">Recruiter</a></button>
                <button  type="button" class="regbutton" ><a style="text-decoration: none;" href="/onboarding/forgetpassword2.html">Job Seeker</a></button>
            </div>
            <form class="signform" action="">
                <label class="post-joblabel" for="">Retrieval Email <br>
                    <input class="post-jobinput" type="email">
                </label>
                <button type="submit" style="color: white; text-transform: capitalize;">Send</button>
            </form>
        </div>
    </section>
    </center>
    <center><a href="/onboarding/login2.html">Go Back</a></center>
</body>
</html>