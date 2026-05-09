<!DOCTYPE html>
<html lang="en">
  
<!-- Mirrored from admin.pixelstrap.net/admiro/template/forget-password.php by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:19:10 GMT -->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admiro admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Admiro admin template, best javascript admin, dashboard template, bootstrap admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <title>Ration Portal</title>
    <!-- Favicon icon-->
    <link rel="icon" type="image/png" href="../code/icon.png">

    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,200;6..12,300;6..12,400;6..12,500;6..12,600;6..12,700;6..12,800;6..12,900;6..12,1000&amp;display=swap" rel="stylesheet">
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
    <!-- page-wrapper Start-->
    <div class="page-wrapper">
      <div class="container-fluid p-0">
        <div class="row">
          <div class="col-12">     
            <div class="login-card login-dark">
              <div>
                <div><a class="logo" href="index.php"><img class="img-fluid for-light m-auto" src="../assets/images/logo/logo1.png" alt="looginpage">

                  <img class="img-fluid for-dark" src="../assets/images/logo/ration_logo.png" alt="logo" style="height: 15%; width: 15%;"></a></div>
                <div class="login-main"> 
                

                <form class="theme-form" action="" method="post">                   
  <h2>Forget Password</h2>
  <div class="form-group">
    <label class="col-form-label">Enter Email ID</label>
    <div class="form-input position-relative">
      <input class="form-control" type="email" name="email" required>
    </div>
  </div>
  <div class="form-group mb-0 checkbox-checked">
    <button class="btn btn-primary btn-block w-100 mt-3" type="submit">Done</button>
  </div>
  <p class="mt-4 mb-0 text-center">Already have a password?<a class="ms-2" href="login.php">Sign in</a></p>
</form>

<?php
include("../../code/connection.php"); // your DB connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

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






                </div>
              </div>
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
  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/forget-password.php by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:19:10 GMT -->
</html>