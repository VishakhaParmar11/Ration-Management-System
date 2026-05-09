<?php 
include("../../code/connection.php");

if ($_SESSION['branch_id']=="" or $_SESSION['branch_title']=="" or $_SESSION['branch_username']=="" ) {
  // code...
echo "<script>
window.location.href='login.php';
</script>";

}
$ids=$_SESSION['branch_id'];
$query = "SELECT * FROM tbl_branch WHERE branch_id = $ids";
$result = mysqli_query($conn, $query);
    $row_br = mysqli_fetch_assoc($result);

//    echo "<script>alert('".."');</script>";

 ?><!DOCTYPE html >
<html lang="en">
  
<!-- Mirrored from admin.pixelstrap.net/admiro/template/task.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:21:06 GMT -->
<head>
<title>Ration Portal</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- <use href="https://admin.pixelstrap.net/admiro/assets/svg/icon-sprite.svg#edit-content"></use> -->

    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com/"/>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,200;6..12,300;6..12,400;6..12,500;6..12,600;6..12,700;6..12,800;6..12,900;6..12,1000&amp;display=swap" rel="stylesheet"/>
    <!-- Flag icon css -->
    <link rel="stylesheet" href="../assets/css/vendors/flag-icon.css"/>
    <!-- iconly-icon-->
    <link rel="stylesheet" href="../assets/css/iconly-icon.css"/>
    <link rel="stylesheet" href="../assets/css/bulk-style.css"/>
    <!-- iconly-icon-->
    <link rel="stylesheet" href="../assets/css/themify.css"/>
    <link rel="icon" type="image/png" href="../code/icon.png">
    <!--fontawesome-->
    <link rel="stylesheet" href="../assets/css/fontawesome-min.css"/>
    <!-- Whether Icon css-->
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/weather-icons/weather-icons.min.css"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/scrollbar.css"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/simple-datatables/dist/style.css"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/slick.css"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/slick-theme.css"/>
    <!-- App css -->
    
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Admiro admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities."/>
    <meta name="keywords" content="admin template, Admiro admin template, best javascript admin, dashboard template, bootstrap admin template, responsive admin template, web app"/>
    <meta name="author" content="pixelstrap"/>
    <title>Ration Portal</title>
    <!-- Favicon icon-->
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.googleapis.com/"/>
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:opsz,wght@6..12,200;6..12,300;6..12,400;6..12,500;6..12,600;6..12,700;6..12,800;6..12,900;6..12,1000&amp;display=swap" rel="stylesheet"/>
    <!-- Flag icon css -->
    <link rel="stylesheet" href="../assets/css/vendors/flag-icon.css"/>
    <!-- iconly-icon-->
    <link rel="stylesheet" href="../assets/css/iconly-icon.css"/>
    <link rel="stylesheet" href="../assets/css/bulk-style.css"/>
    <!-- iconly-icon-->
    <link rel="stylesheet" href="../assets/css/themify.css"/>
    <!--fontawesome-->
    <link rel="stylesheet" href="../assets/css/fontawesome-min.css"/>
    <!-- Whether Icon css-->
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/weather-icons/weather-icons.min.css"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/scrollbar.css"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/select2.css"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/date-picker.css"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/slick.css"/>
    <link rel="stylesheet" type="text/css" href="../assets/css/vendors/slick-theme.css"/>
    <!-- App css -->
    <link id="color" rel="stylesheet" href="../assets/css/color-1.css" media="screen"/>
    <link rel="stylesheet" href="../assets/css/style.css"/>


    <link rel="icon" type="image/png" href="../assets/images/logo/icon.png"> 
  </head>
  <body>
    <!-- page-wrapper Start-->
    <!-- tap on top starts-->
    <div class="tap-top"><i class="iconly-Arrow-Up icli"></i></div>
    <!-- tap on tap ends-->
    <!-- loader-->
    <div class="loader-wrapper">
      <div class="loader"><span></span><span></span><span></span><span></span><span></span></div>
    </div>
    <div class="page-wrapper compact-wrapper" id="pageWrapper"> 
      <header class="page-header row">
        <div class="logo-wrapper d-flex align-items-center col-auto"><a href="index.html"><img class="light-logo img-fluid" src="../assets/images/logo/logo-1.png" style="width:120px;" alt="logo"/><img class="dark-logo img-fluid" src="../assets/images/logo/logo-dark.png" alt="logo"/></a>

          <a class="close-btn toggle-sidebar" href="javascript:void(0)">
  <i class="fa-solid fa-bars"></i>
