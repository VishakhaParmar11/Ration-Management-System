<?php
include("../code/header.php");

// Ensure session started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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

        <!-- Filter Form -->
        <form method="GET" class="row g-2 mb-3" style="position: relative; left: 25%;">
          <div class="col-md-2">
            <input type="date" name="from_date" class="form-control"
                   value="<?= htmlspecialchars($_GET['from_date'] ?? '') ?>">
          </div>
          <div class="col-md-2">
            <input type="date" name="to_date" class="form-control"
                   value="<?= htmlspecialchars($_GET['to_date'] ?? '') ?>">
          </div>
          <div class="col-md-1">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
          </div>
          <div class="col-md-1">
            <a href="<?= strtok($_SERVER["REQUEST_URI"], '?'); ?>" class="btn btn-outline-secondary w-100">Reset</a>
          </div>
        </form>

<?php

if ($_SESSION['role']=="Admin" or $_SESSION['role']=="admin") {
  // code...
//echo "<script>alert('".$_SESSION['role']."');</script>";
}else{

$loggedBranch = $_SESSION['branch_id'];

}
$where = [];

// always restrict by branch
if (!empty($loggedBranch)) {
    $branch = $conn->real_escape_string($loggedBranch);
    $where[] = "c.branch_id = '$branch'";
}

// ration restriction if needed
if (!empty($loggedRation)) {
    $ration = $conn->real_escape_string($loggedRation);
    $where[] = "c.ration_id = '$ration'";
}

// date filters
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

// final query
$sql = "SELECT c.confirmation_id, 
               c.ration_id, 
               u.name AS user_name,
               c.confirmed, 
               c.confirmed_at, 
               c.item_list, 
               c.remarks
        FROM tbl_user_confirmation c
        JOIN tbl_branch_users u 
          ON c.ration_id = u.ration_number
        $whereSQL
        ORDER BY c.confirmation_id DESC";

$result = $conn->query($sql);
?>


        <!-- Data Table -->
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr class="border-bottom-secondary border-top-0">
                <th>#</th>
                
                <th>Date</th>
                <th>Ration&nbsp;No</th>
                <th>Name</th>
                <th>Item List</th>
                <th>Remarks</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
            <?php 
            if ($result && $result->num_rows > 0) {
              $i = 0;
              while ($row = $result->fetch_assoc()) {
                $i++; 
                $status = ($row['confirmed'] == 1) ? 'Received' : 'Pending';
                $statusBadge = ($row['confirmed'] == 1) ? 'badge-light-success' : 'badge-light-warning';
                ?>
                <tr>
                  <td><?= $i; ?></td>

                  <td><?= htmlspecialchars($row['confirmed_at']); ?></td>
                  <td><?= htmlspecialchars($row['ration_id']); ?></td>
                  <td><?= htmlspecialchars($row['user_name'] ?? 'Unknown'); ?></td>
                  <td style="white-space: normal; word-break: break-word; width:150px;">
                    <?php
                      $items = explode(',', $row['item_list'] ?? '');
                      foreach ($items as $j => $item) {
                        echo ($j+1) . ") " . htmlspecialchars(trim($item)) . "<br>";
                      }
                    ?>
                  </td>
                  <td><?= htmlspecialchars($row['remarks'] ?? ''); ?></td>
                  <td><span class="badge <?= $statusBadge; ?>"><?= $status; ?></span></td>
                </tr>
                <?php 
              }
            } else {
              echo "<tr><td colspan='7' class='text-center text-danger'>No records found</td></tr>";
            }
            ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<?php include("../code/footer.php"); ?>
