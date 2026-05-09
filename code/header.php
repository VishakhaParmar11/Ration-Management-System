<?php 
include("connection.php");
 ?>
<!doctype html>
<html class="no-js" lang="zxx">
<!-- Mirrored from themeholy.com/html/frutin/demo/contact.php by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 17 Jul 2025 12:24:37 GMT -->

<head>

    
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Ration Portal</title>
    <meta name="author" content="Frutin">
    <meta name="description" content="Frutin - Organic and Healthy Food HTML Template">
    <meta name="keywords" content="Frutin - Organic and Healthy Food HTML Template">
    <meta name="robots" content="INDEX,FOLLOW">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <link rel="icon" type="image/png" href="code/icon.png">

    <meta name="msapplication-TileColor" content="#ffffff">
    
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,100;9..40,200;9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&amp;family=Lexend:wght@300;400;500;600;700;800;900&amp;family=Lobster&amp;display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/app.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <style> 
.th-btn {
    position: relative;
    z-index: 2;
    overflow: hidden;
    vertical-align: middle;
    display: inline-block;
    border: none;
    text-transform: uppercase;
    text-align: center;
    background-color: var(--theme-color);
    color: var(--white-color);
    font-family: var(--body-font);
    font-size: 14px;
    font-weight: 900;
    line-height: 1;
    padding: 9px 18px;
     min-width: 100px; 
    border-radius: 30px;
}
    </style>
</head>

<body>
    <div class="preloader"><button class="th-btn preloaderCls">Cancel Preloader</button>
        <div class="preloader-inner">
            <div class="loader"><span></span> <span></span> <span></span> <span></span> <span></span> <span></span>
            </div>
        </div>
    </div>
    <div class="sidemenu-wrapper sidemenu-cart d-none d-lg-block">
        <div class="sidemenu-content"><button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
            <div class="widget woocommerce widget_shopping_cart">
                <h3 class="widget_title">Shopping cart</h3>
                <div class="widget_shopping_cart_content">
                    <ul class="woocommerce-mini-cart cart_list product_list_widget">
                        <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                                class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                    src="assets/img/product/product_thumb_1_1.jpg" alt="Cart Image">Bosco Apple
                                Fruit</a> <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span
                                        class="woocommerce-Price-currencySymbol">$</span>940.00</span></span></li>
                        <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                                class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                    src="assets/img/product/product_thumb_1_2.jpg" alt="Cart Image">Green
                                Cauliflower</a> <span class="quantity">1 × <span
                                    class="woocommerce-Price-amount amount"><span
                                        class="woocommerce-Price-currencySymbol">$</span>899.00</span></span></li>
                        <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                                class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                    src="assets/img/product/product_thumb_1_3.jpg" alt="Cart Image">Mandarin orange</a>
                            <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span
                                        class="woocommerce-Price-currencySymbol">$</span>756.00</span></span></li>
                        <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                                class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                    src="assets/img/product/product_thumb_1_4.jpg" alt="Cart Image">Shallot Red
                                onion</a> <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span
                                        class="woocommerce-Price-currencySymbol">$</span>723.00</span></span></li>
                        <li class="woocommerce-mini-cart-item mini_cart_item"><a href="#"
                                class="remove remove_from_cart_button"><i class="far fa-times"></i></a> <a href="#"><img
                                    src="assets/img/product/product_thumb_1_5.jpg" alt="Cart Image">Sour Red Cherry</a>
                            <span class="quantity">1 × <span class="woocommerce-Price-amount amount"><span
                                        class="woocommerce-Price-currencySymbol">$</span>1080.00</span></span></li>
                    </ul>
                    <p class="woocommerce-mini-cart__total total"><strong>Subtotal:</strong> <span
                            class="woocommerce-Price-amount amount"><span
                                class="woocommerce-Price-currencySymbol">$</span>4398.00</span></p>
                    <p class="woocommerce-mini-cart__buttons buttons"><a href="cart.php" class="th-btn wc-forward">View
                            cart</a> <a href="checkout.php" class="th-btn checkout wc-forward">Checkout</a></p>
                </div>
            </div>
        </div>
    </div>







    <div class="popup-search-box d-none d-lg-block"><button class="searchClose"><i class="fal fa-times"></i></button>
        <form action="#">

            <input type="text" placeholder="What are you looking for?" id="searchBox"  autocomplete="off"> 

