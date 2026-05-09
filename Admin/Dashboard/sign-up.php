<?php 

include("../../code/connection.php");


if ($_SESSION['branch_id']!="" and $_SESSION['branch_title']!="" and $_SESSION['branch_username']!="" ) {
  // code...
            echo "<script> window.location.href='index.php';</script>";

}
// Only run this when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize inputs
    $branch_title    = mysqli_real_escape_string($conn, $_POST['branch_title']);
    $username        = mysqli_real_escape_string($conn, $_POST['username']);
    $password        = $_POST['password'];
    $branch_address  = mysqli_real_escape_string($conn, $_POST['branch_address']);
    $branch_city     = mysqli_real_escape_string($conn, $_POST['branch_city']);
    $branch_district = mysqli_real_escape_string($conn, $_POST['branch_district']);
    $branch_state    = mysqli_real_escape_string($conn, $_POST['branch_state']);
    $branch_pin      = mysqli_real_escape_string($conn, $_POST['branch_pin']);

    // Validate required fields
    if (
        empty($branch_title) || empty($username) || empty($password) ||
        empty($branch_address) || empty($branch_city) ||
        empty($branch_district) || empty($branch_state) || empty($branch_pin)
    ) {
        echo "All fields are required.";
        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Check if username already exists
    $check_email_sql = "SELECT * FROM tbl_branch WHERE username = '$username'";
    $result = mysqli_query($conn, $check_email_sql);
    if ($result && mysqli_num_rows($result) > 0) {
        echo "This username is already registered.";
        exit;
    }

    // Insert query
    $sql = "INSERT INTO tbl_branch 
        (branch_title, username, password_hash, branch_address, branch_city, branch_district, branch_state, branch_pin, created_at)
        VALUES (
            '$branch_title',
            '$username',
            '$password_hash',
            '$branch_address',
            '$branch_city',
            '$branch_district',
            '$branch_state',
            '$branch_pin',
            NOW()
        )";

       // Registration successful. <a href='login.php'>Login here</a>.

    if (mysqli_query($conn, $sql)) {




require '../../code/mail/function.php';
   
            $mail_sent = send_mail($username,$password,$username);

            if ($mail_sent) {
                $_SESSION['code_email'] = $sender_mail;
                echo "<script>
                alert('send success');
                </script>";
            } else {
                $errorMsgLogin = "Failed to send OTP. Please try again later.";
            }



           echo "<script>
           alert('User Successefuly Register..');
window.location.href='login.php';
</script>
";


      //  echo "<script>alert('Registration Successfully..')</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    // Close connection
    mysqli_close($conn);
} 
?>

<!DOCTYPE html>
<html lang="en">
  
<!-- Mirrored from admin.pixelstrap.net/admiro/template/sign-up.php by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:19:10 GMT -->
<head>

  <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>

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
   <!-- Font Awesome 4.7 CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

                     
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
              <div><a class="logo text-center" href="index.php"><img class="img-fluid for-light m-auto" src="../assets/images/logo/logo1.png" alt="looginpage">

                <img class="img-fluid for-dark" src="../assets/images/logo/ration_logo.png" alt="logo" style="height: 15%; width: 15%;"></a></div>
              <div class="login-main"> 
                
                 <form class="theme-form" method="POST" action="">
  <h2 class="text-center">Create your account</h2>
  <p class="text-center">Enter branch details to register</p>

  <div class="row g-3">
    <div class="col-md-6">
      <label class="col-form-label">Branch Title</label>
      <input class="form-control" type="text" name="branch_title" required placeholder="Branch title">
    </div>

    <div class="col-md-6">
      <label class="col-form-label">Email Address</label>
      <input class="form-control" type="email" name="username" required placeholder="your@email.com">
    </div>


<div class="col-md-6 position-relative">
  <label class="col-form-label">Password</label>
  <input class="form-control pr-5" type="password" name="password" id="password" required placeholder="*********">
  <i class="fa-solid fa-eye" id="toggleIcon" style="position: absolute; top: 60px; right: 15px; transform: translateY(-50%); cursor: pointer; color: #308e87;"></i>
</div>


<script>
  const toggleIcon = document.getElementById('toggleIcon');
  const password = document.getElementById('password');

  toggleIcon.addEventListener('click', function () {
    const isPassword = password.type === 'password';
    password.type = isPassword ? 'text' : 'password';
    toggleIcon.classList.toggle('fa-eye');
    toggleIcon.classList.toggle('fa-eye-slash');
  });
</script>


    <div class="col-md-6">
      <label class="col-form-label">Branch Address</label>
      <input class="form-control" type="text" name="branch_address" required placeholder="Full address">
    </div>

    <div class="col-md-6">
      <label class="col-form-label">City</label>
      <input class="form-control" type="text" name="branch_city" required placeholder="City">
    </div>

    <div class="col-md-6">
      <label class="col-form-label">District</label>
      <input class="form-control" type="text" name="branch_district" required placeholder="District">
    </div>

    <div class="col-md-6">
      <label class="col-form-label">State</label>
      <input class="form-control" type="text" name="branch_state" required placeholder="State">
    </div>

    <div class="col-md-6">
      <label class="col-form-label">PIN Code</label>
      <input class="form-control" type="text" name="branch_pin" required placeholder="PIN Code">
    </div>
  </div>

  <div class="form-check mt-3">
    <input class="form-check-input" type="checkbox" required>
    <label class="form-check-label">Agree to <a href="#">Privacy Policy</a></label>
  </div>

  <button class="btn btn-primary btn-block w-100 mt-3" type="submit">Create Account</button>

<br>
<br>
<div class="form-group">
  <ul class="login-social">
    <li><a href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin"></i></a></li>
    <li><a href="https://twitter.com/" target="_blank"><i class="fab fa-twitter"></i></a></li>
    <li><a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook"></i></a></li>
    <li><a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a></li>
  </ul>
</div>




                  
                  <p class="mt-4 mb-0 text-center">Already have an account?<a class="ms-2" href="login.php">Sign in</a></p>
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

<!-- Mirrored from admin.pixelstrap.net/admiro/template/sign-up.php by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:19:10 GMT -->
</html>