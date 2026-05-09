<?php
include("../code/header.php");

?>

<head>
  <style>
  @media print {
    .no-print {
      display: none !important;
    }
  }
  @media print {
  .no-print,
  .print-hide {
    display: none !important;
  }
  .btn-outline-dark {
    background-color: #308e87;
    border: 1px solid #308e87;
    color: var(--dark);
}
.btn-outline-dark:hover, .btn-outline-dark:focus, .btn-outline-dark.active, .btn-outline-dark:active:focus, .btn-outline-dark.show {
    background-color: #308e87 !important;
    border-color: #308e87 !important;
    color: var(--white);
}
}
</style>

</head>
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<!-- Bootstrap Bundle -->
<script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

  <div class="no-print mb-3 d-flex justify-content-end gap-2">
  <button onclick="printTable()" class="btn btn-outline-dark" >
    <i class="fas fa-print"></i> Print
  </button>
  <button onclick="downloadPDF()" class="btn btn-outline-danger">
  <i class="fas fa-file-pdf"></i> Download PDF
</button>

</div>

<div class="no-print">
  <form method="GET" class="row g-2 mb-3" style="position: relative;left: 40px;">
    <!-- your input fields here -->
  </form>
</div>

<script>
function printTable() {
  const table = document.querySelector('table').outerHTML;

  const newWindow = window.open('', '', 'width=800,height=600');
  newWindow.document.write(`
    <html>
      <head>
        <title>Print Table</title>
        <style>
          body {
            font-family: Arial, sans-serif;
            padding: 20px;
          }
          table {
            width: 100%;
            border-collapse: collapse;
          }
          th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
          }
          th {
            background-color: #f2f2f2;
          }
        </style>
      </head>
      <body>
        ${table}
      </body>
    </html>
  `);
  newWindow.document.close();
  newWindow.focus();
  newWindow.print();
  newWindow.close();
}

async function downloadPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF();

  // Optional: Add title
  doc.setFontSize(16);
  doc.text("User Confirmation List", 14, 15);

  // AutoTable to export from HTML
  doc.autoTable({
    html: 'table', // your table tag must be <table>
    startY: 25,
    styles: {
      fontSize: 8,
      overflow: 'linebreak',
      cellWidth: 'wrap'
    },
    columnStyles: {
      0: { cellWidth: 10 }, // Customize column widths if needed
    }
  });

  doc.save("user_confirmation_list.pdf");
}
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>


          <!-- Container-fluid starts-->
          <div class="container-fluid table-space basic_table">
            <div class="row">
              <div class="col-sm-12">
                <div class="card overflow-hidden">
                  <div class="card-header card-no-border">
                    <h3>User Confirmation List</h3>
                  </div>
                  <div class="table-responsive">
                  
  <div class="col-md-1"></div>
<form method="GET" class="row g-2 mb-3" style="position: relative;left: 40px;">
  <div class="col-md-2">
   <input type="text" name="name" class="form-control print-hide" placeholder="Username" value="<?= htmlspecialchars($_GET['name'] ?? '') ?>">
  </div>

  <div class="col-md-2">
    <input type="text" name="ration_number" class="form-control print-hide" placeholder="Ration No" value="<?= htmlspecialchars($_GET['ration_number'] ?? '') ?>">
  </div>

  <div class="col-md-1">
    <input type="text" name="adhar_id" class="form-control print-hide" placeholder=" ID" value="<?= htmlspecialchars($_GET['adhar_id'] ?? '') ?>">
  </div>

  <div class="col-md-2">
    <input type="date" name="from_date" class="form-control print-hide" value="<?= htmlspecialchars($_GET['from_date'] ?? '') ?>">
  </div>

  <div class="col-md-2">
    <input type="date" name="to_date" class="form-control print-hide" value="<?= htmlspecialchars($_GET['to_date'] ?? '') ?>">
  </div>

  <div class="col-md-1">
    <button type="submit" class="btn btn-primary w-100 print-hide">Filter</button>
  </div>

  <div class="col-md-1">
    <a href="<?= strtok($_SERVER["REQUEST_URI"], '?'); ?>" class="btn btn-outline-secondary w-100 print-hide">Reset</a>
  </div>
</form>

  <?php

  $where = [];

if (!empty($_GET['name'])) {
  $name = $conn->real_escape_string($_GET['name']);
  $where[] = "u.name LIKE '%$name%'";
}

if (!empty($_GET['ration_number'])) {
  $ration = $conn->real_escape_string($_GET['ration_number']);
  $where[] = "u.ration_number LIKE '%$ration%'";
}

if (!empty($_GET['adhar_id'])) {
  $adhar = $conn->real_escape_string($_GET['adhar_id']);
  $where[] = "u.adhar_id LIKE '%$adhar%'";
}

if (!empty($_GET['date'])) {
  $date = $conn->real_escape_string($_GET['date']);
  $where[] = "DATE(c.confirmed_at) = '$date'";
}

