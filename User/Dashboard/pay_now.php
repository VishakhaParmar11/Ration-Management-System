<?php 
include("../code/header.php");
include("../code/connection.php"); // must define $con (mysqli)



$user_id = $_SESSION['user_id'] ?? '';

// ✅ Check if already inserted for the current month




if (session_status() === PHP_SESSION_NONE) session_start();

/* ---- Handle form submit ---- */
$success = $error = "";




    $monthCheck = "
        SELECT id 
        FROM tbl_payment_history 
        WHERE user_id = '$user_id' 
          AND MONTH(date) = MONTH(CURDATE()) 
          AND YEAR(date) = YEAR(CURDATE())
        LIMIT 1
    ";


    $checkResult = mysqli_query($con, $monthCheck);
    if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        $error = "⚠ You have already placed an order for this month!";
    }


if (isset($_POST['paynow'])) {

if ($error=="") {
  // code...

    $gmail = mysqli_real_escape_string($con, $_POST['gmail']);
    $mobile = mysqli_real_escape_string($con,$_POST['mobile']);
    $remark = mysqli_real_escape_string($con, $_POST['remarks']);
    $price = mysqli_real_escape_string($con, $_POST['total_amount']);
    $item_list = $_POST['item_list'] ?? [];

    // Convert items array to a string for storage
    $items_str = implode(", ", $item_list);

    $user_id = $_SESSION['user_id'] ?? ''; // Assuming you have logged in user ID
$branch_id_login=$_SESSION['branch_id_login'] ?? '';
    $insert_sql = "INSERT INTO tbl_payment_history 
        (user_id, gmail, mobile, item_list, remark, price, date,branch_id) 
        VALUES 
        ('$user_id', '$gmail', '$mobile' ,'$items_str', '$remark', '$price', NOW(),$branch_id_login)";


    if (mysqli_query($con, $insert_sql)) {


$_SESSION['price']=$price;
$_SESSION['mobile']=$mobile;
        echo "<script>
window.location='payment.php';
        alert('Order placed successfully!');</script>";
    } else {
        echo "<script>alert('Error placing order: " . mysqli_error($con) . "');</script>";
    }

}else{

        $error = "⚠ You have already placed an order for this month!";

      echo "<script>alert('".$error."');</script>";


}

}



  




