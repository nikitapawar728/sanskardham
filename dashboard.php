<?php
require_once __DIR__ . '/config.php';
require_login();

$displayName = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';

// Statistics with error handling
$students = 0;
$teachers = 0;
$departments = 0;
$classes = 0;
$subjects = 0;
$mediums = 0;

if (is_db_connected()) {
    try {
        $result = safe_query("SELECT COUNT(*) AS c FROM students");
        $students = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        $result = safe_query("SELECT COUNT(*) AS c FROM teachers");
        $teachers = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        $result = safe_query("SELECT COUNT(*) AS c FROM departments");
        $departments = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        $result = safe_query("SELECT COUNT(*) AS c FROM classes");
        $classes = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        $result = safe_query("SELECT COUNT(*) AS c FROM subjects");
        $subjects = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        $result = safe_query("SELECT COUNT(*) AS c FROM mediums");
        $mediums = $result ? (int)$result->fetch_assoc()['c'] : 0;
    } catch (Exception $e) {
        // Use default values of 0
    }
}

// Admissions stats
$admissions_new = 0;
$admissions_review = 0;
$admissions_total = 0;
$recent_admissions = null;
$recent_messages = null;
$students_by_class = null;

if (is_db_connected()) {
    try {
        $result = safe_query("SELECT COUNT(*) AS c FROM admissions WHERE status='new'");
        $admissions_new = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        $result = safe_query("SELECT COUNT(*) AS c FROM admissions WHERE status='review'");
        $admissions_review = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        $result = safe_query("SELECT COUNT(*) AS c FROM admissions");
        $admissions_total = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        // Recent admissions
        $recent_admissions = safe_query("SELECT a.student_name, a.parent_contact, a.status, a.created_at, c.name AS class_name
                                         FROM admissions a
                                         LEFT JOIN classes c ON c.id=a.class_applied_id
                                         ORDER BY a.created_at DESC LIMIT 5");
        
        // Recent contact messages
        $recent_messages = safe_query("SELECT name, email, subject, created_at 
                                      FROM contact_messages 
                                      ORDER BY created_at DESC LIMIT 5");
        
        // Students by class distribution
        $students_by_class = safe_query("SELECT c.name AS class_name, COUNT(s.id) AS student_count
                                         FROM classes c
                                         LEFT JOIN students s ON s.class_id=c.id
                                         GROUP BY c.id, c.name
                                         ORDER BY c.name LIMIT 5");
    } catch (Exception $e) {
        // Use null values
    }
}

// Check if timetable table exists and get timetable stats
$timetable_stats = null;
$recent_activity = null;

// Fees statistics
$fees_stats = null;
if (is_db_connected()) {
    try {
        $fees_check = safe_query("SHOW TABLES LIKE 'fees'");
        if ($fees_check && $fees_check->num_rows > 0) {
            $result = safe_query("SELECT COUNT(*) AS c FROM fees WHERE is_active = 1");
            $active_fees = $result ? (int)$result->fetch_assoc()['c'] : 0;
            
            $result = safe_query("SELECT SUM(amount) AS total FROM fees WHERE is_active = 1");
            $total_row = $result ? $result->fetch_assoc() : null;
            $total_fee_amount = $total_row && $total_row['total'] ? floatval($total_row['total']) : 0;
            
            $result = safe_query("SELECT COUNT(DISTINCT class_id) AS c FROM fees WHERE is_active = 1");
            $classes_with_fees = $result ? (int)$result->fetch_assoc()['c'] : 0;
            
            $fees_stats = [
                'active_fees' => $active_fees,
                'total_amount' => $total_fee_amount,
                'classes_with_fees' => $classes_with_fees
            ];
        }
    } catch (Exception $e) {
        // Fees table doesn't exist yet
    }
}

// Gallery statistics
$gallery_stats = [
    'total_images' => 0,
    'categories' => ['Campus' => 0, 'Events' => 0, 'Facilities' => 0]
];
$gallery_dir = __DIR__ . '/assets/images/gallery/';
if (is_dir($gallery_dir)) {
    $files = scandir($gallery_dir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $gallery_stats['total_images']++;
                $file_lower = strtolower($file);
                if (strpos($file_lower, 'campus') !== false) {
                    $gallery_stats['categories']['Campus']++;
                } elseif (strpos($file_lower, 'event') !== false) {
                    $gallery_stats['categories']['Events']++;
                } elseif (strpos($file_lower, 'facilit') !== false) {
                    $gallery_stats['categories']['Facilities']++;
                }
            }
        }
    }
}

if (is_db_connected()) {
    try {
        $timetable_check = safe_query("SHOW TABLES LIKE 'timetables'");
        if ($timetable_check && $timetable_check->num_rows > 0) {
            $result = safe_query("SELECT COUNT(*) AS c FROM timetables");
            $timetables_count = $result ? (int)$result->fetch_assoc()['c'] : 0;
            
            $result = safe_query("SELECT COUNT(DISTINCT class_id) AS c FROM timetables");
            $classes_with_timetable = $result ? (int)$result->fetch_assoc()['c'] : 0;
            
            $timetable_stats = ['total_entries' => $timetables_count, 'classes_covered' => $classes_with_timetable];
        }
    } catch (Exception $e) {
        // Timetable table doesn't exist yet
    }
    
    // Get upcoming events/notices (if we had an events table, for now use contact messages as recent activity)
    try {
        $recent_activity = safe_query("SELECT 'message' AS type, name AS title, created_at FROM contact_messages 
                                     UNION ALL 
                                     SELECT 'admission' AS type, student_name AS title, created_at FROM admissions 
                                     ORDER BY created_at DESC LIMIT 5");
    } catch (Exception $e) {
        // Use null
    }
}

// Staff/Teacher statistics
$staff_stats = null;
if (is_db_connected()) {
    try {
        $result = safe_query("SELECT COUNT(*) AS c FROM teachers t JOIN users u ON u.id = t.user_id WHERE u.status = 'active'");
        $active_teachers = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        $result = safe_query("SELECT COUNT(DISTINCT department_id) AS c FROM teachers WHERE department_id IS NOT NULL");
        $departments_with_teachers = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        // Count class teachers from classes table
        $result = safe_query("SELECT COUNT(*) AS c FROM classes WHERE class_teacher_id IS NOT NULL");
        $class_teachers = $result ? (int)$result->fetch_assoc()['c'] : 0;
        
        $staff_stats = [
            'active_teachers' => $active_teachers,
            'departments' => $departments_with_teachers,
            'class_teachers' => $class_teachers
        ];
    } catch (Exception $e) {
        // Handle error
    }
}
?>

<?php include __DIR__ . '/admin_header.php'; ?>

<style>
.dashboard-card {
  background: #fff;
  border-radius: 16px;
  padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  border: 1px solid #e5e7eb;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  height: 100%;
}
.dashboard-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}
.stat-icon {
  width: 56px;
  height: 56px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  margin-bottom: 1rem;
}
.stat-icon.blue { background: #dbeafe; color: #1e40af; }
.stat-icon.green { background: #d1fae5; color: #065f46; }
.stat-icon.purple { background: #ede9fe; color: #5b21b6; }
.stat-icon.orange { background: #fed7aa; color: #9a3412; }
.stat-icon.pink { background: #fce7f3; color: #9f1239; }
.stat-icon.indigo { background: #e0e7ff; color: #3730a3; }
.stat-number {
  font-size: 2rem;
  font-weight: 800;
  color: #0f172a;
  margin: 0.5rem 0;
}
.stat-label {
  color: #64748b;
  font-size: 0.9rem;
  font-weight: 500;
}
.dashboard-section-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 1rem;
}
.recent-item {
  padding: 0.75rem;
  border-bottom: 1px solid #e5e7eb;
  transition: background 0.2s ease;
}
.recent-item:last-child {
  border-bottom: none;
}
.recent-item:hover {
  background: #f8fafc;
}
.status-badge {
  display: inline-block;
  padding: 0.25rem 0.75rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 600;
}
.status-badge.new { background: #dbeafe; color: #1e40af; }
.status-badge.review { background: #fef3c7; color: #92400e; }
.status-badge.accepted { background: #d1fae5; color: #065f46; }
.status-badge.rejected { background: #fee2e2; color: #991b1b; }
.quick-action-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.25rem;
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 10px;
  color: #0f172a;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.2s ease;
}
.quick-action-btn:hover {
  background: #f8fafc;
  border-color: #0d6efd;
  color: #0d6efd;
  transform: translateY(-1px);
}
.empty-state {
  text-align: center;
  padding: 2rem;
  color: #94a3b8;
}
</style>

<div class="mb-4">
  <h2 class="mb-2" style="font-weight: 800; color: #0f172a;">Dashboard</h2>
  <p class="text-muted mb-0">Welcome back, <?= htmlspecialchars($displayName) ?>! Here's what's happening at Sanskardham School.</p>
</div>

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
<?php endif; ?>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
  <div class="col-md-4 col-sm-6">
    <div class="dashboard-card">
      <div class="stat-icon blue">👥</div>
      <div class="stat-number"><?= number_format($students) ?></div>
      <div class="stat-label">Total Students</div>
    </div>
  </div>
  <div class="col-md-4 col-sm-6">
    <div class="dashboard-card">
      <div class="stat-icon green">👨‍🏫</div>
      <div class="stat-number"><?= number_format($teachers) ?></div>
      <div class="stat-label">Teachers</div>
    </div>
  </div>
  <div class="col-md-4 col-sm-6">
    <div class="dashboard-card">
      <div class="stat-icon purple">🏛️</div>
      <div class="stat-number"><?= number_format($departments) ?></div>
      <div class="stat-label">Departments</div>
    </div>
  </div>
  <div class="col-md-4 col-sm-6">
    <div class="dashboard-card">
      <div class="stat-icon orange">📚</div>
      <div class="stat-number"><?= number_format($classes) ?></div>
      <div class="stat-label">Classes</div>
    </div>
  </div>
  <div class="col-md-4 col-sm-6">
    <div class="dashboard-card">
      <div class="stat-icon pink">📖</div>
      <div class="stat-number"><?= number_format($subjects) ?></div>
      <div class="stat-label">Subjects</div>
    </div>
  </div>
  <div class="col-md-4 col-sm-6">
    <div class="dashboard-card">
      <div class="stat-icon indigo">🌐</div>
      <div class="stat-number"><?= number_format($mediums) ?></div>
      <div class="stat-label">Mediums</div>
    </div>
  </div>
</div>

<!-- Admissions Overview -->
<div class="row g-3 mb-4">
  <div class="col-md-8">
    <div class="dashboard-card">
      <div class="dashboard-section-title">📋 Admissions Overview</div>
      <div class="row g-3 mb-3">
        <div class="col-4">
          <div class="text-center">
            <div class="stat-number" style="font-size: 1.75rem;"><?= number_format($admissions_new) ?></div>
            <div class="stat-label">New Applications</div>
          </div>
        </div>
        <div class="col-4">
          <div class="text-center">
            <div class="stat-number" style="font-size: 1.75rem;"><?= number_format($admissions_review) ?></div>
            <div class="stat-label">Under Review</div>
          </div>
        </div>
        <div class="col-4">
          <div class="text-center">
            <div class="stat-number" style="font-size: 1.75rem;"><?= number_format($admissions_total) ?></div>
            <div class="stat-label">Total Applications</div>
          </div>
        </div>
      </div>
      
      <div class="d-flex justify-content-between align-items-center mb-2" style="margin-top: 1.5rem;">
        <div class="dashboard-section-title" style="margin-bottom: 0;">Recent Applications</div>
        <a href="admissions_manage.php" class="btn btn-sm btn-primary">Manage All Admissions →</a>
      </div>
      <?php if ($recent_admissions && $recent_admissions->num_rows > 0): ?>
        <div style="max-height: 250px; overflow-y: auto;">
          <?php while($adm = $recent_admissions->fetch_assoc()): ?>
            <div class="recent-item">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <strong><?= htmlspecialchars($adm['student_name']) ?></strong>
                  <div class="text-muted small"><?= htmlspecialchars($adm['parent_contact']) ?></div>
                  <?php if ($adm['class_name']): ?>
                    <div class="text-muted small">Class: <?= htmlspecialchars($adm['class_name']) ?></div>
                  <?php endif; ?>
                </div>
                <span class="status-badge <?= htmlspecialchars($adm['status']) ?>"><?= ucfirst($adm['status']) ?></span>
              </div>
              <div class="text-muted small mt-1"><?= date('M d, Y', strtotime($adm['created_at'])) ?></div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="empty-state">No recent admissions</div>
      <?php endif; ?>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="dashboard-card">
      <div class="dashboard-section-title">📨 Recent Messages</div>
      <?php if ($recent_messages && $recent_messages->num_rows > 0): ?>
        <div style="max-height: 400px; overflow-y: auto;">
          <?php while($msg = $recent_messages->fetch_assoc()): ?>
            <div class="recent-item">
              <strong><?= htmlspecialchars($msg['name']) ?></strong>
              <div class="text-muted small"><?= htmlspecialchars($msg['email']) ?></div>
              <div class="mt-1"><?= htmlspecialchars($msg['subject']) ?></div>
              <div class="text-muted small mt-1"><?= date('M d, Y', strtotime($msg['created_at'])) ?></div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="empty-state">No recent messages</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Fees, Gallery, Staff & Timetable Sections -->
<div class="row g-3 mb-4">
  <!-- Fees Section -->
      <div class="col-md-3">
    <div class="dashboard-card">
      <div class="dashboard-section-title">💰 Fee Management</div>
      <?php if ($fees_stats): ?>
        <div class="mb-3">
          <div class="text-center mb-2">
            <div class="stat-number" style="font-size: 1.75rem;"><?= number_format($fees_stats['active_fees']) ?></div>
            <div class="stat-label">Active Fee Types</div>
          </div>
          <div class="text-center mb-2">
            <div class="stat-number" style="font-size: 1.5rem; color: #059669;">₹<?= number_format($fees_stats['total_amount'], 0) ?></div>
            <div class="stat-label">Total Fee Amount</div>
          </div>
          <div class="text-center">
            <div class="stat-number" style="font-size: 1.25rem;"><?= number_format($fees_stats['classes_with_fees']) ?></div>
            <div class="stat-label">Classes Configured</div>
          </div>
        </div>
        <a href="fees.php" class="quick-action-btn w-100 text-center">
          <span>💰</span> Manage Fees
        </a>
      <?php else: ?>
        <div class="empty-state mb-3">Fee system not set up yet</div>
        <a href="fees.php" class="quick-action-btn w-100 text-center">
          <span>💰</span> Set Up Fees
        </a>
      <?php endif; ?>
        </div>
      </div>
  
  <!-- Gallery Section -->
      <div class="col-md-3">
    <div class="dashboard-card">
      <div class="dashboard-section-title">📸 Gallery</div>
      <div class="mb-3">
        <div class="text-center mb-2">
          <div class="stat-number" style="font-size: 1.75rem;"><?= number_format($gallery_stats['total_images']) ?></div>
          <div class="stat-label">Total Images</div>
        </div>
        <div style="font-size: 0.85rem; color: #64748b; text-align: center;">
          <?php if ($gallery_stats['categories']['Campus'] > 0): ?>
            <div>Campus: <?= $gallery_stats['categories']['Campus'] ?></div>
          <?php endif; ?>
          <?php if ($gallery_stats['categories']['Events'] > 0): ?>
            <div>Events: <?= $gallery_stats['categories']['Events'] ?></div>
          <?php endif; ?>
          <?php if ($gallery_stats['categories']['Facilities'] > 0): ?>
            <div>Facilities: <?= $gallery_stats['categories']['Facilities'] ?></div>
          <?php endif; ?>
        </div>
      </div>
      <a href="../gallery.php" target="_blank" class="quick-action-btn w-100 text-center">
        <span>📸</span> View Gallery
      </a>
      <a href="student_images.php" class="quick-action-btn w-100 text-center mt-2">
        <span>👥</span> Manage Student Images
      </a>
    </div>
  </div>
  
  <!-- Staff/Teacher Section -->
      <div class="col-md-3">
    <div class="dashboard-card">
      <div class="dashboard-section-title">👨‍🏫 Staff & Teachers</div>
      <?php if ($staff_stats): ?>
        <div class="mb-3">
          <div class="text-center mb-2">
            <div class="stat-number" style="font-size: 1.75rem;"><?= number_format($staff_stats['active_teachers']) ?></div>
            <div class="stat-label">Active Teachers</div>
          </div>
          <div class="text-center mb-2">
            <div class="stat-number" style="font-size: 1.5rem;"><?= number_format($staff_stats['departments']) ?></div>
            <div class="stat-label">Departments</div>
          </div>
          <div class="text-center">
            <div class="stat-number" style="font-size: 1.25rem;"><?= number_format($staff_stats['class_teachers']) ?></div>
            <div class="stat-label">Class Teachers</div>
          </div>
        </div>
        <a href="teacher.php" class="quick-action-btn w-100 text-center">
          <span>👨‍🏫</span> Manage Teachers
        </a>
        <a href="../staff.php" target="_blank" class="quick-action-btn w-100 text-center mt-2">
          <span>👥</span> View Staff Page
        </a>
      <?php else: ?>
        <div class="empty-state mb-3">No staff data available</div>
        <a href="teacher.php" class="quick-action-btn w-100 text-center">
          <span>👨‍🏫</span> Manage Teachers
        </a>
      <?php endif; ?>
    </div>
  </div>
  
  <!-- Timetable Section -->
  <div class="col-md-3">
    <div class="dashboard-card">
      <div class="dashboard-section-title">📅 Timetable</div>
      <?php if ($timetable_stats): ?>
        <div class="mb-3">
          <div class="text-center mb-2">
            <div class="stat-number" style="font-size: 1.75rem;"><?= number_format($timetable_stats['classes_covered']) ?></div>
            <div class="stat-label">Classes with Timetable</div>
          </div>
          <div class="text-center">
            <div class="stat-number" style="font-size: 1.5rem;"><?= number_format($timetable_stats['total_entries']) ?></div>
            <div class="stat-label">Total Entries</div>
        </div>
      </div>
        <a href="timetable.php" class="quick-action-btn w-100 text-center">
          <span>📅</span> Manage Timetables
        </a>
      <?php else: ?>
        <div class="empty-state mb-3">Timetable system not set up yet</div>
        <a href="timetable.php" class="quick-action-btn w-100 text-center">
          <span>📅</span> Set Up Timetables
        </a>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Quick Actions & Students by Class -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="dashboard-card">
      <div class="dashboard-section-title">⚡ Quick Actions</div>
      <div class="d-flex flex-column gap-2">
        <a href="admissions_manage.php" class="quick-action-btn">
          <span>📋</span> Manage Admissions
        </a>
        <a href="department.php" class="quick-action-btn">
          <span>🏛️</span> Manage Departments
        </a>
        <a href="class.php" class="quick-action-btn">
          <span>📚</span> Manage Classes
        </a>
        <a href="teacher.php" class="quick-action-btn">
          <span>👨‍🏫</span> Manage Teachers
        </a>
        <a href="people.php" class="quick-action-btn">
          <span>👥</span> View All People
        </a>
        <a href="settings.php" class="quick-action-btn">
          <span>⚙️</span> Settings
        </a>
      </div>
    </div>
  </div>
  
  <div class="col-md-8">
    <div class="dashboard-card">
      <div class="dashboard-section-title">📊 Students by Class</div>
      <?php if ($students_by_class && $students_by_class->num_rows > 0): ?>
        <div style="max-height: 300px; overflow-y: auto;">
          <?php while($class_stat = $students_by_class->fetch_assoc()): ?>
            <div class="recent-item">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <strong><?= htmlspecialchars($class_stat['class_name']) ?></strong>
                </div>
                <div class="stat-number" style="font-size: 1.5rem; margin: 0;">
                  <?= number_format($class_stat['student_count']) ?>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="empty-state">No class data available</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Recent Activity -->
<div class="row g-3 mb-4">
  <div class="col-12">
    <div class="dashboard-card">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="dashboard-section-title">⚡ Recent Activity</div>
        <a href="timetable.php" class="btn btn-sm btn-outline-primary">View Timetable →</a>
      </div>
      <?php if ($recent_activity && $recent_activity->num_rows > 0): ?>
        <div class="row g-2">
          <?php while($activity = $recent_activity->fetch_assoc()): ?>
            <div class="col-md-6">
              <div class="recent-item">
                <div class="d-flex align-items-center gap-2">
                  <span style="font-size: 1.5rem;"><?= $activity['type'] === 'admission' ? '📝' : '📧' ?></span>
                  <div class="flex-grow-1">
                    <strong><?= htmlspecialchars($activity['title']) ?></strong>
                    <div class="text-muted small"><?= ucfirst($activity['type']) ?> • <?= date('M d, Y H:i', strtotime($activity['created_at'])) ?></div>
                  </div>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="empty-state">No recent activity</div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . '/admin_footer.php'; ?>
