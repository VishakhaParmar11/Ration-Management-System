
<?php
include("../code/header.php");


// You can use session or GET for ID. For now, static value.
$branch_id = $_SESSION['branch_id'] ; // Example: $_GET['branch_id'];

$query = "SELECT * FROM tbl_branch WHERE branch_id = $branch_id";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
} else {
    echo "No branch data found.";
    exit;
}
?>



<?php
// Assuming $conn is your database connection and $branch_id is set
if (isset($_POST['update_profile'])) {
    
    // 1. Sanitize text inputs
    $title    = mysqli_real_escape_string($conn, $_POST['branch_title']);
    $user     = mysqli_real_escape_string($conn, $_POST['username']);
    $state    = mysqli_real_escape_string($conn, $_POST['branch_state']);
    $district = mysqli_real_escape_string($conn, $_POST['branch_district']);
    $city     = mysqli_real_escape_string($conn, $_POST['branch_city']);
    $pin      = mysqli_real_escape_string($conn, $_POST['branch_pin']);
    
    // 2. Handle File Upload
    $profile_image = $row['profile_image']; // Keep existing image by default
    
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $upload_dir = "uploads/";
        
        // Ensure folder exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = $_FILES['profile_pic']['name'];
        $file_ext  = pathinfo($file_name, PATHINFO_EXTENSION);
        
        // Create a unique name to avoid overwriting (e.g., branch_1_1712850000.jpg)
        $new_file_name = "branch_" . $branch_id . "_" . time() . "." . $file_ext;
        $target_path = $upload_dir . $new_file_name;

        // Move the file
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_path)) {
            $profile_image = $new_file_name;
        }
    }

    // 3. Update Database
    $update_query = "UPDATE tbl_branch SET 
                    branch_title = '$title', 
                    username = '$user', 
                    branch_state = '$state', 
                    branch_district = '$district', 
                    branch_city = '$city', 
                    branch_pin = '$pin',
                    profile_image = '$profile_image'
                    WHERE branch_id = '$branch_id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='edit-profile.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="edit-profile">
              <div class="row">
                <div class="col-xl-4">
                  <div class="card">
                    <div class="card-header card-no-border pb-0">
                      <h3 class="card-title mb-0">My Profile</h3>
                      <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                    </div>
                    <div class="card-body">
                   
<form method="POST">
    <div class="row mb-2">
        <div class="profile-title">
            <div class="d-flex gap-3">
                <?php 
                    // Display from uploads/ folder
                    $display_img = !empty($row['profile_image']) ? "uploads/".$row['profile_image'] : "../assets/images/user/7.jpg";
                ?>
                <img class="img-70 rounded-circle" alt="Profile" src="<?= $display_img ?>"/>
                <div class="flex-grow-1">
                    <h3 class="mb-1"><?= htmlspecialchars($row['branch_title']) ?></h3>
                    <p>BRANCH MANAGER</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <h6 class="form-label">Branch Address</h6>
        <textarea class="form-control" name="branch_address" rows="5"><?= htmlspecialchars($row['branch_address']) ?></textarea>
    </div>

    <div class="form-footer d-flex gap-2">
        <button type="submit" name="update_address_only" class="btn btn-primary" style="background-color: #308e87; border: none;">
            Update Address
        </button>
        <?php  ?>

        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
            Change Password
        </button>
    </div>
</form>

