 <?php include("../code/header.php");
$ration_number=$_SESSION['ration_number'];
$check_sql = "SELECT confirmation_id 
                      FROM tbl_user_confirmation 
                      WHERE ration_id = '$ration_number' 
                        AND MONTH(created_at) = MONTH(CURDATE()) 
                        AND YEAR(created_at) = YEAR(CURDATE()) 
                      LIMIT 1";
        $check_res = mysqli_query($con, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            echo "<div class='alert alert-warning'>⚠ You have already received this month's ration. Please try again next month.</div>";
          }


if (isset($_POST['submit_confirmation'])) 
{
    $gmail   = mysqli_real_escape_string($con, $_POST['gmail']);
    $otp     = mysqli_real_escape_string($con, $_POST['otp']);
    $remarks = mysqli_real_escape_string($con, $_POST['remarks']);
    $items   = isset($_POST['items']) ? $_POST['items'] : [];

    // 1. Get user_id and ration_id from tbl_branch_users based on Gmail & OTP
    $query = "SELECT name,id, ration_number FROM tbl_branch_users WHERE gmail = '$gmail' AND otp = '$otp' LIMIT 1";
    $res   = mysqli_query($con, $query);

    if (mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        $user_id   = $user['id'];
        $ration_id = $user['ration_number'];

        // 2. Check if already submitted this month
        $check_sql = "SELECT confirmation_id 
                      FROM tbl_user_confirmation 
                      WHERE user_id = '$user_id' 
                        AND MONTH(created_at) = MONTH(CURDATE()) 
                        AND YEAR(created_at) = YEAR(CURDATE()) 
                      LIMIT 1";
        $check_res = mysqli_query($con, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            echo "<div class='alert alert-warning'>⚠ You have already received this month's ration. Please try again next month.</div>";
        } else {
            // 3. Prepare item list
            $item_list = implode(',', $items);
            $branch_id_login=$_SESSION['branch_id_login'];
            // 4. Insert confirmation
            $sql_insert = "INSERT INTO tbl_user_confirmation 
                (user_id, ration_id, confirmation_type, confirmed, confirmed_at, item_list, remarks, created_at, updated_at,branch_id)
                VALUES 
                ('$user_id', '$ration_id', 'ration', 1, NOW(), '$item_list', '$remarks', NOW(), NOW(),$branch_id_login)";

            if (mysqli_query($con, $sql_insert)) {
                echo "<div class='alert alert-success'>✅ Confirmation submitted successfully.</div>";
            } else {
                echo "<div class='alert alert-danger'>❌ Error: " . mysqli_error($con) . "</div>";
            }
        }
    } else {
        echo "<div class='alert alert-warning'>❌ Invalid Gmail or OTP.</div>";
    }
}

if(isset($_POST['send_otp']))
{
 include('../../code/mail/portal_verification.php');

 //

$id=$_SESSION['branch_id'];
       $name= $_SESSION['branch_title'] ;  // Adjust if needed
        $sender_mail=$_SESSION['branch_username'];
   $otp = rand(100000, 999999);
        mysqli_query($con, "UPDATE tbl_branch_users SET otp='$otp' WHERE id='$id'");


 //
            $mail_sent = send_mail($sender_mail,$otp,$name);

            if ($mail_sent) {
                $_SESSION['code_email'] = $sender_mail;
                echo "<script>
                alert('Check Your Gmail');
                </script>";
            }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ration Items & OTP Verification</title>
  <!-- Bootstrap CSS -->
  
  <style>
    body 
    {
      background: linear-gradient(to right, #f0f4f8, #e6f0ec);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    .card-header {
      background: #308e87;
      color: white;
      font-size: 1.3rem;
      font-weight: bold;
    }
    .form-label {
      font-weight: 600;
    }
    .otp-input {
      letter-spacing: 8px;
      text-align: center;
      font-size: 1.2rem;
    }
    .btn-custom {
      background: #308e87;
      color: white;
      font-weight: bold;
    }
    .btn-custom:hover {
      background: #256c66;
      color: white;
    }
  </style>
</head>
<body>

<div class="container my-5">
  <div class="card p-4">
    <div class="card-header text-center">
      Ration Items & OTP Verification
    </div>
    <div class="card-body">

<form method="POST" action="">
  <!-- Gmail Input -->
  <div class="mb-3">
    <label class="form-label">Enter Your Current Gmail</label>
    <div class="input-group">
      <input type="email" class="form-control" name="gmail" placeholder="example@gmail.com" value="<?= $_SESSION['branch_username']; ?>">
      <button class="btn btn-custom" type="submit" name="send_otp">Send OTP</button>

    </div>
  </div>

  <!-- OTP Input -->
  <div class="mb-3">
    <label class="form-label">Enter OTP</label>
    <input type="text" class="form-control otp-input" name="otp" maxlength="6" placeholder="------">
  </div>

  <!-- Ration Items -->
  <div class="mb-3">
    <label class="form-label">Select Ration Items</label>
    <div class="item-list">
      <?php
      $sql = "SELECT item_id, item_name, quantity, unit, stock FROM tbl_branch_ration_item";
      $result = mysqli_query($con, $sql);
      if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
              $item_id = $row['item_id'];
              $item_name = htmlspecialchars($row['item_name']);
              $quantity = htmlspecialchars($row['quantity']);
              $unit = htmlspecialchars($row['unit']);
              $stock = htmlspecialchars($row['stock']);
              ?>
              <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="items[]" id="item<?= $item_id ?>" value="<?= $item_name ?>">
                  <label class="form-check-label" for="item<?= $item_id ?>">
                      <?= $item_name ?> - <?= $quantity . ' ' . $unit ?> (Stock: <?= $stock ?>)
                  </label>
              </div>
              <?php
          }
      } else {
          echo "<p class='text-muted'>No ration items found.</p>";
      }
      ?>
    </div>
  </div>

  <!-- Remarks -->
  <div class="mb-3">
    <label class="form-label">Remarks</label>
    <textarea class="form-control" name="remarks" rows="3" placeholder="Enter any remarks..."></textarea>
  </div>

  <!-- Submit -->
  <div class="text-center">
    <button class="btn btn-custom" type="submit" name="submit_confirmation">Submit</button>
  </div>
</form>

        </div>
      </div>
      </div>


    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<?php include("../code/footer.php"); ?>