?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ration Items & OTP Verification</title>
  <style>
    body { background: linear-gradient(to right, #f0f4f8, #e6f0ec); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding-bottom: 80px; }
    .card { border-radius: 15px; box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
    .card-header { background:#308e87; color:#fff; font-size:1.3rem; font-weight:700; }
    .form-label { font-weight: 600; }
    .btn-custom { background:#308e87; color:#fff; font-weight:700; }
    .btn-custom:hover { background:#256c66; }
    .item-card { border:1px solid #e0e0e0; border-radius:8px; padding:10px 12px; margin-bottom:8px; background:#fff; display:flex; justify-content:space-between; align-items:center; }
    .sticky-paybar { position:fixed; left:0; right:0; bottom:0; background:#fff; border-top:1px solid #ddd; padding:12px 20px; box-shadow:0 -2px 8px rgba(0,0,0,.1); display:flex; justify-content:space-between; align-items:center; z-index:999; }
    .price-summary { font-size:1.1rem; font-weight:700; color:#308e87; }
    .alert { margin: 12px 0 0; }
  </style>
</head>
<body>


      <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>



<div class="container my-5">
  <div class="card p-4">
    <div class="card-header text-center">Ration Items & OTP Verification</div>
    <div class="card-body">


      <!-- SINGLE FORM -->


      <form method="post" id="orderForm">

        <!-- Gmail -->
        <div class="mb-3">
          <label class="form-label">Enter Your Current Gmail</label>
          <div class="input-group">
            <input type="email" name="gmail" class="form-control" placeholder="example@gmail.com"
                   value="<?= htmlspecialchars($_SESSION['branch_username'] ?? '') ?>" required />
          </div>

        </div>
        <div class="mb-3">
          <label class="form-label">Enter Your Mobile No.</label>
          <div class="input-group">
            <input type="text" name="mobile" class="form-control" placeholder="Enter Mobile No." required />
          </div>
          
        </div>

        <!-- Ration Items -->
        <div class="mb-3">
          <label class="form-label">Select Ration Items</label>
          <div class="item-list">
            <?php
              $sql = "SELECT item_id, item_name, unit, quantity, stock, price_per_unit
                      FROM tbl_branch_ration_item";
              $result = mysqli_query($con, $sql);
              if ($result && mysqli_num_rows($result) > 0):
                while ($row = mysqli_fetch_assoc($result)):
                  $item_id   = (int)$row['item_id'];
                  $item_name = htmlspecialchars($row['item_name']);
                  $quantity  = htmlspecialchars($row['quantity']);
                  $unit      = htmlspecialchars($row['unit']);
                  $stock     = htmlspecialchars($row['stock']);
                  $price     = (float)$row['price_per_unit'];
            ?>
              <div class="item-card">
                <div>
                  <input class="form-check-input item-checkbox me-2"
                         type="checkbox"
                         id="item<?= $item_id ?>"
                         name="item_list[]"
                         value="<?= $item_name ?>"
                         data-price="<?= number_format($price, 2, '.', '') ?>">
                  <label for="item<?= $item_id ?>" class="mb-0">
                    <strong><?= $item_name ?></strong>
                    <small class="text-muted">— <?= $quantity . ' ' . $unit ?> (Stock: <?= $stock ?>)</small>
                  </label>
                </div>
                <div class="text-success fw-bold">₹<?= number_format($price, 2) ?></div>
              </div>
            <?php
                endwhile;
              else:
                echo "<p class='text-muted'>No ration items found.</p>";
              endif;
            ?>
          </div>
        </div>

        <!-- Remarks -->
        <div class="mb-3">
          <label class="form-label">Remarks</label>
          <textarea name="remarks" class="form-control" rows="3" placeholder="Enter any remarks..."></textarea><br>
          <div class="price-summary" id="priceSummary">Total: ₹0.00</div>
          
          <center>
          <button type="submit" id="payNowBtn" name="paynow" class="btn btn-success px-4" style="position: relative; right: 0px;top: 20px; bottom: 28px; background-color: #308e87;" disabled>Pay Now</button>
        </center> 

        </div>

        <style>
          .btn-success {
    background-color: #308e87 !important;
    border: 2px solid #308e87 !important;
    color: #ffffff;
}

        </style>

        <!-- Hidden total posted to PHP -->
        <input type="hidden" name="total_amount" id="total_amount" value="0">

        <!-- Sticky Pay bar: the button is inside the SAME form -->
       <!--  <div class="sticky-paybar">
          <div class="price-summary" id="priceSummary">Total: ₹0.00</div>
          <button type="submit" id="payNowBtn" name="paynow" class="btn btn-custom px-4" disabled>Pay Now</button>
        </div> -->

      </form>
      <!-- /FORM -->

    </div>
  </div>
</div>

<!-- JS: compute total and enable/disable button -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const checkboxes     = document.querySelectorAll(".item-checkbox");
  const payNowBtn      = document.getElementById("payNowBtn");
  const priceSummaryEl = document.getElementById("priceSummary");
  const totalInput     = document.getElementById("total_amount");

  function recalc() {
    let total = 0;
    checkboxes.forEach(cb => {
      if (cb.checked) total += parseFloat(cb.getAttribute("data-price")) || 0;
    });
    priceSummaryEl.textContent = "Total: ₹" + total.toFixed(2);
    totalInput.value = total.toFixed(2);
    payNowBtn.disabled = total <= 0;
  }

  checkboxes.forEach(cb => cb.addEventListener("change", recalc));
});
</script>

<!-- Bootstrap bundle (if not already loaded in header.php) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include("../code/footer.php"); ?>
