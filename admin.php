<?php 
session_start();
require_once("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/exito_backend/css/design.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Employer Dashboard</title>
</head>

<body class="general-body">
    <div class="lander">
        <div class="land-header">
            <a class="home" href="/dashboard.html"><img class="logo" src="/exito_backend/img/exitologo.png" alt=""></a>
        </div>
    </div>
    <section class="content-body" style="width: 100%;">
        <section class="job-statuscont" style="width: 100%;">
            <h1 class="job-statusheader">The Employer's table</h1>
            <div class="job-status" style="width: 100%;">
                <table class="job-statustable">
                    <tr class="job-statusapplicantrowheader">
                        <th class="job-statusapplicantheader">id</th>
                        <th class="job-statusapplicantheader">Company Name</th>
                        <th class="job-statusapplicantheader">Email</th>
                        <th class="job-statusapplicantheader">Address</th>
                        <th class="job-statusapplicantheader">Company_description</th>
                        <th class="job-statusapplicantheader">Profile Pic</th>
                    </tr>
                    <?php 
                        $sql1 = "SELECT * FROM employer";
                        $result1 = $conn->query($sql1);
                        while($row1 = $result1->fetch_assoc()){
                            $emp_id = $row1['id']
                    ?>
                    <tr class="job-statusapplicantrow">
                        <td class="job-statusapplicantcell"><?php echo $emp_id ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row1['company_name'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row1['email'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row1['address'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row1['company_description'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row1['profile_pic'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row1['created_date'] ?></td>
                        <td class="job-statusapplicantcell">
                            <?php
                                $query = "SELECT approved FROM employer WHERE id = '$emp_id'";
                                $answer =  $conn->query($query);
                                $trace = $answer->fetch_assoc();
                                $question = $trace['approved'];
                                $name = "";
                                if($question == 0){
                                    $name = "unapproved";
                                
                                }elseif($question == 1){ 
                                    $name = "approved";
                                }
                                if(isset($_POST['approval'])){
                                    $employer_id = mysqli_real_escape_string($conn,$_POST['employer_id']);
                                    $approved = mysqli_real_escape_string($conn,$_POST['approved']);

                                    $what = "UPDATE employer SET approved = '$approved' WHERE id = '$employer_id'";
                                    if($conn->query($what)=== TRUE){
                                        $_SESSION['completed'] = true;
                                    }
                                    else echo "sorry";

                                }
                            ?>
                            <form action="" method="post">
                                <input type="hidden" name="employer_id" value="<?php echo $emp_id ?>">
                                <?php
                                    if($question==0){
                                ?>
                                    <input type="hidden" name="approved" value="1">
                                <?php }elseif($question==1){?>
                                    <input type="hidden" name="approved" value="0">
                                <?php } ?>
                                <button name="approval" style="width: 90px; display: flex; justify-content: center; align-items: center; color:white; font-size:15px; cursor:pointer; "><?php echo $name ?></button>
                            </form>
                            
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            
        </section>      
        <section class="job-statuscont" style="width: 100%;">
            <h1 class="job-statusheader">The Employee's table</h1>
            <div class="job-status" style="width: 100%;">
                <table class="job-statustable">
                    <tr class="job-statusapplicantrowheader">
                        <th class="job-statusapplicantheader">id</th>
                        <th class="job-statusapplicantheader">First Name</th>
                        <th class="job-statusapplicantheader">Last Name</th>
                        <th class="job-statusapplicantheader">Email</th>
                        <th class="job-statusapplicantheader">Phone</th>
                        <th class="job-statusapplicantheader">Address</th>
                        <th class="job-statusapplicantheader">Date of Birth</th>
                        <th class="job-statusapplicantheader">job_specification</th>
                        <th class="job-statusapplicantheader">Profile Pic</th>
                        <th class="job-statusapplicantheader">cv</th>
                    </tr>
                    <?php 
                        $sql2 = "SELECT * FROM employee";
                        $result2 = $conn->query($sql2);
                        while($row2 = $result2->fetch_assoc()){
                    ?>
                    <tr class="job-statusapplicantrow">
                        <td class="job-statusapplicantcell"><?php echo $row2['id'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['first_name'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['last_name'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['email'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['phone'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['address'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['dob'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['jobspecification'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['profile_pic'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['cv'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row2['created_at'] ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            
        </section>         
        <section class="job-statuscont" style="width: 100%;">
            <h1 class="job-statusheader">The Job table</h1>
            <div class="job-status" style="width: 100%;">
                <table class="job-statustable">
                    <tr class="job-statusapplicantrowheader">
                        <th class="job-statusapplicantheader">id</th>
                        <th class="job-statusapplicantheader">Job Title</th>
                        <th class="job-statusapplicantheader">Job Specification</th>
                        <th class="job-statusapplicantheader">Salary</th>
                        <th class="job-statusapplicantheader">Company Name</th>
                        <th class="job-statusapplicantheader">Company Address</th>
                        <th class="job-statusapplicantheader">Job Type</th>
                        <th class="job-statusapplicantheader">Pay Time</th>
                        <th class="job-statusapplicantheader">Employer id</th>
                        <th class="job-statusapplicantheader">Experience Level</th>

                    </tr>
                    <?php 
                        $sql3 = "SELECT * FROM jobs";
                        $result3 = $conn->query($sql3);
                        while($row3 = $result3->fetch_assoc()){
                    ?>
                    <tr class="job-statusapplicantrow">
                        <td class="job-statusapplicantcell"><?php echo $row3['id'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row3['job_title'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row3['job_specification'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row3['salary'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row3['company_name'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row3['address'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row3['job_type'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row3['pay_time'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row3['poster_id'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row3['experience_level'] ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            
        </section>      
        <section class="job-statuscont" style="width: 100%;">
            <h1 class="job-statusheader">The Applicants table</h1>
            <div class="job-status" style="width: 100%;">
                <table class="job-statustable">
                    <tr class="job-statusapplicantrowheader">
                        <th class="job-statusapplicantheader">id</th>
                        <th class="job-statusapplicantheader">First Name</th>
                        <th class="job-statusapplicantheader">Last Name</th>
                        <th class="job-statusapplicantheader">Phone</th>
                        <th class="job-statusapplicantheader">Email</th>
                        <th class="job-statusapplicantheader">Adddress</th>
                        <th class="job-statusapplicantheader">CV</th>
                        <th class="job-statusapplicantheader">Employer id</th>
                        <th class="job-statusapplicantheader">Employee id</th>
                        <th class="job-statusapplicantheader">Job Id</th>
                        <th class="job-statusapplicantheader">Applied Date</th>

                    </tr>
                    <?php 
                        $sql4 = "SELECT * FROM applications";
                        $result4 = $conn->query($sql4);
                        while($row4 = $result4->fetch_assoc()){
                    ?>
                    <tr class="job-statusapplicantrow">
                        <td class="job-statusapplicantcell"><?php echo $row4['id'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['first_name'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['last_name'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['phone'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['email'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['address'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['cv'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['employer_id'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['employee_id'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['job_id'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row4['apply_date'] ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            
        </section>      
        <section class="job-statuscont" style="width: 100%;">
            <h1 class="job-statusheader">Customer Services</h1>
            <div class="job-status" style="width: 100%;">
                <table class="job-statustable">
                    <tr class="job-statusapplicantrowheader">
                        <th class="job-statusapplicantheader">id</th>
                        <th class="job-statusapplicantheader">Full Name</th>
                        <th class="job-statusapplicantheader">Email</th>
                        <th class="job-statusapplicantheader">Enquiy/Complaint</th>

                    </tr>
                    <?php 
                        $sql5 = "SELECT * FROM contact";
                        $result5 = $conn->query($sql5);
                        while($row5 = $result5->fetch_assoc()){
                    ?>
                    <tr class="job-statusapplicantrow">
                        <td class="job-statusapplicantcell"><?php echo $row5['id'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row5['full_name'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row5['email'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row5['enquiry'] ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            
        </section>    
        <section class="job-statuscont" style="width: 100%;">
            <h1 class="job-statusheader">FAQ's</h1>
            <div class="job-status" style="width: 100%;">
                <table class="job-statustable">
                    <tr class="job-statusapplicantrowheader">
                        <th class="job-statusapplicantheader">id</th>
                        <th class="job-statusapplicantheader">question</th>
                        <th class="job-statusapplicantheader">answer</th>

                    </tr>
                    <?php 
                        $sql6 = "SELECT * FROM faqs";
                        $result6 = $conn->query($sql6);
                        while($row6 = $result6->fetch_assoc()){
                    ?>
                    <tr class="job-statusapplicantrow">
                        <td class="job-statusapplicantcell"><?php echo $row6['id'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row6['question'] ?></td>
                        <td class="job-statusapplicantcell"><?php echo $row6['answer'] ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
            
        </section>    
        <center style="background-color: white; width:100%;">
        <section class="signupform" style="background-color: white; width:100%;">
            <div class="sign">
                <h1 class="he1">Input  Faqs</h1>
                <form class="signform" action="faqs_process.php" method="post">
                    <label class="post-joblabel" for="">Question<br>
                    <textarea name="question" id=""></textarea>
                    </label>
                    <label class="post-joblabel" for="">Answer<br>
                    <textarea name="answer" id=""></textarea>
                    </label>
                    <button type="submit" style="color: white; text-transform: capitalize;">Contact Us</button>
                </form>
            </div>
        </section>
    </center>  
    </section>
</body>
</html>
                       
                        