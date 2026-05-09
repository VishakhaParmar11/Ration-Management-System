<?php
include("../code/header.php");

$branch_id = $_SESSION['branch_id']; // Static or from session

// Insert or update schedule
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['schedule'] as $day => $data) {
        $open = isset($data['is_open']) ? 1 : 0;
        $opening_time = $data['opening_time'];
        $closing_time = $data['closing_time'];

        $check = mysqli_query($conn, "SELECT * FROM branch_schedule WHERE branch_id = $branch_id AND day_of_week = '$day'");
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE branch_schedule SET opening_time='$opening_time', closing_time='$closing_time', is_open=$open WHERE branch_id=$branch_id AND day_of_week='$day'");
        } else {
            mysqli_query($conn, "INSERT INTO branch_schedule (branch_id, day_of_week, opening_time, closing_time, is_open) VALUES ($branch_id, '$day', '$opening_time', '$closing_time', $open)");
        }
    }
    echo "<script>alert('Schedule updated successfully');</script>";
}

// Fetch existing schedule
$schedules = [];
$res = mysqli_query($conn, "SELECT * FROM branch_schedule WHERE branch_id = $branch_id");
while ($row = mysqli_fetch_assoc($res)) {
    $schedules[$row['day_of_week']] = $row;
}

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Manage Branch Schedule</h5>
        </div>
        <form method="post">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Day</th>
                                <th>Open</th>
                                <th>Opening Time</th>
                                <th>Closing Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($days as $day): 
                                $row = $schedules[$day] ?? ['opening_time' => '09:00:00', 'closing_time' => '17:00:00', 'is_open' => 1];
                            ?>
                                <tr>
                                    <td><strong><?= $day ?></strong></td>
                                    <td>
                                        <input type="checkbox" name="schedule[<?= $day ?>][is_open]" <?= $row['is_open'] ? 'checked' : '' ?>>
                                    </td>
                                    <td>
                                        <input type="time" name="schedule[<?= $day ?>][opening_time]" value="<?= $row['opening_time'] ?>" class="form-control">
                                    </td>
                                    <td>
                                        <input type="time" name="schedule[<?= $day ?>][closing_time]" value="<?= $row['closing_time'] ?>" class="form-control">
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-success" style="background: #308e87;">Save Schedule</button>
            </div>
        </form>
    </div>
</div>
<style>
    
    .btn-success {
    background-color: #308e87 !important;
    border: 1px solid #308e87 !important;
    color: #ffffff;
}
</style>

<?php 
  include("../code/footer.php");
?>
      