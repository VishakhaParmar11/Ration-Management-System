<?php
include("code/connection.php");

if (isset($_POST['query'])) {
    $search = mysqli_real_escape_string($con, $_POST['query']);
    $sql = "SELECT branch_title FROM tbl_branch WHERE branch_title LIKE '%$search%' LIMIT 10";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<a href="#" class="list-group-item list-group-item-action suggestion-item">'
               . htmlspecialchars($row['branch_title']) . '</a>';
        }
    } else {
        echo '<span class="list-group-item disabled text-muted">No matches found</span>';
    }
}
?>
