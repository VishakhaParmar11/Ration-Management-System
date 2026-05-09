<?php
include("../code/header.php");
session_start();

// Assume ration_number is stored in session
$ration_number = $_SESSION['ration_number'] ?? '';

// ==========================
// Fetch main user details
// ==========================
$user_sql = "SELECT id, name, bod, age, gender, address, pin_code, adhar_id, ration_number, date, gmail, type 
             FROM tbl_branch_users 
             WHERE ration_number = '$ration_number' LIMIT 1";
$user_result = mysqli_query($con, $user_sql);
$user = mysqli_fetch_assoc($user_result);

// ==========================
// Fetch family members
// ==========================
$family_sql = "SELECT name, bod, age, gender, relationship 
               FROM tbl_branch_sub_users 
               WHERE uid = '".$user['id']."'";
$family_result = mysqli_query($con, $family_sql);

?>
  <style>
    body{background:#e9f5ee;font-family:'Segoe UI',sans-serif;}
    .ration-card{width:420px;margin:40px auto;border-radius:15px;overflow:hidden;box-shadow:0 6px 18px rgba(0,0,0,0.2);background:#fff;border:2px solid #198754;}
    .ration-header{background:linear-gradient(135deg,#198754,#20c997);color:#fff;padding:12px;text-align:center;position:relative;}
    .ration-header img{position:absolute;left:15px;top:10px;height:45px;}
    .ration-header h5{margin:0;font-weight:700;}
    .ration-body{padding:15px 20px;}
    .profile-photo{width:100px;height:120px;object-fit:cover;border-radius:8px;border:2px solid #198754;}
    .info-row{margin-bottom:8px;font-size:14px;}
    .label{font-weight:600;color:#444;}
    .value{color:#000;margin-left:6px;}
    .family-box{border:1px dashed #20c997;border-radius:8px;padding:8px 12px;background:#f8fffa;font-size:14px;}
    .ration-footer{text-align:center;background:#f1fdf7;padding:6px;font-size:12px;color:#198754;font-weight:600;}

    .ration-header {
    background: #308e87;
    color: #fff;
    padding: 12px;
    text-align: center;
    position: relative;
}
.btn-success {
    background-color: #308e87 !important;
    border: 1px solid #308e87;
    color: #ffffff;
}
  </style>

<div class="text-center my-3" style="position:relative; top: -30px;">
  <button class="btn btn-success" onclick="downloadPDF()" style="position:relative;left: 400px;top: -20px;">
    <i class="bi bi-file-earmark-pdf"></i> Download Ration Card PDF
  </button>
</div>

<div class="ration-card" id="rationCard" style="position:relative;top:-120px;">
  <!-- Header -->
  <div class="ration-header">
    <img src="../assets/images/logo/icon.png" alt="Emblem">
    <h5>Government of India</h5>
    <small>Verified by: Ration Portal Management System</small>
  </div>

  <!-- Body -->
  <div class="ration-body">
    <div class="row">
      <div class="col-4 text-center">
        <img src="../assets/images/avtar/user.jpg" class="profile-photo">
      </div>
      <div class="col-8">
        <div class="info-row"><span class="label">Ration No:</span><span class="value"><?= $user['ration_number'] ?></span></div>
        <div class="info-row"><span class="label">Name:</span><span class="value"><?= $user['name'] ?></span></div>
        <div class="info-row"><span class="label">Card Type:</span><span class="value"><?= $user['type'] ?></span></div>
        <div class="info-row"><span class="label">Issued:</span><span class="value"><?= date("d-M-Y", strtotime($user['date'])) ?></span></div>
      </div>
    </div>

    <hr>

    <div class="info-row">
      <span class="label">Address:</span>
      <p class="value mb-1"><?= $user['address'] ?>, PIN - <?= $user['pin_code'] ?></p>
    </div>

    <div class="family-box">
      <h6 class="text-success mb-2">👨‍👩‍👧‍👦 Family Members</h6>
      <ul class="mb-0 ps-3">
        <?php while($member = mysqli_fetch_assoc($family_result)) { ?>
          <li><?= $member['name'] ?> (<?= $member['relationship'] ?>, <?= $member['gender'] ?>, <?= $member['age'] ?> yrs)</li>
        <?php } ?>
      </ul>
    </div>
  </div>

  <!-- Footer -->
  <div class="ration-footer">
    Verified by: Ration Portal Management System
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
function downloadPDF() {
  const element = document.getElementById('rationCard');
  const opt = {
    margin: 0.5,
    filename: 'Ration_Card.pdf',
    image: { type: 'jpeg', quality: 1 },
    html2canvas: { scale: 2 },
    jsPDF: { unit: 'in', format: 'A4', orientation: 'portrait' }
  };
  html2pdf().set(opt).from(element).save();
}
</script>

<pre style="background: none;">
  




</pre>
<?php include("../code/footer.php"); ?>
