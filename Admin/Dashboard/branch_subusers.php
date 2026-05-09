<?php

include("../code/header.php");

 $id=$_GET['id'];
 $uid=$_GET['uid'];

 //$_SESSION['uid']=$_GET['uid'];

?>

<?php

if (isset($_POST['ins'])) {
  $id = $_POST['id'];
  $uid = $_POST['uid'];
  $name = $_POST['name'];
  $bod = $_POST['bod'];
  $age = $_POST['age'];
  $gender = $_POST['gender'];
  $pin_code = $_POST['pin_code'];
  $address = $_POST['address'];
  $adhar_id = $_POST['adhar_id'];
  $relationship = $_POST['relationship'];

  if ($id) {
    // Update
    $query = "UPDATE tbl_branch_sub_users SET uid='$uid', name='$name', bod='$bod', age='$age', gender='$gender', pin_code='$pin_code', address='$address', adhar_id='$adhar_id', relationship='$relationship' WHERE id=$id";
  } else {
    // Insert
    $query = "INSERT INTO tbl_branch_sub_users (uid, name, bod, age, gender, pin_code, address, adhar_id, relationship) VALUES ('$uid', '$name', '$bod', $age, '$gender', '$pin_code', '$address', '$adhar_id', '$relationship')";
  }

  if (mysqli_query($conn, $query)) {
    echo "<script>alert('Successfully'); window.location.href='branch_subusers.php?uid=$uid';</script>";
  } else {
    echo "Error: " . mysqli_error($conn);
  }
}


?>
<?php

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Make sure ID is an integer

    // Prepare the delete query
    $sql = "DELETE FROM tbl_branch_sub_users WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
           $uid=$_GET['uid'];
            // Redirect after successful deletion
           echo "<script>alert('Sub User Delete successfully!'); window.location.href='branch_subusers.php?uid=".$uid."';</script>";
    
        } else {
            echo "Error deleting user: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Failed to prepare statement: " . $conn->error;
    }

    $conn->close();
} 
?>

          <!-- Container-fluid starts-->
            <!-- Add Sub-User Button -->
  <button class="btn btn-sm" data-bs-toggle="modal" style="position:relative; left: 870px; top: -20px; background-color: #308e87; color: white;" data-bs-target="#addSubUserModal<?= $id ?>">
    Add Sub-User
  </button>
          <div class="container-fluid">
            <div class="row">

              <?php 

              if ($_GET['uid']=="") {
                // code...
                $sql="SELECT `id`, `uid`, `name`, `bod`, `age`, `gender`, `address`, `pin_code`, `adhar_id`, `relationship` FROM `tbl_branch_sub_users`";

              }else{
                $sql="SELECT `id`, `uid`, `name`, `bod`, `age`, `gender`, `address`, `pin_code`, `adhar_id`, `relationship` FROM `tbl_branch_sub_users` where uid=$uid";

              }
                  

                  $result = mysqli_query($conn, $sql);

                  while ($row = mysqli_fetch_assoc($result)) {
                  extract($row);

               ?>
              <div class="col-xl-4 col-sm-6 col-xxl-3 col-ed-4 box-col-4">
                <div class="card social-profile">
                  <div class="card-body">
                    <div class="social-img-wrap"> 
                      <div class="social-img"><img src="uploads\user.png" alt="profile"/></div>
                      <div class="edit-icon">
                        <svg>
                          <use href="https://admin.pixelstrap.net/admiro/assets/svg/icon-sprite.svg#profile-check"></use>
                        </svg>
                      </div>
                    </div>
                    <div class="social-details">
                      <h5 class="mb-1"><a href="social-app.html"><?= $name; ?></a></h5><span class="f-light">Adhar_ID : <?= $adhar_id; ?></span>
                      <ul class="card-social">
                        <?= $address; ?>
                      </ul>
                      <ul class="social-follow"> 
                        <li>
                          <h5 class="mb-0">Age</h5><span class="f-light"><?= $age; ?></span>
                        </li>
                        <li>
                          <h5 class="mb-0">Gender</h5><span class="f-light"><?= $gender; ?></span>
                        </li>
                        <li>
                          <h5 class="mb-0">BOD</h5><span class="f-light" style="font-size: 12px"><?= $bod; ?></span>
                        </li>
                      </ul>

                       <div class="d-flex justify-content-between mt-3">
              <!-- <a href="update_sub_user.php?id=<?= $id ?>" class="btn btn-sm btn-outline-primary">Update</a> -->
          <button class="btn btn-outline-primary btn-sm" onclick='editUser(<?= json_encode($row); ?>)'>Update</button>


              <a href="branch_subusers.php?id=<?= $id ?>&uid=<?= $uid ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
            </div>

                    </div>
                  </div>
                </div>
              </div>
            <?php }?>

  
            </div>
          </div>
        </div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<!-- update -->
