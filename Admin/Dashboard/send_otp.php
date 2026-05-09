<?php 

include("../../code/connection.php"); // your DB connection file

if (isset($_POST['otp'])) {
    $email = mysqli_real_escape_string($conn, $_POST['gmail']);

    // Check if email exists
    $sql = "SELECT * FROM tbl_branch WHERE username = '$email'";
    $result = mysqli_query($conn, $sql);
$f=mysqli_fetch_assoc($result);
    if (mysqli_num_rows($result) > 0) {
        // Email exists - Send reset email


      require '../../code/mail/otp.php';
   $otp = rand(100000, 999999);
$_SESSION['otp']=$otp;
            $mail_sent = send_mail($email,$otp);

            if ($mail_sent) {
               
                $_SESSION['branch_id'] = $f['branch_id'];
                echo "<script>
                alert('Reset link sent to your email.');
                window.location='otp.php';
                </script>";
            } else {
                $errorMsgLogin = "Failed to send OTP. Please try again later.";
            }
       
}
}
?>
