<?php
include("../code/header.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $card_type = $_POST['card_type'];
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'];
    $allocated_month = $_POST['allocated_month'];
    $branch_id = $_POST['branch_id'];

    $sql = "INSERT INTO ration_allocation (card_type, item_id, quantity, allocated_month, branch_id)
            VALUES ('$card_type', '$item_id', '$quantity', '$allocated_month', '$branch_id')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Ration allocation added successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="container mt-5">
  <!-- Allocation Form -->
  <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
      <h5 class="mb-0"><i class="fa fa-plus-circle me-2"></i>Ration Item Allocation</h5>
    </div>
    <div class="card-body">
      <form method="post">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Card Type</label>
            <select name="card_type" class="form-select" required>
              <option value="APL">APL</option>
              <option value="BPL">BPL</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Item</label>
            <select name="item_id" class="form-select" required>
              <?php
              $items = mysqli_query($conn, "SELECT item_id, item_name FROM tbl_branch_ration_item");
              while ($row = mysqli_fetch_assoc($items)) {
                  echo "<option value='{$row['item_id']}'>{$row['item_name']}</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Allocated Month</label>
            <input type="text" name="allocated_month" class="form-control" placeholder="e.g., August-2025" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Branch</label>
            <select name="branch_id" class="form-select" required>
              <?php
              $branches = mysqli_query($conn, "SELECT branch_id, branch_title FROM tbl_branch");
              while ($row = mysqli_fetch_assoc($branches)) {
                  echo "<option value='{$row['branch_id']}'>{$row['branch_title']}</option>";
              }
              ?>
            </select>
          </div>

          <div class="col-md-4 d-flex align-items-end">
            <button type="submit" style="background-color:#308e87 !important;" class="btn btn-success w-100">
              <i class="fa fa-check-circle me-1"></i>Allocate
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Display Allocations -->
  <div class="card shadow-sm">
    





<div class="card-body">
    <div class="table-responsive">
     


      <table class="table table-bordered table-hover align-middle text-center">
        <style>
            .table-primary {
  --bs-table-color: #000;
  --bs-table-bg: #308e87;
  --bs-table-border-color:red;
  --bs-table-striped-bg: rgb(196.27, 214.7, 241.87);
  --bs-table-striped-color: #000;
  --bs-table-active-bg: rgb(185.94, 203.4, 229.14);
  --bs-table-active-color: #000;
  --bs-table-hover-bg: rgb(191.105, 209.05, 235.505);
  --bs-table-hover-color: #000;
  color: var(--bs-table-color);
  border-color: var(--bs-table-border-color);
}
.table th {
    color: #fff;
    font-weight: 700;
}
.bg-success {
    background-color: #308e87 !important;
    color: var(--white) !important;
}

        </style>
        <thead class="table-primary">
          <tr>
            <th>Card Type</th>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Allocated Month</th>
            <th>Branch</th>
            <th>Allocation Date</th>
            <th>Action</th> </tr>
        </thead>
       <tbody>
        <?php 
        $result = mysqli_query($conn, "
            SELECT ra.*, i.item_name, b.branch_title 
            FROM ration_allocation ra
            JOIN tbl_branch_ration_item i ON ra.item_id = i.item_id
            JOIN tbl_branch b ON ra.branch_id = b.branch_id
            ORDER BY allocation_date DESC
        ");

        while ($row = mysqli_fetch_assoc($result)) {
            $badgeClass = $row['card_type'] === 'BPL' ? 'bg-danger' : 'bg-success';
            ?>
            <tr>
                <td><span class='badge <?= $badgeClass ?> text-white'><?= $row['card_type'] ?></span></td>
                <td><?= $row['item_name'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['allocated_month'] ?></td>
                <td><?= $row['branch_title'] ?></td>
                <td><?= $row['allocation_date'] ?></td>
                <td>
                    <a href="?delete_id=<?= $row['allocation_id'] ?>" 
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('Are you sure you want to delete this record?')">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
      </table>


<?php
// Handle Deletion
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    
    // Change 'allocation_id' to whatever your primary key column name is
    $delete_query = "DELETE FROM ration_allocation WHERE allocation_id = '$delete_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Record deleted successfully!'); window.location.href='allocation.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>
    </div>
  </div>









  </div>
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

<!-- Mirrored from admin.pixelstrap.net/admiro/template/edit-profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:21:00 GMT -->
</html>