<!-- Add / Update Sub User Modal -->
<div class="modal fade" id="addSubUserModal" tabindex="-1" aria-labelledby="addSubUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="" method="POST" id="subUserForm">
        <div class="modal-header">
          <h3 class="modal-title" id="addSubUserModalLabel" style="color:#308e87;">Add New Sub User</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body row g-3">
          <input type="hidden" name="id" id="user_id"> <!-- Hidden for update -->

          <div class="col-md-6">
            <label for="uid" class="form-label">UID</label>
            <input type="text" class="form-control" id="uid" name="uid" required value="<?= $_GET['uid']?>">
          </div>

          <div class="col-md-6">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>

          <div class="col-md-6">
            <label for="bod" class="form-label">Date of Birth</label>
            <input type="date" class="form-control" id="bod" name="bod" required>
          </div>

          <div class="col-md-6">
            <label for="age" class="form-label">Age</label>
            <input type="number" class="form-control" id="age" name="age" required>
          </div>

          <div class="col-md-6">
            <label for="gender" class="form-label">Gender</label>
            <select class="form-select" id="gender" name="gender" required>
              <option value="" disabled selected>Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="col-md-6">
            <label for="pin_code" class="form-label">Pin Code</label>
            <input type="text" class="form-control" id="pin_code" name="pin_code" required>
          </div>

          <div class="col-md-12">
            <label for="address" class="form-label">Address</label>
            <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
          </div>

          <div class="col-md-6">
            <label for="adhar_id" class="form-label">Aadhar ID</label>
            <input type="text" class="form-control" id="adhar_id" name="adhar_id" required>
          </div>

          <div class="col-md-6">
            <label for="relationship" class="form-label">Relationship</label>
            <input type="text" class="form-control" id="relationship" name="relationship" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" name="ins" id="modalSubmitBtn" class="btn" style="background-color: #308e87; color: white;">Save User</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script>
function openAddModal() {
  document.getElementById("subUserForm").reset();
  document.getElementById("addSubUserModalLabel").innerText = "Add New Sub User";
  document.getElementById("modalSubmitBtn").innerText = "Save User";
  document.getElementById("user_id").value = "";
  let modal = new bootstrap.Modal(document.getElementById('addSubUserModal'));
  modal.show();
}

function editUser(data) {
  document.getElementById("addSubUserModalLabel").innerText = "Update Sub User";
  document.getElementById("modalSubmitBtn").innerText = "Update User";

  document.getElementById("user_id").value = data.id;
  document.getElementById("uid").value = data.uid;
  document.getElementById("name").value = data.name;
  document.getElementById("bod").value = data.bod;
  document.getElementById("age").value = data.age;
  document.getElementById("gender").value = data.gender;
  document.getElementById("pin_code").value = data.pin_code;
  document.getElementById("address").value = data.address;
  document.getElementById("adhar_id").value = data.adhar_id;
  document.getElementById("relationship").value = data.relationship;

  let modal = new bootstrap.Modal(document.getElementById('addSubUserModal'));
  modal.show();
}
</script>

<!-- update -->

<div class="modal fade" id="addSubUserModal" tabindex="-1" aria-labelledby="addSubUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="" method="POST">
        <div class="modal-header">
          <h3 class="modal-title" id="addSubUserModalLabel" style="color:#308e87;">Add New Sub User</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body row g-3">
          <div class="col-md-6">
            <label for="uid" class="form-label">UID</label>
            <input type="text" class="form-control" id="uid" name="uid" required>
          </div>

          <div class="col-md-6">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>

          <div class="col-md-6">
            <label for="bod" class="form-label">Date of Birth</label>
            <input type="date" class="form-control" id="bod" name="bod" required>
          </div>

          <div class="col-md-6">
            <label for="age" class="form-label">Age</label>
            <input type="number" class="form-control" id="age" name="age" required>
          </div>

          <div class="col-md-6">
            <label for="gender" class="form-label">Gender</label>
            <select class="form-select" id="gender" name="gender" required>
              <option value="" selected disabled>Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="col-md-6">
            <label for="pin_code" class="form-label">Pin Code</label>
            <input type="text" class="form-control" id="pin_code" name="pin_code" required>
          </div>

          <div class="col-md-12">
            <label for="address" class="form-label">Address</label>
            <textarea class="form-control" id="address" name="address" rows="2" required></textarea>
          </div>

          <div class="col-md-6">
            <label for="adhar_id" class="form-label">Aadhar ID</label>
            <input type="text" class="form-control" id="adhar_id" name="adhar_id" required>
          </div>

          <div class="col-md-6">
            <label for="relationship" class="form-label">Relationship</label>
            <input type="text" class="form-control" id="relationship" name="relationship" required>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" name="ins" class="btn" style="background-color: #308e87; color: white;">Save User</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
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

<!-- Mirrored from admin.pixelstrap.net/admiro/template/user-cards.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:21:01 GMT -->
</html>
 