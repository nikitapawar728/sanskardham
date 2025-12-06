<?php
/**
 * Student Image Upload Helper
 * 
 * This page helps you upload student images to the assets/images/students folder
 * 
 * Usage:
 * 1. Place student photos in: assets/images/students/
 * 2. Name them using one of these formats:
 *    - student_{student_id}.jpg (e.g., student_1.jpg)
 *    - user_{user_id}.jpg (e.g., user_3.jpg)
 *    - roll_{roll_number}.jpg (e.g., roll_10A-01.jpg)
 * 3. Supported formats: JPG, JPEG, PNG
 */

require_once __DIR__ . '/config.php';
require_login();

$msg = '';
$err = '';
$uploaded_files = [];

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['student_images'])) {
    $upload_dir = __DIR__ . '/assets/images/students/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $files = $_FILES['student_images'];
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $max_size = 2 * 1024 * 1024; // 2MB
    
    if (is_array($files['name'])) {
        // Multiple files
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $file_type = $files['type'][$i];
                $file_size = $files['size'][$i];
                
                if (!in_array($file_type, $allowed_types)) {
                    $err = 'Invalid file type. Only JPG, JPEG, PNG allowed.';
                    continue;
                }
                
                if ($file_size > $max_size) {
                    $err = 'File too large. Maximum 2MB allowed.';
                    continue;
                }
                
                $file_name = $files['name'][$i];
                $file_tmp = $files['tmp_name'][$i];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                
                $target_file = $upload_dir . basename($file_name);
                
                if (move_uploaded_file($file_tmp, $target_file)) {
                    $uploaded_files[] = $file_name;
                } else {
                    $err = 'Failed to upload ' . $file_name;
                }
            }
        }
    } else {
        // Single file
        if ($files['error'] === UPLOAD_ERR_OK) {
            $file_type = $files['type'];
            $file_size = $files['size'];
            
            if (!in_array($file_type, $allowed_types)) {
                $err = 'Invalid file type. Only JPG, JPEG, PNG allowed.';
            } elseif ($file_size > $max_size) {
                $err = 'File too large. Maximum 2MB allowed.';
            } else {
                $file_name = $files['name'];
                $file_tmp = $files['tmp_name'];
                $target_file = $upload_dir . basename($file_name);
                
                if (move_uploaded_file($file_tmp, $target_file)) {
                    $uploaded_files[] = $file_name;
                } else {
                    $err = 'Failed to upload ' . $file_name;
                }
            }
        }
    }
    
    if (count($uploaded_files) > 0) {
        $msg = 'Successfully uploaded ' . count($uploaded_files) . ' file(s): ' . implode(', ', $uploaded_files);
    }
}

// Get list of existing student images
$images_dir = __DIR__ . '/assets/images/students/';
$existing_images = [];
if (is_dir($images_dir)) {
    $files = scandir($images_dir);
    foreach ($files as $file) {
        if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'])) {
            $existing_images[] = $file;
        }
    }
    sort($existing_images);
}

// Get students list for reference
$students_list = $conn->query("SELECT s.id, s.roll_no, u.id AS user_id, u.full_name 
                               FROM students s 
                               JOIN users u ON u.id = s.user_id 
                               ORDER BY s.id");
?>

<?php include __DIR__ . '/admin_header.php'; ?>

<style>
.upload-section {
  background: #fff;
  border-radius: 16px;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  margin-bottom: 2rem;
}

.naming-info {
  background: #f8fafc;
  border-left: 4px solid #667eea;
  padding: 1rem;
  border-radius: 8px;
  margin: 1rem 0;
}

.image-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
  gap: 1rem;
  margin-top: 1rem;
}

.image-item {
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 1rem;
  text-align: center;
}

.image-item img {
  width: 100px;
  height: 100px;
  object-fit: cover;
  border-radius: 50%;
  border: 2px solid #667eea;
  margin-bottom: 0.5rem;
}

