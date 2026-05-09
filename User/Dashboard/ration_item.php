<?php
include("../code/header.php");
include("../code/connection.php"); // must define $con (mysqli)

// function to map icons
function getItemIcon($itemName) {
  $icons = [
    "rice" => "🍚",
    "wheat" => "🌾",
    "sugar" => "🍬",
    "oil" => "🛢️",
    "kerosene" => "🔥",
    "salt" => "🧂",
    "dal" => "🥣",
    "flour" => "🥯",
  ];
  $key = strtolower($itemName);
  return $icons[$key] ?? "📦"; // default 📦 if not found
}
?>

<style>
/* Gradient circles for icons */
.icon-circle {
  width: 80px; height: 80px;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 2rem;
  color: white;
}
.gradient-green { background: linear-gradient(135deg, #308e87, #4cc9f0); }
.gradient-blue  { background: linear-gradient(135deg, #4361ee, #4895ef); }

/* Item card styling */
.item-card {
  transition: all 0.3s ease;
}
.item-card:hover {
  transform: translateY(-8px) scale(1.03);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.item-card h5 { color: #333; }
.item-card p  { font-size: 0.9rem; }

/* Tab button styling */
.nav-pills .nav-link {
  background: #f5f5f5;
  color: #308e87;
  transition: 0.3s;
}
.nav-pills .nav-link.active {
  background: #308e87;
  color: white;
  box-shadow: 0 4px 15px rgba(48,142,135,0.3);
}

/* Smooth fade-in animation */
.fade-in {
  animation: fadeInUp 0.6s ease;
}
@keyframes fadeInUp {
  from {opacity:0; transform: translateY(20px);}
  to   {opacity:1; transform: translateY(0);}
}
</style>

<div class="container py-5">
  <!-- Title -->
  <h2 class="text-center fw-bold mb-5" style="color:#308e87;">✨ Ration Item Categories</h2>

  <!-- Search Bar -->
  <div class="row mb-4 justify-content-center">
    <div class="col-md-6">
      <div class="input-group shadow-sm rounded-pill overflow-hidden">
        <span class="input-group-text bg-white border-0 ps-4">
          <i class="fas fa-search text-muted"></i>
        </span>
        <input type="text" id="searchInput" 
               class="form-control border-0 shadow-none px-3" 
               placeholder="🔍 Search items...">
      </div>
    </div>
  </div>

  <!-- Tabs -->
  <ul class="nav nav-pills justify-content-center mb-5" id="rationTabs" role="tablist">
    <li class="nav-item mx-2" role="presentation">
      <button class="nav-link active px-4 py-2 rounded-pill fw-semibold shadow-sm" 
              id="apl-tab" data-bs-toggle="tab" data-bs-target="#apl" type="button" role="tab">
        🛒 APL Items
      </button>
    </li>
    <li class="nav-item mx-2" role="presentation">
      <button class="nav-link px-4 py-2 rounded-pill fw-semibold shadow-sm" 
              id="bpl-tab" data-bs-toggle="tab" data-bs-target="#bpl" type="button" role="tab">
        🍚 BPL Items
      </button>
    </li>
  </ul>

  <!-- Tab Content -->
  <div class="tab-content" id="rationTabsContent">

    <!-- APL -->
    <div class="tab-pane fade show active" id="apl" role="tabpanel">
      <div class="row g-4">
        <?php
        $query = "
          SELECT i.item_name, a.quantity, i.unit 
          FROM ration_allocation a
          JOIN tbl_branch_ration_item i ON a.item_id = i.item_id
          WHERE a.card_type='APL'
        ";
        $res = mysqli_query($con, $query);
        if(mysqli_num_rows($res) > 0){
          while($row = mysqli_fetch_assoc($res)){ ?>
            <div class="col-md-6 col-lg-4 ration-item fade-in">
              <div class="item-card card border-0 shadow-lg rounded-4 h-100 text-center p-4">
                <div class="icon-circle gradient-green mx-auto mb-3">
                  <?php echo getItemIcon($row['item_name']); ?>
                </div>
                <h5 class="fw-bold"><?php echo htmlspecialchars($row['item_name']); ?></h5>
                <p class="text-muted"><?php echo $row['quantity']." ".$row['unit']; ?></p>
              </div>
            </div>
        <?php }} else { ?>
            <p class="text-center text-muted">No APL items found.</p>
        <?php } ?>
      </div>
    </div>

    <!-- BPL -->
    <div class="tab-pane fade" id="bpl" role="tabpanel">
      <div class="row g-4">
        <?php
        $query = "
          SELECT i.item_name, a.quantity, i.unit 
          FROM ration_allocation a
          JOIN tbl_branch_ration_item i ON a.item_id = i.item_id
          WHERE a.card_type='BPL'
        ";
        $res = mysqli_query($con, $query);
        if(mysqli_num_rows($res) > 0){
          while($row = mysqli_fetch_assoc($res)){ ?>
            <div class="col-md-6 col-lg-4 ration-item fade-in">
              <div class="item-card card border-0 shadow-lg rounded-4 h-100 text-center p-4">
                <div class="icon-circle gradient-blue mx-auto mb-3">
                  <?php echo getItemIcon($row['item_name']); ?>
                </div>
                <h5 class="fw-bold"><?php echo htmlspecialchars($row['item_name']); ?></h5>
                <p class="text-muted"><?php echo $row['quantity']." ".$row['unit']; ?></p>
              </div>
            </div>
        <?php }} else { ?>
            <p class="text-center text-muted">No BPL items found.</p>
        <?php } ?>
      </div>
    </div>

  </div>
</div>

<script>
// Live search filter
document.getElementById("searchInput").addEventListener("keyup", function() {
  let filter = this.value.toLowerCase();
  document.querySelectorAll(".ration-item").forEach(card => {
    let text = card.innerText.toLowerCase();
    card.style.display = text.includes(filter) ? "" : "none";
  });
});
</script>

<?php include("../code/footer.php"); ?>
