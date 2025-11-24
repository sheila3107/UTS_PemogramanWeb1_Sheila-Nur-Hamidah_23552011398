<?php
include __DIR__ . '/includes/header.php';
$registered = isset($_GET['registered']);
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card p-4">
      <h3 class="mb-3" style="color:#e91e63;">Login</h3>
      <?php if($registered): ?>
        <div class="alert alert-success">Registrasi berhasil. Silakan login.</div>
      <?php endif; ?>
      <form id="loginForm" action="login_process.php" method="post" onsubmit="return validateLogin();">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input name="username" id="username" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" id="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-danger">Login</button>
      </form>
    </div>
  </div>
</div>

<script>
function validateLogin(){
  var u = document.getElementById('username').value.trim();
  var p = document.getElementById('password').value;
  if (u === '' && p === '') {
    alert('Username dan Password harus diisi!');
    return false;
  } else if (u === '') {
    alert('Username harus diisi!');
    return false;
  } else if (p === '') {
    alert('Password harus diisi!');
    return false;
  } else {
    return true;
  }
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
