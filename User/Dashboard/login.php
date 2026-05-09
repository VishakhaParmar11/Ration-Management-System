<?php
session_start();
include("../../code/connection.php");

// SEND OTP
if (isset($_POST['send_otp'])) {
    $ration_number = mysqli_real_escape_string($con, $_POST['ration_number']);
 $_SESSION['ration_number']=$ration_number;
    $query = "SELECT * FROM tbl_branch_users WHERE ration_number = '$ration_number' LIMIT 1";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $gmail = $user['gmail'];

        $otp = rand(100000, 999999);
        mysqli_query($con, "UPDATE tbl_branch_users SET otp='$otp' WHERE id='{$user['id']}'");


 include('../../code/mail/portal_verification.php');
    $mail_sent = send_mail($gmail,$otp,$user['name']);

            if ($mail_sent) {
                $_SESSION['code_email'] = $sender_mail;
                echo "<script>
                alert('Check Your Gmail');
                </script>";
            }
        // TODO: Send OTP by email using PHPMailer

        echo "<script>alert('OTP sent successfully to $gmail');</script>";
    } else {
        echo "<script>alert('Ration number not found!');</script>";
    }
}

// VERIFY OTP & LOGIN
if (isset($_POST['login'])) {
    $ration_number = mysqli_real_escape_string($con, $_POST['ration_number']);
    $otp_entered   = mysqli_real_escape_string($con, $_POST['otp_full']); // hidden field with OTP
            

    $query = "SELECT * FROM tbl_branch_users WHERE ration_number = '$ration_number' AND otp = '$otp_entered' LIMIT 1";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Store session variables
        $_SESSION['ration_number']=$ration_number;
        
        $_SESSION['branch_id'] = $user['id'];
        $_SESSION['branch_id_login'] = $user['branch_id'];

        $_SESSION['user_id']=$user['id'];
        $_SESSION['branch_title'] = $user['name']; // Adjust if needed
        $_SESSION['branch_username'] = $user['gmail'];

        echo "<script>alert('Login Successful'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Invalid OTP or Ration Number');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
  
<!-- Mirrored from admin.pixelstrap.net/admiro/template/login.php by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:17:33 GMT -->
<head>
    <title>Ration Portal</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Feather Icons -->
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>

<!-- Themify Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/themify-icons@1.0.1/css/themify-icons.css">

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admiro admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Admiro admin template, best javascript admin, dashboard template, bootstrap admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <title>Admiro - Premium Admin Template</title>
    <!-- Favicon icon-->
    <link rel="icon" type="image/png" href="../code/icon.png">

    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,200;6..12,300;6..12,400;6..12,500;6..12,600;6..12,700;6..12,800;6..12,900;6..12,1000&display=swap" rel="stylesheet">
    <!-- Flag icon css -->
    <link rel="stylesheet" href="../assets/css/vendors/flag-icon.css">
    <!-- iconly-icon-->
    <link rel="stylesheet" href="../assets/css/iconly-icon.css">
    <link rel="stylesheet" href="../assets/css/bulk-style.css">
    <!-- iconly-icon-->
    <link rel="stylesheet" href="../assets/css/themify.css">
    <!--fontawesome-->
    <link rel="stylesheet" href="../assets/css/fontawesome-min.css">
    <!-- Whether Icon css-->
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/weather-icons/weather-icons.min.css">
    <!-- App css -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/weather-icons/2.0.10/css/weather-icons.min.css" integrity="sha512-MPfZxXWhh9nyq8Id+BhUbnGLhOJY2vFChFUwEvffNrf8B6eOR3/XFejU1ZzqJHdGGC5fqxuVjEF/fC7KDRX8Lg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link id="color" rel="stylesheet" href="../assets/css/color-1.css" media="screen">
    <link rel="stylesheet" href="../assets/css/style.css">
  </head>
  <body>
    <!-- tap on top starts-->
    <div class="tap-top"><i class="iconly-Arrow-Up icli"></i></div>
    <!-- tap on tap ends-->
    <!-- loader-->
    <div class="loader-wrapper">
      <div class="loader"><span></span><span></span><span></span><span></span><span></span></div>
    </div>
    <!-- login page start-->
    <div class="container-fluid p-0">
      <div class="row m-0">
        <div class="col-12 p-0">    
          <div class="login-card login-dark">
            <div>
              <div><a class="logo" href="../../index.php"><img class="img-fluid for-light m-auto" src="../assets/images/logo/logo1.png" alt="looginpage">

               <img class="img-fluid for-dark" src="../assets/images/logo/ration_logo.png" alt="logo" style="height: 15%; width: 15%;"></a></div>
              <div class="login-main"> 
 




 <form class="theme-form" method="POST" action="">
                  <h2 class="text-center">Sign in to account</h2>
<p class="text-center">Enter your Ration Number &amp; Enter OTP</p>

<div class="form-group">
    <label class="col-form-label">Ration Number</label>
    <div class="input-group">
        <input class="form-control" value="<?= $_SESSION['ration_number']; ?>" name="ration_number" required placeholder="11400 90034 63681">
        <button class="btn" name="send_otp" style="background-color: #308e87; color: white;" type="submit">Send OTP</button>
    </div>
</div>

                 

         <!-- Include Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="form-group text-center">
    <label class="col-form-label d-block">Enter OTP</label>
    <div class="d-flex justify-content-center gap-2">
        <input type="text" class="form-control otp-input" maxlength="1">
        <input type="text" class="form-control otp-input" maxlength="1">
        <input type="text" class="form-control otp-input" maxlength="1">
        <input type="text" class="form-control otp-input" maxlength="1">
        <input type="text" class="form-control otp-input" maxlength="1">
        <input type="text" class="form-control otp-input" maxlength="1">
    </div>
</div>

<style>
    .otp-input {
        width: 50px;
        height: 50px;
        text-align: center;
        font-size: 20px;
        border: 2px solid #308e87;
        border-radius: 8px;
    }
    .otp-input:focus {
        outline: none;
        border-color: #1f6f6a;
        box-shadow: 0 0 5px #308e87;
    }
</style>

<input type="hidden" name="otp_full" id="otp_full">

<script>
    const otpInputs = document.querySelectorAll('.otp-input');
    const otpFull = document.getElementById('otp_full');

    // Auto move to next box
    otpInputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            if (e.target.value.length === 1 && index < otpInputs.length - 1) {
                otpInputs[index + 1].focus();
            }
            updateOtpFull();
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && index > 0 && !input.value) {
                otpInputs[index - 1].focus();
            }
        });
    });

    function updateOtpFull() {
        otpFull.value = Array.from(otpInputs).map(input => input.value).join('');
    }
</script>


                
                    <div class="text-end mt-3">
                      <button class="btn btn-primary btn-block w-100" name="login" type="submit">Sign in                 </button>
                    </div>
                  </div>
                 
                </form>




              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- jquery-->
      <script src="../assets/js/vendors/jquery/jquery.min.js"></script>
      <!-- bootstrap js-->
      <script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js" defer=""></script>
      <script src="../assets/js/vendors/bootstrap/dist/js/popper.min.js" defer=""></script>
      <!--fontawesome-->
      <script src="../assets/js/vendors/font-awesome/fontawesome-min.js"></script>
      <!-- password_show-->
      <script src="../assets/js/password.js"></script>
      <!-- custom script -->
      <script src="../assets/js/script.js"></script>
    </div>
  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/login.php by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:17:38 GMT -->
</html>