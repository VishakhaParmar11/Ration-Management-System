<?php
session_start();
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entered_otp = implode('', $_POST['otp']);

    if (isset($_SESSION['otp']) && $entered_otp == $_SESSION['otp']) {
        $message = "<div class='alert alert-success'>OTP verified successfully!</div>";
        echo "<script>
                window.location='change_password.php';
                </script>";
        unset($_SESSION['otp']); // Clear OTP after success
    } else {
        $message = "<div class='alert alert-danger'>Invalid OTP. Please try again.</div>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" type="" href="icon.png">
  <title>Ration Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .otp-input { width: 3rem; height: 3rem; text-align: center; font-size: 1.5rem; margin-right: 0.5rem; }
    .otp-container { display: flex; justify-content: center; gap: 0.5rem; }
    .otp-note { font-size: 0.9rem; color: #dc3545; margin-top: 10px; text-align: center; }
    @media (max-width: 576px) {
      .otp-input { width: 2.5rem; height: 2.5rem; font-size: 1.2rem; }
    }
  </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="card p-4 shadow-lg rounded-4" style="max-width: 400px; width: 100%;">
    <h4 class="text-center mb-3">Enter OTP</h4>

    <?= $message ?>

    <form method="post">
      <div class="otp-container mb-3">
        <?php for ($i = 0; $i < 6; $i++): ?>
          <input type="text" name="otp[]" maxlength="1" class="form-control otp-input" required>
        <?php endfor; ?>
      </div>

      <div class="otp-note">⚠️ Do not share this OTP with anyone.</div>

      <button type="submit" class="btn btn-primary w-100 mt-3">Verify OTP</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Auto-focus next input
  const inputs = document.querySelectorAll(".otp-input");
  inputs.forEach((input, index) => {
    input.addEventListener("input", () => {
      if (input.value.length === 1 && index < inputs.length - 1) {
        inputs[index + 1].focus();
      }
    });
  });
</script>

</body>
</html>
