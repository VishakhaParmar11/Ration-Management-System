<?php

include("../../code/connection.php");


if ($_SESSION['branch_id']!="" and $_SESSION['branch_title']!="" and $_SESSION['branch_username']!="" ) {
 
  // code...

            echo "<script>alert('Login Successful'); window.location.href='index.php';</script>";

}
// Database connection
$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Clean inputs
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // plain password

    if (empty($username) || empty($password)) {
        echo "<script>alert('All fields are required.'); window.location.href='login.php';</script>";
        exit;
    }

    // Fetch user data
    $sql = "SELECT * FROM tbl_branch WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verify password
        if (password_verify($password, $row['password_hash'])) {
            // Successful login
            $_SESSION['branch_id'] = $row['branch_id'];
            $_SESSION['branch_title'] = $row['branch_title'];
            $_SESSION['branch_username'] = $row['username'];
            $_SESSION['role']=$row['role'];
              $_SESSION['role1']=$row['role'];
            echo "<script>alert('Login Successful'); window.location.href='index.php';</script>";
            exit;
        } else {
            echo "<script>alert('Invalid Password'); window.location.href='login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Invalid Username'); window.location.href='login.php';</script>";
        exit;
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
<link rel="icon" type="image/png" href="../code/icon.png">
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
    
    <!-- Google font-->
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

                <img class="img-fluid for-dark" src="../assets/images/logo/ration_logo.png" alt="logo" style="height: 15%; width: 15%;">

              </a></div>
              <div class="login-main"> 
 




 <form class="theme-form" method="POST" action="">
                  <h2 class="text-center">Sign in to account</h2>
                  <p class="text-center">Enter your email &amp; password to login</p>
                  <div class="form-group">
                    <label class="col-form-label">Email Address</label>
                    <input class="form-control" name="username"type="text" required="" placeholder="Test@gmail.com">
                  </div>
                 

         <!-- Include Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="form-input position-relative">
  <input class="form-control" type="password" name="password" id="password" required placeholder="*********">
  <div class="show-hide" onclick="togglePassword()" style="cursor:pointer; position:absolute; top:50%; right:10px; transform:translateY(-50%);">
    <i id="toggle-icon" style="color:#308e87;" class="fa-solid fa-eye"></i>
  </div>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById("password");
    const toggleIcon = document.getElementById("toggle-icon");
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
    } else {
        passwordInput.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
    }
}
</script>



                  <div class="form-group mb-0 checkbox-checked">
                    <div class="form-check checkbox-solid-info">
                      <input class="form-check-input" id="solid6" type="checkbox">
                      <label class="form-check-label" for="solid6">Remember password</label>
                    </div><a class="link" href="forget_password.php">Forgot password?</a>
                    <div class="text-end mt-3">
                      <button class="btn btn-primary btn-block w-100" type="submit">Sign in                 </button>
                    </div>
                  </div>
                  <div class="login-social-title">
                    <h6>Or Sign in with                 </h6>
                  </div>
                  <div class="form-group">
  <ul class="login-social">
    <li><a href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin"></i></a></li>
    <li><a href="https://twitter.com/" target="_blank"><i class="fab fa-twitter"></i></a></li>
    <li><a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook"></i></a></li>
    <li><a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a></li>
  </ul>
</div>

                  <p class="mt-4 mb-0 text-center">Don't have account?<a class="ms-2" href="sign-up.php">Create Account</a></p>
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