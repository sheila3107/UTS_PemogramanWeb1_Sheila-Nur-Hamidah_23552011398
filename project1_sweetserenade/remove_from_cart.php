<?php
session_start();
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = (int)$_POST['menu_id'];
    if(isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);
    }
}
header('Location: cart.php');
exit;
?>
