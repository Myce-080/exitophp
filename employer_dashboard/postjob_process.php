
<?php
    session_start();
    require_once("../db.php");
    
    if(isset($_POST)){
        $poster_id = mysqli_real_escape_string($conn,$_POST['poster_id']);
        $company_name = mysqli_real_escape_string($conn,$_POST['company_name']);
        $company_logo = mysqli_real_escape_string($conn,$_POST['company_logo']);
        $email = mysqli_real_escape_string($conn,$_POST['email']);
        $address = mysqli_real_escape_string($conn,$_POST['address']);
        $job_title = mysqli_real_escape_string($conn,$_POST['job_title']);
        $job_specification = mysqli_real_escape_string($conn,$_POST['job_specification']);
        $job_type = mysqli_real_escape_string($conn,$_POST['job_type']);
        $additional_info = mysqli_real_escape_string($conn,$_POST['additional_info']);
        $salary = mysqli_real_escape_string($conn,$_POST['salary']);
        $pay_time = mysqli_real_escape_string($conn,$_POST['pay_time']);
        $contract_lenght = mysqli_real_escape_string($conn,$_POST['contract_lenght']);
        $experience_level = mysqli_real_escape_string($conn,$_POST['experience_level']);
        $requirements = mysqli_real_escape_string($conn,$_POST['requirements']);
        $qualifications = mysqli_real_escape_string($conn,$_POST['qualifications']);

        $sql = "INSERT INTO jobs(poster_id, company_name, company_logo, email, address, job_title, job_specification, job_type, additional_info, salary, pay_time, contract_lenght, experience_level, requirements, qualifications)
        VALUES('$poster_id', '$company_name', '$company_logo', '$email', '$address', '$job_title', '$job_specification', '$job_type', '$additional_info', '$salary', '$pay_time', '$contract_lenght', '$experience_level', '$requirements', '$qualifications')";
        if($conn->query($sql)===TRUE){
            $_SESSION['completed'] = true;
            $_SESSION['sucess']="Your Job has posted successfully";
            header("location: dashboard.php");
        }
        else {
            $_SESSION['sucess']="There was and error in execution of request";
            header("location: postjob.php");
        };
    }
    else{
        
    };
    exit();

    