<?php
include("../code/header.php");

?>




<?php

// Fetch available containers from tbl_ration_containers
$containers = mysqli_query($conn, "SELECT container_id, container_number FROM tbl_ration_containers");

// Optional: Fetch shopkeepers or users to assign (replace with actual user table if needed)
$users = mysqli_query($conn, "SELECT shopkeeper_id, shop_name FROM tbl_shopkeepers");
?>


<?php


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $container_id         = mysqli_real_escape_string($conn, $_POST['container_id']);
    $assigned_to_user_id  = mysqli_real_escape_string($conn, $_POST['assigned_to_user_id']);
    $issue_date           = mysqli_real_escape_string($conn, $_POST['issue_date']);
    $status               = mysqli_real_escape_string($conn, $_POST['status']);
    $remarks              = mysqli_real_escape_string($conn, $_POST['remarks']);

    $ration_id = NULL;        // Optional, set later
    $return_date = !empty($_POST['return_date']) 
               ? "'" . mysqli_real_escape_string($conn, $_POST['return_date']) . "'" 
               : "NULL";

$sql = "INSERT INTO tbl_container_assignments (
            container_id,
            assigned_to_user_id,
            ration_id,
            issue_date,
            return_date,
            status,
            remarks,
            created_at,
            updated_at
        ) VALUES (
            '$container_id',
            '$assigned_to_user_id',
            NULL,
            '$issue_date',
            $return_date,
            '$status',
            '$remarks',
            NOW(),
            NOW()
        )";


    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Container allocated successfully!'); window.location.href='manage_container.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
          <h4 class="mb-0">Allocate Container</h4>
        </div>
        <div class="card-body">
          <form action="" method="POST">

            <div class="row g-3">
              <!-- Container Selection -->
              <div class="col-md-6">
                <label class="form-label">Select Container</label>
                <select name="container_id" class="form-select" required>
                  <option value="">-- Choose Container --</option>
                  <?php while ($row = mysqli_fetch_assoc($containers)): ?>
                    <option value="<?= $row['container_id'] ?>"><?= $row['container_number'] ?></option>
                  <?php endwhile; ?>
                </select>
              </div>

              <!-- Assign To -->
              <div class="col-md-6">
                <label class="form-label">Assign To (Shopkeeper)</label>
                <select name="assigned_to_user_id" class="form-select" required>
                  <option value="">-- Choose Shopkeeper --</option>
                  <?php while ($row = mysqli_fetch_assoc($users)): ?>
                    <option value="<?= $row['shopkeeper_id'] ?>"><?= $row['shop_name'] ?></option>
                  <?php endwhile; ?>
                </select>
              </div>




              <!-- Issue Date -->
              <div class="col-md-6">
                <label class="form-label">Issue Date</label>
                <input type="date" name="issue_date" class="form-control" required>
              </div>

              <!-- ✅ Return Date -->
              <div class="col-md-6">
                <label class="form-label">Return Date</label>
                <input type="date" name="return_date" class="form-control">
              </div>

              <!-- Status -->
              <div class="col-md-12">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                  <option value="Allocated">Allocated</option>
                  <option value="In Transit">In Transit</option>
                  <option value="Delivered">Delivered</option>
                </select>
              </div>

              <!-- Remarks -->
              <div class="col-12">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" class="form-control" rows="3" placeholder="Optional..."></textarea>
              </div>
            </div>

            <div class="text-center mt-4">
              <button type="submit" class="btn px-5" style="background-color:#308e87;color: white;">Allocate</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>



<style>
  .bg-info {
    background-color: #308e87 !important;;
    color: var(--white) !important;
}
</style>

<?php


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM tbl_container_assignments WHERE assignment_id = $id";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Allocation deleted successfully!'); window.location.href='manage_container.php';</script>";
    } else {
        echo "Error deleting: " . mysqli_error($conn);
    }
}
?>


<?php


// Fetch all allocations
$sql = "
SELECT 
  a.assignment_id,
  rc.container_number,
  rc.shopkeeper_id,
  a.assigned_to_user_id,
  s.shop_name,
  a.issue_date,
  a.return_date,
  a.status,
  a.remarks
FROM tbl_container_assignments AS a
LEFT JOIN tbl_ration_containers AS rc 
       ON a.container_id = rc.container_id
LEFT JOIN tbl_shopkeepers AS s 
       ON a.assigned_to_user_id = s.shopkeeper_id
ORDER BY a.assignment_id DESC

