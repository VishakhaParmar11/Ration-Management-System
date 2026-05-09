<?php
include("../code/header.php");

?>


<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<!-- Bootstrap Bundle -->
<script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>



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

// Get current logged-in ration number
$loggedRation = $_SESSION['ration_number'] ?? '';

// filters
$where = [];

// Always restrict to logged-in user's ration number
if (!empty($loggedRation)) {
  $ration = $conn->real_escape_string($loggedRation);
  $where[] = "c.ration_id = '$ration'";
}

if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
  $from = $conn->real_escape_string($_GET['from_date']);
  $to   = $conn->real_escape_string($_GET['to_date']);
  $where[] = "DATE(c.confirmed_at) BETWEEN '$from' AND '$to'";
} elseif (!empty($_GET['from_date'])) {
  $from = $conn->real_escape_string($_GET['from_date']);
  $where[] = "DATE(c.confirmed_at) >= '$from'";
} elseif (!empty($_GET['to_date'])) {
  $to = $conn->real_escape_string($_GET['to_date']);
  $where[] = "DATE(c.confirmed_at) <= '$to'";
}

$whereSQL = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// query restricted to this user
$sql = "SELECT c.confirmation_id, 
               c.user_id, 
               c.ration_id, 
               c.confirmation_type, 
               c.confirmed, 
               c.confirmed_at, 
               c.item_list, 
               c.remarks, 
               c.created_at, 
               c.updated_at
        FROM tbl_user_confirmation c
        $whereSQL
        ORDER BY c.confirmation_id DESC";

$result = $conn->query($sql);
?>



                    <table class="table">
                      <thead>
                        <tr class="border-bottom-secondary border-top-0">
                          <th scope="col">Id</th>
                          <th scope="col">Date</th>
                          <th scope="col">Ration&nbsp;No</th>
                          
                          
                          <th scope="col">Item_List</th>
                          <th scope="col">Remarks</th>

                          <th scope="col">Status</th>
                          
                        </tr>
                      </thead>
              <tbody>
<?php 

$i=0;
while ($row = mysqli_fetch_assoc($result)) {
$i++; 
    $status = ($row['confirmed'] == 1) ? 'Received' : 'Pending';
    $statusBadge = ($row['confirmed'] == 1) ? 'badge-light-success' : 'badge-light-warning';
?>
<tr>
  <td><?= $i; ?></td>
  <td><?= htmlspecialchars($row['confirmed_at']); ?></td>
  <td><?= htmlspecialchars($row['ration_id']); ?></td>

  <td style="white-space: normal; word-break: break-word; width:150px;">
    <?php
      $items = explode(',', $row['item_list'] ?? '');
      foreach ($items as $i => $item) {
        echo ($i+1) . ") " . htmlspecialchars(trim($item)) . "<br>";
      }
    ?>
  </td>
  <td><?= htmlspecialchars($row['remarks'] ?? ''); ?></td>
  <td><span class="badge <?= $statusBadge; ?>"><?= $status; ?></span></td>
</tr>
<?php } ?>
</tbody>

                    </table>
                  </div>
                </div>
              </div>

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
<pre style="background: none">
  







</pre>
<?php include("../code/footer.php"); ?>
