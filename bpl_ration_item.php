<?php 
include("code/header.php"); 

// 🔹 Fetch live BPL ration items for current month
$sql = "
  SELECT i.item_name, a.quantity, i.unit,i.price_per_unit
  FROM ration_allocation a
  JOIN tbl_branch_ration_item i ON a.item_id = i.item_id
  WHERE a.card_type = 'BPL'
  ORDER BY i.item_name ASC
";

$result = mysqli_query($con, $sql);

$items = [];
if ($result && mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    $gradient = "linear-gradient(135deg,#4facfe,#00f2fe)";
    $icon = "fa-box"; // default fallback icon

    // 🎨 Perfect icon + gradient mapping
    if (stripos($row['item_name'], "wheat") !== false) {
      $gradient = "linear-gradient(135deg,#f9d423,#ff4e50)";
      $icon = "fa-wheat-awn";
    } elseif (stripos($row['item_name'], "rice") !== false) {
      $gradient = "linear-gradient(135deg,#f7971e,#ffd200)";
      $icon = "fa-bowl-rice";
    } elseif (stripos($row['item_name'], "sugar") !== false) {
      $gradient = "linear-gradient(135deg,#2193b0,#6dd5ed)";
      $icon = "fa-cube";
    } elseif (stripos($row['item_name'], "kerosene") !== false) {
      $gradient = "linear-gradient(135deg,#232526,#414345)";
      $icon = "fa-gas-pump";
    } elseif (stripos($row['item_name'], "dal") !== false || stripos($row['item_name'], "pulse") !== false) {
      $gradient = "linear-gradient(135deg,#56ab2f,#a8e063)";
      $icon = "fa-seedling";
    } elseif (stripos($row['item_name'], "salt") !== false) {
      $gradient = "linear-gradient(135deg,#d7d2cc,#304352)";
      $icon = "fa-prescription-bottle"; // FA6: fa-shaker represents spice/salt
    } elseif (stripos($row['item_name'], "oil") !== false) {
      $gradient = "linear-gradient(135deg,#ff9966,#ff5e62)";
      $icon = "fa-droplet";
    } elseif (stripos($row['item_name'], "maize") !== false || stripos($row['item_name'], "corn") !== false) {
      $gradient = "linear-gradient(135deg,#fceabb,#f8b500)";
      $icon = "fa-seedling";
    } elseif (stripos($row['item_name'], "milk") !== false) {
      $gradient = "linear-gradient(135deg,#83a4d4,#b6fbff)";
      $icon = "fa-mug-hot";
    } elseif (stripos($row['item_name'], "tea") !== false) {
      $gradient = "linear-gradient(135deg,#b993d6,#8ca6db)";
      $icon = "fa-mug-saucer";
    } elseif (stripos($row['item_name'], "coffee") !== false) {
      $gradient = "linear-gradient(135deg,#603813,#b29f94)";
      $icon = "fa-mug-hot";
    } elseif (stripos($row['item_name'], "soap") !== false) {
      $gradient = "linear-gradient(135deg,#00c6ff,#0072ff)";
      $icon = "fa-soap";
    } elseif (stripos($row['item_name'], "toothpaste") !== false || stripos($row['item_name'], "tooth") !== false) {
      $gradient = "linear-gradient(135deg,#89f7fe,#66a6ff)";
      $icon = "fa-tooth"; 
    } elseif (stripos($row['item_name'], "onion") !== false) {
      $gradient = "linear-gradient(135deg,#f83600,#f9d423)";
      $icon = "fa-apple-whole"; // simple round icon
    } elseif (stripos($row['item_name'], "potato") !== false) {
      $gradient = "linear-gradient(135deg,#eacda3,#d6ae7b)";
      $icon = "fa-seedling"; // potato fallback
    }

    $items[] = [
      "name"     => $row['item_name'],
      "quantity" => $row['quantity'] . " " . $row['unit'],
      "price_per_unit" => $row['price_per_unit'],
      "icon"     => $icon,
      "gradient" => $gradient
    ];
  }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BPL Ration Items</title>
  
  <style>
    body {
      background: #f3f5f7;
      font-family: 'Segoe UI', sans-serif;
    }
    .hero {
      background: linear-gradient(135deg, #2e7d32, #66bb6a);
      color: white;
      padding: 50px 20px;
      border-radius: 0 0 40px 40px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
      text-align: center;
      margin-bottom: 40px;
    }
    .ration-card {
      border-radius: 25px;
      padding: 30px 20px;
      color: #fff;
      position: relative;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      transition: all 0.3s ease-in-out;
    }
    .ration-card:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 15px 30px rgba(0,0,0,0.25);
    }
    .ration-icon {
      font-size: 55px;
      margin-bottom: 15px;
    }
    .ration-title {
      font-size: 1.3rem;
      font-weight: bold;
    }
    .quantity-ribbon {
      position: absolute;
      top: 15px;
      right: -35px;
      transform: rotate(45deg);
      background: rgba(255,255,255,0.2);
      padding: 5px 40px;
      font-size: 0.9rem;
      font-weight: bold;
      color: #fff;
      backdrop-filter: blur(6px);
    }
    .claim-btn {
      margin-top: 20px;
      border-radius: 25px;
      font-weight: 500;
      font-size: 0.95rem;
      padding: 8px 18px;
      border: none;
      background: rgba(255,255,255,0.2);
      color: #fff;
      transition: background 0.3s;
    }
    .claim-btn:hover {
      background: rgba(255,255,255,0.35);
    }
  </style>
</head>
<body>

<style>
  .page-heading {
    text-align: center;
    margin: 40px 0;
  }
  .page-heading h1 {
    font-size: 2.2rem;
    font-weight: 800;
    color: #2e7d32; /* Deep green for trust */
    letter-spacing: 1px;
  }
  .page-heading p {
    font-size: 1rem;
    color: #555;
    margin-top: 8px;
  }
  .page-heading h1 span {
    color: #ff9800; /* Highlight color */
  }
</style>

<div class="page-heading">
  <h1> Your <span>BPL Ration Items</span></h1>
  <p>See your entitled ration for <?= date("F Y"); ?> in one place</p>
</div>




  <!-- 🔹 Unique Card Layout -->
  <div class="container">
    <div class="row g-4">
      <?php foreach($items as $item): ?>
  <div class="col-md-4 col-lg-3">
    <div class="ration-card text-center" style="background: <?= $item['gradient']; ?>;">
      <div class="quantity-ribbon"><?= $item['quantity']; ?></div>
      <div class="ration-icon">
        <i class="fa <?= $item['icon']; ?>"></i>
      </div>
      <div class="ration-title"><?= $item['name']; ?></div>
      <button class="claim-btn"><i class="fa fa-hand-holding-heart"></i> ₹<?= $item['price_per_unit']; ?></button>
    </div>
  </div>
<?php endforeach; ?>

      <pre>
          

      </pre>
    </div>
  </div>

</body>
</html>


<?php include("code/footer.php"); ?>
   