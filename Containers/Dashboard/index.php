<?php
session_start();
include("../../code/connection.php");

// Ensure container is logged in
if (!isset($_SESSION['container_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='../../';</script>";
    exit();
}

$container_id = $_SESSION['container_id'];

// ✅ Logout
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: container_login.php");
    exit();
}

// ✅ Update record
if (isset($_POST['update'])) {
    $assignment_id = mysqli_real_escape_string($con, $_POST['assignment_id']);
    $status        = mysqli_real_escape_string($con, $_POST['status']);
    $remarks       = mysqli_real_escape_string($con, $_POST['remarks']);

    $sql = "UPDATE tbl_container_assignments 
            SET status='$status', remarks='$remarks', updated_at=NOW() 
            WHERE assignment_id='$assignment_id' AND container_id='$container_id'";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Record updated successfully!'); window.location.href='container_tracking.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error updating record!');</script>";
    }
}

// ✅ Fetch container assignments
$sql = "SELECT * FROM tbl_container_assignments WHERE container_id='$container_id' ORDER BY created_at DESC";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="icon.png">
    <title>Ration Portal</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .card { margin-top: 40px; }
        .status-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            color: white;
        }
        .status-Pending { background-color: #ffc107; }
        .status-InProgress { background-color: #17a2b8; }
        .status-Completed { background-color: #28a745; }
        .status-Cancelled { background-color: #dc3545; }

        /* Order tracking steps */
        .track {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
            position: relative;
        }
        .track::before {
            content: "";
            position: absolute;
            top: 20px;
            left: 0;
            height: 4px;
            width: 100%;
            background: #d3d3d3;
            z-index: 1;
        }
        .step {
            text-align: center;
            width: 25%;
            position: relative;
            z-index: 2;
        }
        .step .icon {
            height: 40px;
            width: 40px;
            margin: auto;
            border-radius: 50%;
            background: #d3d3d3;
            line-height: 40px;
            color: white;
        }
        .step.active .icon {
            background: #308e87;
        }
        .step p {
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow">
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background-color:#308e87;">
            <h4 class="mb-0">📦 Container Tracking</h4>
            <form method="POST" class="m-0">
                <button type="submit" name="logout" class="btn btn-light btn-sm">Logout</button>
            </form>
        </div>
        <div class="card-body">

            <?php if (mysqli_num_rows($result) > 0) { ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Assigned User</th>
                                <th>Issue Date</th>
                                <th>Return Date</th>
                                <th>Status</th>
                                <th>View</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $i = 1; while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= htmlspecialchars($row['assigned_to_user_id']); ?></td>
                                <td><?= htmlspecialchars($row['issue_date']); ?></td>
                                <td><?= htmlspecialchars($row['return_date']); ?></td>
                                <td>
                                    <span class="status-badge status-<?= $row['status']; ?>">
                                        <?= htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?= $row['assignment_id']; ?>">
                                        View
                                    </button>
                                </td>
                            </tr>

                            <!-- View Modal with Order Tracking -->
                            <div class="modal fade" id="viewModal<?= $row['assignment_id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content shadow-lg rounded-4">
                                        <form method="POST" action="">
                                            <div class="modal-header text-white" style="background-color:#308e87;">
                                                <h5 class="modal-title">Tracking Details #<?= $row['assignment_id']; ?></h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">

                                                <input type="hidden" name="assignment_id" value="<?= $row['assignment_id']; ?>">

                                                <p><strong>Ration ID:</strong> <?= htmlspecialchars($row['ration_id']); ?></p>
                                                <p><strong>Assigned To User:</strong> <?= htmlspecialchars($row['assigned_to_user_id']); ?></p>

                                                <!-- Order Tracking Steps -->
                                                <div class="track">
                                                    <div class="step <?= ($row['status']=="Pending" || $row['status']=="InProgress" || $row['status']=="Completed")?"active":""; ?>">
                                                        <div class="icon">1</div>
                                                        <p>Pending</p>
                                                    </div>
                                                    <div class="step <?= ($row['status']=="InProgress" || $row['status']=="Completed")?"active":""; ?>">
                                                        <div class="icon">2</div>
                                                        <p>In Progress</p>
                                                    </div>
                                                    <div class="step <?= ($row['status']=="Completed")?"active":""; ?>">
                                                        <div class="icon">3</div>
                                                        <p>Completed</p>
                                                    </div>
                                                    <div class="step <?= ($row['status']=="Cancelled")?"active":""; ?>">
                                                        <div class="icon">X</div>
                                                        <p>Cancelled</p>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select" required>
                                                        <option value="Pending" <?= $row['status']=='Pending'?'selected':''; ?>>Pending</option>
                                                        <option value="InProgress" <?= $row['status']=='InProgress'?'selected':''; ?>>In Progress</option>
                                                        <option value="Completed" <?= $row['status']=='Completed'?'selected':''; ?>>Completed</option>
                                                        <option value="Cancelled" <?= $row['status']=='Cancelled'?'selected':''; ?>>Cancelled</option>
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">Remarks</label>
                                                    <textarea name="remarks" class="form-control" rows="3"><?= htmlspecialchars($row['remarks']); ?></textarea>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="update" class="btn btn-success">Update</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <p class="text-center text-muted">No tracking records found for this container.</p>
            <?php } ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
