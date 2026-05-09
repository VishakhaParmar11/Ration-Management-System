
<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
function send_mail($user_gmail) {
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
      $mail->Subject = 'User Join Request';
        $mail->Body    = '

  <!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width">
  <title>User Join Request</title>
  <style>
    body { margin:0; padding:0; background:#f4f6f8; font-family: Arial, sans-serif; }
    .wrapper { width:100%; padding:20px; box-sizing:border-box; }
    .card { max-width:600px; margin:0 auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,.08); }
    .header { background:#198754; color:#fff; padding:16px 20px; font-size:18px; font-weight:600; }
    .body { padding:20px; color:#111; line-height:1.6; }
    .highlight { font-weight:bold; color:#0b6efd; }
    .footer { background:#f9fafb; color:#6b7280; padding:14px 20px; font-size:13px; text-align:center; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="card">
      <!-- Header -->
      <div class="header">
        Ration Management System — Join Request
      </div>

      <!-- Body -->
      <div class="body">
        <p>Hello Admin,</p>
        <p>A new user has requested to <strong>join the communication group</strong>.</p>

        <p>User Gmail: <span class="highlight">'.$user_gmail.'</span></p>

        <p>Please review and take action accordingly.</p>
      </div>

      <!-- Footer -->
      <div class="footer">
        This is an automated message from <strong>Ration Management System</strong>.
      </div>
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