<ul id="suggestions" class="list-group shadow-lg rounded-3"  
    style="position:absolute; top:100px; left:0; width:100%; display:none; 
           max-height:280px; overflow-y:auto; z-index:999; transition:all 0.3s ease;
           background:#fff; border:1px solid #e0e0e0;">
</ul>
  
            <button type="submit"><i
                    class="fal fa-search"></i></button></form>


    </div>




<script>
// 🔹 Static pages (can later be fetched from DB)
const pages = [
  {title: "Home", url: "index.php", icon:"fa-house"},
  {title: "About Us", url: "about.php", icon:"fa-circle-info"},
  {title: "Contact", url: "contact.php", icon:"fa-envelope"},
  {title: "Ration Items", url: "ration-items.php", icon:"fa-box"},
  {title: "User Login", url: "user-login.php", icon:"fa-user"},
  {title: "Admin Login", url: "admin-login.php", icon:"fa-lock"},
  {title: "BPL Ration", url: "bpl_ration_item.php", icon:"fa-solid fa-basket-shopping"},
  {title: "APL Ration", url: "apl_ration_item.php", icon:"fa-solid fa-basket-shopping"},
  {title: "Schedule", url: "schedual.php", icon:"fa-solid fa-calendar-days"},
  {title: "Branch", url: "branch.php", icon:"fa-solid fa-store"},
  {title: "Terms & Conditions", url: "terms_&_condition.php", icon:"fa-solid fa-file-contract"},
  {title: "Privacy And Policy", url: "privacy_policy.php", icon:"fa-solid fa-shield-halved"},
  {title: "FAQ", url: "faq.php", icon:"fa-solid fa-question-circle"},
  {title: "Help & Support", url: "help_&_support.php", icon:"fa-solid fa-life-ring"}
];

const searchBox = document.getElementById("searchBox");
const suggestions = document.getElementById("suggestions");

searchBox.addEventListener("keyup", function(){
  const query = this.value.toLowerCase();
  suggestions.innerHTML = "";

  if(query.length > 1){
    let matches = pages.filter(p => p.title.toLowerCase().includes(query));
    if(matches.length > 0){
      matches.forEach(p => {
        let li = document.createElement("li");
        li.classList.add("list-group-item", "suggest-item", "d-flex", "align-items-center");
        li.style.cursor = "pointer";
        li.style.transition = "background 0.2s ease";

        li.innerHTML = `
          <i class="fa-solid ${p.icon} me-2 text-primary"></i>
          <a href="${p.url}" class="flex-grow-1" 
             style="text-decoration:none; color:#333; display:block;">${p.title}</a>
        `;

        // Hover effect
        li.addEventListener("mouseenter", () => li.style.background = "#f0f8ff");
        li.addEventListener("mouseleave", () => li.style.background = "transparent");

        suggestions.appendChild(li);
      });
    } else {
      suggestions.innerHTML = `<li class="list-group-item text-muted">No results found</li>`;
    }
    suggestions.style.display = "block";
  } else {
    suggestions.style.display = "none";
  }
});

