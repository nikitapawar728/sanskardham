<?php include __DIR__.'/admin_header.php'; ?>

<?php
// dropdown data
$mediums  = $conn->query("SELECT id,name FROM mediums ORDER BY name");
$teachers = $conn->query("SELECT t.id, u.full_name FROM teachers t JOIN users u ON u.id=t.user_id ORDER BY u.full_name");

// create
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name  = trim($_POST['name'] ?? '');
  $sec   = trim($_POST['section'] ?? '');
  $mid   = (int)($_POST['medium_id'] ?? 0);
  $ctid  = ($_POST['class_teacher_id'] ?? '') === '' ? null : (int)$_POST['class_teacher_id'];

  if ($name==='') { $err='Class name required.'; }
  else {
    $stmt = $conn->prepare("INSERT INTO classes (name, section, medium_id, class_teacher_id) VALUES (?,?,?,?)");
    $stmt->bind_param('ssii', $name, $sec, $mid, $ctid);
    try { $stmt->execute(); $msg='Class added.'; } catch(Throwable $e){ $err=$e->getMessage(); }
  }
}

// delete
if (isset($_GET['delete'])) {
  $id=(int)$_GET['delete'];
  $stmt=$conn->prepare("DELETE FROM classes WHERE id=?");
  $stmt->bind_param('i',$id);
  try{$stmt->execute(); $msg='Class deleted.';}catch(Throwable $e){$err=$e->getMessage();}
}

// list
$list=$conn->query("SELECT c.id,c.name,c.section,m.name AS medium,t.id as t_id, u.full_name
                    FROM classes c
                    LEFT JOIN mediums m ON m.id=c.medium_id
                    LEFT JOIN teachers t ON t.id=c.class_teacher_id
                    LEFT JOIN users u ON u.id=t.user_id
                    ORDER BY c.name,c.section");
?>

<h3 class="mb-3">Class</h3>
<?php if(!empty($msg)): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if(!empty($err)): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<form class="row g-2 mb-3" method="post">
  <div class="col-md-3"><input class="form-control" name="name" placeholder="Class name (e.g., Grade 10)" required></div>
  <div class="col-md-2"><input class="form-control" name="section" placeholder="Section (e.g., A)"></div>
  <div class="col-md-3">
    <select class="form-select" name="medium_id" required>
      <option value="">Select Medium</option>
      <?php while($m=$mediums->fetch_assoc()): ?>
        <option value="<?= (int)$m['id'] ?>"><?= htmlspecialchars($m['name']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-3">
    <select class="form-select" name="class_teacher_id">
      <option value="">Class Teacher (optional)</option>
      <?php while($t=$teachers->fetch_assoc()): ?>
        <option value="<?= (int)$t['id'] ?>"><?= htmlspecialchars($t['full_name']) ?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-1"><button class="btn btn-primary w-100">Add</button></div>
</form>

<div class="card">
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead><tr><th>#</th><th>Class</th><th>Section</th><th>Medium</th><th>Class Teacher</th><th style="width:120px">Action</th></tr></thead>
      <tbody>
        <?php $n=1; while($r=$list->fetch_assoc()): ?>
          <tr>
            <td><?= $n++ ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= htmlspecialchars($r['section'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['medium'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['full_name'] ?? '') ?></td>
            <td><a class="btn btn-sm btn-outline-danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Delete this class?')">Delete</a></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__.'/admin_footer.php'; ?>
