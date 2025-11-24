<?php
include __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h3 class="mb-3" style="color:#e91e63;">Daftar Akun</h3>
      <form action="register_process.php" method="post" onsubmit="return validateRegister();">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input name="username" id="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" id="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-danger">Register</button>
      </form>
    </div>
  </div>
</div>

<script>
function validateRegister() {
  var u = document.getElementById('username').value.trim();
  var e = document.getElementById('email').value.trim();
  var p = document.getElementById('password').value;
  if (u === '' || e === '' || p === '') {
    alert('Semua field harus diisi!');
    return false;
  }
  if (p.length < 6) {
    alert('Password minimal 6 karakter');
    return false;
  }
  return true;
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
