<?php include("../code/header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Container Analysis Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <!-- ApexCharts CDN -->
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border-radius: 1rem;
    }
    .chart-card {
      padding: 1.5rem;
    }
    .dashboard-title {
      font-weight: 600;
      color: #343a40;
    }
  </style>
</head>
<body>

<div class="container-fluid mt-4">
  <!-- Title -->
  <div class="row mb-4">
    <div class="col-12">
      <h3 class="dashboard-title">
        <i class="fas fa-boxes-stacked text-primary me-2"></i>Container Analysis Dashboard
      </h3>
      <p class="text-muted">Overview of container tracking, quantities, and allocations.</p>
    </div>
  </div>

  <!-- Summary Cards -->
  <div class="row g-4">
    <div class="col-md-3">
      <div class="card text-bg-primary shadow">
        <div class="card-body">
          <h5 class="card-title"><i class="fas fa-truck me-2"></i>Total Deliveries</h5>
          <h3>1,250</h3>
          <p class="text-white-50 mb-0">This Month</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-success shadow">
        <div class="card-body">
          <h5 class="card-title"><i class="fas fa-warehouse me-2"></i>Containers In Stock</h5>
          <h3>820</h3>
          <p class="text-white-50 mb-0">All Branches</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-warning shadow">
        <div class="card-body">
          <h5 class="card-title"><i class="fas fa-sync-alt me-2"></i>In Transit</h5>
          <h3>320</h3>
          <p class="text-white-50 mb-0">Across State</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-bg-danger shadow">
        <div class="card-body">
          <h5 class="card-title"><i class="fas fa-exclamation-triangle me-2"></i>Delayed</h5>
          <h3>45</h3>
          <p class="text-white-50 mb-0">Requires Attention</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Chart Section -->
  <div class="row mt-5">
    <div class="col-12">
      <div class="card shadow chart-card">
        <h5 class="mb-3"><i class="fas fa-chart-bar me-2 text-success"></i>Container Quantity Distribution</h5>
        <div id="containerChart" style="height: 350px;"></div>
      </div>
    </div>
  </div>
</div>

<!-- Chart Script -->
<script>
  var options = {
    chart: {
      type: 'bar',
      height: 350,
      toolbar: { show: false }
    },
    series: [{
      name: 'Quantity (kg)',
      data: [400, 600, 750, 900, 1050, 880, 1200]
    }],
    xaxis: {
      categories: ['Branch A', 'Branch B', 'Branch C', 'Branch D', 'Branch E', 'Branch F', 'Branch G']
    },
    colors: ['#198754'],
    plotOptions: {
      bar: {
        borderRadius: 5,
        columnWidth: '45%'
      }
    },
    dataLabels: {
      enabled: false
    },
    grid: {
      borderColor: '#dee2e6'
    },
    tooltip: {
      theme: 'light'
    },
    legend: {
      position: 'top'
    }
  };

  var chart = new ApexCharts(document.querySelector("#containerChart"), options);
  chart.render();
</script>

</body>
</html>
