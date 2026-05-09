<?php 
include("../code/header.php");
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
  .branch-card {
    border: none;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,.1);
    transition: transform .2s ease, box-shadow .2s ease;
  }
  .branch-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,.15);
  }
  .branch-header {
    background: #308e87;
    color: #fff;
    padding: 1rem 1.25rem;
  }
  .branch-header h5 {
    margin: 0;
    font-weight: 800;
  }
  .branch-header .badge {
    background: rgba(255,255,255,.2);
    font-size: .75rem;
    padding: .4rem .6rem;
  }
  .branch-body {
    padding: 1.25rem;
    font-size: .9rem;
  }
  .branch-item {
    margin-bottom: .75rem;
  }
  .branch-item i {
    width: 20px;
    margin-right: .5rem;
    color: #308e87 !important;
  }
  .branch-footer {
    padding: .75rem 1.25rem;
    background: #f8f9fa;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .branch-footer small {
    color: #6c757d;
  }
</style>

<?php
// Fetch branches
$sql = "SELECT branch_id, branch_title, username, password_hash, branch_address, 
               created_at, branch_city, branch_district, branch_state, branch_pin, role 
        FROM tbl_branch";
$result = mysqli_query($conn, $sql);
?>

<div class="container py-4">
  <div class="row g-4">

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <div class="col-12 col-md-6 col-lg-4">
        <div class="branch-card">
          
          <!-- Header -->
          <?php
            $words = explode(" ", $row['branch_title']);
            $shortTitle = implode(" ", array_slice($words, 0, 2));
          ?>
          <div class="branch-header d-flex justify-content-between align-items-center">
            <h5><i class="fa-solid fa-code-branch me-2"></i><?php echo htmlspecialchars($shortTitle); ?></h5>
            <span class="badge"><?php echo htmlspecialchars($row['role']); ?></span>
          </div>

          <!-- Body -->
          <div class="branch-body">
            <div class="branch-item"><i class="fa-solid fa-id-badge"></i>
              <strong>ID:</strong> <?php echo $row['branch_id']; ?>
            </div>
            <div class="branch-item"><i class="fa-solid fa-user"></i>
              <strong>Username:</strong> <?php echo htmlspecialchars($row['username']); ?>
            </div>
            <div class="branch-item"><i class="fa-solid fa-location-crosshairs"></i>
              <strong>Branch State:</strong> <?php echo htmlspecialchars($row['branch_state']); ?>
            </div>
            <div class="branch-item"><i class="fa-solid fa-map-marker-alt"></i>
              <strong>Address:</strong> 
              <?php echo htmlspecialchars($row['branch_address']) . ", " . 
                           htmlspecialchars($row['branch_city']) . ", " . 
                           htmlspecialchars($row['branch_district']) . ", " . 
                           htmlspecialchars($row['branch_state']) . " - " . 
                           htmlspecialchars($row['branch_pin']); ?>
            </div>
          </div>

          <!-- Footer -->
          <div class="branch-footer">
            <small><i class="fa-regular fa-clock me-1"></i>
              Created: <?php echo date("d M Y", strtotime($row['created_at'])); ?>
            </small>
            <div>
              <!-- Trigger Update Modal -->
              <button class="btn btn-sm btn-outline-secondary me-1" data-bs-toggle="modal" data-bs-target="#updateBranchModal<?php echo $row['branch_id']; ?>">
                <i class="fa-regular fa-pen-to-square"></i>
              </button>

              <button class="btn btn-sm btn-outline-danger" 
                    onclick="confirmDelete(<?php echo $row['branch_id']; ?>)">
                    <i class="fa-regular fa-trash-can"></i>
              </button>

            </div>
          </div>

        </div>
      </div>


<!-- Delete Code -->


<script>
function confirmDelete(branchId) {
  if (confirm("Are you sure you want to delete this branch?")) {
    window.location.href = "all_main_branch.php?id=" + branchId;
  }
}
</script>


<?php


if (isset($_GET['id'])) {
    $branch_id = intval($_GET['id']);
    
    $sql = "DELETE FROM tbl_branch WHERE branch_id = $branch_id";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Delete Successfully'); window.location='all_main_branch.php?success=1'; </script>";
        
    } else {
        echo "Error deleting branch: " . mysqli_error($conn);
    }
} else {
    header("Location:all_main_branch.php");
  
}
?>



<!-- **** -->