// Hide suggestions on click outside
document.addEventListener("click", function(e){
  if(!searchBox.contains(e.target) && !suggestions.contains(e.target)){
    suggestions.style.display = "none";
  }
});
</script>










    <div class="th-menu-wrapper">
        <div class="th-menu-area text-center"><button class="th-menu-toggle"><i class="fal fa-times"></i></button>
            <div class="mobile-logo"><a href="home-organic-farm.php"><img src="assets/img/logo.svg" alt="Frutin"></a>
            </div>
            <div class="th-mobile-menu">
                <ul>
                    <li class="menu-item-has-children"><a href="home-organic-farm.php">Home</a>
                        <ul class="sub-menu">
                            <li><a href="home-organic-farm.php">Organic Farm</a></li>
                            <li><a href="home-organic-food.php">Organic Food</a></li>
                            <li><a href="home-mega-shop.php">Mega Shop</a></li>
                        </ul>
                    </li>
                    <li><a href="about.php">About Us</a></li>
                    <li class="menu-item-has-children"><a href="#">Service</a>
                        <ul class="sub-menu">
                            <li><a href="service.php">Service</a></li>
                            <li><a href="service-details.php">Service Details</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children"><a href="#">Pages</a>
                        <ul class="sub-menu">
                            <li class="menu-item-has-children"><a href="#">Shop</a>
                                <ul class="sub-menu">
                                    <li><a href="shop.php">Shop</a></li>
                                    <li><a href="shop-details.php">Shop Details</a></li>
                                    <li><a href="cart.php">Cart Page</a></li>
                                    <li><a href="checkout.php">Checkout</a></li>
                                    <li><a href="wishlist.php">Wishlist</a></li>
                                </ul>
                            </li>
                            <li><a href="team.php">Team</a></li>
                            <li><a href="team-details.php">Team Details</a></li>
                            <li><a href="project.php">Project Gallery</a></li>
                            <li><a href="project-details.php">Project Details</a></li>
                            <li><a href="faq.php">Faq Page</a></li>
                            <li><a href="error.php">Error Page</a></li>
                        </ul>
                    </li>


<!-- 
                    <li class="menu-item-has-children"><a href="#">Blog</a>
                        <ul class="sub-menu">
                            <li><a href="blog.php">Blog</a></li>
                            <li><a href="blog-details.php">Blog Details</a></li>
                        </ul>
                    </li>
 -->


                    <li class="menu-item-has-children"><a href="#">Ration Card</a>
                        <ul class="sub-menu">
                            <li><a href="blog.php">Blog</a></li>
                            <li><a href="blog-details.php">Blog Details</a></li>
                        </ul>
                    </li>



                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
        </div>
    </div>


<style>
    p, .header-links a {
    color: var(--body-color) !important;
}
</style>

    <header class="th-header header-layout1">
        <div class="header-top">
            <div class="container">
                <div class="row justify-content-center justify-content-lg-between align-items-center gy-2">
                    <div class="col-auto d-none d-lg-block">
                        <p class="header-notice"></p>
                    </div>
                    <div class="col-auto">
                        <div class="header-links">
                            <ul>
                                <li class="d-none d-sm-inline-block"><i class="fal fa-location-dot"></i><a
                                        href="https://www.google.com/maps">Palitana , Gujrat - 364270</a>
                                </li>
                                <li>
                                    <div class="social-links"><a href="https://www.facebook.com/"><i
                                                class="fab fa-facebook-f"></i></a> <a href="https://www.twitter.com/"><i
                                                class="fab fa-twitter"></i></a> <a href="https://www.linkedin.com/"><i
                                                class="fab fa-linkedin-in"></i></a> <a
                                            href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a> <a
                                            href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky-wrapper">
            <div class="menu-area">
                <div class="container">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-auto">
                            <div class="header-logo"><a href="index.php"><img src="assets/img/logo1.png" style="width:150px;left:70px; top:-5px; height: 70px; position: relative;"
                                        alt="Frutin"></a></div>
                        </div>
                       








 <div class="col-auto">
                            <nav class="main-menu d-none d-lg-inline-block">

                       <?php include("menu.php"); ?>
</nav><button type="button" class="th-menu-toggle d-block d-lg-none"><i
                                    class="far fa-bars"></i></button>
                        </div>





























                        <div class="col-auto d-none d-xl-block">
                            <div class="header-button"><button type="button" id="searchBox" class="simple-icon searchBoxToggler"><i
 class="far fa-search"></i></button><a href="User/Dashboard/login.php"
                                    class="th-btn "><i class="fas fa-user-circle ms-2" ></i>&nbsp;
                                        Login User<i class="fas fa-chevrons-right ms-2" ></i></a></div>
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </header>