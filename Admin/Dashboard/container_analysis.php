
<?php
include("../code/header.php");

/* 🔹 1. Stock Summary */
$sql_stock = "SELECT SUM(stock) AS total_stock, SUM(quantity - stock) AS distributed FROM tbl_branch_ration_item";
$res_stock = mysqli_query($con, $sql_stock);
$row_stock = mysqli_fetch_assoc($res_stock);

$total_stock = (int)$row_stock['total_stock'];
$total_distributed = (int)$row_stock['distributed'];

/* 🔹 2. Beneficiaries Served */
$sql_beneficiaries = "SELECT COUNT(DISTINCT user_id) AS beneficiaries FROM tbl_user_confirmation WHERE confirmed = 1";
$res_beneficiaries = mysqli_query($con, $sql_beneficiaries);
$beneficiaries = mysqli_fetch_assoc($res_beneficiaries)['beneficiaries'];

/* 🔹 3. Verified Requests % */
$sql_verified = "SELECT 
                    SUM(CASE WHEN confirmed = 1 THEN 1 ELSE 0 END) AS verified,
                    COUNT(*) AS total
                 FROM tbl_user_confirmation";
$res_verified = mysqli_query($con, $sql_verified);
$row_verified = mysqli_fetch_assoc($res_verified);
$verified_percent = ($row_verified['total'] > 0) ? round(($row_verified['verified'] / $row_verified['total']) * 100) : 0;

/* 🔹 4. Monthly Distribution (by count of items) */
$sql_monthly = "
    SELECT 
        DATE_FORMAT(created_at, '%b') AS month,
        COUNT(*) AS distributions
    FROM tbl_user_confirmation 
    WHERE confirmed = 1 
    GROUP BY YEAR(created_at), MONTH(created_at)
    ORDER BY created_at ASC
";
$monthly_result = mysqli_query($con, $sql_monthly);

$months = [];
$monthly_distribution = [];
while ($row = mysqli_fetch_assoc($monthly_result)) {
    $months[] = $row['month'];
    $monthly_distribution[] = (int)$row['distributions'];
}

/* 🔹 5. Item Breakdown (from stock) */
$sql_items = "SELECT item_name, quantity, stock, unit FROM tbl_branch_ration_item WHERE is_active = 1";
$result_items = mysqli_query($con, $sql_items);

$item_names = [];
$item_series = [];
while ($row = mysqli_fetch_assoc($result_items)) {
    $item_names[] = $row['item_name'];
    $item_series[] = (int)($row['quantity'] - $row['stock']); // distributed
}

/* 🔹 Item Breakdown (per item distributed quantity) */
$sql_items = "SELECT item_name, (quantity - stock) AS distributed FROM tbl_branch_ration_item WHERE is_active = 1";
$res_items = mysqli_query($con, $sql_items);

$item_names = [];
$item_series = [];
while ($row = mysqli_fetch_assoc($res_items)) {
    $item_names[] = $row['item_name'];
    $item_series[] = (int)$row['distributed'];
}

/* 🔹 Monthly Distribution (SUM of distributed quantities per item) */
$sql_monthly = "
    SELECT DATE_FORMAT(c.created_at, '%b') AS month,
           SUM(ri.quantity - ri.stock) AS total_kg
    FROM tbl_user_confirmation c
    JOIN tbl_branch_ration_item ri ON c.ration_id = ri.item_id
    WHERE c.confirmed = 1
    GROUP BY YEAR(c.created_at), MONTH(c.created_at)
    ORDER BY c.created_at ASC
";
$res_monthly = mysqli_query($con, $sql_monthly);

$months = [];
$monthly_distribution = [];
while ($row = mysqli_fetch_assoc($res_monthly)) {
    $months[] = $row['month'];
    $monthly_distribution[] = (int)$row['total_kg'];
}


?>
<!DOCTYPE html>
<html lang="en">
  <body>
    <div class="container-fluid general-widget">

      <!-- 🔹 Header -->
      <div class="row mb-4">
        <div class="col-12">
          <h3 class="mb-0">📦 Ration Management - Container Analysis</h3>
          <p class="text-muted">Monitor stock, distribution, and user consumption</p>
        </div>
      </div>

      <!-- 🔹 Top Summary Cards -->

      <!-- 🔹 Top Summary Cards -->
      <div class="row">
        <div class="col-sm-6 col-xl-3">
          <div class="card widget-1">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h4><?= $total_stock; ?> Kg</h4>
                <span class="f-light">Available Stock</span>
              </div>
              <div class="widget-round success"><div class="bg-round"><i class="fa fa-warehouse"></i></div></div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card widget-1">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h4><?= $total_distributed; ?> Kg</h4>
                <span class="f-light">Distributed</span>
              </div>
              <div class="widget-round primary"><div class="bg-round"><i class="fa fa-shopping-basket"></i></div></div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card widget-1">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h4><?= $beneficiaries; ?></h4>
                <span class="f-light">Beneficiaries Served</span>
              </div>
              <div class="widget-round warning"><div class="bg-round"><i class="fa fa-users"></i></div></div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card widget-1">
            <div class="card-body d-flex align-items-center justify-content-between">
              <div>
                <h4><?= $verified_percent; ?>%</h4>
                <span class="f-light">Verified Requests</span>
              </div>
              <div class="widget-round danger"><div class="bg-round"><i class="fa fa-check-circle"></i></div></div>
            </div>
          </div>
        </div>
      </div>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

      <!-- 🔹 Charts Row -->
      <div class="row mt-4">
  <!-- Monthly Distribution Trend -->
  <div class="col-xl-8">
    <div class="card">
      <div class="card-header"><h5>📊 Monthly Ration Distribution</h5></div>
      <div class="card-body">
        <div id="distribution-chart"></div>
      </div>
    </div>
  </div>

  <!-- Item Breakdown -->
  <div class="col-xl-4">
    <div class="card">
      <div class="card-header"><h5>🍚 Item Breakdown</h5></div>
      <div class="card-body">
        <div id="item-pie-chart"></div>
      </div>
    </div>
  </div>
</div>

      <!-- 🔹 Stock & Usage Table -->

    </div>

    <!-- Scripts -->
    <script src="../assets/js/vendors/jquery/jquery.min.js"></script>
    <script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/vendors/apexcharts/apexcharts.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
  // 📊 Distribution Trend Chart (Dynamic)
  var distOptions = {
    chart: { type: 'bar', height: 300 },
    series: [{
      name: 'Distributed (Kg)',
      data: <?= json_encode($monthly_distribution); ?>
    }],
    xaxis: {
      categories: <?= json_encode($months); ?>
    },
    colors: ['#28a745'],
    dataLabels: { enabled: true }
  };
  new ApexCharts(document.querySelector("#distribution-chart"), distOptions).render();

  // 🍚 Item Breakdown Pie Chart (Dynamic)
  var pieOptions = {
    chart: { type: 'donut', height: 300 },
    labels: <?= json_encode($item_names); ?>,
    series: <?= json_encode($item_series); ?>,
    colors: ['#007bff','#ffc107','#28a745','#dc3545','#17a2b8'],
    legend: { position: 'bottom' }
  };
  new ApexCharts(document.querySelector("#item-pie-chart"), pieOptions).render();
</script>
  </body>
</html>
<?php include("../code/footer.php"); ?>
