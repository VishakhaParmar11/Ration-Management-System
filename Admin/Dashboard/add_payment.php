<?php
include("../code/header.php");
include("../code/connection.php"); // ensure $conn or $con is available

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id    = $_POST['user_id'];
    $branch_id  = $_POST['branch_id'];
    $gmail      = $_POST['gmail'];
    $mobile     = $_POST['mobile'];
    $item_list  = $_POST['item_list'];  // selected item names
    $amount     = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_date   = $_POST['payment_date'];
    $remarks    = $_POST['remarks'];

    $insert = "INSERT INTO tbl_payment_history 
               (user_id, gmail, mobile, item_list, remark, price, date, branch_id)
               VALUES ('$user_id', '$gmail', '$mobile', '$item_list', '$remarks', '$amount', '$payment_date', '$branch_id')";

    if (mysqli_query($conn, $insert)) {
        echo "<script>alert('Payment added successfully');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch users
$users = mysqli_query($conn, "SELECT id, name FROM tbl_branch_users");

// Fetch branches
$branches = mysqli_query($conn, "SELECT branch_id, branch_title FROM tbl_branch");
?>

<style>
    body { background: #f8f9fa; }
    .card { border-radius: 15px; box-shadow: 0 6px 20px rgba(0,0,0,0.1); }
    .card-header { border-radius: 15px 15px 0 0; }
    .form-label i { margin-right: 6px; color: #308e87; }
    .item-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 15px; }
    .item-card { background: #fff; border: 1px solid #ddd; padding: 12px 15px; border-radius: 12px; 
                 display: flex; justify-content: space-between; align-items: center; transition: all .3s ease; }
    .item-card:hover { border-color: #308e87; box-shadow: 0 4px 12px rgba(48,142,135,.2); }
    .total-box { background: #eaf5f4; border-radius: 12px; padding: 15px; text-align: right; font-size: 18px; font-weight: bold; color: #308e87; }
    .btn-success { border-radius: 10px; padding: 10px 25px; font-size: 16px; }
</style>

<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-header bg-gradient" style="background:#308e87; color:white;">
            <h5 class="mb-0"><i class="fa fa-credit-card"></i> Add Payment</h5>
        </div>

        <form method="post">
            <div class="card-body row g-4">

                <div class="col-md-6">
                    <label for="user_id" class="form-label"><i class="fa fa-user"></i> Select User</label>
                    <select name="user_id" class="form-select" required>
                        <option value="">-- Select User --</option>
                        <?php while($u = mysqli_fetch_assoc($users)) { ?>
                            <option value="<?= $u['id'] ?>"><?= $u['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="branch_id" class="form-label"><i class="fa fa-building"></i> Select Branch</label>
                    <select name="branch_id" class="form-select" required>
                        <option value="">-- Select Branch --</option>
                        <?php while($b = mysqli_fetch_assoc($branches)) { ?>
                            <option value="<?= $b['branch_id'] ?>"><?= $b['branch_title'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="gmail" class="form-label"><i class="fa fa-envelope"></i> Gmail</label>
                    <input type="email" name="gmail" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="mobile" class="form-label"><i class="fa fa-phone"></i> Mobile</label>
                    <input type="text" name="mobile" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="amount" class="form-label"><i class="fa fa-rupee-sign"></i> Amount (₹)</label>
                    <input type="number" step="0.01" name="amount" class="form-control" readonly required>
                </div>

                <div class="col-md-6">
                    <label for="payment_method" class="form-label"><i class="fa fa-wallet"></i> Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">-- Select Method --</option>
                        <option value="Cash">Cash</option>
                        <option value="UPI">UPI</option>
                        <option value="Card">Card</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="payment_date" class="form-label"><i class="fa fa-calendar"></i> Payment Date</label>
                    <input type="date" name="payment_date" class="form-control" required value="<?= date('Y-m-d') ?>" min="<?= date("Y-m-d"); ?>">
                </div>

                <div class="col-md-6">
                    <label for="remarks" class="form-label"><i class="fa fa-comment"></i> Remarks (optional)</label>
                    <textarea name="remarks" class="form-control" rows="2"></textarea>
                </div>
            </div>

            <!-- Ration Items -->
            <div class="px-4 pb-3">
                <label class="form-label fw-bold"><i class="fa fa-shopping-basket"></i> Select Ration Items</label>
                <div class="item-list">
                    <?php
                      $sql = "SELECT item_id, item_name, unit, quantity, stock, price_per_unit FROM tbl_branch_ration_item";
                      $result = mysqli_query($conn, $sql);
                      if ($result && mysqli_num_rows($result) > 0):
                        while ($row = mysqli_fetch_assoc($result)):
                          $item_id   = (int)$row['item_id'];
                          $item_name = htmlspecialchars($row['item_name']);
                          $quantity  = htmlspecialchars($row['quantity']);
                          $unit      = htmlspecialchars($row['unit']);
                          $stock     = htmlspecialchars($row['stock']);
                          $price     = (float)$row['price_per_unit'];
                    ?>
                      <div class="item-card">
                        <div>
                          <input class="form-check-input item-checkbox me-2"
                                 type="checkbox"
                                 id="item<?= $item_id ?>"
                                 value="<?= $item_name ?>"
                                 data-price="<?= number_format($price, 2, '.', '') ?>">
                          <label for="item<?= $item_id ?>" class="mb-0">
                            <strong><?= $item_name ?></strong>
                            <small class="text-muted">— <?= $quantity . ' ' . $unit ?> (Stock: <?= $stock ?>)</small>
                          </label>
                        </div>
                        <div class="text-success fw-bold">₹<?= number_format($price, 2) ?></div>
                      </div>
                    <?php
                        endwhile;
                      else:
                        echo "<p class='text-muted'>No ration items found.</p>";
                      endif;
                    ?>
                </div>
            </div>

            <!-- Hidden field for item names -->
            <input type="hidden" name="item_list" id="item_list">

            <!-- Total Section -->
            <div class="px-4 pb-3">
                <div class="total-box" id="totalAmount">Total: ₹0.00</div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-success" style="background:#308e87 !important;">
                    <i class="fa fa-check-circle"></i> Submit Payment
                </button>
            </div>
        </form>
    </div>
</div>

<script>
  const checkboxes = document.querySelectorAll(".item-checkbox");
  const totalBox   = document.getElementById("totalAmount");
  const amountInput = document.querySelector("input[name='amount']");
  const itemListInput = document.getElementById("item_list");

  function updateTotal() {
    let total = 0;
    let selectedItems = [];

    checkboxes.forEach(c => {
      if(c.checked) {
        total += parseFloat(c.dataset.price);
        selectedItems.push(c.value); // take item name
      }
    });

    totalBox.textContent = "Total: ₹" + total.toFixed(2);
    amountInput.value = total.toFixed(2); 
    itemListInput.value = selectedItems.join(", "); // save names to hidden input
  }

  checkboxes.forEach(chk => chk.addEventListener("change", updateTotal));
</script>

<?php include("../code/footer.php"); ?>