.students-table {
  margin-top: 1rem;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0" style="font-weight: 800;">📸 Student Images Manager</h2>
  <div>
    <a href="dashboard.php" class="btn btn-outline-secondary">← Back to Dashboard</a>
  </div>
</div>

<?php if ($msg): ?>
  <div class="alert alert-success alert-dismissible fade show">
    <?= htmlspecialchars($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<?php if ($err): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <?= htmlspecialchars($err) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<!-- Upload Section -->
<div class="upload-section">
  <h3 class="mb-3" style="font-weight: 700;">Upload Student Images</h3>
  
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="student_images" class="form-label">Select Student Photos</label>
      <input type="file" class="form-control" id="student_images" name="student_images[]" 
             accept="image/jpeg,image/jpg,image/png" multiple>
      <div class="form-text">You can select multiple images at once. Maximum file size: 2MB per image.</div>
    </div>
    
    <button type="submit" class="btn btn-primary">Upload Images</button>
  </form>
  
  <div class="naming-info">
    <h5 style="font-weight: 700; margin-bottom: 0.5rem;">📝 Naming Convention:</h5>
    <p style="margin-bottom: 0.5rem;"><strong>Use one of these formats:</strong></p>
    <ul style="margin-bottom: 0;">
      <li><code>student_{student_id}.jpg</code> - Example: <code>student_1.jpg</code></li>
      <li><code>user_{user_id}.jpg</code> - Example: <code>user_3.jpg</code></li>
      <li><code>roll_{roll_number}.jpg</code> - Example: <code>roll_10A-01.jpg</code></li>
    </ul>
    <p style="margin-top: 0.5rem; margin-bottom: 0;"><small>Supported formats: JPG, JPEG, PNG</small></p>
  </div>
</div>

<!-- Students Reference -->
<div class="upload-section">
  <h3 class="mb-3" style="font-weight: 700;">Students Reference</h3>
  <p class="text-muted">Use this list to name your image files correctly:</p>
  
  <div class="table-responsive">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>Student ID</th>
          <th>User ID</th>
          <th>Roll No</th>
          <th>Name</th>
          <th>Suggested Filename</th>
        </tr>
      </thead>
      <tbody>
        <?php while($student = $students_list->fetch_assoc()): ?>
          <tr>
            <td><?= (int)$student['id'] ?></td>
            <td><?= (int)$student['user_id'] ?></td>
            <td><?= htmlspecialchars($student['roll_no'] ?? 'N/A') ?></td>
            <td><?= htmlspecialchars($student['full_name']) ?></td>
            <td>
              <code>student_<?= (int)$student['id'] ?>.jpg</code>
              <?php if ($student['roll_no']): ?>
                <br><code>roll_<?= htmlspecialchars(preg_replace('/[^a-zA-Z0-9]/', '_', $student['roll_no'])) ?>.jpg</code>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Existing Images -->
<div class="upload-section">
  <h3 class="mb-3" style="font-weight: 700;">Uploaded Images (<?= count($existing_images) ?>)</h3>
  
  <?php if (count($existing_images) > 0): ?>
    <div class="image-grid">
      <?php foreach ($existing_images as $image): ?>
        <div class="image-item">
          <img src="../assets/images/students/<?= htmlspecialchars($image) ?>" 
               alt="<?= htmlspecialchars($image) ?>"
               onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\'%3E%3Crect fill=\'%23ddd\' width=\'100\' height=\'100\'/%3E%3Ctext fill=\'%23999\' x=\'50\' y=\'50\' text-anchor=\'middle\' dy=\'.3em\'%3ENo Image%3C/text%3E%3C/svg%3E';">
          <div style="font-size: 0.75rem; color: #64748b; word-break: break-word;">
            <?= htmlspecialchars($image) ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="text-muted">No images uploaded yet. Upload student photos using the form above.</p>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/admin_footer.php'; ?>

