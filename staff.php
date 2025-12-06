<?php include __DIR__ . '/partials/header.php'; ?>

<?php
require_once __DIR__ . '/config.php';

$teachers = [];
$teachers_by_dept = [];

// Check database connection first
if (!is_db_connected()) {
    // Show user-friendly error message
    $db_error_msg = get_db_error();
} else {
    // Ensure teachers table has image_path column
    try {
        if (is_db_connected()) {
            $conn->query("ALTER TABLE teachers ADD COLUMN IF NOT EXISTS image_path VARCHAR(255) DEFAULT NULL AFTER qualification");
        }
    } catch (Exception $e) {
        // Column might already exist or error occurred, try alternative
        try {
            if (is_db_connected()) {
                $check = $conn->query("SHOW COLUMNS FROM teachers LIKE 'image_path'");
                if ($check && $check->num_rows == 0) {
                    $conn->query("ALTER TABLE teachers ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER qualification");
                }
            }
        } catch (Exception $e2) {
            // Ignore if column already exists
        }
    }

    // Get all teachers with their details (handle missing column gracefully)
    try {
        if (is_db_connected()) {
            $teachers_query = "SELECT t.id, t.qualification, u.full_name, u.email, u.phone, d.name AS department_name";
            
            // Check if image_path column exists
            $col_check = safe_query("SHOW COLUMNS FROM teachers LIKE 'image_path'");
            if ($col_check && $col_check->num_rows > 0) {
                $teachers_query .= ", t.image_path";
            }
            
            $teachers_query .= " FROM teachers t
                               JOIN users u ON u.id = t.user_id
                               LEFT JOIN departments d ON d.id = t.department_id
                               WHERE u.status = 'active'
                               ORDER BY u.full_name";

            $teachers_result = safe_query($teachers_query);
            if ($teachers_result) {
                while ($row = $teachers_result->fetch_assoc()) {
                    $teachers[] = $row;
                }
            }
        }
    } catch (Exception $e) {
        // Fallback query without image_path
        if (is_db_connected()) {
            $teachers_query = "SELECT t.id, t.qualification, u.full_name, u.email, u.phone, d.name AS department_name
                              FROM teachers t
                              JOIN users u ON u.id = t.user_id
                              LEFT JOIN departments d ON d.id = t.department_id
                              WHERE u.status = 'active'
                              ORDER BY u.full_name";
            $teachers_result = safe_query($teachers_query);
            if ($teachers_result) {
                while ($row = $teachers_result->fetch_assoc()) {
                    $teachers[] = $row;
                }
            }
        }
    }
}

// Group teachers by department
foreach ($teachers as $teacher) {
    $dept = $teacher['department_name'] ?? 'General';
    if (!isset($teachers_by_dept[$dept])) {
        $teachers_by_dept[$dept] = [];
    }
    $teachers_by_dept[$dept][] = $teacher;
}
?>

<style>
.staff-hero {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 5rem 0;
  color: #fff;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.staff-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: url('assets/images/hero_campus.png') center/cover no-repeat;
  opacity: 0.15;
}

.staff-hero-content {
  position: relative;
  z-index: 2;
}

.staff-hero h1 {
  font-size: clamp(36px, 5vw, 56px);
  font-weight: 900;
  margin-bottom: 1rem;
  text-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.staff-hero p {
  font-size: 1.3rem;
  opacity: 0.95;
  max-width: 800px;
  margin: 0 auto;
}

.staff-section {
  padding: 4rem 0;
}

.section-title-modern {
  text-align: center;
  font-size: clamp(28px, 4vw, 40px);
  font-weight: 900;
  margin-bottom: 1rem;
  background: linear-gradient(135deg, #667eea, #764ba2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.section-subtitle {
  text-align: center;
  color: #64748b;
  font-size: 1.1rem;
  margin-bottom: 3rem;
  max-width: 700px;
  margin-left: auto;
  margin-right: auto;
}

.department-section {
  margin-bottom: 4rem;
}

.department-title {
  font-size: 1.8rem;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 2rem;
  padding-bottom: 0.5rem;
  border-bottom: 3px solid #667eea;
}

.teachers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 2rem;
}

.teacher-card {
  background: #fff;
  border-radius: 20px;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  text-align: center;
  border: 2px solid transparent;
}

.teacher-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 30px rgba(102, 126, 234, 0.2);
  border-color: #667eea;
}

.teacher-photo {
  width: 150px;
  height: 150px;
  border-radius: 50%;
  margin: 0 auto 1.5rem;
  overflow: hidden;
  border: 4px solid #e5e7eb;
  transition: border-color 0.3s ease;
  background: linear-gradient(135deg, #667eea, #764ba2);
  display: flex;
  align-items: center;
  justify-content: center;
}

.teacher-card:hover .teacher-photo {
  border-color: #667eea;
}

.teacher-photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.teacher-photo-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 4rem;
}

.teacher-name {
  font-size: 1.3rem;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 0.5rem;
}

.teacher-qualification {
  color: #667eea;
  font-weight: 600;
  margin-bottom: 0.75rem;
  font-size: 0.95rem;
}

