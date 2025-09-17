<?php
session_start();
require_once("db.php")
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
<body>
    <header class="land-header">
        <a class="home" href="landing.php"><img class="logo" src="/exito_backend/img/exitologo.png" alt=""></a>

    </header>
    <?php include("errors.php") ?>
    <section class="faqs" style="justify-content: center; align-items:center;">
        <h1 class="he1">Frequently Asked Questions (FAQ's) </h1>
        <?php 
            $sql2 = "SELECT * FROM faqs";
            $result2 = $conn->query($sql2);
            while($row2 = $result2->fetch_assoc()){
        ?>
        <div class="faq">
            <span class="question">
                <p><?php echo $row2['question'] ?></p>
            </span>
            <span class="answer">
                <p><?php echo $row2['answer'] ?></p>
            </span>
        </div>
        <?php } ?>
    </section>
    <center>
    <section class="signupform" id="contact">
        <div class="sign">
            <h1 class="he1">Contact</h1>
            <form class="signform" action="contact_proccess.php" method="POST">
                <label class="post-joblabel" for="">First Name<br>
                <input name="full_name" class="post-jobinput" type="text">
            </label>
            <label class="post-joblabel" for="">Email <br>
            <input name="email" class="post-jobinput" type="email">
                </label>
                <label class="post-joblabel" for="">Enquiry/Complaints<br>
                   <textarea name="enquiry" id=""></textarea>
                </label>
                <button type="submit" style="color: white; text-transform: capitalize;">Contact Us</button>
            </form>
        </div>
    </section>
</center>

<center><a href="/onboarding/express-login.html">Go Back</a></center>
<script>
    document.querySelectorAll(".faq").forEach(function (faq) {
                faq.addEventListener("click", function () {
                    this.classList.toggle("active");
                });
            });
            </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>