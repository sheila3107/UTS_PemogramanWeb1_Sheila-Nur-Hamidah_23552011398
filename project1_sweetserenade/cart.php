<?php
require 'db.php';
session_start();
include 'header.php';
if(!isset($_SESSION['user_id'])){
  header('Location: login.php');
  exit;
}
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
?>
<h2 style="color:#C2185B;">Keranjang</h2>
<?php if(empty($cart)): ?>
  <div class="alert alert-info">Keranjang kosong. Silakan kunjungi <a href="menu.php">menu</a>.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-bordered" style="background:rgba(255,255,255,0.9);">
      <thead>
        <tr>
          <th>Nama Menu</th>
          <th>Harga</th>
          <th>Qty</th>
          <th>Subtotal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($cart as $id => $it): 
          $sub = $it['price'] * $it['qty'];
          $total += $sub;
        ?>
        <tr>
          <td><?php echo htmlspecialchars($it['name']); ?></td>
          <td>Rp <?php echo number_format($it['price'],0,',','.'); ?></td>
          <td><?php echo $it['qty']; ?></td>
          <td>Rp <?php echo number_format($sub,0,',','.'); ?></td>
          <td>
            <form method="post" action="remove_from_cart.php" style="display:inline;">
              <input type="hidden" name="menu_id" value="<?php echo $id; ?>">
              <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <tr>
          <td colspan="3" class="text-end"><strong>Total</strong></td>
          <td colspan="2"><strong>Rp <?php echo number_format($total,0,',','.'); ?></strong></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between">
    <a href="menu.php" class="btn btn-secondary">Lanjut Belanja</a>
    <a href="checkout_print.php" class="btn" style="background:#FFB6C1;color:#5a0b2d;" target="_blank">Cetak Bill</a>
  </div>
<?php endif; ?>

<?php include 'footer.php'; ?>
