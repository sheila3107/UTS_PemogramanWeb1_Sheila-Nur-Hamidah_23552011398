<?php
require 'db.php';
session_start();
if(!isset($_SESSION['user_id'])){
  header('Location: login.php');
  exit;
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $menu_id = (int)$_POST['menu_id'];
  $qty = max(1, (int)$_POST['qty']);

  // ambil data menu
  $stmt = $mysqli->prepare("SELECT id, name, price FROM menu_items WHERE id=? LIMIT 1");
  $stmt->bind_param("i",$menu_id);
  $stmt->execute();
  $res = $stmt->get_result();
  if($res->num_rows === 0){
    header('Location: menu.php');
    exit;
  }
  $menu = $res->fetch_assoc();

  if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
  // jika sudah ada, tambahkan qty
  if(isset($_SESSION['cart'][$menu_id])){
    $_SESSION['cart'][$menu_id]['qty'] += $qty;
  } else {
    $_SESSION['cart'][$menu_id] = [
      'id' => $menu['id'],
      'name' => $menu['name'],
      'price' => $menu['price'],
      'qty' => $qty
    ];
  }

  header('Location: cart.php');
  exit;
} else {
  header('Location: menu.php');
  exit;
}
?>
