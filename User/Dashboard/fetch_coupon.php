<?php
include("../../code/connection.php");

$id = intval($_GET['id'] ?? 0);

$sql = "SELECT confirmation_id, ration_id, confirmed_at, item_list, remarks 
        FROM tbl_user_confirmation 
        WHERE confirmation_id=$id AND confirmed=1 LIMIT 1";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    echo "<p><strong>Coupon ID:</strong> {$row['confirmation_id']}</p>";
    echo "<p><strong>Ration No:</strong> {$row['ration_id']}</p>";
    echo "<p><strong>Date:</strong> {$row['confirmed_at']}</p>";
    echo "<hr><strong>Items:</strong><br>";
    $items = explode(",", $row['item_list']);
    echo "<ul class='list-group mb-3'>";
    foreach ($items as $item) {
        echo "<li class='list-group-item'>" . htmlspecialchars(trim($item)) . "</li>";
    }
    echo "</ul>";
    echo "<p><strong>Remarks:</strong> " . htmlspecialchars($row['remarks'] ?? '-') . "</p>";
} else {
    echo "<p class='text-danger'>Coupon not found.</p>";
}