</a>


          </div>
        <div class="page-main-header col">
          <div class="header-left">
            <form class="form-inline search-full col" action="#" method="get">
              <div class="form-group w-100">
                <div class="Typeahead Typeahead--twitterUsers">
                  <div class="u-posRelative">
                    <input class="demo-input Typeahead-input form-control-plaintext w-100" type="text" placeholder="Search Admiro .." name="q" title="" autofocus="autofocus"/>
                    <div class="spinner-border Typeahead-spinner" role="status"><span class="sr-only">Loading...</span></div><i class="close-search" data-feather="x"></i>
                  </div>
                  <div class="Typeahead-menu"></div>
                </div>
              </div>
            </form>
           

            <!-- <div class="form-group-header d-lg-block d-none">
  <div class="Typeahead Typeahead--twitterUsers">
    <div class="u-posRelative d-flex align-items-center position-relative"> --> 
      
      <!-- Fixed input: use form-control instead of form-control-plaintext -->
      <!-- <input 
        id="searchBox"
        class="demo-input py-2 px-3 Typeahead-input form-control w-100" 
        type="text" 
        placeholder="Type to Search..." 
        name="q" 
        title=""
        autocomplete="off"
      />
      <i class="fa-solid fa-magnifying-glass search-bg ms-2"></i> -->

      <!-- Suggestions container -->
     <!--  <ul id="suggestionList" class="list-group position-absolute w-100 shadow mt-1" 
          style="top: 100%; left: 0; display: none; z-index: 1000;"></ul>
    </div>
  </div>
</div> -->

<div class="form-group-header d-lg-block d-none"> 
  <div class="Typeahead Typeahead--twitterUsers"> 
    <div class="u-posRelative d-flex align-items-center"> 
      <input id="searchBox" class="demo-input py-0 Typeahead-input form-control-plaintext w-100" type="text" placeholder="Type to Search Any Pages..." name="q" title=""/>
      <ul id="suggestionList" class="list-group position-absolute w-100 shadow mt-1" 
          style="top: 100%; left: 0; display: none; z-index: 1000;"></ul>
          <i class="fa-solid fa-magnifying-glass search-bg"></i> </div> </div> </div>

<script>
  // Example page list
  const pages = [
    { title: "Dashboard", url: "dashboard.php" },
    { title: "User Analysis", url: "index.php" },
    { title: "Container Analysis", url: "container_analysis.php" },
    { title: "Manage Branch", url: "edit-profile.php" },
    { title: "All Branch Users", url: "all_branch_users.php" },
    { title: "Add Ration Item", url: "add_ration_item.php" },
    { title: "Manage Ration Item", url: "manage_ration_item.php" },
    { title: "Branch Schedule", url: "branch_schedule.php" },
    { title: "Delivery", url: "user_confirmation.php" },
    { title: "Add Payment", url: "add_payment.php" },
    { title: "Manage Payment", url: "manage_payment.php" },
    { title: "Contact", url: "manage_contact.php" },
    { title: "Logout", url: "logout.php" },
    { title: "Allocation", url: "allocation.php" },
    { title: "Add Container", url: "add_container.php" },
    { title: "Manage Container", url: "manage_container.php" },
    { title: "Add Shopkeeper", url: "add_shopkeeper.php" },
    { title: "Manage Shopkeeper", url: "manage_shopkeeper.php" },
    { title: "Manage Report", url: "report.php" },
    { title: "All Branch Users", url: "all_main_branch.php" }
    
  ];

  const searchBox = document.getElementById("searchBox");
  const suggestionList = document.getElementById("suggestionList");

  searchBox.addEventListener("keyup", function() {
    const query = this.value.toLowerCase();
    suggestionList.innerHTML = "";

    if (query.length > 1) {
      const filtered = pages.filter(page => page.title.toLowerCase().includes(query));

      if (filtered.length > 0) {
        filtered.forEach(page => {
          const li = document.createElement("li");
          li.classList.add("list-group-item", "suggestion-item");
          li.innerHTML = `<a href="${page.url}" class="text-decoration-none text-dark">${page.title}</a>`;
          suggestionList.appendChild(li);
        });
      } else {
        suggestionList.innerHTML = `<li class="list-group-item text-muted">No results found</li>`;
      }

      suggestionList.style.display = "block";
    } else {
      suggestionList.style.display = "none";
    }
  });

  // Hide suggestions if clicked outside
  document.addEventListener("click", function(e) {
    if (!searchBox.contains(e.target) && !suggestionList.contains(e.target)) {
      suggestionList.style.display = "none";
    }
  });
