<?php
session_start();
require_once("../db.php");

if(!isset($_SESSION['eid'])){
    header("location: ../employee_onboarding/login.php");
}
?>
<?php include('employee_header.php')?>
        <section class="content-body">
            <section class="job-statuscont">
                <h1 class="job-statusheader">Dear Employee Welcome to your Dashboard</h1>
                    <table class="job-statustable">
                        <tr class="job-statusapplicantrowheader">
                            <th style="background-color:#0097FB; color:white;" class="job-statusapplicantheader">Company Name</th>
                            <th style="background-color:#0097FB; color:white;" class="job-statusapplicantheader">Job Title</th>
                            <th style="background-color:#0097FB; color:white;" class="job-statusapplicantheader">Date Posted</th>
                        </tr>
                        <?php
                            $user_id = $_SESSION['eid'];
                            $sql = "SELECT * FROM applications WHERE employee_id = $user_id ";
                            $result = $conn->query($sql);
                            while($row = $result->fetch_assoc()){
                            $job = $row['job_id'];
                            $comp = "SELECT company_name, job_title FROM jobs WHERE id = $job";
                            $compResult = $conn->query($comp);
                            $company = $compResult->fetch_assoc();
                        ?>
                        <tr class="job-statusapplicantrow">
                            <td class="job-statusapplicantcell"><?php echo $company['company_name'] ?></td>
                            <td class="job-statusapplicantcell"><?php echo $company['job_title'] ?></td>
                            <td class="job-statusapplicantcell"><?php echo $row['apply_date'] ?></td>
                        </tr>
                        <?php } ?>
                    </table>
                </div>
               
            </section>      
        </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>