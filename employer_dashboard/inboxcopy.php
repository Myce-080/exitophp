<?php
// Start the session at the very beginning
session_start();

// Include the database connection file
require_once("../db.php");

// Check if the session 'id' is set, if not redirect to the login page
if(!isset($_SESSION['id'])){
   header("location: ../employer_onboarding/login.php");
   exit(); // Ensure that the script stops executing after the redirect
}

// Get the employer email
$user_id = $_SESSION['id'];
$em = "SELECT email FROM employer WHERE id = $user_id";
$emai = $conn->query($em);
$email = $emai->fetch_assoc();
$giver = $email['email'];


$sql = "SELECT CASE WHEN sender_email = '$giver' THEN reciever_email WHEN reciever_email = '$giver' THEN sender_email END AS conversation_with, MAX(sent_date) AS last_sent_date FROM message WHERE sender_email = '$giver' OR reciever_email = '$giver' GROUP BY conversation_with ORDER BY last_sent_date DESC";
$result = $conn->query($sql);
?>
<?php include('employer_header.php') ?>
        <section class="content-body">
            <div class="inbox-cont">
                <div class="inbox-people" id="det-gone">
                    <?php
                    if($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()){
                            $conversation_with_email = $row['conversation_with'];
                            $query = "SELECT first_name, last_name, profile_pic FROM employee WHERE email = '$conversation_with_email'";
                            $answer = $conn->query($query);

                            if($answer->num_rows > 0) {
                                $solution = $answer->fetch_assoc();
                                $first_name = $solution['first_name'];
                                $last_name = $solution['last_name'];
                                $full_name = $first_name . " " . $last_name;
                                $pic = $solution['profile_pic'];
                                $profile_pic = "../pics_uploads/" . $pic;
                            }
                    ?>
                    <?php
                    $encrypt = "$conversation_with_email";
                    $cipher = "AES-128-CTR";
                    $iv_lenght = openssl_cipher_iv_length($cipher);
                    $option = 0;
                    $encrypt_iv = "1234567891011121";
                    $encrypt_key = "exito080";
                    $encrypt_email = openssl_encrypt($encrypt, $cipher, $encrypt_key, $option, $encrypt_iv);
                    global $encrypt_email;
                
                    ?>
                        <a class="people" href="inbox.php?converser=<?php echo $encrypt_email ?>">
                            <img src="<?php echo $profile_pic ?>" alt="User">
                            <p><?php echo $full_name ?></p>
                        </a>
                    <?php }} ?>
                </div>
                <div class="inbox-details" id="det-show">
                <a href="inbox.php" class="back-icon"><i class='bx bx-arrow-back' ></i></a>
                    <div class="letters">
                    <?php
                    if(isset($_GET['converser'])){
                        $converser = $_GET['converser'];
                        $decrypt_iv = "1234567891011121";
                        $decrypt_key = "exito080";
                        $conversed = openssl_decrypt($converser, $cipher, $decrypt_key, $option, $decrypt_iv);
                        $pray = "SELECT * FROM message WHERE (sender_email = '$giver' AND reciever_email = '$converser') OR (sender_email = '$converser' AND reciever_email = '$giver')";
                        $pray = $conn->query("SELECT * FROM message WHERE (sender_email = '$giver' AND reciever_email = '$conversed') OR (sender_email = '$conversed' AND reciever_email = '$giver')");
                        while($messaging = $pray->fetch_assoc()){
                            $pics = $messaging['profile_pic'];
                            $profile_pics = "../pic_uploads/" . $pics;
                            if (!file_exists($profile_pics)) {
                                $profile_pics = "../pics_uploads/" . $pics;
                            }
                    ?>
                        <?php $is_sender = $giver == $messaging['sender_email']?'margin-left: auto;':'' ?> 
                        <div class="letter" style="<?php echo $is_sender ?>">
                            <div class="img-details">
                                <img src="<?php echo $profile_pics ?>" alt="">
                                <p><?php echo $messaging['full_name'] ?></p>
                                <p style="display:none;"><?php echo $messaging['sender_email']?></p>
                            </div>
                            <p><?php echo $messaging['message']?></p>
                            <p class="inbox-date" ><?php echo $messaging['sent_date']?></p>
                        </div>
                    <?php }} ?>
                    <div id="last">
                            
                    </div>
                    </div>
                    

                    <?php
                    $user_id = $_SESSION['id']; 
                    $mess = "SELECT * FROM employer WHERE id = $user_id";
                    $sqlmess = $conn->query($mess);
                    $sent = $sqlmess->fetch_assoc();
                    ?>

                    <form action="message_proccess.php" method="post" class="inbox-input">
                        <input type="hidden" name="sender_email" value="<?php echo $sent['email'] ?>" required>
                        <input type="hidden" name="reciever_email" value="<?php echo $conversed ?>" required>
                        <input type="hidden" value="1" name="sender_status" required>
                        <input type="hidden" value="<?php echo $sent['company_name'] ?>" name="full_name" required>
                        <input type="hidden" value="<?php echo $sent['profile_pic'] ?>" name="profile_pic" required>
                        <input type="text" name="message" required>
                        <button type="submit" style="color: white;">Send</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const last = document.getElementById("last");
            last.scrollIntoView({ behavior: "smooth", block: "end" });
    });
</script>
<style>
    @media screen and (max-width: 768px){
        #det-show{
            width: 100%!important;
        }
        #det-gone{
            display: none!important;
        }
        .letter{
            max-width: 85%;
        }
    }
</style>
</body>
</html>
