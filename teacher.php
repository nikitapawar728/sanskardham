<?php include __DIR__.'/admin_header.php'; ?>

<?php
// Ensure teachers table has image_path column
try {
  $conn->query("ALTER TABLE teachers ADD COLUMN IF NOT EXISTS image_path VARCHAR(255) DEFAULT NULL AFTER qualification");
} catch (Exception $e) {
  // Column might already exist, ignore
}

// dropdown data
$depts = $conn->query("SELECT id,name FROM departments ORDER BY name");

// Option A: promote an existing user (role teacher or any)
$users = $conn->query("SELECT id, full_name, email FROM users ORDER BY full_name");

// Handle image upload
$teacher_images_dir = __DIR__ . '/assets/images/teachers/';
if (!is_dir($teacher_images_dir)) {
  mkdir($teacher_images_dir, 0777, true);
}

// Upload teacher image
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['teacher_image']) && $_FILES['teacher_image']['error'] === UPLOAD_ERR_OK) {
  $teacher_id = (int)($_POST['teacher_id'] ?? 0);
  if ($teacher_id > 0) {
    $file = $_FILES['teacher_image'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
      $filename = 'teacher_' . $teacher_id . '_' . time() . '.' . $ext;
      $target = $teacher_images_dir . $filename;
      if (move_uploaded_file($file['tmp_name'], $target)) {
        $image_path = 'assets/images/teachers/' . $filename;
        // Delete old image if exists
        $old_img = $conn->query("SELECT image_path FROM teachers WHERE id=$teacher_id")->fetch_assoc()['image_path'] ?? '';
        if ($old_img && file_exists(__DIR__ . '/' . $old_img)) {
          unlink(__DIR__ . '/' . $old_img);
        }
        $stmt = $conn->prepare("UPDATE teachers SET image_path=? WHERE id=?");
        $stmt->bind_param('si', $image_path, $teacher_id);
        $stmt->execute();
        $msg = 'Teacher image uploaded successfully.';
      }
    }
  }
}

// create teacher
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['user_id'])) {
  $user_id = (int)($_POST['user_id'] ?? 0);
  $dept_id = (int)($_POST['department_id'] ?? 0);
  $qual    = trim($_POST['qualification'] ?? '');

  if ($user_id<=0) { $err='Select a user.'; }
  else {
    // ensure role_id = 2 (teacher)
    $stmt=$conn->prepare("UPDATE users SET role_id=2 WHERE id=?");
    $stmt->bind_param('i',$user_id); $stmt->execute();

    // insert teacher row if not exists
    $stmt=$conn->prepare("INSERT IGNORE INTO teachers (user_id, department_id, qualification, hire_date) VALUES (?,?,?,CURDATE())");
    $stmt->bind_param('iis', $user_id, $dept_id, $qual);
    try { $stmt->execute(); $msg='Teacher saved.'; } catch(Throwable $e){ $err=$e->getMessage(); }
  }
}

// delete
if (isset($_GET['delete'])) {
  $tid=(int)$_GET['delete'];
  $stmt=$conn->prepare("DELETE FROM teachers WHERE id=?");
  $stmt->bind_param('i',$tid);
  try{$stmt->execute(); $msg='Teacher deleted.';}catch(Throwable $e){$err=$e->getMessage();}
}

$list = $conn->query("SELECT t.id, t.image_path, u.full_name, u.email, d.name AS dept, t.qualification
                      FROM teachers t
                      JOIN users u ON u.id=t.user_id
                      LEFT JOIN departments d ON d.id=t.department_id
                      ORDER BY u.full_name");
?>

<h3 class="mb-3">Manage Teachers</h3>
<?php if(!empty($msg)): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if(!empty($err)): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="card mb-3">
  <div class="card-header"><h5 class="mb-0">Add New Teacher</h5></div>
  <div class="card-body">
    <form class="row g-2" method="post">
      <div class="col-md-4">
        <select class="form-select" name="user_id" required>
          <option value="">Select existing user…</option>
          <?php while($u=$users->fetch_assoc()): ?>
            <option value="<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['full_name'].' ('.$u['email'].')') ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <select class="form-select" name="department_id">
          <option value="0">No Department</option>
          <?php while($d=$depts->fetch_assoc()): ?>
            <option value="<?= (int)$d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3"><input class="form-control" name="qualification" placeholder="Qualification"></div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Save</button></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header"><h5 class="mb-0">All Teachers</h5></div>
  <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th>#</th>
          <th>Photo</th>
          <th>Name</th>
          <th>Email</th>
          <th>Department</th>
          <th>Qualification</th>
          <th style="width:200px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $n=1; while($r=$list->fetch_assoc()): ?>
          <tr>
            <td><?= $n++ ?></td>
            <td>
              <?php if (!empty($r['image_path']) && file_exists(__DIR__ . '/' . $r['image_path'])): ?>
                <img src="<?= htmlspecialchars($r['image_path']) ?>" alt="<?= htmlspecialchars($r['full_name']) ?>" 
                     style="width:50px;height:50px;object-fit:cover;border-radius:50%;">
              <?php else: ?>
                <div style="width:50px;height:50px;border-radius:50%;background:#e5e7eb;display:flex;align-items:center;justify-content:center;color:#64748b;font-size:20px;">👤</div>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['email']) ?></td>
            <td><?= htmlspecialchars($r['dept'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($r['qualification'] ?? 'N/A') ?></td>
            <td>
              <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#uploadModal<?= $r['id'] ?>">Upload Image</button>
              <a class="btn btn-sm btn-outline-danger" href="?delete=<?= (int)$r['id'] ?>" onclick="return confirm('Delete this teacher?')">Delete</a>
            </td>
          </tr>
          
          <!-- Upload Image Modal -->
          <div class="modal fade" id="uploadModal<?= $r['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Upload Image for <?= htmlspecialchars($r['full_name']) ?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" enctype="multipart/form-data">
                  <div class="modal-body">
                    <input type="hidden" name="teacher_id" value="<?= $r['id'] ?>">
                    <div class="mb-3">
                      <label class="form-label">Select Image (JPG, PNG, GIF)</label>
                      <input type="file" name="teacher_image" class="form-control" accept="image/*" required>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__.'/admin_footer.php'; ?>
