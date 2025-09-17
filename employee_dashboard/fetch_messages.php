<?php
session_start();
require_once("../db.php");

                    if(isset($_GET['converser'])){
                        $conversere = $_GET['converser'];
                        $decrypt_iv = "1234567891011121";
                        $decrypt_key = "exito080";
                        $converser = openssl_decrypt($conversere, $cipher, $decrypt_key, $option, $decrypt_iv);
                        $pray = "SELECT * FROM message WHERE (sender_email = '$giver' AND reciever_email = '$converser') OR (sender_email = '$converser' AND reciever_email = '$giver') ";
                        $sqlPray = $conn->query($pray);
                        while($messaging = $sqlPray->fetch_assoc()){
                            $pics = $messaging['profile_pic'];
                            $profile_pics = "../pic_uploads/" . $pics;
                            if (!file_exists($profile_pics)) {
                                $profile_pics = "../pics_uploads/" . $pics;
                            }
                    ?>
                        <?php $is_sender = $giver == $messaging['sender_email']?'margin-left: auto;':'' ?> 
                        <?php
                            echo $is_sender_style = ($messaging['sender_email'] == $giver) ? 'margin-left: auto;' : '';
                            $profile_picture = file_exists($profile_pics) ? $profile_pics : '../pics_uploads/default.png';
                            
                            echo <<<HTML
                            <div class="letter" style="$is_sender_style">
                                <div class="img-details">
                                    <img src="$profile_picture" alt="">
                                    <p>{$messaging['full_name']}</p>
                                    <p style="display:none;">{$messaging['sender_email']}</p>
                                </div>
                                <p>{$messaging['message']}</p>
                                <p class="inbox-date">{$messaging['sent_date']}</p>
                            </div>
                            HTML;
                            
                        ?>
                        
                    <?php }?>
                     <?php
                    $user_id = $_SESSION['eid']; 
                    $mess = "SELECT * FROM employee WHERE id = $user_id";
                    $sqlmess = $conn->query($mess);
                    $sent = $sqlmess->fetch_assoc();
                    $first_name = $sent['first_name'];
                    $last_name = $sent['last_name'];
                    $full_name = $first_name . " " . $last_name;
                    ?>

                    <form id="message-form" class="inbox-input">
                        <input type="hidden" id="sender_email" value="<?php echo $sent['email'] ?>" required>
                        <input type="hidden" id="reciever_email" value="<?php echo $converser ?>" required>
                        <input type="hidden" id="sender_status" value="1" required>
                        <input type="hidden" id="full_name" value="<?php echo $full_name ?>" required>
                        <input type="hidden" id="profile_pic" value="<?php echo $sent['profile_pic'] ?>" required>
                        <input type="text" id="message" required placeholder="Type your message...">
                        <button type="button" id="send-button" style="color: white;">Send</button>
                    </form>
 <script>
    $('#send-button').click(function() {
    const senderEmail = $('#sender_email').val();
    const receiverEmail = $('#reciever_email').val();
    const message = $('#message').val();
    const senderStatus = $('#sender_status').val();
    const fullName = $('#full_name').val();
    const profilePic = $('#profile_pic').val();

    // Validate the message input
    if (message.trim() !== '' && receiverEmail !== '') {
        $.ajax({
            url: "message_proccess.php",
            type: "POST",
            data: {
                sender_email: senderEmail,
                reciever_email: receiverEmail,
                message: message,
                sender_status: senderStatus,
                full_name: fullName,
                profile_pic: profilePic
            },
            success: function(response) {
                $('#message').val('');  // Clear the input field
                loadConversation(receiverEmail); // Reload the conversation
            },
        });
    }
});

 </script>                   

<?php  } ?>

