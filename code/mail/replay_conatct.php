
<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
function send_mail($email,$message) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        
        $mail->Username   = 'hetalrajput820@gmail.com';
        $mail->Password   = 'nayz ttup mxay xpvx';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('hetalrajput820@gmail.com', 'Ration Management System');
        $mail->addAddress($email);
        $mail->isHTML(true);
      $mail->Subject = 'New Contact Replay Message Found!';
        $mail->Body    = '
<!DOCTYPE html>
<html>
  <body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
      <tr>
        <td style="background-color: #4CAF50; color: #ffffff; padding: 20px; text-align: center;">
          <h2 style="margin: 0;">New Contact Replay Message Found!</h2>
        </td>
      </tr>
      <tr>
        <td style="padding: 20px;">

          <p><strong>Message:</strong></p>
          <p style="background: #f1f1f1; padding: 15px; border-radius: 6px;">'.$message.'</p>
        </td>
      </tr>
      <tr>
        <td style="padding: 10px 20px; text-align: center; font-size: 12px; color: #888;">
          <p>This message was sent from your website contact form.</p>
        </td>
      </tr>
    </table>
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
