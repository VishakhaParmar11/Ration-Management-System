<?php 
include("../code/header.php");

?>


          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="row"> 
              <div class="col-sm-12"> 
                <div class="card"> 
                  <div class="card-body">
                    <div class="list-product-header">
                      <div> 
                        <div><a data-bs-toggle="collapse" href="#collapseProduct" role="button" aria-expanded="false" aria-controls="collapseProduct"></a></div><a class="btn btn-primary" href="add-products.html"><i class="fa-solid fa-plus"></i>Add Product</a>
                      </div>
                      <!-- <div class="collapse" id="collapseProduct">
                        <div class="card card-body list-product-body">
                          <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-sm-2 row-cols-2 g-3"> 
                            <div class="col"> 
                              <select class="form-select" aria-label="Default select example">
                                <option selected="">Choose Product</option>
                                <option value="1">Apple iphone 13 Pro</option>
                                <option value="2">Wood Chair</option>
                                <option value="3">M185 Compact Wireless Mouse</option>
                              </select>
                            </div>
                            <div class="col"> 
                              <select class="form-select" aria-label="Default select example">
                                <option selected="">Choose Category</option>
                                <option value="1">Furniture</option>
                                <option value="2">Smart Gadgets</option>
                                <option value="3">Electrics</option>
                              </select>
                            </div>
                            <div class="col"> 
                              <select class="form-select" aria-label="Default select example">
                                <option selected="">Choose Sub Category</option>
                                <option value="1">Smart Phones</option>
                                <option value="2">Smart Watches</option>
                                <option value="3">Wireless headphone</option>
                              </select>
                            </div>
                            <div class="col"> 
                              <select class="form-select" aria-label="Default select example">
                                <option selected="">Status</option>
                                <option value="1">Sold Out </option>
                                <option value="2">In Stock</option>
                                <option value="3">Pre Order</option>
                                <option value="4">Limited Stock </option>
                              </select>
                            </div>
                            <div class="col"> 
                              <select class="form-select" aria-label="Default select example">
                                <option selected="">Price</option>
                                <option value="1">56000.00</option>
                                <option value="2">19000.00</option>
                                <option value="3">10000.00</option>
                                <option value="3">15000.00</option>
                                <option value="3">99000.00</option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div> -->
                    </div>
                    <div class="list-product">
                      <table class="table" id="project-status">
                        <thead> 
                          <tr> 
                            <th>
                              <div class="form-check"> 
                                <input class="form-check-input checkbox-primary" type="checkbox"/>
                              </div>
                            </th>
                            <th> <span class="f-light f-w-600" style="right : -9px; position: relative;">Item Name</span></th>
                            <th> <span style="right : 15px; position: relative;" class="f-light f-w-600">Category</span></th>
                            <th> <span class="f-light f-w-600" style="right : -15px; position: relative;">Unit</span></th>
                            <th> <span class="f-light f-w-600" style="right :1px; position: relative;">Quantity</span></th>
                            <th> <span class="f-light f-w-600" style="right : 18px; position: relative;">Price_Per_Unit</span></th>
                            <th> <span class="f-light f-w-600" style="right : 18px; position: relative;">Stock</span></th>
                            <th> <span class="f-light f-w-600">Branch ID</span></th>
                            <th> <span class="f-light f-w-600">Action</span></th>
                          </tr>
                        </thead>
                        <tbody> 
                          
<?php 
$sql = "SELECT 
            item_id, 
            item_name, 
            category, 
            unit, 
            quantity, 
            price_per_unit, 
            added_date, 
            brance_id, 
            is_active,
            stock 
        FROM tbl_branch_ration_item";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    extract($row);

    // 🔹 Map ration items to Font Awesome icons
    $icons = [
        "Rice"       => "fa-bowl-rice",      // 🍚 Rice
        "Wheat"      => "fa-bread-slice",    // 🍞 Wheat
        "Sugar"      => "fa-cube",           // 🧊 Sugar cube
        "Oil"        => "fa-oil-can",        // 🛢️ Oil can
        "Edible Oil" => "fa-oil-can",
        "Dal"        => "fa-seedling",       // 🌱 Dal/pulses
        "Salt"       => "fa-cube",         // 🧂 Salt shaker
        "Kerosene"   => "fa-gas-pump",       // ⛽ Kerosene
        "Tea"        => "fa-mug-hot",        // ☕ Tea
        "Jaggery"    => "fa-candy-cane"      // 🍬 Sweet
    ];

    // Default FA icon if not found
    $item_icon = isset($icons[$item_name]) ? $icons[$item_name] : "fa-box";
  
?>
<tr class="product-removes">
    <td></td>
    <td> 
        <div class="product-names d-flex align-items-center gap-2">
            <i class="fa-solid <?= $item_icon ?> fa-lg text-primary"></i>
            <p><?= $item_name ?></p>
        </div>
    </td>
    <td><p class="f-light"><?= $category; ?></p></td>
    <td><p class="f-light"><?= $unit ?></p></td>
    <td><p class="f-light"><?= $quantity ?></p></td>
    <td><p class="f-light"><?= $price_per_unit ?></p></td>
    <td><span><?= $stock ?></span></td>
    <td>
        <div class="rating">
            <i class="fa-solid fa-star font-warning"></i>
            <i class="fa-solid fa-star font-warning"></i>
            <i class="fa-solid fa-star font-warning"></i>
            <i class="fa-solid fa-star font-warning"></i>
            <i class="fa-solid fa-star font-light"></i>
        </div>
    </td>
    <td>
        <div class="product-action d-flex gap-2">
            <a href="add_ration_item.php?item_id=<?= $item_id; ?>" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-edit"></i>
            </a>
            <a href="delete-ration_item.php?item_id=<?= $item_id; ?>" 
               class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Are you sure you want to delete this item?');">
               <i class="fas fa-trash-alt"></i>
            </a>
        </div>
    </td>
</tr>
<?php } ?>

<!-- Font Awesome CDN -->

                          <?php ?>



                                                  </tbody>
                      </table>
                    </div>
                  </div>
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
    <!-- datatables-->
    <script src="../assets/js/js-datatables/simple-datatables%40latest.js"></script>
    <!-- custom_list_product-->
    <script src="../assets/js/custom-list-product.js"></script>
    <!-- theme_customizer-->
    <script src="../assets/js/theme-customizer/customizer.js"></script>
    <!-- custom script -->
    <script src="../assets/js/script.js"></script>
  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/list-products.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:20:40 GMT -->
</html>