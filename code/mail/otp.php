
<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
function send_mail($receiver_email,$otp) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        $mail->Username   = 'vishuparmar1108@gmail.com';
        $mail->Password   = 'efgc myot jlod fkyp';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('myexport1205@gmail.com', 'Ration Management System');
        $mail->addAddress($receiver_email);
        $mail->isHTML(true);
      $mail->Subject = 'You Are registed!';
        $mail->Body    = '


<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Your OTP Code</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        background-color: #f5f7fa;
        margin: 0;
        padding: 0;
      }
      .email-container {
        max-width: 600px;
        margin: auto;
        background-color: #ffffff;
        border: 1px solid #e0e0e0;
        padding: 30px;
        text-align: center;
      }
      .otp-box {
        display: inline-block;
        font-size: 32px;
        letter-spacing: 10px;
        background-color: #f0f0f0;
        padding: 15px 25px;
        border-radius: 8px;
        margin: 20px 0;
        color: #333333;
        font-weight: bold;
      }
      .warning {
        color: #d9534f;
        font-size: 14px;
        margin-top: 10px;
      }
      .footer {
        font-size: 12px;
        color: #888888;
        margin-top: 30px;
      }
    </style>
  </head>
  <body>
    <div class="email-container">
      <h2>Your One-Time Password (OTP)</h2>
      <p>Please use the OTP below to complete your login or verification process.</p>

      <div class="otp-box">'.$otp.'</div>

      <p class="warning">⚠️ Do not share this OTP with anyone. We never ask for it.</p>

      <p class="footer">
        This OTP is valid for 10 minutes. If you didn’t request this, please ignore this email.<br>
        — Team MySecureApp
      </p>
    </div>
  </body>
</html>

  ';

        if ($mail->send()) {
            return true;
        } else {
            return false;
        }
    } catch (Exception $e) {
        echo 'Error sending OTP: ' . $e->getMessage();
        return false;
    }
}
?>