if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
  $from = $conn->real_escape_string($_GET['from_date']);
  $to = $conn->real_escape_string($_GET['to_date']);
  $where[] = "DATE(c.confirmed_at) BETWEEN '$from' AND '$to'";
} elseif (!empty($_GET['from_date'])) {
  $from = $conn->real_escape_string($_GET['from_date']);
  $where[] = "DATE(c.confirmed_at) >= '$from'";
} elseif (!empty($_GET['to_date'])) {
  $to = $conn->real_escape_string($_GET['to_date']);
  $where[] = "DATE(c.confirmed_at) <= '$to'";
}


$whereSQL = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';


  ?>

                    <table class="table">

                      <thead>
                        <tr class="border-bottom-secondary border-top-0">
                          <th scope="col">Id</th>
                          <th scope="col">Username</th>
                          <th scope="col">Ration&nbsp;No</th>
                          <th scope="col">Gender</th>
                          <th scope="col">Adhar ID</th>
                          <th scope="col">Item_List</th>
                          <th scope="col">Remarks</th>

                          <th scope="col">Status</th>
                          
                        </tr>
                      </thead>
                      <tbody>

                    <?php
$sql = "SELECT u.id, u.name, u.ration_number, u.gender, u.adhar_id, 
               IFNULL(c.confirmed, 0) AS confirmed,
               IFNULL(c.confirmation_type, 'Not Confirmed') AS confirmation_type,
               c.item_list,
               c.remarks,
               c.confirmed_at
        FROM tbl_branch_users u
        LEFT JOIN tbl_user_confirmation c 
          ON u.id = c.user_id 
          
        $whereSQL
        ORDER BY u.id DESC";



$result = $conn->query($sql);

while ($row = mysqli_fetch_assoc($result)) {
    $status = ($row['confirmed'] == 1) ? 'Received' : 'Pending';
    $statusBadge = ($row['confirmed'] == 1) ? 'badge-light-success' : 'badge-light-warning';
?>
<tr>
  <th scope="row"><?= $row['id']; ?></th>
  <td><?= htmlspecialchars($row['name']); ?></td>
  <td><?= htmlspecialchars($row['ration_number']); ?></td>
  <td><?= htmlspecialchars($row['gender']); ?></td>
  <td><?= htmlspecialchars($row['adhar_id']); ?></td>
<td style="white-space: normal; word-break: break-word;width: 150px;" >
  <?php
    $items = explode(',', $row['item_list'] ?? '');
    if ($row['item_list']=="") {
      // code...
    
  echo "---";
  }else{

    foreach ($items as $index => $item) {
      echo ($index + 1) . ") " . htmlspecialchars(trim($item)) . "<br>";
    }
  }
  ?>
</td>



<td><?= htmlspecialchars($row['remarks'] ?? ''); ?></td>


  <td><span class="badge <?= $statusBadge; ?>"><?= $status; ?></span></td>
  
</tr>
<?php } ?>

                      </tbody>
                    </table>
                  </div>
                </div>
              </div>



<!-- Modal -->
<div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="viewModalLabel">Shopkeeper Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body row">
        <div class="col-md-4 text-center">
          <img id="viewPhoto" src="" class="img-fluid rounded" alt="Photo">
        </div>
        <div class="col-md-8">
          <p><strong>Username:</strong> <span id="viewUsername"></span></p>
          <p><strong>Mobile:</strong> <span id="viewMobile"></span></p>
          <p><strong>Email:</strong> <span id="viewEmail"></span></p>
          <p><strong>Shop Name:</strong> <span id="viewShopname"></span></p>
          <p><strong>Shop License No:</strong> <span id="viewLicense"></span></p>
          <p><strong>Aadhaar No:</strong> <span id="viewAadhaar"></span></p>
          <p><strong>PAN No:</strong> <span id="viewPan"></span></p>
          <p><strong>Status:</strong> <span id="viewStatus" class="badge"></span></p>
          <p><strong>Address:</strong> <span id="viewAddress"></span></p>
        </div>
      </div>
    </div>
  </div>
</div>



              
          <!-- Container-fluid starts-->
        </div>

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
    <!-- theme_customizer-->
    <script src="../assets/js/theme-customizer/customizer.js"></script>
    <!-- custom script -->
    <script src="../assets/js/script.js"></script>
  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/basic-table.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:22:23 GMT -->
</html>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const viewButtons = document.querySelectorAll('.view-btn');

    viewButtons.forEach(btn => {
      btn.addEventListener('click', function () {
        document.getElementById('viewUsername').textContent = this.dataset.username;
        document.getElementById('viewMobile').textContent = this.dataset.mobile;
        document.getElementById('viewEmail').textContent = this.dataset.email;
        document.getElementById('viewShopname').textContent = this.dataset.shopname;
        document.getElementById('viewLicense').textContent = this.dataset.license;
        document.getElementById('viewAadhaar').textContent = this.dataset.aadhaar;
        document.getElementById('viewPan').textContent = this.dataset.pan;
        document.getElementById('viewAddress').textContent = this.dataset.address;
        document.getElementById('viewPhoto').src = this.dataset.photo;

        const status = this.dataset.status.toLowerCase();
        const badge = document.getElementById('viewStatus');
        badge.textContent = this.dataset.status;
        badge.className = "badge " + (status === 'active' ? 'badge-light-success' : 'badge-light-danger');
      });
    });
  });
</script>