</script>


          </div>
          <div class="nav-right">
            <ul class="header-right"> 
            


              



              <li class="search d-lg-none d-flex"> <a href="javascript:void(0)">
                  <svg>
                    <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#Search"></use>
                  </svg></a></li>
             


<li>
  <a class="dark-mode" href="javascript:void(0)">
    <i class="fa-solid fa-moon"></i>
  </a>
</li>
  





     <?php
// Fetch notifications
$sql = "SELECT `id`, `date`, `notification_msg`, `expiery_date`, `name` FROM `tbl_branch_notification` ORDER BY id DESC LIMIT 5";
$result = mysqli_query($conn, $sql);
$notification_count = mysqli_num_rows($result);
?>

<li class="custom-dropdown">
  <a href="javascript:void(0)">
    <i class="fa-solid fa-bell"></i>
    <span class="badge rounded-pill badge-primary"><?= $notification_count ?></span>
  </a>

  <div class="custom-menu notification-dropdown py-0 overflow-hidden">
    <h3 class="title bg-primary-light dropdown-title">
      Notification <a href="manage_contact.php"><span class="font-primary">View all</span></a>
    </h3>
    
    <ul class="activity-timeline">
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <li class="d-flex align-items-start">
          <div class="activity-line"></div>
          <div class="activity-dot-primary"></div>
          <div class="flex-grow-1">
            <h6 class="f-w-600 font-primary">
              <?= htmlspecialchars(date('d-m-Y', strtotime($row['date']))) ?>
              <span>Today</span>
              <span class="circle-dot-primary float-end">
                <svg class="circle-color">
                  <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#circle"></use>
                </svg>
              </span>
            </h6>
            <h5><?= htmlspecialchars($row['name']) ?></h5>
            <p class="mb-0"><?= htmlspecialchars($row['notification_msg']) ?></p>
          </div>
        </li>
      <?php } ?>
    </ul>
  </div>
</li>




<li>
  <a class="full-screen" href="javascript:void(0)">
    <i class="fa-solid fa-expand"></i>
  </a>
</li>







              <li class="profile-nav custom-dropdown">
                <div class="user-wrap">
                  <div class="user-img">


  <?php 
                    // Display from uploads/ folder
                    $display_img = !empty($row_br['profile_image']) ? "uploads/".$row_br['profile_image'] : "../assets/images/user/7.jpg";
                ?>
              


                    <img src="<?= $display_img ?>" alt="user"/>



                  </div>
                  <div class="user-content">
                    <h6 value=""><?= $row_br['branch_title'] ?></h6>
                    <p class="mb-0"><?= $row_br['role'] ?><i class="fa-solid fa-chevron-down"></i></p>
                  </div>
                </div>

                <div class="custom-menu overflow-hidden">
                  <ul class="profile-body">
                   
<li class="d-flex">
  <i class="fa-solid fa-user svg-color" style="font-size: 15px;"></i>
  <a class="ms-2" href="edit-profile.php">Account</a>
</li>

<li class="d-flex">
  <i class="fa-solid fa-envelope svg-color" style="font-size: 15px;"></i>
  <a class="ms-2" href="manage_contact.php">Inbox</a>
</li>

<li class="d-flex">
  <i class="fa-solid fa-right-from-bracket svg-color" style="font-size: 15px;"></i>
  <a class="ms-2" href="logout.php">Log Out</a>
</li>


                  </ul>
                </div>

              </li>
            </ul>
          </div>
        </div>
      </header>


       <!-- Page Body Start-->
      <div class="page-body-wrapper"> 
        <!-- Page sidebar start-->
        <aside class="page-sidebar"> 
          <div class="left-arrow" id="left-arrow"><i data-feather="arrow-left"></i></div>
          <div class="main-sidebar" id="main-sidebar">
            <ul class="sidebar-menu" id="simple-bar">
              <li class="pin-title sidebar-main-title">  
                <div> 
                  <h5 class="sidebar-title f-w-700">Pinned</h5>
                </div>
              </li>




              <li class="sidebar-main-title">
                <div>
                  <h5 class="lan-1 f-w-700 sidebar-title">General</h5>
                </div>
              </li>
             
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


              <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <!-- Assuming the iconly-sprite.svg is inside assets/svg/ folder -->
