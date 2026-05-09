<?php
include("../code/header.php");
include("../code/connection.php"); // ✅ make sure DB connection is included

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $container_number = $_POST['container_number'];
  $branch_id = $_POST['branch_id'];
  $shopkeeper_id = $_POST['shopkeeper_id'] ?? null;
  $gmail = $_POST['gmail'];  // ✅ new field
  $container_type = $_POST['container_type'];
  $capacity = $_POST['capacity'];
  $status = $_POST['status'];
  $remarks = $_POST['remarks'];

  $sql = "INSERT INTO tbl_ration_containers 
          (container_number, branch_id, shopkeeper_id, gmail, container_type, capacity, status, remarks) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

  $stmt = $conn->prepare($sql);
  $stmt->bind_param("siisssss", $container_number, $branch_id, $shopkeeper_id, $gmail, $container_type, $capacity, $status, $remarks);

  if ($stmt->execute()) {
    echo "<script>alert('Data Added Successfully...')</script>";
    header("Location: add_container.php?success=1");
    
  } else {
    echo "Error: " . $stmt->error;
  }
}
?>

<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
          <h4 class="mb-0">Add Ration Container</h4>
        </div>
        <div class="card-body p-4">

          <form action="" method="POST">
            <div class="row">
              
              <!-- Container Number -->
              <div class="col-md-4 mb-3 form-floating">
                <input type="text" class="form-control" id="container_number" name="container_number" placeholder="Container Number" required>
                <label for="container_number">Container Number</label>
              </div>

              <!-- Branch -->
              <div class="col-md-4 mb-3 form-floating">
                <select class="form-select" id="branch_id" name="branch_id" required>
                  <option value="">Select Branch</option>
                  <?php
                    $branch_result = mysqli_query($conn, "SELECT branch_id, branch_title FROM tbl_branch");
                    while ($branch = mysqli_fetch_assoc($branch_result)) {
                      echo "<option value='{$branch['branch_id']}'>{$branch['branch_title']}</option>";
                    }
                  ?>
                </select>
                <label for="branch_id">Branch</label>
              </div>

              <!-- Shopkeeper ID -->
              <div class="col-md-4 mb-3 form-floating">
                <input type="number" class="form-control" id="shopkeeper_id" name="shopkeeper_id" placeholder="Shopkeeper ID">
                <label for="shopkeeper_id">Shopkeeper ID (optional)</label>
              </div>

              <!-- Gmail -->
              <div class="col-md-6 mb-3 form-floating">
                <input type="email" class="form-control" id="gmail" name="gmail" placeholder="example@gmail.com" required>
                <label for="gmail">Gmail</label>
              </div>

              <!-- Container Type -->
              <div class="col-md-6 mb-3 form-floating">
                <select class="form-select" id="container_type" name="container_type" required>
                  <option value="">Select Type</option>
                  <option value="Wheat">Wheat</option>
                  <option value="Rice">Rice</option>
                  <option value="Oil">Oil</option>
                </select>
                <label for="container_type">Container Type</label>
              </div>

              <!-- Capacity -->
              <div class="col-md-6 mb-3 form-floating">
                <input type="text" class="form-control" id="capacity" name="capacity" placeholder="e.g. 50kg or 100L" required>
                <label for="capacity">Capacity</label>
              </div>

              <!-- Status -->
              <div class="col-md-6 mb-3 form-floating">
                <select class="form-select" id="status" name="status" required>
                  <option value="">Select Status</option>
                  <option value="Available">Available</option>
                  <option value="In Use">In Use</option>
                  <option value="Damaged">Damaged</option>
                  <option value="Inactive">Inactive</option>
                </select>
                <label for="status">Status</label>
              </div>

              <!-- Remarks -->
              <div class="col-12 mb-3 form-floating">
                <textarea class="form-control" name="remarks" id="remarks" placeholder="Remarks" style="height: 100px;"></textarea>
                <label for="remarks">Remarks</label>
              </div>

              <!-- Buttons -->
              <div class="col-12 d-flex justify-content-between">
                <button type="reset" class="btn btn-secondary btn-lg rounded-3">Reset</button>
                <button type="submit" class="btn btn-primary btn-lg rounded-3">Add Container</button>
              </div>
            </div>
          </form>

        </div>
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

<!-- Mirrored from admin.pixelstrap.net/admiro/template/basic-table.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:22:23 GMT -->
</html>