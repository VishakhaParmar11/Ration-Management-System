<?php
session_start();
include("../../code/connection.php");

// SEND OTP
if (isset($_POST['send_otp'])) {
    $container_number = mysqli_real_escape_string($con, $_POST['container_number']);
    $_SESSION['container_number'] = $container_number;

    $query = "SELECT * FROM tbl_ration_containers WHERE container_number = '$container_number' LIMIT 1";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $container = mysqli_fetch_assoc($result);
        $gmail = $container['gmail'];

        // Generate OTP
        $otp = rand(100000, 999999);

        // Save OTP in table
        mysqli_query($con, "UPDATE tbl_ration_containers SET otp='$otp' WHERE container_id='{$container['container_id']}'");

        // Send OTP via email (using your PHPMailer function)
        include('../../code/mail/portal_verification.php');
        $mail_sent = send_mail($gmail, $otp, $container['container_number']);

        if ($mail_sent) {
            $_SESSION['code_email'] = $gmail;
            echo "<script>alert('OTP sent successfully to $gmail');</script>";
        } else {
            echo "<script>alert('Failed to send OTP!');</script>";
        }
    } else {
        echo "<script>alert('Container Number not found!');</script>";
    }
}

// VERIFY OTP & LOGIN
if (isset($_POST['login'])) {
    $container_number = mysqli_real_escape_string($con, $_POST['container_number']);
    $otp_entered   = mysqli_real_escape_string($con, $_POST['otp_full']);

    $query = "SELECT * FROM tbl_ration_containers WHERE container_number = '$container_number' AND otp = '$otp_entered' LIMIT 1";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $container = mysqli_fetch_assoc($result);

        // Store session variables
        $_SESSION['container_number'] = $container['container_number'];
        $_SESSION['container_id']     = $container['container_id'];
        $_SESSION['branch_id']        = $container['branch_id'];
        $_SESSION['gmail']            = $container['gmail'];

        echo "<script>alert('Login Successful'); window.location.href='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('Invalid OTP or Container Number');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Ration Portal</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="../code/icon.png">
    <style>
        body { background-color: #f8f9fa; }
        .login-card { max-width: 450px; margin: 80px auto; }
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
</head>
<body>
    <div class="container">
        <div class="card shadow login-card">
            <div class="card-header text-white text-center" style="background-color: #308e87;">
                <h4>Container Login</h4>
            </div>
            <div class="card-body">

                <form method="POST" action="">
                    <h5 class="text-center mb-3">Sign in with Container Number</h5>
                    <p class="text-center text-muted">Enter your container number & OTP</p>

                    <!-- Container Number -->
                    <div class="mb-3">
                        <label class="form-label">Container Number</label>
                        <div class="input-group">
                            <input class="form-control" 
                                   value="<?= $_SESSION['container_number'] ?? ''; ?>" 
                                   name="container_number" required 
                                   placeholder="Enter Container Number">
                            <button class="btn text-white" 
                                    style="background-color: #308e87;" 
                                    name="send_otp" type="submit">Send OTP</button>
                        </div>
                    </div>

                    <!-- OTP -->
                    <div class="form-group text-center mb-3">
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

                    <!-- Hidden OTP field -->
                    <input type="hidden" name="otp_full" id="otp_full">

                    <!-- Login Button -->
                    <div class="d-grid mt-3">
                        <button class="btn btn-primary" style="background-color: #308e87;" name="login" type="submit">Sign In</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        const otpInputs = document.querySelectorAll('.otp-input');
        const otpFull = document.getElementById('otp_full');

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
</body>
</html>
