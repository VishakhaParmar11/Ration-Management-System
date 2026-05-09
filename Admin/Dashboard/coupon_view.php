<?php
include("../code/header.php");
include("../code/connection.php");
if (session_status() === PHP_SESSION_NONE) session_start();

$id = $_GET['id'];

// ✅ Fetch user payment record (based on date passed from history page)
$paymentDate = $_GET['date'] ?? '';
$sql = "SELECT id, user_id, gmail, mobile, item_list, remark, price, date, branch_id
        FROM tbl_payment_history 
        WHERE user_id = '$id' AND date = '$paymentDate'
        LIMIT 1";

$result = mysqli_query($con, $sql);
$payment = mysqli_fetch_assoc($result);

if (!$payment) {
    die("No payment record found.");
}

// ✅ Fetch user details from tbl_branch_users
$user_sql = "SELECT id, name, bod, age, gender, address, pin_code, adhar_id, ration_number, date, otp, gmail, type, branch_id 
             FROM tbl_branch_users 
             WHERE id = '{$payment['user_id']}' AND branch_id = '{$payment['branch_id']}'
             LIMIT 1";
$user_result = mysqli_query($con, $user_sql);
$user = mysqli_fetch_assoc($user_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ration Receipt Coupon</title>

  <style>
    body { background: #f8f9fa; font-size: 13px; }
    .coupon { max-width: 340px; margin: 20px auto; border: 1px dashed #308e87; border-radius: 8px; background: #fff; box-shadow: 0 3px 8px rgba(0,0,0,0.1); }
    .coupon-header { background: #308e87; color: #fff; text-align: center; padding: 8px; border-radius: 7px 7px 0 0; }
    .coupon-header h6 { margin: 0; font-size: 14px; font-weight: bold; }
    .coupon-body { padding: 10px; }
    .coupon-body p { margin-bottom: 4px; }
    .coupon-footer { text-align: center; padding: 6px; border-top: 1px dashed #308e87; font-size: 11px; color: #6c757d; }
    .item-table th, .item-table td { padding: 4px; font-size: 12px; }
    .logo { width: 30px; height: auto; margin-right: 6px; }
    .btn-area { text-align: center; margin: 15px 0; }
    .btn-sm-custom { font-size: 12px; padding: 4px 10px; border-radius: 20px; }
  </style>
</head>
<body>

<div class="coupon" id="receipt">
  <!-- Header -->
  <div class="coupon-header d-flex align-items-center justify-content-center">
    <img src="https://cdn-icons-png.flaticon.com/512/3081/3081559.png" alt="logo" class="logo">
    <h6 class="m-0">Ration Coupon</h6>
  </div>

  <!-- Body -->
  <div class="coupon-body">
    <div class="text-center mb-2">
      <p class="mb-1"><strong>Invoice ID:</strong> #PAY<?= $payment['id']; ?></p>
      <p class="mb-1"><strong>Date:</strong> <?= htmlspecialchars($payment['date']); ?></p>
    </div>

    <!-- User Info -->
    <?php if ($user): ?>
      <p><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></p>
      <p><strong>Ration No:</strong> <?= htmlspecialchars($user['ration_number']); ?></p>
      <p><strong>Adhar No:</strong> <?= htmlspecialchars($user['adhar_id']); ?></p>
      <p><strong>Address:</strong> <?= htmlspecialchars($user['address']); ?>, PIN: <?= htmlspecialchars($user['pin_code']); ?></p>
      <p><strong>Age/Gender:</strong> <?= htmlspecialchars($user['age']); ?> / <?= htmlspecialchars($user['gender']); ?></p>
    <?php endif; ?>

    <p><strong>Gmail:</strong> <?= htmlspecialchars($payment['gmail']); ?></p>
    <p><strong>Mobile:</strong> <?= htmlspecialchars($payment['mobile']); ?></p>
    <p><strong>Remark:</strong> <?= htmlspecialchars($payment['remark']); ?></p>

    <!-- Item Table -->
    <table class="table table-bordered table-sm item-table mb-1">
      <thead class="table-light">
        <tr>
          <th>Item</th>
          <th>Qty</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $items = explode(',', $payment['item_list']);
        foreach ($items as $i => $item): 
        ?>
        <tr>
          <td><?= ($i+1) . ") " . htmlspecialchars(trim($item)) ?></td>
          <td>✔</td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th>Total Price</th>
          <th>₹<?= number_format($payment['price'], 2); ?></th>
        </tr>
      </tfoot>
    </table>
  </div>

  <!-- Footer -->
  <div class="coupon-footer">
    <p>Thank you for using RMS</p>
    <p>Valid only for one-time use</p>
  </div>
</div>

<!-- Buttons -->
<div class="btn-area">
    <button onclick="savePDF()" class="btn btn-primary btn-sm-custom me-1">💾 PDF</button>
    <button onclick="window.print()" class="btn btn-danger btn-sm-custom">🖨 Print</button>
</div>

<!-- jsPDF + html2canvas -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
  async function savePDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF("p", "pt", "a4");
    const receipt = document.getElementById("receipt");

    const canvas = await html2canvas(receipt, { scale: 3 });
    const imgData = canvas.toDataURL("image/png", 1.0);
    const imgProps = doc.getImageProperties(imgData);
    const pdfWidth = doc.internal.pageSize.getWidth();
    const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

    doc.addImage(imgData, "PNG", 40, 40, pdfWidth - 80, pdfHeight);
    doc.save("ration-invoice.pdf");
  }
</script>
</body>
</html>

<?php include("../code/footer.php"); ?>
