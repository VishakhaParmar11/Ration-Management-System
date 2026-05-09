
<style>
    
    /* This targets the <li> that has the 'active' class */
.main-menu ul li.active > a {
    text-decoration: none;           /* Remove default link underline */
    border-bottom: 2px solid #000;   /* The Underline: Change #000 to white or your theme color */
    padding-bottom: 5px;             /* Gap between text and line */
    display: inline-block;           /* Keeps the line structured correctly */
}
</style>
<?php
// Get the current page name
$current_page = basename($_SERVER['PHP_SELF']);
?>

<ul>
    <li class="<?php if($current_page == 'index.php'){ echo 'active'; } ?>">
        <a href="index.php">Home</a>
    </li>

    <li class="<?php if($current_page == 'about.php'){ echo 'active'; } ?>">
        <a href="about.php">About Us</a>
    </li>

    <li class="<?php if($current_page == 'branch.php'){ echo 'active'; } ?>">
        <a href="branch.php">Branch</a>
    </li>

    <li class="<?php if($current_page == 'schedual.php'){ echo 'active'; } ?>">
        <a href="schedual.php">Schedule</a>
    </li>

    <li class="menu-item-has-children <?php if($current_page == 'bpl_ration_item.php' || $current_page == 'apl_ration_item.php'){ echo 'active'; } ?>">
        <a href="#">Ration Card</a>
        <ul class="sub-menu">
            <li class="<?php if($current_page == 'bpl_ration_item.php'){ echo 'active'; } ?>">
                <a href="bpl_ration_item.php">BPL Ration Item</a>
            </li>
            <li class="<?php if($current_page == 'apl_ration_item.php'){ echo 'active'; } ?>">
                <a href="apl_ration_item.php">APL Ration Item</a>
            </li>
        </ul>
    </li>

    <li class="<?php if($current_page == 'contact.php'){ echo 'active'; } ?>">
        <a href="contact.php">Contact</a>
    </li>
</ul>