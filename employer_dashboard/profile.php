<?php
session_start();
require_once("../db.php");

// Check if the user is logged in (session id exists)
if (!isset($_SESSION['id'])) {
    // Redirect to login page if session id is not set
    header("Location: ../employer_onboarding/login.php");
    exit();
}
?>
<?php include("employer_header.php") ?>
        <section class="content-body">
        <div class="profile">
        <?php
        // Query to fetch user info based on session user id
                $user_id = $_SESSION['id'];
                $sql = "SELECT * FROM employer WHERE id = '$user_id'";
                $result = $conn->query($sql);

                if ($result->num_rows>0) {
                    while($row=$result->fetch_assoc()){
                        $profile_pic = $row['profile_pic'];
                        $pic_url = "../pic_uploads/" . $profile_pic; 
        ?>
                
                <div class="sub-profile2">
                    <div class="sub-profile">
                        <div class="profile-pic">
                            <img src="<?php echo $pic_url ?>" alt="">
                        </div>
                    </div>
                    <span class="profile-space" >
                        <label class="profile-label" for="">Company Name</label>
                        <p><?php echo $row['company_name'] ;?></p>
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
                        <label class="profile-label" for="">Company Description</label>
                        <p>
                        <?php echo $row['company_description'] ;?>
                        </p>
                    </span>
                    <a href="profileupdate.php"><button style="border-radius: 0rem; color: white; cursor: pointer; margin-top: 20px;">Edit Profile</button></a>

                </div>
                <?php }} ?>
        </div>     
    </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>