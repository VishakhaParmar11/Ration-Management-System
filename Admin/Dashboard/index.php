<?php
include("../code/header.php");
session_start();

// get current branch id from session

$branch_id =$_SESSION['branch_id'] ?? 0;

//echo "<script>alert('".$_SESSION['branch_id']."');</script>";

// default count
$total_users = 0;

try {
  
$total_users=mysqli_num_rows(mysqli_query( $conn,"SELECT * FROM tbl_branch_users WHERE branch_id = '$branch_id'"));

 
} catch (Exception $e) {
  $total_users=0;
}

//
if ($total_users<=0) {
  // code...

$total_users=1;
}

//


$month_users = 0;
$pending_users = 0;

if ($branch_id > 0) {
    // ✅ Users who have a confirmation this month (for current branch)
    $sql = "SELECT COUNT(DISTINCT user_id) AS month_users 
            FROM tbl_user_confirmation 
            WHERE branch_id = '$branch_id'
              AND MONTH(created_at) = MONTH(CURDATE()) 
              AND YEAR(created_at) = YEAR(CURDATE())";
    $result = mysqli_query($con, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        $month_users = $row['month_users'];
    }

    // ✅ Pending Users (confirmed = 0 or NULL) for current branch
    $sql_pending = "SELECT COUNT(DISTINCT user_id) AS pending_users 
                    FROM tbl_user_confirmation 
                    WHERE branch_id = '$branch_id'
                      AND (confirmed = 0 OR confirmed IS NULL)";
    $res_pending = mysqli_query($con, $sql_pending);
    if ($row_pending = mysqli_fetch_assoc($res_pending)) {
        $pending_users = $row_pending['pending_users'];
    }
}




?>
<!DOCTYPE html>
<html lang="en">
  <body>
    <div class="container-fluid general-widget">

      <!-- 🔹 Header -->
      <div class="row mb-4">
        <div class="col-12">
          <h3 class="mb-0">👥 User Analysis Dashboard</h3>
          <p class="text-muted">Track user registrations, activity, and engagement trends</p>
        </div>
      </div>

      <!-- 🔹 Summary Cards -->
      <div class="row">
        <div class="col-md-3">
          <div class="card text-center">
            <div class="card-body">
              <i class="fa fa-user-plus fa-2x text-primary mb-2"></i>
              <h4><?= $total_users; ?></h4>
              <p class="text-muted mb-0">Total Registered Users</p>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center">
            <div class="card-body">
              <i class="fa fa-user-check fa-2x text-success mb-2"></i>
              <h4><?= $month_users; ?></h4>
              <p class="text-muted mb-0">Success Verification Users</p>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center">
            <div class="card-body">
              <i class="fa fa-user-clock fa-2x text-warning mb-2"></i>
              <h4><?= $pending_users; ?></h4>
              <p class="text-muted mb-0">Pending Verifications</p>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center">
            <div class="card-body">
              <i class="fa fa-users fa-2x text-danger mb-2"></i>
              <h4><?= ($month_users/$total_users)*100 ?>%</h4>
              <p class="text-muted mb-0">Monthly Engagement</p>
            </div>
          </div>
        </div>
      </div>


      <!-- 🔹 Charts Row -->
      <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<div class="row mt-4">
 

  <div class="col-xl-7">
    <div class="card">
      <div class="card-header"><h5>📊 User Analysis Overview</h5></div>
      <div class="card-body">
        <!-- smaller height -->
        <div id="user-analysis-chart" style="height:250px;"></div>
      </div>
    </div>
  </div>



<div class="col-xl-5" >
  <div class="card">
    <div class="card-header"><h5>📊 User Breakdown</h5></div>
    <div class="card-body">
      <div id="user-pie-chart"></div>
    </div>
  </div>
</div>



</div>

<!-- ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  // Example data (replace with fetch if needed)
  var data = {
    total: <?= $total_users ?>,
    success: <?= $month_users ?>,
    pending: <?= $pending_users ?>,
    engaged: <?= ($month_users/$total_users)*100 ?>
  };

  var options = {
    chart: {
      type: 'bar',
      height: 250  // ✅ smaller size
    },
    series: [{
      name: 'Users',
      data: [data.total, data.success, data.pending, data.engaged]
    }],
    xaxis: {
      categories: ['Total Users', 'Success Users', 'Pending Users', 'Engaged Users(%)']
    },
    // ✅ different color for each bar
    plotOptions: {
      bar: {
        distributed: true,  // makes each bar unique color
        borderRadius: 6,
        columnWidth: '40%'
      }
    },
    colors: ['#007bff', '#28a745', '#ffc107', '#17a2b8'], // custom colors
    dataLabels: {
      enabled: true
    },
    legend: {
      show: false
    }
  };

  var chart = new ApexCharts(document.querySelector("#user-analysis-chart"), options);
  chart.render();
});
</script>


        <!-- User  Breakdown -->

<script>
// 📊 User Breakdown Chart
var userBreakdownOptions = {
  chart: {
    type: 'pie',
    height: 300
  },
  labels: ['Total Users', 'Pending Users', 'Success Users', 'Engaged Users(%)'],
  series: [
    <?= $total_users ?>, 
    <?= $pending_users ?>, 
    <?= $month_users ?>, 
    <?= round(($month_users/$total_users)*100) ?> // engagement percentage
  ],
  colors: ['#007bff', '#ffc107', '#28a745', '#dc3545']
};

new ApexCharts(document.querySelector("#user-pie-chart"), userBreakdownOptions).render();
</script>


      <!-- 🔹 Recent User Activity Table -->
<?php


// Fetch user data with status (using users.date)
$sql = "
  SELECT u.id, u.name, u.gmail, u.date,
         CASE 
           WHEN c.confirmed = 1 THEN 'Active'
           WHEN c.confirmed = 0 THEN 'Pending'
           ELSE 'Inactive'
         END AS status
  FROM tbl_branch_users u
  LEFT JOIN tbl_user_confirmation c ON u.id = c.user_id
  ORDER BY u.id DESC
  LIMIT 10
";

$result = mysqli_query($con, $sql);
?>

<div class="row mt-4">
  <div class="col-xl-12">
    <div class="card">
      <div class="card-header"><h5>📑 Recent User Activity</h5></div>
      <div class="card-body table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>User ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
              <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['gmail']); ?></td>
                <td><?= $row['date']; ?></td>
                <td>
                  <?php if($row['status'] == "Active") { ?>
                    <span class="badge bg-success">Active</span>
                  <?php } elseif($row['status'] == "Pending") { ?>
                    <span class="badge bg-warning">Pending</span>
                  <?php } else { ?>
                    <span class="badge bg-danger">Inactive</span>
                  <?php } ?>
                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


    </div>

    <!-- Scripts -->
    <script src="../assets/js/vendors/jquery/jquery.min.js"></script>
    <script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/vendors/apexcharts/apexcharts.min.js"></script>
    

  </body>
</html>
<?php include("../code/footer.php"); ?>
