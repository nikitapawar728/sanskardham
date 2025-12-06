<?php include __DIR__.'/admin_header.php'; ?>

<?php
// CREATE
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['name'])) {
  $name = trim($_POST['name']);
  if ($name!=='') {
    $stmt = $conn->prepare("INSERT INTO mediums(name) VALUES (?)");
    $stmt->bind_param('s', $name);
    try { $stmt->execute(); $msg='Medium added.'; } catch (Throwable $e) { $err=$e->getMessage(); }
  } else { $err='Name is required.'; }
}

// DELETE
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $stmt = $conn->prepare("DELETE FROM mediums WHERE id=?");
  $stmt->bind_param('i', $id);
  try { $stmt->execute(); $msg='Medium deleted.'; } catch (Throwable $e) { $err=$e->getMessage(); }
}

// LIST
$list = $conn->query("SELECT id,name FROM mediums ORDER BY name ASC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Medium</h3>
</div>

<?php if(!empty($msg)): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if(!empty($err)): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<form class="row g-2 mb-3" method="post">
  <div class="col-auto"><input class="form-control" name="name" placeholder="Add new medium (e.g., English)" required></div>
  <div class="col-auto"><button class="btn btn-primary">Add</button></div>
</form>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead><tr><th style="width:80px">#</th><th>Name</th><th style="width:120px">Action</th></tr></thead>
      <tbody>
        <?php $n=1; while($row=$list->fetch_assoc()): ?>
          <tr>
            <td><?= $n++ ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td>
              <a class="btn btn-sm btn-outline-danger" href="?delete=<?= (int)$row['id'] ?>" onclick="return confirm('Delete this medium?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__.'/admin_footer.php'; ?>
