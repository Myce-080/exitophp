<?php
session_start();
require_once("../db.php");

if(!isset($_SESSION['eid'])){
    header("location: ../employee_onboarding/login.php");
}
?>
<?php include('employee_header.php')?>
    <section class="content-body" style="background-color: white; width:100%;">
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
                <?php
                $user_id = $_SESSION['eid'];
                $sql = "SELECT first_name, last_name, email FROM employee WHERE id = $user_id";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                $first_name = $row['first_name'];
                $last_name = $row['last_name'];
                $full_name = $first_name . " " . $last_name;
                ?>
            <div class="sign">
                <h1 class="he1">Contact</h1>
                <form class="signform" action="contact_proccess.php" method="POST">
                    <label class="post-joblabel" for="">Full Name<br>
                    <input name="full_name" value="<?php echo $full_name ?>" class="post-jobinput" type="text">
                </label>
                <label class="post-joblabel" for="">Email <br>
                <input name="email" value="<?php echo $row['email'] ?>" class="post-jobinput" type="email">
                    </label>
                    <label class="post-joblabel" for="">Enquiry/Complaints<br>
                    <textarea name="enquiry" id=""></textarea>
                    </label>
                    <button type="submit" style="color: white; text-transform: capitalize;">Contact Us</button>
                </form>
            </div>
        </section>
    </center>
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