<i class="fa-solid fa-circle-nodes"></i>

                  <h6>Dashboards</h6><span class="badge">2</span></a>
                <ul class="sidebar-submenu">
                  
                  <li><a href="index.php">User&nbsp;Analysis</a></li>
                  <li> <a href="container_analysis.php">Container&nbsp;Analysis</a></li>
                </ul>
              </li>
           


 <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-store"></i>
                  <h6>Branch</h6><span class="badge">3</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="all_main_branch.php">All&nbsp;Branch </a></li>
                  <li><a href="edit-profile.php">Manage&nbsp;Branch </a></li>
                  <li><a href="all_branch_users.php">All&nbsp;Branch&nbsp;Users </a></li>

                </ul>
              </li>


              <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-cart-shopping"></i>
                  <h6>Ration</h6><span class="badge">2</span></a>
                <ul class="sidebar-submenu">
                  <li> <a href="add_ration_item.php">Add&nbsp;Ration&nbsp;Item</a></li>
                  <li><a href="manage_ration_item.php">Manage&nbsp;Ration&nbsp;Item </a></li>
                </ul>
              </li>
           

<?php 
if ($_SESSION['role']=="admin") {
 ?>

<li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-receipt"></i>
                  <h6>Ration&nbsp;Allocation</h6><span class="badge">1</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="allocation.php">Allocation</a></li>
                </ul>
              </li>
            <?php } ?>





              <?php 
if ($_SESSION['role']=="admin") {
 ?>
              <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-truck"></i>
                  <h6>Container&nbsp;Tracking</h6><span class="badge">2</span></a>
                <ul class="sidebar-submenu">
                   <li><a href="add_container.php">Add&nbsp;Container </a></li>
                  <li><a href="manage_container.php">Manage&nbsp;Container </a></li>
                </ul>
              </li>

<?php } ?>






<?php 
if ($_SESSION['role']=="admin") {
 ?>

 <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-user"></i>
                  <h6>Shopkeeper</h6><span class="badge">2</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="add_shopkeeper.php">Add&nbsp;Shopkeeper </a></li>

                  <li><a href="manage_shopkeeper.php">Manage&nbsp;Shopkeeper </a></li>
                </ul>
              </li>
<?php } ?>



 <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-calendar"></i>
                  <h6>Schedule</h6><span class="badge">1</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="branch_schedule.php">Branch&nbsp;Schedule</a></li>
                </ul>
              </li>



              <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-square-check"></i>
                  <h6>Delivery</h6><span class="badge">1</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="user_confirmation.php">Confirmation</a></li>
                </ul>
              </li>


 <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-money-bill-wave"></i>
                  <h6>Payment</h6><span class="badge">2</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="add_payment.php">Add&nbsp;Payment </a></li>
                  <li><a href="manage_payment.php">Manage&nbsp;Payment </a></li>
                </ul>
              </li>

              <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-phone"></i>
                  <h6>Contact</h6><span class="badge">1</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="manage_contact.php">Manage&nbsp;Contact </a></li>
                </ul>
              </li>




<?php 
if ($_SESSION['role']=="admin") {
 ?>

               <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-receipt"></i>
                  <h6>Report</h6><span class="badge">1</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="report.php">Manage&nbsp;Report </a></li>
                </ul>
              </li>

<?php } ?>


              <li class="sidebar-list"> <i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="logout.php">
                  <i class="fa-solid fa-right-from-bracket"></i>
                  <h6 class="f-w-600">Logout</h6></a></li>
            </ul>
          </div>
          <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </aside>


        <!-- Page sidebar end-->
        <div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-sm-6 col-12"> 
                  
                </div>
                <div class="col-sm-6 col-12">
                  <ol class="breadcrumb">
                    <!-- <li class="breadcrumb-item"><a href="index.html"><i class="iconly-Home icli svg-color"></i></a></li> -->
                    <!-- <li class="breadcrumb-item">Apps</li>
                    <li class="breadcrumb-item active">Tasks</li> -->
                  </ol>
                </div>
              </div>
            </div>
          </div>

