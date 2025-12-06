<?php include __DIR__.'/admin_header.php'; ?>

<?php
// Ensure timetables table exists
try {
  $conn->query("CREATE TABLE IF NOT EXISTS timetables (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    class_id INT UNSIGNED NOT NULL,
    day_of_week TINYINT UNSIGNED NOT NULL COMMENT '1=Monday, 2=Tuesday, ..., 7=Sunday',
    period_number TINYINT UNSIGNED NOT NULL,
    subject_id INT UNSIGNED DEFAULT NULL,
    teacher_id INT UNSIGNED DEFAULT NULL,
    room VARCHAR(50) DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_timetable (class_id, day_of_week, period_number),
    KEY idx_timetable_class (class_id),
    KEY idx_timetable_subject (subject_id),
    KEY idx_timetable_teacher (teacher_id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
} catch (Exception $e) {
  // Table might already exist
}

$days = ['Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6];

// Get classes
$classes = $conn->query("SELECT c.id, c.name, c.section, m.name AS medium 
                         FROM classes c 
                         LEFT JOIN mediums m ON m.id = c.medium_id 
                         ORDER BY c.name, c.section");

// Get subjects for selected class
$class_id = (int)($_GET['class_id'] ?? 0);
$subjects = [];
$teachers = [];
if ($class_id > 0) {
  $subjects = $conn->query("SELECT s.id, s.name 
                             FROM subjects s 
                             WHERE s.class_id = $class_id 
                             ORDER BY s.name");
  $teachers = $conn->query("SELECT t.id, u.full_name 
                             FROM teachers t 
                             JOIN users u ON u.id = t.user_id 
                             ORDER BY u.full_name");
}

// Save timetable entry
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
  $class_id = (int)($_POST['class_id'] ?? 0);
  $day = (int)($_POST['day_of_week'] ?? 0);
  $period = (int)($_POST['period_number'] ?? 0);
  $subject_id = !empty($_POST['subject_id']) ? (int)$_POST['subject_id'] : null;
  $teacher_id = !empty($_POST['teacher_id']) ? (int)$_POST['teacher_id'] : null;
  $room = trim($_POST['room'] ?? '');

  if ($class_id > 0 && $day > 0 && $period > 0) {
    $stmt = $conn->prepare("INSERT INTO timetables (class_id, day_of_week, period_number, subject_id, teacher_id, room) 
                            VALUES (?, ?, ?, ?, ?, ?) 
                            ON DUPLICATE KEY UPDATE subject_id=VALUES(subject_id), teacher_id=VALUES(teacher_id), room=VALUES(room)");
    $stmt->bind_param('iiiiis', $class_id, $day, $period, $subject_id, $teacher_id, $room);
    try {
      $stmt->execute();
      $msg = 'Timetable entry saved successfully.';
    } catch (Exception $e) {
      $err = 'Error: ' . $e->getMessage();
    }
  } else {
    $err = 'Please fill all required fields.';
  }
}

// Delete timetable entry
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $stmt = $conn->prepare("DELETE FROM timetables WHERE id=?");
  $stmt->bind_param('i', $id);
  try {
    $stmt->execute();
    $msg = 'Timetable entry deleted.';
  } catch (Exception $e) {
    $err = 'Error: ' . $e->getMessage();
  }
}

// Get timetable for selected class
$timetable_data = [];
if ($class_id > 0) {
  $timetable_query = "SELECT tt.id, tt.day_of_week, tt.period_number, tt.room,
                      s.name AS subject_name, s.id AS subject_id,
                      u.full_name AS teacher_name, t.id AS teacher_id
                      FROM timetables tt
                      LEFT JOIN subjects s ON s.id = tt.subject_id
                      LEFT JOIN teachers t ON t.id = tt.teacher_id
                      LEFT JOIN users u ON u.id = t.user_id
                      WHERE tt.class_id = ?
                      ORDER BY tt.day_of_week, tt.period_number";
  $stmt = $conn->prepare($timetable_query);
  $stmt->bind_param('i', $class_id);
  $stmt->execute();
  $result = $stmt->get_result();
  while ($row = $result->fetch_assoc()) {
    $timetable_data[$row['day_of_week']][$row['period_number']] = $row;
  }
}
?>

<h3 class="mb-3">Manage Timetable</h3>
<?php if(!empty($msg)): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if(!empty($err)): ?><div class="alert alert-danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>

<div class="card mb-3">
  <div class="card-header"><h5 class="mb-0">Select Class</h5></div>
  <div class="card-body">
    <form method="get" class="row g-2">
      <div class="col-md-6">
        <select class="form-select" name="class_id" required onchange="this.form.submit()">
          <option value="">-- Select Class --</option>
          <?php while($c = $classes->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= $class_id == $c['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['name'] . ($c['section'] ? ' - ' . $c['section'] : '') . ' (' . $c['medium'] . ')') ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
    </form>
  </div>
</div>

<?php if ($class_id > 0): ?>
  <!-- Add/Edit Timetable Entry -->
  <div class="card mb-3">
    <div class="card-header"><h5 class="mb-0">Add/Edit Timetable Entry</h5></div>
    <div class="card-body">
      <form method="post" class="row g-2">
        <input type="hidden" name="class_id" value="<?= $class_id ?>">
        <div class="col-md-2">
          <select class="form-select" name="day_of_week" required>
            <option value="">Day</option>
            <?php foreach ($days as $day_name => $day_num): ?>
              <option value="<?= $day_num ?>"><?= $day_name ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
          <select class="form-select" name="period_number" required>
            <option value="">Period</option>
            <?php for ($i = 1; $i <= 8; $i++): ?>
              <option value="<?= $i ?>">Period <?= $i ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="col-md-3">
          <select class="form-select" name="subject_id">
            <option value="">Select Subject</option>
            <?php while($s = $subjects->fetch_assoc()): ?>
              <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <select class="form-select" name="teacher_id">
            <option value="">Select Teacher</option>
            <?php while($t = $teachers->fetch_assoc()): ?>
              <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['full_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-2">
          <input type="text" class="form-control" name="room" placeholder="Room">
        </div>
        <div class="col-md-12">
          <button type="submit" name="save" class="btn btn-primary">Save Entry</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Display Timetable -->
  <div class="card">
    <div class="card-header"><h5 class="mb-0">Class Timetable</h5></div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered mb-0">
          <thead class="table-light">
            <tr>
              <th>Period</th>
              <?php foreach ($days as $day_name => $day_num): ?>
                <th><?= $day_name ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php for ($period = 1; $period <= 8; $period++): ?>
              <tr>
                <td class="fw-bold">Period <?= $period ?></td>
                <?php foreach ($days as $day_name => $day_num): ?>
                  <td style="min-width:150px;">
                    <?php if (isset($timetable_data[$day_num][$period])): 
                      $entry = $timetable_data[$day_num][$period];
                    ?>
                      <div class="p-2">
                        <strong><?= htmlspecialchars($entry['subject_name'] ?? 'Free') ?></strong><br>
                        <?php if ($entry['teacher_name']): ?>
                          <small class="text-muted">👨‍🏫 <?= htmlspecialchars($entry['teacher_name']) ?></small><br>
                        <?php endif; ?>
                        <?php if ($entry['room']): ?>
                          <small class="text-muted">📍 <?= htmlspecialchars($entry['room']) ?></small>
                        <?php endif; ?>
                        <br>
                        <a href="?class_id=<?= $class_id ?>&delete=<?= $entry['id'] ?>" 
                           class="btn btn-sm btn-outline-danger mt-1" 
                           onclick="return confirm('Delete this entry?')">Delete</a>
                      </div>
                    <?php else: ?>
                      <div class="p-2 text-muted">Free</div>
                    <?php endif; ?>
                  </td>
                <?php endforeach; ?>
              </tr>
            <?php endfor; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php include __DIR__.'/admin_footer.php'; ?>

