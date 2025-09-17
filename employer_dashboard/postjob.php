<?php 
session_start();
require_once("../db.php");

if(!isset($_SESSION['id'])){
    header("location: ../employer_onboarding/login.php");
    exit();
}


?>
<?php include('employer_header.php')?>
        <section class="content-body" style="margin-top: 50px; ">
            <section class="signupform">
                <div class="sign" style="background-color: white; margin-top: 50px;">
                    <h1 class="he1">Post Job</h1>
                    <?php
                    $user_id = $_SESSION['id'];
                    $sql = "SELECT company_name, address, email, profile_pic FROM employer WHERE id ='$user_id'";
                    $result = $conn->query($sql);
                    
                    if($result->num_rows>0){
                        $row = $result->fetch_assoc();
                    }
                    ?>
                    <form class="signform" action="postjob_process.php" method="post" enctype="multipart/form-data" >
                        <h1 style="margin: 10px  5px 5px 0px; font-size: 25px;" class="post-jobformheader">Company Details</h1>
                            <input name="company_name" value="<?php echo $row['company_name'] ?>" class="post-jobinput" type="hidden" required>
                            <input name="company_logo" value="<?php echo $row['profile_pic'] ?>" class="post-jobinput" type="hidden" required>
                            <input name="email" value="<?php echo $row['email'] ?>" class="post-jobinput" type="hidden"  required>
                            <input name="address" value="<?php echo $row['address'] ?>" class="post-jobinput" type="hidden"  required>
                        <h1 style="margin: 20px  5px 5px 0px; font-size: 25px;">Basic Job Information</h1>
                        <label class="post-joblabel" for="">Job title <br>
                            <input name="job_title" class="post-jobinput" type="text" required>
                        </label>
                        <label class="post-joblabel" for="">Job Specification <br>
                            <select name="job_specification" class="post-jobinput" name="" id="" required>
                                <option class="options" value="Banking and Finance">Banking & Finance</option>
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
                        <label class="post-joblabel" for="">Job type <br>
                            <select  class="post-jobinput" name="job_type" id="" required>
                                <option value="onsite">onsite</option>
                                <option value="remote">remote</option>
                                <option value="hybrid">hybrid</option>
                            </select>
                        </label>
                        <h1 style="margin: 20px  5px 5px 0px; font-size: 25px;">Job Descriptions</h1>
                        <label class="post-joblabel" for="" >Salary <br>
                            <input name="salary" class="post-jobinput" type="number" required>
                        </label>
                        <label class="post-joblabel" for="">Pay Duration <br>
                            <select  class="post-jobinput" name="pay_time" id="" required>
                                <option value="per-hour">per-hour</option>
                                <option value="per-day">per-day</option>
                                <option value="per-month">per-month</option>
                                <option value="per-annum">per-annum</option>
                            </select>
                        </label>
                            <input name="poster_id" value="<?php echo $_SESSION['id'] ?>" class="post-jobinput" type="hidden" required>
                        <label class="post-joblabel" for="">Contract Lenght <br>
                            <input name="contract_lenght" id="" required></input>
                         </label>
                        <label class="post-joblabel" for="">Experience<br>
                            <input name="experience_level" id="" required></input>
                        </label>
                        <label class="post-joblabel" for="">Requirements <br>
                            <textarea name="requirements" id="" required></textarea>
                        </label>
                        <label class="post-joblabel" for="">Qualifications <br>
                            <textarea name="qualifications" id="" required></textarea>
                        </label>
                        <label class="post-joblabel" for="">Additional Information <br>
                            <textarea name="additional_info" id="" required></textarea>
                        </label>
                        <button style="margin-bottom: 30px;"  type="submit" style="color: white; text-transform: capitalize;">post</button>
                    </form>
                </div>
            </section> 
        </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>