";

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-5 mb-5">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-primary text-white text-center rounded-top-4">
      <h4 class="mb-0">Manage Container Allocations</h4>
    </div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="bg-light">
          <tr>
            <th>#</th>
            <th>Container Number</th>
            <th>Shop Name</th>
            <th>Issue Date</th>
            <th>Return Date</th>
            <th>Status</th>
            <th>Remarks</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          while ($row = mysqli_fetch_assoc($result)) {


            //
$ids=$row['shopkeeper_id'];
$query1 = "SELECT `shopkeeper_id`, `branch_id`, `username`, `mobile`, `email`, `address`, `shop_name`, `shop_license_no`, `aadhaar_no`, `pan_no`, `photo`, `status`, `created_at`, `updated_at` FROM `tbl_shopkeepers` WHERE shopkeeper_id=$ids";
$result1 = mysqli_query($conn, $query1);
    $row_br1 = mysqli_fetch_assoc($result1);

            //
            // status badge
            $statusClass = match($row['status']) {
              'Delivered' => 'success',
              'In Transit' => 'warning',
              'Allocated' => 'info',
              default => 'secondary'
            };
          ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= htmlspecialchars($row['container_number']) ?></td>
              <td><?= htmlspecialchars($row_br1['shop_name']) ?></td>
              <td><?= htmlspecialchars($row['issue_date']) ?></td>
              <td><?= $row['return_date'] ? htmlspecialchars($row['return_date']) : '-' ?></td>
              <td>
  <select class="form-select form-select-sm status-dropdown"
          data-id="<?= $row['assignment_id'] ?>">
    <?php 
    // Define statuses manually (or fetch dynamically from DB if you want)
    $statuses = ["Allocated", "In Transit", "Delivered"];
    foreach ($statuses as $status): ?>
      <option value="<?= $status ?>" 
        <?= $status == $row['status'] ? 'selected' : '' ?>>
        <?= $status ?>
      </option>
    <?php endforeach; ?>
  </select>
</td>

              <td><?= htmlspecialchars($row['remarks']) ?></td>
              <td>
                <a href="manage_container.php?id=<?= $row['assignment_id'] ?>"
                   onclick="return confirm('Are you sure you want to delete this record?')"
                   class="btn btn-sm btn-outline-danger">
                  <i class="bi bi-trash"></i> Delete
                </a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>




<!-- status script -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on("change", ".status-dropdown", function () {
    let assignmentId = $(this).data("id");
    let newStatus = $(this).val();

    $.ajax({
        url: "update_status.php",
        type: "POST",
        data: { assignment_id: assignmentId, status: newStatus },
        success: function (response) {
            alert(response);
            location.reload(); // reload table to show updated return_date
        },
        error: function () {
            alert("Error updating status.");
        }
    });
});
</script>

<!-- updated data -->

<?php 

if (isset($_POST['assignment_id']) && isset($_POST['status'])) {
    $assignment_id = mysqli_real_escape_string($conn, $_POST['assignment_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // ✅ If Delivered, set return_date = NOW()
    if ($status === "Delivered") {
        $sql = "UPDATE tbl_container_assignments 
                SET status = '$status', return_date = NOW(), updated_at = NOW() 
                WHERE assignment_id = '$assignment_id'";
    } else {
        $sql = "UPDATE tbl_container_assignments 
                SET status = '$status', return_date = NULL, updated_at = NOW() 
                WHERE assignment_id = '$assignment_id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "Status updated successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

 ?>




<!-- Container-fluid starts-->
        </div>

      </div>
    </div>
    <!-- jquery-->
    <script src="../assets/js/vendors/jquery/jquery.min.js"></script>
    <!-- bootstrap js-->
    <script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js" defer=""></script>
    <script src="../assets/js/vendors/bootstrap/dist/js/popper.min.js" defer=""></script>
    <!--fontawesome-->
    <script src="../assets/js/vendors/font-awesome/fontawesome-min.js"></script>
    <!-- feather-->
    <script src="../assets/js/vendors/feather-icon/feather.min.js"></script>
    <script src="../assets/js/vendors/feather-icon/custom-script.js"></script>
    <!-- sidebar -->
    <script src="../assets/js/sidebar.js"></script>
    <!-- scrollbar-->
    <script src="../assets/js/scrollbar/simplebar.js"></script>
    <script src="../assets/js/scrollbar/custom.js"></script>
    <!-- slick-->
    <script src="../assets/js/slick/slick.min.js"></script>
    <script src="../assets/js/slick/slick.js"></script>
    <!-- theme_customizer-->
    <script src="../assets/js/theme-customizer/customizer.js"></script>
    <!-- custom script -->
    <script src="../assets/js/script.js"></script>

</body>
</html>