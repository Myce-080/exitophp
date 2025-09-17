<?php
session_start();
require_once('../db.php');
 if(!isset($_SESSION['id'])){
    header("location: ../employer_onboarding/login.php");
 }
?>
<?php include('employer_header.php')

 ?>
        <section class="content-body">
            <section class="job-statuscont">
                <h1 class="job-statusheader">Dear Employer Welcome to your Dashboard</h1>
                <?php
                 $user_id = $_SESSION['id'];
                 $sql = "SELECT * FROM jobs WHERE poster_id = $user_id";
                 $result = $conn->query($sql);
                 while($row = $result->fetch_assoc()){
                    $jobid = $row['id']
                
                 ?>
                <div class="job-status">
                    <div class="job-statusposterrow">
                        <span class="job-statuspostercell">Job title: <?php echo $row['job_title'] ?></span>
                        <hr>
                        <span class="job-statuspostercell" style="text-align: center;">Date Posted: <?php echo $row['posted_date'] ?></span>
                        <hr>
                        <form action="" method="post" class="job-statuspostercell" style="text-align: center;">
                            <?php 
                                if(isset($_POST['delete_job'])){
                                    $jobid = mysqli_real_escape_string($conn, $_POST['jobid']);

                                    $del_applicants = "DELETE FROM applications WHERE job_id =  $jobid"; 
                                    if($conn->query($del_applicants) === TRUE)
                                        $del_job = "DELETE FROM jobs WHERE id = $jobid";
                                        if($conn->query($del_job) === TRUE)
                                            $_SESSION['success'] = "the job has been delete successfully";
                                            header("location: dashboard.php");
                                }
                            ?>
                            <input name="jobid" type="hidden" value="<?php echo $jobid ?>" >
                            Action: <button name="delete_job" style="border-color: none; background-color: none; color: white; text-align: center; cursor: pointer;" type="submit" ><i class='bx bxs-trash'></i></button>
                        </form>
                    </div>
                    <table class="job-statustable">
                        <tr class="job-statusapplicantrowheader">
                            <th class="job-statusapplicantheader">Applicant's Name</th>
                            <th class="job-statusapplicantheader">Phone Number</th>
                            <th class="job-statusapplicantheader">Address</th>
                            <th class="job-statusapplicantheader">Email</th>
                            <th class="job-statusapplicantheader">CV</th>
                            <th class="job-statusapplicantheader">Message</th>
                        </tr>
                        <?php 
                        $job_id = $row['id'];
                        $apply = "SELECT * FROM applications WHERE job_id = $job_id ";
                        $answer = $conn->query($apply);
                        while($applicants = $answer->fetch_assoc()){
                        $cv = $applicants['cv'];
                        $cv_url = "../cv_uploads/" . $cv;
                        ?>
                        <tr class="job-statusapplicantrow">
                            <td class="job-statusapplicantcell"><?php echo $applicants['first_name'] ?></td>
                            <td class="job-statusapplicantcell"><?php echo $applicants['phone'] ?></td>
                            <td class="job-statusapplicantcell"><?php echo $applicants['address'] ?></td>
                            <td class="job-statusapplicantcell"><?php echo $applicants['email'] ?></td>
                            <td class="job-statusapplicantcell"><button style="width: 90px; display: flex; justify-content: center; align-items: center;"><a style="color: white;  font-size: 15px;" href="<?php echo $cv_url ?>" download="">Download</a></button></td>
                            <td class="job-statusapplicantcell">
                                <form action="message_proccess.php" method="post">
                                    <?php
                                    $user_id = $_SESSION['id']; 
                                    $mess = "SELECT * FROM employer WHERE id=$user_id";
                                    $sqlmess = $conn->query($mess);
                                    $solutions = $sqlmess->fetch_assoc() ;
                                    $pic = $solutions['profile_pic'];
                                    $pic_url = "../pic_uploads/" . $pic ;
                                    ?>
                                    <input type="hidden" name="sender_email" value="<?php echo $solutions['email'] ?>" required>
                                    <input type="hidden" name="reciever_email" value="<?php echo $applicants['email'] ?>" required>
                                    <input type="hidden" value="1" name="sender_status" required>
                                    <input type="hidden" value="<?php echo $solutions['company_name'] ?>" name="full_name" required>
                                    <input type="hidden" value="<?php echo $solutions['profile_pic'] ?>" name="profile_pic" required>
                                    <input type="hidden" value="Hi have started the first part of the screening process and have seen your application pls keep in touch with us incase you get the job." name="message" required>
                                    <button type="submit" style="width: 90px; display: flex; justify-content: center; align-items: center; color:white; font-size:17px;">Message</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
                <?php } ?>
               
            </section>      
        </section>
    </div>
    <style>
         @media screen and (max-width: 768px){
            .content-body{
                margin-left: 120px;
            }
            .job-statusheader{
                font-size: 30px;
            }
         }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>    
</body>
</html>