.teacher-email {
  color: #64748b;
  font-size: 0.9rem;
  margin-bottom: 0.25rem;
}

.teacher-phone {
  color: #64748b;
  font-size: 0.9rem;
}

.stats-section {
  background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
  padding: 3rem 0;
}

.stats-grid-modern {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 2rem;
  margin-top: 2rem;
}

.stat-item-modern {
  text-align: center;
  background: #fff;
  padding: 2rem;
  border-radius: 16px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.stat-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
  display: block;
}

.stat-number-modern {
  font-size: 2.5rem;
  font-weight: 900;
  color: #667eea;
  margin-bottom: 0.5rem;
  display: block;
}

.stat-label-modern {
  color: #64748b;
  font-weight: 600;
}

@media (max-width: 768px) {
  .teachers-grid {
    grid-template-columns: 1fr;
  }
}
</style>

<!-- Hero Section -->
<section class="staff-hero">
  <div class="container">
    <div class="staff-hero-content">
      <h1>Our Teaching Staff</h1>
      <p>Meet our dedicated and experienced educators committed to nurturing excellence in every student.</p>
    </div>
  </div>
</section>

<!-- Statistics -->
<section class="stats-section">
  <div class="container">
    <h2 class="section-title-modern" style="color: #0f172a; -webkit-text-fill-color: #0f172a;">Our Team</h2>
    <div class="stats-grid-modern">
      <div class="stat-item-modern">
        <span class="stat-icon">👨‍🏫</span>
        <span class="stat-number-modern"><?= count($teachers) ?></span>
        <span class="stat-label-modern">Total Teachers</span>
      </div>
      <div class="stat-item-modern">
        <span class="stat-icon">📚</span>
        <span class="stat-number-modern"><?= count($teachers_by_dept) ?></span>
        <span class="stat-label-modern">Departments</span>
      </div>
      <div class="stat-item-modern">
        <span class="stat-icon">🎓</span>
        <span class="stat-number-modern">100%</span>
        <span class="stat-label-modern">Qualified</span>
      </div>
      <div class="stat-item-modern">
        <span class="stat-icon">⭐</span>
        <span class="stat-number-modern">5+</span>
        <span class="stat-label-modern">Years Avg Experience</span>
      </div>
    </div>
  </div>
</section>

<!-- Teachers by Department -->
<section class="staff-section">
  <div class="container">
    <?php if (!is_db_connected()): ?>
      <div class="alert alert-warning" style="max-width: 800px; margin: 2rem auto; padding: 2rem; border-radius: 12px; background: #fff3cd; border: 2px solid #ffc107;">
        <h4 style="color: #856404; margin-bottom: 1rem;">⚠️ Database Connection Error</h4>
        <p style="color: #856404; margin-bottom: 1rem;">
          <?= htmlspecialchars(get_db_error()) ?>
        </p>
        <p style="color: #856404; margin-bottom: 0;">
          <strong>To fix this:</strong><br>
          1. Open XAMPP Control Panel<br>
          2. Start MySQL service<br>
          3. Refresh this page
        </p>
      </div>
    <?php elseif (empty($teachers)): ?>
      <div class="text-center py-5">
        <p class="text-muted">No teachers found. Please check back later.</p>
      </div>
    <?php else: ?>
      <?php foreach ($teachers_by_dept as $dept_name => $dept_teachers): ?>
        <div class="department-section">
          <h2 class="department-title"><?= htmlspecialchars($dept_name) ?> Department</h2>
          <div class="teachers-grid">
            <?php foreach ($dept_teachers as $teacher): ?>
              <div class="teacher-card">
                <div class="teacher-photo">
                  <?php if (!empty($teacher['image_path']) && file_exists(__DIR__ . '/' . $teacher['image_path'])): ?>
                    <img src="<?= htmlspecialchars($teacher['image_path']) ?>" 
                         alt="<?= htmlspecialchars($teacher['full_name']) ?>">
                  <?php else: ?>
                    <div class="teacher-photo-placeholder">
                      <?php
                      // Generate initials
                      $names = explode(' ', $teacher['full_name']);
                      $initials = '';
                      foreach ($names as $name) {
                        $initials .= strtoupper(substr($name, 0, 1));
                      }
                      echo substr($initials, 0, 2);
                      ?>
                    </div>
                  <?php endif; ?>
                </div>
                <h3 class="teacher-name"><?= htmlspecialchars($teacher['full_name']) ?></h3>
                <?php if (!empty($teacher['qualification'])): ?>
                  <div class="teacher-qualification"><?= htmlspecialchars($teacher['qualification']) ?></div>
                <?php endif; ?>
                <?php if (!empty($teacher['email'])): ?>
                  <div class="teacher-email">📧 <?= htmlspecialchars($teacher['email']) ?></div>
                <?php endif; ?>
                <?php if (!empty($teacher['phone'])): ?>
                  <div class="teacher-phone">📞 <?= htmlspecialchars($teacher['phone']) ?></div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>

