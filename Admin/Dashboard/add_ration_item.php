<?php 
include("../code/header.php");

// include("../../code/connection.php");?>
     
          <!-- Container-fluid starts-->
          <div class="container-fluid">
           
<!-- App -->

<!-- Bootstrap CSS -->


<!-- HTML + Bootstrap Form -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Ration Item Form</title>
  <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
  <style>
    body {
      background: #e3f2fd;
      font-family: 'Segoe UI', sans-serif;
    }
    .custom-card {
      max-width: 700px;
      margin: 60px auto;
      background: #ffffff;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }
    .card-header-custom {
      background: #308e87;
      color: #fff;
      padding: 25px;
      text-align: center;
    }
    .form-label {
      font-weight: 500;
    }
    .form-control, .form-select {
      border-radius: 10px;
    }
    .form-check-input {
      cursor: pointer;
    }
    .btn-submit {
      background: #308e87;
      color: white;
      border-radius: 10px;
      padding: 10px 25px;
    }
    .btn-submit:hover {
      background: #308e87;
      color: white;
    }
  </style>
</head>
<body>


<?php

$_SESSION['branch_id'];

// Initialize variables
$item_id = '';
$item_name = '';
$category = '';
$unit = '';
$quantity = '';
$price_per_unit = '';
$added_date = '';
$branch_id = '';
$is_active = 1;
$stock ='';

// Check if editing (item_id in URL)
if (isset($_GET['item_id']) && !empty($_GET['item_id'])) {
    $item_id = $_GET['item_id'];
    $query = "SELECT * FROM tbl_branch_ration_item WHERE item_id = $item_id";
    $result = mysqli_query($conn, $query);
    if ($row = mysqli_fetch_assoc($result)) {
        $item_name = $row['item_name'];
        $category = $row['category'];
        $unit = $row['unit'];
        $stock=$row['stock'];
        $quantity = $row['quantity'];
        $price_per_unit = $row['price_per_unit'];
        $added_date = $row['added_date'];
        $branch_id = $row['brance_id'];
        $is_active = $row['is_active'];
    }
}

// Handle Insert or Update
if (isset($_POST['ins'])) {
    $item_name = $_POST['item_name'];
    $category = $_POST['category'];
    $unit = $_POST['unit'];
    $quantity = $_POST['quantity'];
    $price_per_unit = $_POST['price_per_unit'];
    $added_date = $_POST['added_date'];
    $branch_id = $_POST['branch_id'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);

    if (!empty($_POST['item_id'])) {
        // UPDATE
        $item_id = $_POST['item_id'];
        $sql = "UPDATE tbl_branch_ration_item SET 
            item_name = '$item_name',
            category = '$category',
            unit = '$unit',
            quantity = '$quantity',
            price_per_unit = '$price_per_unit',
            added_date = '$added_date',
            brance_id = '$branch_id',
            is_active = '$is_active',
            stock = '$stock'
        WHERE item_id = $item_id";


        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Record updated successfully'); window.location='manage_ration_item.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }

    } else {
        // INSERT
        $sql = "INSERT INTO tbl_branch_ration_item 
            (item_name, category, unit, quantity, price_per_unit, added_date, brance_id, is_active, stock)
        VALUES 
            ('$item_name', '$category', '$unit', '$quantity', '$price_per_unit', '$added_date', '$branch_id', '$is_active', '$stock')";


        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Successfully Inserted'); window.location='manage_ration_item.php';</script>";
        } else {
            echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>


  <div class="card custom-card" style="top: -60px;">
    <div class="card-header-custom">
      <h4><?= empty($item_id) ? 'Add' : 'Update'; ?> Ration Item</h4>
    </div>
    <div class="card-body p-4">
  

<!-- HTML Form -->
<form action="" method="post">
  <input type="hidden" name="item_id" value="<?= $item_id; ?>">

  <div class="row mb-3">
    <div class="col-md-6">
      <label class="form-label">Item Name</label>
      <input type="text" name="item_name" class="form-control" value="<?= $item_name; ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Category</label>
      <input type="text" name="category" class="form-control" value="<?= $category; ?>" required>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label class="form-label">Unit</label>
      <select name="unit" class="form-select" required>
        <option value="">Select Unit</option>
        <option value="kg" <?= $unit == 'kg' ? 'selected' : '' ?>>Kg</option>
        <option value="g" <?= $unit == 'g' ? 'selected' : '' ?>>Gram</option>
        <option value="litre" <?= $unit == 'litre' ? 'selected' : '' ?>>Litre</option>
        <option value="pcs" <?= $unit == 'pcs' ? 'selected' : '' ?>>Pieces</option>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Quantity</label>
      <input type="number" name="quantity" class="form-control" value="<?= $quantity; ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Price per Unit</label>
      <input type="number" step="0.01" name="price_per_unit" class="form-control" value="<?= $price_per_unit; ?>" required>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label class="form-label">Added Date</label>
      <input type="date" name="added_date" min="<?= date("Y-m-d"); ?>" class="form-control" value="<?= date("Y-m-d"); ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Branch ID</label>
      <input type="text" name="branch_id" class="form-control" value="<?= $_SESSION['branch_id']; ?>" required>
    </div>
    <div class="col-md-4">
  <label class="form-label">Available Stock</label>
  <input type="number" name="stock" class="form-control" value="<?= $stock; ?>" min="0" required>
</div>

  </div>


  <div class="form-check form-switch mb-4">
    <input class="form-check-input" type="checkbox" name="is_active" id="isActiveSwitch" <?= $is_active ? 'checked' : ''; ?>>
    <label class="form-check-label" for="isActiveSwitch">Is Active</label>
  </div>

  <div class="text-end">
    <button type="submit" name="ins" class="btn btn-submit"><?= empty($item_id) ? 'Submit' : 'Update'; ?></button>
  </div>
</form>

    </div>
  </div>

</body>
</html>

<!-- end -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



            <div class="modal fade modal-bookmark" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h3 class="modal-title" id="exampleModalLabel">Add Task</h3>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <form class="form-bookmark needs-validation" id="bookmark-form" novalidate="">
                      <div class="row">
                        <div class="mb-3 mt-0 col-md-12">
                          <label for="task-title">Task Title</label>
                          <input class="form-control" id="task-title" type="text" required="" autocomplete="off"/>
                        </div>
                        <div class="mb-3 mt-0 col-md-12">
                          <label for="sub-task">Sub task</label>
                          <input class="form-control" id="sub-task" type="text" required="" autocomplete="off"/>
                        </div>
                        <div class="mb-3 mt-0 col-md-12">
                          <div class="d-flex date-details">
                            <div class="d-inline-block">
                              <label class="d-block mb-0" for="chk-ani">
                                <input class="checkbox_animated" id="chk-ani" type="checkbox"/>Remind on
                              </label>
                            </div>
                            <div class="d-inline-block">
                              <input class="datepicker-here form-control" type="text" data-language="en" placeholder="Date"/>
                            </div>
                            <div class="d-inline-block">
                              <select class="form-control">
                                <option>7:00 am</option>
                                <option>7:30 am</option>
                                <option>8:00 am</option>
                                <option>8:30 am</option>
                                <option>9:00 am</option>
                                <option>9:30 am</option>
                                <option>10:00 am</option>
                                <option>10:30 am</option>
                                <option>11:00 am</option>
                                <option>11:30 am</option>
                                <option>12:00 pm</option>
                                <option>12:30 pm</option>
                                <option>1:00 pm</option>
                                <option>2:00 pm</option>
                                <option>3:00 pm</option>
                                <option>4:00 pm</option>
                                <option>5:00 pm</option>
                                <option>6:00 pm</option>
                              </select>
                            </div>
                            <div class="d-inline-block">
                              <label class="d-block mb-0" for="chk-ani1">
                                <input class="checkbox_animated" id="chk-ani1" type="checkbox"/>Notification
                              </label>
                            </div>
                            <div class="d-inline-block">
                              <label class="d-block mb-0" for="chk-ani2">
                                <input class="checkbox_animated" id="chk-ani2" type="checkbox"/>Mail
                              </label>
                            </div>
                          </div>
                        </div>
                        <div class="mb-3 mt-0 col-md-6">
                          <select class="js-example-basic-single">
                            <option value="task">My Task</option>
                          </select>
                        </div>
                        <div class="mb-3 mt-0 col-md-6">
                          <select class="js-example-disabled-results" id="bm-collection">
                            <option value="general">General</option>
                          </select>
                        </div>
                        <div class="mb-3 col-md-12 my-0">
                          <textarea class="form-control" required="" autocomplete="off">  </textarea>
                        </div>
                      </div>
                      <input id="index_var" type="hidden" value="6"/>
                      <button class="btn btn-secondary" id="Bookmark" onclick="submitBookMark()" type="submit">Save</button>
                      <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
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
    <!--print-->
    <script src="../assets/js/print.js"></script>
    <!-- select2-->
    <script src="../assets/js/select2/select2.full.min.js"></script>
    <!-- page_select2-->
    <script src="../assets/js/select2/select2-custom.js"></script>
    <!-- form_validation_custom-->
    <script src="../assets/js/form-validation-custom.js"></script>
    <!-- scrollbar-->
    <script src="../assets/js/scrollbar/simplebar.js"></script>
    <script src="../assets/js/scrollbar/custom.js"></script>
    <!-- slick-->
    <script src="../assets/js/slick/slick.min.js"></script>
    <script src="../assets/js/slick/slick.js"></script>
    <!-- form validation -->
    <script src="../assets/js/form-validation-custom.js"></script>
    <!-- date picker-->
    <script src="../assets/js/datepicker/date-picker/datepicker.js"></script>
    <script src="../assets/js/datepicker/date-picker/datepicker.en.js"></script>
    <script src="../assets/js/datepicker/date-picker/datepicker.custom.js"></script>
    <!-- theme_customizer-->
    <script src="../assets/js/theme-customizer/customizer.js"></script>
    <!-- custom script -->
    <script src="../assets/js/script.js"></script>
  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/task.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:21:06 GMT -->
</html>