<?php
// Handle Sidebar Address Update
if (isset($_POST['update_address_only'])) {
    $new_address = mysqli_real_escape_string($conn, $_POST['branch_address']);
    
    // Using the $branch_id established at the top of your script
    $sql = "UPDATE tbl_branch SET branch_address = '$new_address' WHERE branch_id = '$branch_id'";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Address updated successfully!'); window.location.href='edit-profile.php';</script>";
    } else {
        echo "<script>alert('Error updating address: " . mysqli_error($conn) . "');</script>";
    }
}
?>



                    </div>
                  </div>
                </div>
                <div class="col-xl-8">
                  
                 <form class="card" method="POST" enctype="multipart/form-data">
    <div class="card-header card-no-border pb-0">
        <h3 class="card-title mb-0">Edit Profile</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-5">
                <div class="mb-3">
                    <label class="form-label">Branch Title</label>
                    <input class="form-control" type="text" name="branch_title" style="width: 282px;" value="<?= htmlspecialchars($row['branch_title']) ?>">
                </div>
            </div>
            <div class="col-sm-6 col-md-4">
                <div class="mb-3">
                    <label class="form-label" style="margin-left: 56px;">Username or Gmail</label>
                    <input class="form-control" type="text" name="username" style="width: 286px;margin-left: 50px;" value="<?= htmlspecialchars($row['username']) ?>">
                </div>
            </div>
            <div class="col-sm-6 col-md-6">
                <div class="mb-3">
                    <label class="form-label">State</label>
                    <input class="form-control" type="text" name="branch_state" value="<?= htmlspecialchars($row['branch_state']) ?>"/>
                </div>
            </div>
            <div class="col-sm-6 col-md-6">
                <div class="mb-3">
                    <label class="form-label">District</label>
                    <input class="form-control" type="text" name="branch_district" value="<?= htmlspecialchars($row['branch_district']) ?>"/>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">City</label>
                    <input class="form-control" type="text" name="branch_city" value="<?= htmlspecialchars($row['branch_city']) ?>"/>
                </div>
            </div>
            <div class="col-sm-6 col-md-6">
                <div class="mb-3">
                    <label class="form-label">Postal Code</label>
                    <input class="form-control" type="number" name="branch_pin" value="<?= htmlspecialchars($row['branch_pin']) ?>"/>
                </div>
            </div>
            <div class="col-sm-6 col-md-12">
                <label class="form-label">Change Profile Picture</label>
                <input type="file" class="form-control" name="profile_pic" accept="image/*">
            </div>
        </div>
    </div>
    <div class="card-footer text-end">
        <button class="btn btn-primary" name="update_profile" type="submit">Update Profile</button>
    </div>
</form>
                </div>





                <div class="col-md-12">
                  <div class="card">
                    <div class="card-header card-no-border pb-0">
                      <h3 class="card-title mb-0">Registered Branch Users</h3>
                      <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                      <!-- Add User Button -->
                      <button class="btn mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal" style="position: relative; left: 810px; top: -20px; background-color: #308e87; color: white;">
                         Add User
                      </button>
                    </div>

                  
                    
                    <div class="table-responsive theme-scrollbar add-project">
                      <table class="table card-table table-vcenter text-nowrap">
                        <thead>
                          <tr>
                            <th>Username</th>
                            <th>Ration Number</th>
                            <th>Total Members</th>
                            <th>Register Date</th>
                            <th>Pincode</th>
                          </tr>
                        </thead>
                        <tbody>



<?php 

$branch_id = $_SESSION['branch_id']; // Logged in branch

$sql = "SELECT id, name, bod, age, gender, address, pin_code, adhar_id, ration_number, date 
        FROM tbl_branch_users 
        WHERE branch_id = '$branch_id'";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
extract($row);

// ✅ Count sub-users for this user
    $count_sql = "SELECT COUNT(*) AS total FROM tbl_branch_sub_users WHERE uid = '$id'";
    $count_res = mysqli_query($conn, $count_sql);
    $count_row = mysqli_fetch_assoc($count_res);
    $total_members = $count_row['total'] + 1; // +1 for the main user


 ?>

                         
                          <tr>
                            <td><a class="text-inherit" href="#"><?= $name; ?></a></td>
                            <td><?= $ration_number; ?></td>
                            <td><span class="status-icon"><?= $total_members;; ?></span></td>
                            <td><?= $date; ?></td>
                            <td><?= $pin_code; ?></td>
                            <td class="text-end"><a class="icon" href="javascript:void(0)"></a><a class="btn btn-primary btn-sm" href="branch_subusers.php?uid=<?= $id ?>"><i class="fa-solid fa-link"></i> View</a>
                            <a class="icon" href="javascript:void(0)"></a><a class="btn btn-danger btn-sm" href="javascript:void(0)"><i class="fa-solid fa-trash"></i> Delete</a></td>

                          </tr>

<?php } ?>

                        </tbody>
                      </table>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


        <!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 shadow-lg">
      <div class="modal-header text-white" style="background-color:#308e87;">
        <h5 class="modal-title" id="addUserModalLabel">Add New Branch User</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form method="POST">
        <div class="modal-body">
          <div class="row g-3">
            
            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input type="text" class="form-control" name="name" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Date of Birth</label>
              <input type="date" class="form-control" name="bod" required>
            </div>

            <div class="col-md-4">
              <label class="form-label">Age</label>
              <input type="number" class="form-control" name="age" required>
            </div>

            <div class="col-md-4">
              <label class="form-label">Gender</label>
              <select class="form-control" name="gender" required>
                <option value="">--Select--</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Pincode</label>
              <input type="number" class="form-control" name="pin_code" required>
            </div>

            <div class="col-md-12">
              <label class="form-label">Address</label>
              <textarea class="form-control" name="address" rows="2" required></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label">Aadhar ID</label>
              <input type="text" class="form-control" name="adhar_id" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Ration Number</label>
              <input type="text" class="form-control" name="ration_number" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Gmail</label>
              <input type="email" class="form-control" name="gmail" required>
            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button type="submit"name="add_user" class="btn btn-primary w-100">Add User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php


