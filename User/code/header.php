<?php 
include("../../code/connection.php");

if ($_SESSION['ration_number']==null) 
{
  // code...
echo "<script>
window.location.href='logout.php';
</script>";

}

$query = "SELECT * FROM tbl_branch WHERE branch_id = 1";
$result = mysqli_query($conn, $query);
    $row_br = mysqli_fetch_assoc($result);

//    echo "<script>alert('".."');</script>";

 ?><!DOCTYPE html >
<html lang="en">
  
<!-- Mirrored from admin.pixelstrap.net/admiro/template/task.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:21:06 GMT -->
<head>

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
   <!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Tap to Top -->
<div class="tap-top">
  <i class="fa-solid fa-arrow-up"></i>
</div>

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
            <div class="form-group-header d-lg-block d-none">
              <div class="Typeahead Typeahead--twitterUsers">
                <div class="u-posRelative d-flex align-items-center"> 
                  <input class="demo-input py-0 Typeahead-input form-control-plaintext w-100" type="text" placeholder="Type to Search..." name="q" title=""/><i class="fa-solid fa-magnifying-glass search-bg"></i>

                </div>
              </div>
            </div>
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
<li>
  <a class="full-screen" href="javascript:void(0)">
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i></a>
  </a>
</li>
<li>
  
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

                  <h6>Verify</h6><span class="badge">2</span></a>
                <ul class="sidebar-submenu">
                  <li> <a href="index.php">New&nbsp;Veryfication</a></li>
                  <li><a href="manage_verification.php">History&nbsp;Veryfication</a></li>
                </ul>
              </li>
           
               <li class="sidebar-list"><i class=""></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-credit-card"></i>
                  <h6>Payment</h6><span class="badge">2</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="pay_now.php">Pay&nbsp;Now</a></li>
                  <li><a href="download_coupon.php">Download&nbsp;Coupon</a></li>
                </ul>
              </li>
               <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                 <i class="fa-solid fa-id-card"></i>
                  <h6>Ration Details</h6><span class="badge">1</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="my_ration_card.php">My Ration&nbsp;Card </a></li>
                </ul>
              </li>

               <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                  <i class="fa-solid fa-basket-shopping"></i>
                  <h6>Ration Items</h6><span class="badge">1</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="ration_item.php">View&nbsp;Ration Items</a></li>
                </ul>
              </li>

              <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="javascript:void(0)"> 
                 <i class="fa-solid fa-circle-question"></i>
                  <h6>Help & Support</h6><span class="badge">1</span></a>
                <ul class="sidebar-submenu">
                  <li><a href="manage_contact.php">Manage&nbsp;Contact </a></li>
                </ul>
              </li>

              <li class="sidebar-list"><i class="fa-solid fa-thumbtack"></i><a class="sidebar-link" href="logout.php"> 
                  <i class="fa-solid fa-arrow-right-from-bracket"></i>
                  <h6>Logout</h6><span class="badge"></span></a>
              </li>
  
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

