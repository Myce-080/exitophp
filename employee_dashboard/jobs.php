<?php
session_start();
require_once('../db.php');

if(!isset($_SESSION['eid'])){
    header("location: ../employee_onboarding/login.php");
}
?>
<?php include('employee_header.php')?>
        <section class="content-body" style="flex-direction: column; gap:50px; ">
            <form action="jobs.php" class="search-form" method="get">
                <input name="search" type="text" class="search">
                <hr>
                <button type="submit" class="search-button"> <span class="search-icon"><i class='bx bx-search-alt-2'></i></span>Find Jobs</button>
            </form>
            <div class="jobs-cont">
                <div class="jobs">
                        <?php 
                            global $sql;
                            $sql = "SELECT * FROM jobs ORDER BY posted_date DESC";
                            if(isset($_GET['search']) && !empty($_GET['search'])){
                                $search = mysqli_real_escape_string($conn,$_GET['search']);
                                $sql = "SELECT * FROM jobs WHERE job_title LIKE '%$search%' OR company_name LIKE '%$search%' OR job_type LIKE '%$search%' OR job_specification LIKE '%$search%'";
                                $result = $conn->query($sql);
                                if($result->num_rows==0){
                                    echo "No result found";
                                }

                            }
                            $result = $conn->query($sql);
                            while($job = $result->fetch_assoc()){
                            $formated_salary = number_format($job['salary'], 2);

                        ?>
                        <a href="jobscopy.php?job_id=<?php echo $job['id'] ?>" class="job-link " style="<?php echo(isset($_GET["job_id"]) && $_GET['job_id'] == $job['id'])? 'border:3px solid #0097BF;':'' ?>" >
                            <div class="job">
                                <p class="job-title"><?php echo $job['job_title'] ?></p>
                                <p class="job-company"><?php echo $job['company_name'] ?></p>
                                <p class="job-address"><?php echo $job['address'] ?></p>
                                <span class="job-types" ><p class="job-type"><?php echo $job['job_specification'] ?></p><p class="job-type"><?php echo $job['job_type'] ?></p></span>
                                <span class="job-types" ><p class="job-type">₦<?php echo $formated_salary ?></p><p class="job-type"><?php echo $job['pay_time'] ?></p></span>
                                <span class="job-descript">
                                    <?php echo $job['requirements'] ?>
                                </span>
                            </div>
                        </a>
                        <?php } ?>
                </div>
                <div class="job-details">
                    <?php 
                    if(isset($_GET["job_id"])){
                    $job_id = $_GET['job_id'];
                    $jsc = "SELECT * FROM jobs WHERE id = $job_id";

                    $resultJob = $conn->query($jsc);
                    while($row = $resultJob->fetch_assoc()){
                        $formated_salary = number_format($row['salary'], 2);
                        $user_id = $_SESSION['eid'];
                        $employ = "SELECT * FROM employee WHERE id = $user_id";
                        $answer = $conn->query($employ);
                        $employ_info = $answer->fetch_assoc();
                        $poster = "SELECT poster_id FROM jobs WHERE id = $job_id";
                        $pray = $conn->query($poster);
                        $poster_info = $pray->fetch_assoc();
                    ?>
                    <div class="basic-details">
                        <p class="job-title"><?php echo $row['job_title'] ?></p>
                        <p class="job-company"><?php echo $row['company_name'] ?></p>
                        <p class="job-address"><?php echo $row['address'] ?></p>
                        <span class="job-types" ><p class="job-type"><?php echo $row['job_specification'] ?></p><p class="job-type"><?php echo $row['job_type'] ?></p></span>
                        <span class="job-types" ><p class="job-type"><?php echo $formated_salary ?></p><p class="job-type"><?php echo $row['pay_time'] ?></p></span>
                        <form action="apply.php" method="post">
                            <input type="hidden" name="first_name" value="<?php echo $employ_info['first_name'] ?>">
                            <input type="hidden" name="last_name" value="<?php echo $employ_info['last_name'] ?>">
                            <input type="hidden" name="address" value="<?php echo $employ_info['address'] ?>">
                            <input type="hidden" name="phone" value="<?php echo $employ_info['phone'] ?>">
                            <input type="hidden" name="cv" value="<?php echo $employ_info['cv'] ?>">
                            <input type="hidden" name="email" value="<?php echo $employ_info['email'] ?>">
                            <input type="hidden" name="job_id" value="<?php echo $job_id ?>">
                            <input type="hidden" name="employer_id" value="<?php echo $poster_info['poster_id'] ?>">
                            <input type="hidden" name="employee_id" value="<?php echo $_SESSION['eid'] ?>">
                            <input type="hidden" name="status" value="1">
                            <button type="submit" style="border-radius: 0.3rem; font-size:15px; color:white; " >Apply</button>
                        </form>
                        
                    </div>
                    <p class="job-title">Job Description</p>
                    <div class="job-description">
                       <p class="details">
                        <p class="details-head">Requirements</p>
                        <?php echo $row['requirements'] ?>
                       </p>
                       <p>
                        <p class="details-head">Qualifications</p>
                        <?php echo $row['qualifications'] ?>
                       </p>
                        <p class="details-head">Contract Length</p>
                        <?php echo $row['contract_lenght'] ?>
                       </p>
                        <p class="details-head">Experience Level</p>
                        <?php echo $row['experience_level'] ?>
                        </p>
                        <p class="details-head">Additional Info</p>
                        <?php echo $row['additional_info'] ?>
                        </p>
                       
                    
                 
                    </div>
                <?php }} ?>
                </div>
            </div>
        </section>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<style>
     @media screen and (max-width: 768px){
        .general-body{
            overflow-x: hidden;
        }
        .jobs-cont{
            margin-left: 0;
        }
        .job-details{
            display: none;
        }
        .search-form{
            margin-top: 10px;
        }
        .content-body{
            margin: 0;
        }
        .page{
            margin: 0;
        }
        .jobs{
            margin: 0;
            width: 100%;
            padding: 0px;
        }
        .job-link{
            width: 95%;
        }
        .search-form{
            width: 95%;
            padding: 0;
            align-items: center;
        }
        .search-button{
            margin-left: 4px;
            height: 90%;
        }
    
    
  }
    
</style>
</body>
</html>