<!-- update Code  -->
      <!-- Update Modal (inside loop for each branch) -->
      <div class="modal fade" id="updateBranchModal<?php echo $row['branch_id']; ?>" tabindex="-1" aria-labelledby="updateBranchLabel<?php echo $row['branch_id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content rounded-4 shadow-lg border-0">
            
            <!-- Modal Header -->
            <div class="modal-header text-white" style=" background: #308e87;">
              <h5 class="modal-title" id="updateBranchLabel<?php echo $row['branch_id']; ?>">
                <i class="fa-solid fa-pen-to-square me-2"></i>Update Branch - <?php echo htmlspecialchars($row['branch_title']); ?>
              </h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <form action="" method="POST">
              <div class="modal-body p-4">
                <input type="hidden" name="branch_id" value="<?php echo $row['branch_id']; ?>">

                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-code-branch me-1"></i> Branch Title</label>
                    <input type="text" class="form-control" name="branch_title" value="<?php echo htmlspecialchars($row['branch_title']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-user me-1"></i> Username</label>
                    <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($row['username']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-key me-1"></i> Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter new password (leave blank to keep old)">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-user-shield me-1"></i> Role</label>
                    <select class="form-select" name="role" required>
                      <option value="Admin" <?php if($row['role']=="Admin") echo "selected"; ?>>Admin</option>
                      <option value="Shopkeeper" <?php if($row['role']=="Shopkeeper") echo "selected"; ?>>Shopkeeper</option>
                    </select>
                  </div>
                  <div class="col-md-12">
                    <label class="form-label"><i class="fa-solid fa-map-marker-alt me-1"></i> Address</label>
                    <input type="text" class="form-control" name="branch_address" value="<?php echo htmlspecialchars($row['branch_address']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-city me-1"></i> City</label>
                    <input type="text" class="form-control" name="branch_city" value="<?php echo htmlspecialchars($row['branch_city']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-building me-1"></i> District</label>
                    <input type="text" class="form-control" name="branch_district" value="<?php echo htmlspecialchars($row['branch_district']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-location-dot me-1"></i> State</label>
                    <input type="text" class="form-control" name="branch_state" value="<?php echo htmlspecialchars($row['branch_state']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label"><i class="fa-solid fa-envelope me-1"></i> PIN Code</label>
                    <input type="text" class="form-control" name="branch_pin" value="<?php echo htmlspecialchars($row['branch_pin']); ?>" required>
                  </div>
                </div>
              </div>

              <!-- Modal Footer -->
              <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                  <i class="fa-solid fa-xmark me-1"></i> Cancel
                </button>
                <button type="submit" class="btn text-white" style="background: #308e87;">
                  <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
                </button>
              </div>
            </form>

          </div>
        </div>
      </div>
    <?php } ?>

  </div>
</div>

<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $branch_id      = intval($_POST['branch_id']);
    $branch_title   = mysqli_real_escape_string($conn, $_POST['branch_title']);
    $username       = mysqli_real_escape_string($conn, $_POST['username']);
    $role           = mysqli_real_escape_string($conn, $_POST['role']);
    $branch_address = mysqli_real_escape_string($conn, $_POST['branch_address']);
    $branch_city    = mysqli_real_escape_string($conn, $_POST['branch_city']);
    $branch_district= mysqli_real_escape_string($conn, $_POST['branch_district']);
    $branch_state   = mysqli_real_escape_string($conn, $_POST['branch_state']);
    $branch_pin     = mysqli_real_escape_string($conn, $_POST['branch_pin']);
    $password       = $_POST['password'];

    // Build query depending on password field
    if (!empty($password)) {
        // Hash new password
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "UPDATE tbl_branch 
                SET branch_title='$branch_title',
                    username='$username',
                    password_hash='$password_hash',
                    role='$role',
                    branch_address='$branch_address',
                    branch_city='$branch_city',
                    branch_district='$branch_district',
                    branch_state='$branch_state',
                    branch_pin='$branch_pin'
                WHERE branch_id=$branch_id";
    } else {
        // Keep old password
        $sql = "UPDATE tbl_branch 
                SET branch_title='$branch_title',
                    username='$username',
                    role='$role',
                    branch_address='$branch_address',
                    branch_city='$branch_city',
                    branch_district='$branch_district',
                    branch_state='$branch_state',
                    branch_pin='$branch_pin'
                WHERE branch_id=$branch_id";
    }

    if (mysqli_query($conn, $sql)) {
        // Redirect back with success message
      echo "<script>alert('Successfully Update'); window.location='all_main_branch.php?success=1'; </script>";
  
        
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>


<?php include("../code/footer.php"); ?>
