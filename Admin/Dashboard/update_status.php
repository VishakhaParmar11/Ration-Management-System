<?php
include '../../code/connection.php'; // adjust if needed

if (isset($_POST['assignment_id']) && isset($_POST['status'])) {
    $assignment_id = mysqli_real_escape_string($conn, $_POST['assignment_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // ✅ If Delivered, set return_date = NOW()
    if ($status === "Delivered") {
        $sql = "UPDATE tbl_container_assignments 
                SET status = '$status', return_date = NOW(), updated_at = NOW() 
                WHERE assignment_id = '$assignment_id'";
    } else {
        $sql = "UPDATE tbl_container_assignments 
                SET status = '$status', return_date = NULL, updated_at = NOW() 
                WHERE assignment_id = '$assignment_id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "Status updated successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
