<?php
session_start();
require_once("../db.php");
if (!isset($_SESSION['eid'])) {

    header("Location: ../employer_onboarding/login.php");
    exit();
}
?>
<?php include('employee_header.php')?>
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
                    $user_id = $_SESSION['eid'];
                    $prof = "SELECT * FROM employee WHERE id = $user_id ";
                    $ch_prof = $conn->query($prof);
                    $row = $ch_prof->fetch_assoc();
                ?>
                <label class="post-joblabel" for="">First Name <br>
                    <input type="text" name="first_name" value="<?php echo $row['first_name'] ?>" class="post-jobinput" required >
                </label>
                <label class="post-joblabel" for="">Last Name <br>
                    <input type="text" name="last_name" value="<?php echo $row['last_name'] ?>" class="post-jobinput" required >
                </label>
                <label class="post-joblabel" for="">Email <br>
                    <input type="email" name="email" value="<?php echo $row['email'] ?>" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Phone no<br>
                    <input type="number" name="phone" value="<?php echo $row['phone'] ?>" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Address <br>
                    <input type="text" name="address" value="<?php echo $row['address'] ?>" class="post-jobinput" required>
                </label>
                <label class="post-joblabel" for="">Date of Birth <br>
                    <input name="dob" class="post-jobinput" value="<?php echo $row['dob'] ?>" type="date" required>
                </label>
                <label class="post-joblabel" for="">Your Professional Picture<br>
                    <input name="profile_pic" class="post-jobinput" value="<?php echo $row['profile_pic'] ?>" type="file" required>
                </label>
                <label class="post-joblabel" for="">Job Specification <br>
                    <select name="jobspecification" class="post-jobinput" id="" required>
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
                    <input name="cv" class="post-jobinput" value="<?php echo $row['cv'] ?>" type="file" required>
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