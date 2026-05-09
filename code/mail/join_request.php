
<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
function send_mail($receiver_email) {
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
        $mail->addAddress('vishuparmar1108@gmail.com');
        $mail->isHTML(true);
      $mail->Subject = 'Portal Verification!';
        $mail->Body    = '

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OTP Verification</title>
  <style>
    body {
      font-family: Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f7f9;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .header {
      background: #308e87;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    .header h1 {
      margin: 0;
      font-size: 24px;
    }
    .content {
      padding: 30px;
      text-align: center;
      color: #333;
    }
    .otp-box {
      display: inline-block;
      background: #f1fdfb;
      border: 2px dashed #308e87;
      color: #308e87;
      font-size: 26px;
      font-weight: bold;
      letter-spacing: 5px;
      padding: 15px 25px;
      border-radius: 8px;
      margin: 20px 0;
    }
    .note {
      font-size: 14px;
      color: #666;
      margin-top: 15px;
    }
    .footer {
      background: #f9fafc;
      text-align: center;
      padding: 15px;
      font-size: 13px;
      color: #777;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>🔐 OTP Verification</h1>
    </div>
    <div class="content">
      <p>Hello,'.$name.'</p>
      <p>We received a request to verify your identity. Use the OTP below to proceed:</p>
      
      <div class="otp-box">
        '.$otp.'
      </div>
      
      <p class="note">This OTP is valid for <b>10 minutes</b>. Please do not share it with anyone.</p>
    </div>
    <div class="footer">
      © 2025 Ration Portal. All rights reserved.
    </div>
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
