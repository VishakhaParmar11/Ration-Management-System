<?php
include("../code/header.php");




if (isset($_GET['delete'])) {
  $delete_id = intval($_GET['delete']);

  // Optional: delete photo from server
  $photo_sql = "SELECT photo FROM tbl_shopkeepers WHERE shopkeeper_id = $delete_id";
  $photo_result = mysqli_query($conn, $photo_sql);
  if ($photo_row = mysqli_fetch_assoc($photo_result)) {
    $photo_path = 'uploads/shopkeepers/' . $photo_row['photo'];
    if (file_exists($photo_path)) {
      unlink($photo_path); // delete photo file
    }
  }

  // Delete record
  $delete_sql = "DELETE FROM tbl_shopkeepers WHERE shopkeeper_id = $delete_id";
  if (mysqli_query($conn, $delete_sql)) {
    echo "<script>alert('Shopkeeper deleted successfully'); window.location.href='manage_shopkeeper.php';</script>";
    exit;
  } else {
    echo "<script>alert('Error deleting record.');</script>";
  }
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
                    <h3>Manage Shopkeepers List</h3>
                  </div>
                  <div class="table-responsive">
                    <table class="table">
                      <thead>
                        <tr class="border-bottom-secondary border-top-0">
                          <th scope="col">Id</th>

                          <th scope="col">Username</th>
                          <th scope="col">Mobile&nbsp;No</th>
                          <th scope="col">Shop&nbsp;Name</th>
                          <th scope="col">Shop&nbsp;Licence&nbsp;No</th>
                          <th scope="col">Status</th>
                          <th scope="col">Action</th>
                          
                        </tr>
                      </thead>
                      <tbody>

                        <?php

                          $sql = "SELECT `shopkeeper_id`, `branch_id`, `username`, `mobile`, `email`, `address`, `shop_name`, `shop_license_no`, `aadhaar_no`, `pan_no`, `photo`, `status`, `created_at`, `updated_at` FROM `tbl_shopkeepers`";
                            $result = $conn->query($sql);

                            while ($row = mysqli_fetch_assoc($result)) 
                            {
                            $statusBadge = $row['status'] == 'Active' ? 'badge-light-success' : 'badge-light-danger';
                            extract($row);


                        ?>
                        <tr class="border-bottom-success">
                          <th scope="row"><?= $shopkeeper_id; ?></th>
                          <td><img class="img-30 me-2" src="uploads/shopkeepers/<?=htmlspecialchars($row['photo']) ?>" alt="profile"><?= $username; ?></td>
                          <td><?= $mobile; ?></td>
                          <td><?= $shop_name; ?></td>
                          <td><?= $shop_license_no; ?></td>
                          <td><span class="badge badge-light-success"><?= $status; ?></span></td>
                         

                          <td>
                            <div style="display: flex;">
                         
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

                         <button 
  class="btn btn-info btn-sm me-1 view-btn" 
  title="View"
  data-bs-toggle="modal" 
  data-bs-target="#viewModal"
  data-id="<?= $shopkeeper_id; ?>"
  data-username="<?= htmlspecialchars($username); ?>"
  data-mobile="<?= htmlspecialchars($mobile); ?>"
  data-email="<?= htmlspecialchars($email); ?>"
  data-address="<?= htmlspecialchars($address); ?>"
  data-shopname="<?= htmlspecialchars($shop_name); ?>"
  data-license="<?= htmlspecialchars($shop_license_no); ?>"
  data-aadhaar="<?= htmlspecialchars($aadhaar_no); ?>"
  data-pan="<?= htmlspecialchars($pan_no); ?>"
  data-photo="uploads/shopkeepers/<?= htmlspecialchars($photo); ?>"
  data-status="<?= htmlspecialchars($status); ?>"
>
  <i class="bi bi-eye"></i>
</button>







                            <a href="add_shopkeeper.php?id=<?= $shopkeeper_id ?>" class="btn btn-warning btn-sm me-1" title="Edit">
                               <i class="bi bi-pencil-square"></i>
                            </a>
                         

<a href="manage_shopkeeper.php?delete=<?= $shopkeeper_id; ?>" 
   class="btn btn-danger btn-sm" 
   title="Delete" 
   onclick="return confirm('Are you sure you want to delete this shopkeeper?');">
   <i class="bi bi-trash"></i>
</a>


                            </div>
                          </td>

                        </tr>
                    <?php  }
                    ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>



<!-- Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewModalLabel">Shopkeeper Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body row">
        <div class="col-md-4 text-center">
          <img id="viewPhoto" src="" class="img-fluid rounded" alt="Photo">
        </div>
        <div class="col-md-8">
          <p><strong>Username:</strong> <span id="viewUsername"></span></p>
          <p><strong>Mobile:</strong> <span id="viewMobile"></span></p>
          <p><strong>Email:</strong> <span id="viewEmail"></span></p>
          <p><strong>Shop Name:</strong> <span id="viewShopname"></span></p>
          <p><strong>Shop License No:</strong> <span id="viewLicense"></span></p>
          <p><strong>Aadhaar No:</strong> <span id="viewAadhaar"></span></p>
          <p><strong>PAN No:</strong> <span id="viewPan"></span></p>
          <p><strong>Status:</strong> <span id="viewStatus" class="badge"></span></p>
          <p><strong>Address:</strong> <span id="viewAddress"></span></p>
        </div>
      </div>
    </div>
  </div>
</div>



              
          <!-- Container-fluid starts-->
        </div>
        <!-- <footer class="footer"> 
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

<!-- Mirrored from admin.pixelstrap.net/admiro/template/basic-table.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:22:23 GMT -->
</html>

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
