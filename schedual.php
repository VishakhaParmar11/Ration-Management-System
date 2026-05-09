<?php
include("code/connection.php");
include("code/header.php");




$search = $_GET['search'] ?? '';

if ($search=="") {
  // code...
      $branch_query = "SELECT branch_id, branch_title FROM tbl_branch  LIMIT 1";
    $branch_result = mysqli_query($con, $branch_query);
$branch = mysqli_fetch_assoc($branch_result);

   $branch_id = $branch['branch_id'];
        $search = $branch['branch_title'];

}

$schedule_data = [];
$branch_title = '';

// If search exists, find branch and its schedule
if ($search !== '') {
    // Step 1: Get branch_id from name
    $branch_query = "SELECT branch_id, branch_title FROM tbl_branch WHERE branch_title LIKE '%$search%' LIMIT 1";
    $branch_result = mysqli_query($con, $branch_query);

    if ($branch = mysqli_fetch_assoc($branch_result)) {
        $branch_id = $branch['branch_id'];
        $branch_title = $branch['branch_title'];

        // Step 2: Fetch schedule



        $schedule_sql = "SELECT * FROM branch_schedule 
                         WHERE branch_id = $branch_id 
                         ORDER BY FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')";



        $schedule_result = mysqli_query($con, $schedule_sql);
        while ($row = mysqli_fetch_assoc($schedule_result)) {
            $schedule_data[] = $row;
        }
    }
}else{


    $branch_query = "SELECT branch_id, branch_title FROM tbl_branch  LIMIT 1";
    $branch_result = mysqli_query($con, $branch_query);
$branch = mysqli_fetch_assoc($branch_result);

   $branch_id = $branch['branch_id'];
        $branch_title = $branch['branch_title'];

        $schedule_sql = "SELECT * FROM branch_schedule 
                        
                         ORDER BY FIELD(day_of_week, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday')";



        $schedule_result = mysqli_query($con, $schedule_sql);
        while ($row = mysqli_fetch_assoc($schedule_result)) {
            $schedule_data[] = $row;
        }

}
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
  $('#search-branch').keyup(function () {
    let query = $(this).val();
    if (query.length >= 1) {
      $.ajax({
        url: 'search_branch.php',
        method: 'POST',
        data: {query: query},
        success: function (data) {
          $('#suggestion-box').fadeIn().html(data);
        }
      });
    } else {
      $('#suggestion-box').fadeOut();
    }
  });

  // When user clicks on suggestion
  $(document).on('click', '.suggestion-item', function () {
    $('#search-branch').val($(this).text());
    $('#suggestion-box').fadeOut();
  });
});
</script>


<style>
/* Glass effect suggestion box */
.suggestion-glass {
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(10px);
  transition: all 0.3s ease-in-out;
}

/* Suggestion links hover */
#suggestion-box .list-group-item {
  border: none;
  font-size: 16px;
  padding: 10px 15px;
  transition: background 0.2s ease;
}

#suggestion-box .list-group-item:hover {
  background-color: #f0f0f0;
  cursor: pointer;
}
</style>


<style>
/* Suggestion box with glass effect */
#suggestion-box {
  position: absolute;
  top: 100%;
  left: 0;
  z-index: 9999; /* Very high to ensure it's above all */
  width: 100%;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  border-radius: 10px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  max-height: 250px;
  overflow-y: auto;
}

/* List item styling */
#suggestion-box .list-group-item {
  border: none;
  padding: 10px 15px;
  font-size: 16px;
  transition: background 0.2s ease;
}

#suggestion-box .list-group-item:hover {
  background-color: #e9ecef;
  cursor: pointer;
}
</style>


<!-- HTML Content -->
<div class="container my-5">
  <h3 class="text-center mb-4" style="color:#079b44ff; font-family:cambria;" >Branch Schedule Lookup</h3>

  <!-- Search Bar -->
<!-- Search Form -->
<form method="GET" class="row justify-content-center mb-5 position-relative">

  <div class="col-md-6 position-relative z-3">
    <div class="input-group border-0 shadow-lg bg-white bg-opacity-75 backdrop-blur rounded-pill overflow-hidden">
      <span class="input-group-text bg-transparent border-0">
        <i class="bi bi-search text-secondary fs-5"></i>
      </span>
      <input 
        type="text" 
        id="search-branch" 
        name="search" 
        class="form-control border-0 bg-transparent shadow-none fs-5" 
        placeholder="Search for a branch..." 
        autocomplete="off" />
    </div>

    <!-- Suggestion Box -->
    <div id="suggestion-box" class="list-group position-absolute w-100 z-3 mt-2 rounded-4 shadow-lg suggestion-glass" style="max-height: 250px; overflow-y: auto;"></div>
  </div>

  <div class="col-auto mt-3 mt-md-0">
    <button type="submit" class="btn btn-success btn-lg rounded-pill px-4 shadow">
      <i class="bi bi-arrow-right-circle me-1"></i> Search
    </button>
  </div>
</form>

  <!-- Display schedule -->
  <?php if (!empty($schedule_data)): ?>
    <div class="card shadow-lg border-0 rounded-4 z-2">
      <div class="card-header bg-success text-white text-center">
        <h5 class="mb-0" style="color:white;font-family: cambria;">Weekly Schedule for Branch: <?= htmlspecialchars($branch_title) ?></h5>
      </div>
      <div class="card-body p-4">
        <div class="table-responsive">
          <table class="table table-bordered align-middle text-center">
            <thead class="table-light">
              <tr>
                <th>Day</th>
                <th>Opening Time</th>
                <th>Closing Time</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($schedule_data as $schedule): ?>
                <tr>
                  <td><?= $schedule['day_of_week'] ?></td>
                  <td><?= $schedule['is_open'] ? date("h:i A", strtotime($schedule['opening_time'])) : '-' ?></td>
                  <td><?= $schedule['is_open'] ? date("h:i A", strtotime($schedule['closing_time'])) : '-' ?></td>
                  <td>

                      <?= $schedule['is_open'] ? 'Open' : 'Closed' ?>
                    
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  <?php elseif ($search !== ''): ?>
    <div class="alert alert-warning text-center">
      No schedule found for "<strong><?= htmlspecialchars($search) ?></strong>".
    </div>
  <?php endif; ?>
</div>

<pre>
	











</pre>
<?php include("code/footer.php"); ?>
