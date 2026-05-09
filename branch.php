<?php 
include("code/header.php"); 
?>

<style>
  body {
    background-color: #e9f3f2;
    font-family: 'Segoe UI', sans-serif;
  }

  .branch-card {
    background: white;
    border: none;
    border-radius: 20px;
    overflow: hidden;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  }

  .branch-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
  }

  .card-header {
    background: linear-gradient(135deg, #308e87, #3fb5ac);
    padding: 30px 20px;
    color: white;
    text-align: center;
  }

  .branch-icon {
    background-color: white;
    color: #308e87;
    width: 70px;
    height: 70px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    margin: 0 auto 10px;
    font-size: 30px;
  }

  .branch-title {
    font-size: 20px;
    font-weight: bold;
  }

  .branch-id {
    font-size: 14px;
    opacity: 0.85;
  }

  .card-body {
    padding: 20px;
  }

  .info-row {
    margin-bottom: 10px;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .info-row i {
    color: #308e87;
  }

  .card-footer {
    background-color: #f8f9fa;
    padding: 12px 20px;
    text-align: right;
    font-size: 14px;
    border-top: 1px solid #e0e0e0;
  }

  .status {
    color: #fff;
    background: #308e87;
    padding: 5px 12px;
    border-radius: 50px;
    font-size: 13px;
  }

  .search-box {
    max-width: 400px;
    margin: 0 auto 30px;
  }
</style>

<div class="container py-5">
  <h2 class="text-center mb-4">Branch Information</h2>

  <!-- 🔍 Search Input -->
 <!-- 🔍 Styled Search Input -->
<div class="position-relative search-box mb-4">
  <div class="input-group shadow-sm rounded-pill overflow-hidden">
    <span class="input-group-text bg-white border-0 ps-4">
      <i class="fas fa-search text-muted"></i>
    </span>
    <input
      type="text"
      id="searchInput"
      class="form-control border-0 shadow-none px-3"
      placeholder="Search branches by name, city, PIN..."
      onkeyup="filterCards(); showSuggestions();"
    />
  </div>

  <!-- Suggestion dropdown -->
  <ul id="suggestionList" class="list-group position-absolute w-100 mt-1 shadow-sm d-none rounded-3 z-3" style="max-height: 200px; overflow-y: auto;"></ul>
</div>
<script>
  const suggestions = [
    "Manas Ration Center",
    "Surya Ration Depot",
    "Ahmedabad",
    "Gandhinagar",
    "382350",
    "382010"
  ];

  function showSuggestions() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const list = document.getElementById('suggestionList');
    
    list.innerHTML = '';
    if (input === '') {
      list.classList.add('d-none');
      return;
    }

    const filtered = suggestions.filter(s => s.toLowerCase().includes(input));

    if (filtered.length === 0) {
      list.classList.add('d-none');
      return;
    }

    filtered.forEach(item => {
      const li = document.createElement('li');
      li.classList.add('list-group-item', 'list-group-item-action');
      li.textContent = item;
      li.onclick = () => {
        document.getElementById('searchInput').value = item;
        list.classList.add('d-none');
        filterCards();
      };
      list.appendChild(li);
    });

    list.classList.remove('d-none');
  }

  // Hide suggestions if clicked outside
  document.addEventListener('click', function (e) {
    const list = document.getElementById('suggestionList');
    if (!document.getElementById('searchInput').contains(e.target)) {
      list.classList.add('d-none');
    }
  });
</script>

<?php
    
include("code/connection.php"); // ✅ DB connection

// Fetch branch data
$sql = "SELECT `branch_id`, `branch_title`, `username`, `password_hash`, `branch_address`, `created_at`, 
               `branch_city`, `branch_district`, `branch_state`, `branch_pin`, `role` 
        FROM `tbl_branch`";
$result = mysqli_query($con, $sql);
?>

  <div class="row g-4" id="cardContainer">

<?php 
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){?> 

    <!-- Card 1 -->
    <div class="col-md-6 col-lg-4 branch-card-item">
      <div class="branch-card">
        <div class="card-header">
          <div class="branch-icon">
            <i class="fas fa-store"></i>
          </div>
          <div class="branch-title"><?php echo $row['branch_title']; ?></div>
          <div class="branch-id">ID: <?php echo $row['branch_id']; ?></div>
        </div>
        <div class="card-body">
          <div class="info-row"><i class="fas fa-map-marker-alt"></i> <?php echo $row['branch_address']; ?></div>
          <div class="info-row"><i class="fas fa-city"></i> <?php echo $row['branch_city']; ?>, <?php echo $row['branch_state']; ?></div>
          <div class="info-row"><i class="fas fa-mail-bulk"></i> PIN: <?php echo $row['branch_pin']; ?></div>
        </div>
        <div class="card-footer">
          <span class="status"><?php echo ucfirst($row['role']); ?></span>
        </div>
      </div>
    </div>
  

<?php } 
    } else {
        echo "<p class='text-center text-muted'>No branches found.</p>";
    }
    ?>
    <!-- Card 2 -->
    <div class="col-md-6 col-lg-4 branch-card-item">
      <div class="branch-card">
        <div class="card-header">
          <div class="branch-icon">
            <i class="fas fa-store"></i>
          </div>
          <div class="branch-title">Surya Ration Depot</div>
          <div class="branch-id">ID: BR002</div>
        </div>
        <div class="card-body">
          <div class="info-row"><i class="fas fa-map-marker-alt"></i> Main Road, Sector 21</div>
          <div class="info-row"><i class="fas fa-city"></i> Gandhinagar, Gujarat</div>
          <div class="info-row"><i class="fas fa-mail-bulk"></i> PIN: 382010</div>
        </div>
        <div class="card-footer">
          <span class="status">Pending</span>
        </div>
      </div>
    </div>

    <!-- Add more branch cards similarly -->

  </div>
</div>

<!-- 🔍 JavaScript Search Logic -->
<script>
  function filterCards() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let cards = document.querySelectorAll('.branch-card-item');

    cards.forEach(card => {
      let text = card.innerText.toLowerCase();
      card.style.display = text.includes(input) ? 'block' : 'none';
    });
  }
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<br><br><br>
<?php include("code/footer.php"); ?>
