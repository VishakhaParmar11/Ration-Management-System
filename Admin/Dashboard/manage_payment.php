<?php
include("../code/header.php");

?>


<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<!-- Bootstrap Bundle -->
<script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<style>
  .btn-success {
    background-color: #308e87 !important;
    border: 1px solid #308e87;
    #308e87
</style>

          <!-- Container-fluid starts-->
          <div class="container-fluid table-space basic_table">
            <div class="row">
              <div class="col-sm-12">
                <div class="card overflow-hidden">
                  <div class="card-header card-no-border">
                    <h3>History Confirmation List</h3>
                  </div>
                  <div class="">
                  
  <div class="col-md-1"></div>
<form method="GET" class="row g-2 mb-3" style="position: relative;left: 25%;">
 

  <div class="col-md-2">
    <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($_GET['from_date'] ?? '') ?>">
  </div>

  <div class="col-md-2">
    <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($_GET['to_date'] ?? '') ?>">
  </div>

  <div class="col-md-1">
    <button type="submit" class="btn btn-primary w-100">Filter</button>
  </div>

  <div class="col-md-1">
    <a href="<?= strtok($_SERVER["REQUEST_URI"], '?'); ?>" class="btn btn-outline-secondary w-100">Reset</a>
  </div>
</form>

<?php
// Query payment history for logged-in user
$user_id = $_SESSION['user_id'] ?? '';
$loggedRation =$user_id;

$where = [];
if (!empty($loggedRation)) {
  $ration = $conn->real_escape_string($loggedRation);

if ($_SESSION['role']=="Admin" or $_SESSION['role']=="admin") {
  // code...
//echo "<script>alert('".$_SESSION['role']."');</script>";
}else{

$loggedBranch = $_SESSION['branch_id'];
$where[] = "branch_id = '$loggedBranch'";
}
 

}

if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
  $from = $conn->real_escape_string($_GET['from_date']);
  $to   = $conn->real_escape_string($_GET['to_date']);
  $where[] = "DATE(date) BETWEEN '$from' AND '$to'";
} elseif (!empty($_GET['from_date'])) {
  $from = $conn->real_escape_string($_GET['from_date']);
  $where[] = "DATE(date) >= '$from'";
} elseif (!empty($_GET['to_date'])) {
  $to = $conn->real_escape_string($_GET['to_date']);
  $where[] = "DATE(date) <= '$to'";
}

$whereSQL = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT id, user_id, gmail, mobile, item_list, remark, price, date 
        FROM tbl_payment_history 
        $whereSQL 
        ORDER BY id DESC";

$result = $conn->query($sql);
?>


<table class="table">
  <thead>
    <tr class="border-bottom-secondary border-top-0">
      <th scope="col">#</th>
      <th scope="col">Date</th>
      <th scope="col">User&nbsp;ID</th>
      <th scope="col">Gmail</th>
      <th scope="col">Mobile</th>
      <th scope="col">Item List</th>
      <th scope="col">Remark</th>
      <th scope="col">Price</th>
      <th scope="col">Download</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $i=0;
    while ($row = mysqli_fetch_assoc($result)) { 
      $i++; 
    ?>
    <tr>
      <td><?= $i; ?></td>
      <td><?= htmlspecialchars($row['date']); ?></td>
      <td><?= htmlspecialchars($row['user_id']); ?></td>
      <td><?= htmlspecialchars($row['gmail']); ?></td>
      <td><?= htmlspecialchars($row['mobile']); ?></td>
      <td style="white-space: normal; word-break: break-word; width:150px;">
        <?php
          $items = explode(',', $row['item_list'] ?? '');
          foreach ($items as $j => $item) {
            echo ($j+1) . ") " . htmlspecialchars(trim($item)) . "<br>";
          }
        ?>
      </td>
      <td><?= htmlspecialchars($row['remark'] ?? ''); ?></td>
      <td>₹<?= number_format($row['price'], 2); ?></td>
      <td><a href="coupon_view.php?date=<?= $row['date']; ?>&id=<?= $row['user_id'] ?>" class="btn btn-sm btn-success"> <i class="fa-solid fa-download"></i> Coupon </a></td>
    </tr>
    <?php } ?>
  </tbody>
</table>



                  </div>
                </div>
              </div>



<!-- Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewModalLabel">Shopkeeper Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body row">
        <div class="col-md-4 text-center">
          <img id="viewPhoto" src="" class="img-fluid rounded" alt="Photo">
        </div>
        <div class="col-md-8">
          <p><strong>Username:</strong> <span id="viewUsername"></span></p>
          <p><strong>Mobile:</strong> <span id="viewMobile"></span></p>
          <p><strong>Email:</strong> <span id="viewEmail"></span></p>
          <p><strong>Shop Name:</strong> <span id="viewShopname"></span></p>
          <p><strong>Shop License No:</strong> <span id="viewLicense"></span></p>
          <p><strong>Aadhaar No:</strong> <span id="viewAadhaar"></span></p>
          <p><strong>PAN No:</strong> <span id="viewPan"></span></p>
          <p><strong>Status:</strong> <span id="viewStatus" class="badge"></span></p>
          <p><strong>Address:</strong> <span id="viewAddress"></span></p>
        </div>
      </div>
    </div>
  </div>
</div>



     <pre style="background: none;">
       









     </pre>         
          <!-- Container-fluid starts-->
  
<?php include("../code/footer.php"); ?>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const viewButtons = document.querySelectorAll('.view-btn');

    viewButtons.forEach(btn => {
      btn.addEventListener('click', function () {
        document.getElementById('viewUsername').textContent = this.dataset.username;
        document.getElementById('viewMobile').textContent = this.dataset.mobile;
        document.getElementById('viewEmail').textContent = this.dataset.email;
        document.getElementById('viewShopname').textContent = this.dataset.shopname;
        document.getElementById('viewLicense').textContent = this.dataset.license;
        document.getElementById('viewAadhaar').textContent = this.dataset.aadhaar;
        document.getElementById('viewPan').textContent = this.dataset.pan;
        document.getElementById('viewAddress').textContent = this.dataset.address;
        document.getElementById('viewPhoto').src = this.dataset.photo;

        const status = this.dataset.status.toLowerCase();
        const badge = document.getElementById('viewStatus');
        badge.textContent = this.dataset.status;
        badge.className = "badge " + (status === 'active' ? 'badge-light-success' : 'badge-light-danger');
      });
    });
  });
</script>
