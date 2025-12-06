<?php include __DIR__.'/admin_header.php'; ?>

<?php
$role = isset($_GET['role']) ? (int)$_GET['role'] : 0;
if ($role) {
  $stmt = $conn->prepare("SELECT u.id, u.full_name, u.email, r.name AS role
                          FROM users u JOIN roles r ON r.id=u.role_id
                          WHERE u.role_id=? ORDER BY u.full_name");
  $stmt->bind_param('i',$role); $stmt->execute(); $list=$stmt->get_result();
} else {
  $list = $conn->query("SELECT u.id, u.full_name, u.email, r.name AS role
                        FROM users u JOIN roles r ON r.id=u.role_id
                        ORDER BY u.full_name");
}
$roles = $conn->query("SELECT id,name FROM roles ORDER BY id");
?>

<h3 class="mb-3">People</h3>

<form class="row g-2 mb-3" method="get">
  <div class="col-md-3">
    <select class="form-select" name="role" onchange="this.form.submit()">
      <option value="0">All Roles</option>
      <?php while($r=$roles->fetch_assoc()): ?>
        <option value="<?= (int)$r['id'] ?>" <?= $role===(int)$r['id']?'selected':'' ?>>
          <?= htmlspecialchars(ucfirst($r['name'])) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>
</form>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th></tr></thead>
      <tbody>
        <?php $n=1; while($u=$list->fetch_assoc()): ?>
          <tr>
            <td><?= $n++ ?></td>
            <td><?= htmlspecialchars($u['full_name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['role']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__.'/admin_footer.php'; ?>
