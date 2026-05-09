
<?php
include("../code/header.php");


$edit_mode = false;
$shopkeeper = [
  "branch_id" => "",
  "username" => "",
  "mobile" => "",
  "email" => "",
  "address" => "",
  "shop_name" => "",
  "shop_license_no" => "",
  "aadhaar_no" => "",
  "pan_no" => "",
  "status" => "active",
  "photo" => ""
];

// Check if we're editing
if (isset($_GET['id'])) {
    $edit_mode = true;
    $edit_id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM tbl_shopkeepers WHERE shopkeeper_id = $edit_id");

    if ($result && $result->num_rows > 0) {
        $shopkeeper = $result->fetch_assoc();
    } else {
        echo "<script>alert('Shopkeeper not found.'); window.location.href='manage_shopkeeper.php';</script>";
        exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $branch_id = $_POST['branch_id'];
    $username = $_POST['username'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $shop_name = $_POST['shop_name'];
    $shop_license_no = $_POST['shop_license_no'];
    $aadhaar_no = $_POST['aadhaar_no'];
    $pan_no = $_POST['pan_no'];
    $status = $_POST['status'];
    $updated_at = date('Y-m-d H:i:s');
    $created_at = date('Y-m-d H:i:s');
    $photo = $shopkeeper['photo']; // default to old photo

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/shopkeepers/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = uniqid() . '_' . basename($_FILES['photo']['name']);
        $targetFile = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
            $photo = $filename;
        }
    }

    if ($edit_mode) {
        // UPDATE
        $sql = "UPDATE tbl_shopkeepers SET 
            branch_id=?, username=?, mobile=?, email=?, address=?, shop_name=?, shop_license_no=?, aadhaar_no=?, pan_no=?, photo=?, status=?, updated_at=?
            WHERE shopkeeper_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssssssssi",
            $branch_id, $username, $mobile, $email, $address, $shop_name, $shop_license_no,
            $aadhaar_no, $pan_no, $photo, $status, $updated_at, $edit_id
        );
        $stmt->execute();
        echo "<script>alert('Shopkeeper updated successfully.'); window.location.href='manage_shopkeeper.php';</script>";
    } else {
        // INSERT
        $sql = "INSERT INTO tbl_shopkeepers 
            (branch_id, username, mobile, email, address, shop_name, shop_license_no, aadhaar_no, pan_no, photo, status, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssssssssss",
            $branch_id, $username, $mobile, $email, $address, $shop_name, $shop_license_no,
            $aadhaar_no, $pan_no, $photo, $status, $created_at, $updated_at
        );


//

$sql = "INSERT INTO tbl_branch 
        (branch_title, username,branch_address,created_at)
        VALUES (
            '$shop_name',
            '$username',
            '$address',

            NOW()
        )";

       // Registration successful. <a href='login.php'>Login here</a>.

    mysqli_query($conn, $sql);




        //

        $stmt->execute();
        echo "<script>alert('Shopkeeper added successfully.'); window.location.href='add_shopkeeper.php';</script>";
    }

    $stmt->close();
    $conn->close();
    exit;
}



?>





          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="edit-profile">
              <div class="row">
                <div class="col-xl-4">
                  <div class="card">
                   




                  </div>
                </div>
               <!-- Bootstrap 5 CDN (Include in <head> if not already added) -->
<div class="container mt-5">
  <div class="card shadow border rounded">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0"><?= $edit_mode ? 'Update' : 'Add New' ?> Shopkeeper</h4>
    </div>
    <div class="card-body">
      <form action="" method="POST" enctype="multipart/form-data">
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Branch</label>
      <select name="branch_id" class="form-select" >
        <option value="">-- Select Branch --</option>
        <?php
        $branches = $conn->query("SELECT branch_id, branch_title FROM tbl_branch");
        while ($row = $branches->fetch_assoc()) {
            $selected = ($row['branch_id'] == $shopkeeper['branch_id']) ? 'selected' : '';
            echo "<option value='{$row['branch_id']}' $selected>" . htmlspecialchars($row['branch_title']) . "</option>";
        }
        ?>
      </select>
    </div>

    <div class="col-md-4">
      <label class="form-label">Username</label>
      <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($shopkeeper['username']) ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">Mobile</label>
      <input type="text" name="mobile" class="form-control" maxlength="15" required value="<?= htmlspecialchars($shopkeeper['mobile']) ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($shopkeeper['email']) ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">Shop Name</label>
      <input type="text" name="shop_name" class="form-control" required value="<?= htmlspecialchars($shopkeeper['shop_name']) ?>">
    </div>

    <div class="col-md-4">
      <label class="form-label">Shop License No</label>
      <input type="text" name="shop_license_no" class="form-control" required value="<?= htmlspecialchars($shopkeeper['shop_license_no']) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">Aadhaar No</label>
      <input type="text" name="aadhaar_no" class="form-control" maxlength="12" required value="<?= htmlspecialchars($shopkeeper['aadhaar_no']) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">PAN No</label>
      <input type="text" name="pan_no" class="form-control" maxlength="10" value="<?= htmlspecialchars($shopkeeper['pan_no']) ?>">
    </div>

    <div class="col-md-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="active" <?= $shopkeeper['status'] == 'active' ? 'selected' : '' ?>>Active</option>
        <option value="inactive" <?= $shopkeeper['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">Photo</label>
      <input type="file" name="photo" class="form-control" accept="image/*">
      <?php if ($edit_mode && !empty($shopkeeper['photo'])): ?>
        <div class="mt-2">
          <img src="uploads/shopkeepers/<?= $shopkeeper['photo'] ?>" width="80" class="rounded">
        </div>
      <?php endif; ?>
    </div>

    <div class="col-md-12">
      <label class="form-label">Address</label>
      <textarea name="address" class="form-control" rows="2" required><?= htmlspecialchars($shopkeeper['address']) ?></textarea>
    </div>
  </div>

  <div class="mt-4 text-end">
    <button type="submit" class="btn" style="background-color:#308e87; color: white;">
      <?= $edit_mode ? 'Update' : 'Submit' ?>
    </button>
    <button type="reset" class="btn btn-secondary">Reset</button>
  </div>
</form>

    </div>
  </div>
 <!-- </div> -->
</div>

                
              </div>
            </div>
          </div>
        </div>
       <!--  <footer class="footer"> 
          <div class="container-fluid">
            <div class="row"> 
              <div class="col-md-6 footer-copyright">
                <p class="mb-0">Copyright 2024 © Admiro theme by pixelstrap.</p>
              </div>
              <div class="col-md-6">
                <p class="float-end mb-0">Hand crafted &amp; made with
                  <svg class="svg-color footer-icon">
                    <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#heart"></use>
                  </svg>
                </p>
              </div>
            </div>
          </div>
        </footer> -->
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