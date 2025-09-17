<?php 
session_start();
require_once("../db.php");
$user_id = $_SESSION['eid'];
if(isset($_POST)){
    $new_email = mysqli_real_escape_string ($conn,$_POST['email']);
    $new_first_name = mysqli_real_escape_string ($conn,$_POST['first_name']);
    $new_last_name = mysqli_real_escape_string ($conn,$_POST['last_name']);
    $new_address = mysqli_real_escape_string ($conn,$_POST['address']);
    $new_phone = mysqli_real_escape_string ($conn,$_POST['phone']);
    $new_cv = $_FILES['cv']['name'];
    $new_jobspecification = mysqli_real_escape_string ($conn,$_POST['jobspecification']);
    $new_dob = mysqli_real_escape_string ($conn,$_POST['dob']);
    $new_profile_pic = $_FILES['profile_pic']['name'];

    $target_path = "../pics_uploads/" . $new_profile_pic;
    $temp_name = $_FILES['profile_pic']['tmp_name'];
    
    $ext = pathinfo($new_profile_pic, PATHINFO_EXTENSION);
    $img_type = ['png', 'jpg', 'jpeg', 'gif'];

    $cv_target_path = "../cv_uploads/" . $new_cv;
    $cvTempName = $_FILES['cv']['tmp_name'];
    
    $spl = "SELECT email FROM employee WHERE email=$new_email";
    $result = $conn->query($spl);
    if($result->num_rows<2){
        if(in_array($ext, $img_type)){
            if(move_uploaded_file($temp_name, $target_path)){
                if(move_uploaded_file($cvTempName, $cv_target_path)){
                    $prof_update = "UPDATE employee SET email = '$new_email', first_name = '$new_first_name', last_name = '$new_last_name', address = '$new_address', phone = '$new_phone', cv = '$new_cv', jobspecification = '$new_jobspecification', dob = '$new_dob', profile_pic = '$new_profile_pic' WHERE id = $user_id ";
                    if($conn->query($prof_update) === TRUE){
                        $_SESSION['success'] = "your profile  has been updated successfully"; 
                        header("location: profile.php");
                    }
                }
            } 
        }
    }


}

?>