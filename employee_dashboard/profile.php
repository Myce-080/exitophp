<?php
session_start();
require_once("../db.php");

if (!isset($_SESSION['eid'])) {

    header("Location: ../employee_onboarding/login.php");
    exit();
}
?>
<?php include('employee_header.php')?>
        <section class="content-body">
        
        <div class="profiles" style="display: flex; flex-direction:row; width:85%;">
        <?php
  
                $user_id = $_SESSION['eid'];
                $sql = "SELECT * FROM employee WHERE id = '$user_id'";
                $result = $conn->query($sql);
                

                if ($result->num_rows>0) {
                    while($row=$result->fetch_assoc()){
                        $first_name = $row['first_name'];
                        $last_name = $row['last_name'];
                        $full_name =  $first_name . " " . $last_name;
                        $profile_pic = $row['profile_pic'];
                        $pic_url = "../pics_uploads/" . $profile_pic; 
                        $cv = $row['cv'];
                        $cv_url = "../cv_uploads/" . $cv; 
        ?>
               
                <div class="sub-profile2">
                    <div class="sub-profile">
                            <div class="profile-pic">
                                <img src="<?php echo $pic_url ?>" alt="">
                            </div>
                    </div>
                    <span class="profile-space" >
                        <label class="profile-label" for="">Full Name</label>
                        <p><?php echo $full_name ;?></p>
                    </span>
                    <span class="profile-space" >
                        <label class="profile-label" for="">Email</label>
                        <p><?php echo $row['email'] ;?></p>
                    </span>
                    <span class="profile-space" >
                        <label class="profile-label" for="">Address</label>
                        <p><?php echo $row['address'] ;?></p>
                    </span>
                    <span class="profile-space" >
                        <label class="profile-label" for="">Job Specification</label>
                        <p>
                        <?php echo $row['jobspecification'] ;?>
                        </p>
                    </span>
                    <span class="profile-space" >
                        <label class="profile-label" for="">Date of Birth</label>
                        <p>
                        <?php echo $row['dob'] ;?>
                        </p>
                    </span>
                    <a href="profileupdate.php"><button style="border-radius: 0rem; color: white; cursor: pointer; margin-top: 20px;">Edit Profile</button></a>

                </div>
                <div class="sub-profile2">
                    <img src="<?php echo $cv_url ?>" alt="">
                </div>
                <?php }} ?>
            </div>     
        </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>