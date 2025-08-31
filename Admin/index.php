<?php
include('includes/header.php');
require_once 'code.php';
if(!isset($_SESSION['user'])){
   header("Location: login.php");
}




include('includes/navbar.php');
?>


<div id="layoutSidenav">
    <?php
    include('includes/side_menu.php');
    include('includes/side_menu_main.php');
    ?>


</div>

<?php
include('includes/scripts.php');
include('includes/footer.php');
?>