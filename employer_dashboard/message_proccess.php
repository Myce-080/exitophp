<?php 
session_start();
require_once("../db.php");

if(isset($_POST)){
    $sender_email = mysqli_real_escape_string($conn,$_POST['sender_email']);
    $reciever_email = mysqli_real_escape_string($conn,$_POST['reciever_email']);
    $message = mysqli_real_escape_string($conn,$_POST['message']);
    $sender_status = mysqli_real_escape_string($conn,$_POST['sender_status']);
    $reciever_status = mysqli_real_escape_string($conn,$_POST['reciever_status']);
    $full_name = mysqli_real_escape_string($conn,$_POST['full_name']);
    $profile_pic = mysqli_real_escape_string($conn,$_POST['profile_pic']);

    $sql = "INSERT INTO message(sender_email, reciever_email, message, sender_status, reciever_status, full_name, profile_pic)VALUES('$sender_email', '$reciever_email', '$message', '$sender_status', '$reciever_status', '$full_name', '$profile_pic') " ;
    if($result = $conn->query($sql) === TRUE){
        $_SESSION['completed'] = true;
        $encrypt = "$reciever_email";
        $cipher = "AES-128-CTR";
        $iv_lenght = openssl_cipher_iv_length($cipher);
        $option = 0;
        $encrypt_iv = "1234567891011121";
        $encrypt_key = "exito080";
        $encrypt_email = openssl_encrypt($encrypt, $cipher, $encrypt_key, $option, $encrypt_iv);

        header("location: /exito_backend/employer_dashboard/inboxcopy.php?converser=$encrypt_email");
        
    }
 exit();
}
?>