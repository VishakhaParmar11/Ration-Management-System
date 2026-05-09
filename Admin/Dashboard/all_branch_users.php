<?php

include("../code/header.php");

 $id=$_GET['id'];
 $uid=$_GET['uid'];

 //$_SESSION['uid']=$_GET['uid'];

?>



          
         <div class="container-fluid">
  <div class="row">

<?php
// ✅ Assume current branch_id is stored in session
$branch_id = $_SESSION['branch_id'] ?? 0;

$sql = "SELECT id, name, bod, age, gender, address, pin_code, adhar_id, ration_number, 
               date, otp, gmail, type, branch_id 
        FROM tbl_branch_users 
        WHERE branch_id = $branch_id";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    extract($row);
?>
    <div class="col-xl-4 col-sm-6 col-xxl-3 col-ed-4 box-col-4">
      <div class="card social-profile">
        <div class="card-body">
          <div class="social-img-wrap"> 
            <div class="social-img"><img src="uploads/users.png" alt="profile"/></div>
          </div>
          <div class="social-details">
            <h5 class="mb-1"><?= $name; ?></h5>
            <span class="f-light">Aadhar: <?= $adhar_id; ?></span><br>
            <span class="f-light">Ration No: <?= $ration_number; ?></span>
            <ul class="card-social"><?= $address; ?> (<?= $pin_code; ?>)</ul>
            <ul class="social-follow"> 
              <li><h5 class="mb-0">Age</h5><span><?= $age; ?></span></li>
              <li><h5 class="mb-0">Gender</h5><span><?= $gender; ?></span></li>
              <li><h5 class="mb-0">DOB</h5><span style="font-size:12px;"><?= $bod; ?></span></li>
            </ul>
            <div class="d-flex justify-content-between mt-3">
            <a href="branch_subusers.php?uid=<?= $id ?>" class="btn btn-sm btn-outline-primary">View</a>
         
            </div>
          </div>
        </div>
      </div>
    </div>
<?php
}
?>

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