if (isset($_POST['add_user'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $bod = $_POST['bod'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $pin_code = $_POST['pin_code'];
    $adhar_id = $_POST['adhar_id'];
    $ration_number = $_POST['ration_number'];
    $gmail = $_POST['gmail'];
    $type = $_POST['type'];
    $date = date("Y-m-d");
    $branch_id=$_SESSION['branch_id'];

    $sql = "INSERT INTO tbl_branch_users 
        (name, bod, age, gender, address, pin_code, adhar_id, ration_number, date, gmail, otp, type,branch_id) 
        VALUES 
        ('$name', '$bod', '$age', '$gender', '$address', '$pin_code', '$adhar_id', '$ration_number', '$date', '$gmail', '', '$type',$branch_id)";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('User added successfully!'); window.location.href='edit-profile.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>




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


<!-- Change Password Button -->


<!-- Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow-lg">
      <div class="modal-header text-white rounded-top-4" style="background-color:#308e87;">
        <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

     












<!-- Gmail Input -->
<form class="mb-3" id="otpForm" method="POST" action="send_otp.php">
  <label for="gmail" class="form-label">Gmail Address</label>
  <div class="input-group">
    <input type="email" class="form-control" id="gmail" name="gmail" placeholder="example@gmail.com" required>
    <button type="submit" class="btn btn-outline-primary" name="otp" id="sendOtpBtn">Send OTP</button>
  </div>
  <div class="form-text text-muted">We'll send a 6-digit OTP to your Gmail address.</div>
</form>

<!-- OTP Input and Password Fields -->
<div id="otpSection" style="display: none;">
  <form class="mb-3" method="POST" action="your-password-change-handler.php">
    <label class="form-label">Enter OTP</label>
    <div class="d-flex gap-2 justify-content-between">
      <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
      <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
      <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
      <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
      <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
      <input type="text" class="form-control text-center otp-input" maxlength="1" name="otp[]" required>
    </div>
    <div class="form-text text-danger mt-1">Do not share this OTP with anyone.</div>

    <div class="mb-3 mt-3">
      <label for="newPassword" class="form-label">New Password</label>
      <input type="password" class="form-control" id="newPassword" name="new_password" placeholder="Enter new password" required>
    </div>

    <div class="mb-3">
      <label for="confirmPassword" class="form-label">Confirm Password</label>
      <input type="password" class="form-control" id="confirmPassword" name="confirm_password" placeholder="Re-enter new password" required>
    </div>

    <div class="modal-footer">
      <button type="submit" class="btn btn-primary w-100">Submit</button>
    </div>
  </form>
</div>



















    </div>
  </div>
</div>

<script>
  // document.getElementById('sendOtpBtn').addEventListener('click', function () {
   
  //   const gmail = document.getElementById('gmail').value.trim();

  //   if (!gmail) {
  //     alert('Please enter a valid Gmail address.');
  //     return;
  //   }

  //   // Send OTP logic (example using fetch)
  //   fetch('send_otp.php', {
  //     method: 'POST',
  //     headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
  //     body: 'gmail=' + encodeURIComponent(gmail)
  //   })
  //   .then(res => res.text())
  //   .then(data => {
  //     alert(data); // Show success or error message
  //   })
  //   .catch(err => {
  //     alert('Error sending OTP.');
  //     console.error(err);
  //   });
  // });






  const otpInputs = document.querySelectorAll(".otp-input");
  otpInputs.forEach((input, index) => {
    input.addEventListener("keyup", (e) => {
      if (e.key >= 0 && e.key <= 9) {
        if (index < otpInputs.length - 1) {
          otpInputs[index + 1].focus();
        }
      } else if (e.key === "Backspace" && index > 0) {
        otpInputs[index - 1].focus();
      }
    });
  });
</script>


<!-- Bootstrap JS (Make sure to include these if not already added) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


  
  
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

<?php include("../code/footer.php"); ?>
