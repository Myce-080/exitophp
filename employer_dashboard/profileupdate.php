<?php
session_start();
require_once("../db.php");
if (!isset($_SESSION['id'])) {

    header("Location: ../employer_onboarding/login.php");
    exit();
}
?>
<?php include('employer_header.php')?>
        <section class="content-body">
        <!-- craeting profile update -->
        <section style="background-color: white; width: 60%;" class="signupform">
            <div class="sign">
            <h1 class="he1">Profile Update</h1>
            <div class="button-container">
                <button  type="button" class="regbutton2" ><a style="text-decoration: none; " href="/exito_backend/employer_onboarding/signup.html">Recruiter</a></button>
                <button  type="button" class="regbutton" ><a style="text-decoration: none;" href="/exito_backend/employee_onboarding/signup2.html">Job Seeker</a></button>
            </div>
            <form class="signform" action="profile_update_proccess.php" method="post" enctype="multipart/form-data">
                <?php
                    $user_id = $_SESSION['id'];
                    $prof = "SELECT * FROM employer WHERE id = $user_id ";
                    $ch_prof = $conn->query($prof);
                    $row = $ch_prof->fetch_assoc();
                ?>
                <label class="post-joblabel" for="">Company Name <br>
                    <input type="text" name="company_name" value="<?php echo $row['company_name'] ?>" class="post-jobinput" required >
                </label>
                <label class="post-joblabel" for="">Email <br>
                    <input type="email" name="email" value="<?php echo $row['email'] ?>" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Address <br>
                    <input type="text" name="address" value="<?php echo $row['address'] ?>" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Company Logo<br>
                    <input name="profile_pic" class="post-jobinput" value="<?php echo $row['profile_pic'] ?>" type="file" required>
                </label>
                <label class="post-joblabel" for="">Company Description<br>
                    <textarea name="company_description" value="<?php echo $row['company_description'] ?>" id=""></textarea>
                </label>
                <button  type="submit" style="color: white; text-transform: capitalize;">Update Profile</button>
            </form>
        </div>
        </section>
        <!-- craeting profile update done     -->
        </section>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>