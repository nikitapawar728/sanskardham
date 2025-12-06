<?php
require_once dirname(__DIR__) . '/config.php';

// Parse class info from filename: {section}_{medium}_{class}.php
$filename = basename(__FILE__, '.php');
$parts = explode('_', $filename);

$section_mapping = [
  'primary' => ['key' => 'primary', 'label' => 'Primary (I–V)', 'classes' => [1,2,3,4]],
  'middle' => ['key' => 'middle', 'label' => 'Middle (VI–VIII)', 'classes' => [6,7,8]],
  'secondary' => ['key' => 'secondary', 'label' => 'Secondary (IX–X)', 'classes' => [9,10]],
  'senior' => ['key' => 'senior', 'label' => 'Senior Secondary (XI–XII)', 'classes' => [11,12]],
];

$section_key = $parts[0] ?? 'primary';
$medium_key = $parts[1] ?? 'english';
$class_no = (int)($parts[2] ?? 1);

$section_info = $section_mapping[$section_key] ?? $section_mapping['primary'];
$section_label = $section_info['label'];

$medium_labels = ['english' => 'English', 'hindi' => 'Hindi', 'marathi' => 'Marathi'];
$medium_label = $medium_labels[$medium_key] ?? 'English';

// Get class ID from database with teacher image
$class_data = null;
$class_id = null;

if (is_db_connected()) {
    try {
        $class_query = "SELECT c.id, c.name, c.section, m.name AS medium_name, 
                        u.full_name AS teacher_name, c.class_teacher_id, t.image_path AS teacher_image
                        FROM classes c
                        LEFT JOIN mediums m ON m.id = c.medium_id
                        LEFT JOIN teachers t ON t.id = c.class_teacher_id
                        LEFT JOIN users u ON u.id = t.user_id
                        WHERE c.name LIKE ? AND c.medium_id = (
                          SELECT id FROM mediums WHERE LOWER(name) = ?
                        )
                        LIMIT 1";

        $class_name_pattern = "Grade " . $class_no . "%";
        $stmt = $conn->prepare($class_query);
        if ($stmt) {
            $stmt->bind_param('ss', $class_name_pattern, $medium_key);
            $stmt->execute();
            $class_result = $stmt->get_result();
            $class_data = $class_result->fetch_assoc();
            $class_id = $class_data['id'] ?? null;
        }
    } catch (Exception $e) {
        // Handle error gracefully
        $class_data = null;
        $class_id = null;
    }
}

// Get all students in this class for gallery
$all_students_for_gallery = null;
if ($class_id && is_db_connected()) {
    try {
        $all_students_query = "SELECT s.id, s.roll_no, u.id AS user_id, u.full_name, u.email, u.gender
                               FROM students s
                               JOIN users u ON u.id = s.user_id
                               WHERE s.class_id = ?
                               ORDER BY s.roll_no ASC, u.full_name ASC";
        $stmt = $conn->prepare($all_students_query);
        if ($stmt) {
            $stmt->bind_param('i', $class_id);
            $stmt->execute();
            $all_students_for_gallery = $stmt->get_result();
        }
    } catch (Exception $e) {
        $all_students_for_gallery = null;
    }
}

// Get students in this class with their average grades
$top_students = null;
$total_students = 0;

if ($class_id && is_db_connected()) {
    try {
        $students_query = "SELECT s.id, s.roll_no, u.full_name, u.email,
                           COALESCE(ROUND(AVG(g.marks_obtained / g.max_marks * 100), 2), 0) AS avg_percentage,
                           COUNT(g.id) AS exam_count
                           FROM students s
                           JOIN users u ON u.id = s.user_id
                           LEFT JOIN grades g ON g.student_id = s.id
                           WHERE s.class_id = ?
                           GROUP BY s.id, s.roll_no, u.full_name, u.email
                           ORDER BY avg_percentage DESC, u.full_name ASC
                           LIMIT 10";

        $stmt = $conn->prepare($students_query);
        if ($stmt) {
            $stmt->bind_param('i', $class_id);
            $stmt->execute();
            $top_students = $stmt->get_result();
        }
        
        // Get all students count
        $count_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM students WHERE class_id = ?");
        if ($count_stmt) {
            $count_stmt->bind_param('i', $class_id);
            $count_stmt->execute();
            $count_result = $count_stmt->get_result();
            $total_students = $count_result->fetch_assoc()['total'] ?? 0;
        }
    } catch (Exception $e) {
        $top_students = null;
        $total_students = 0;
    }
}

// Get subjects for this class with teacher images
$subjects = null;
if ($class_id && is_db_connected()) {
    try {
        $subjects_query = "SELECT s.id, s.name, u.full_name AS teacher_name, t.image_path AS teacher_image
                           FROM subjects s
                           LEFT JOIN teachers t ON t.id = s.teacher_id
                           LEFT JOIN users u ON u.id = t.user_id
                           WHERE s.class_id = ?
                           ORDER BY s.name";
        $stmt = $conn->prepare($subjects_query);
        if ($stmt) {
            $stmt->bind_param('i', $class_id);
            $stmt->execute();
            $subjects = $stmt->get_result();
        }
    } catch (Exception $e) {
        $subjects = null;
    }
}

// Get timetable for this class
$timetable_data = [];
if ($class_id && is_db_connected()) {
    try {
        $timetable_query = "SELECT tt.day_of_week, tt.period_number, tt.room,
                            s.name AS subject_name, s.id AS subject_id,
                            u.full_name AS teacher_name, t.id AS teacher_id, t.image_path AS teacher_image
                            FROM timetables tt
                            LEFT JOIN subjects s ON s.id = tt.subject_id
                            LEFT JOIN teachers t ON t.id = tt.teacher_id
                            LEFT JOIN users u ON u.id = t.user_id
                            WHERE tt.class_id = ?
                            ORDER BY tt.day_of_week, tt.period_number";
        $stmt = $conn->prepare($timetable_query);
        if ($stmt) {
            $stmt->bind_param('i', $class_id);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $timetable_data[$row['day_of_week']][$row['period_number']] = $row;
            }
        }
    } catch (Exception $e) {
        // Timetable table might not exist yet
        $timetable_data = [];
    }
}

$days = ['Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6];

// Class descriptions
$class_descriptions = [
  1 => 'Grade 1 focuses on foundational learning, introducing students to basic literacy, numeracy, and social skills in a nurturing environment.',
  2 => 'Grade 2 builds upon foundational skills, encouraging creativity and critical thinking through interactive learning experiences.',
  3 => 'Grade 3 emphasizes skill development and subject-based learning, preparing students for higher academic challenges.',
  4 => 'Grade 4 consolidates learning and introduces students to more complex concepts across various subjects.',
  6 => 'Grade 6 introduces students to specialized subjects and prepares them for secondary education.',
  7 => 'Grade 7 focuses on advanced concepts and skill development across all subject areas.',
  8 => 'Grade 8 prepares students for board examinations with comprehensive curriculum coverage.',
  9 => 'Grade 9 marks the beginning of board preparation with focused academic rigor.',
  10 => 'Grade 10 is a crucial year preparing students for board examinations with intensive academic support.',
  11 => 'Grade 11 introduces specialized streams and advanced subject knowledge.',
  12 => 'Grade 12 is the final year focusing on board examinations and career preparation.',
];

$class_description = $class_descriptions[$class_no] ?? 'A comprehensive learning environment designed to foster academic excellence and holistic development.';

  include dirname(__DIR__) . '/partials/header.php';
?>    

<style>
.class-page-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 3rem 0;
  margin-bottom: 2rem;
  color: #fff;
  position: relative;
  overflow: hidden;
}

.class-page-header::before {
  content: '';
  position: absolute;
  inset: 0;
  background: url('../assets/images/hero_campus.png') center/cover no-repeat;
  opacity: 0.1;
}

.class-header-content {
  position: relative;
  z-index: 2;
}

.class-image-container {
  background: #fff;
  border-radius: 20px;
  padding: 1rem;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
  margin-bottom: 2rem;
  overflow: hidden;
}

.students-gallery {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
  gap: 1.5rem;
  padding: 1.5rem;
  background: #f8fafc;
  border-radius: 12px;
}

.student-photo-card {
  text-align: center;
  background: #fff;
  border-radius: 12px;
  padding: 1rem;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
}

.student-photo-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.student-photo {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid #667eea;
  margin: 0 auto 0.5rem;
  background: linear-gradient(135deg, #667eea, #764ba2);
  display: block;
}

.student-name {
  font-size: 0.85rem;
  font-weight: 600;
  color: #0f172a;
  margin-bottom: 0.25rem;
  word-break: break-word;
}

.student-roll {
  font-size: 0.75rem;
  color: #64748b;
}

.class-info-card {
  background: #fff;
  border-radius: 16px;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  margin-bottom: 2rem;
}

.rankings-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1rem;
}

.rankings-table th {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  padding: 1rem;
  text-align: left;
  font-weight: 700;
}

.rankings-table td {
  padding: 1rem;
  border-bottom: 1px solid #e5e7eb;
}

.rankings-table tr:hover {
  background: #f8fafc;
}

.rank-badge {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  font-weight: 800;
  font-size: 1.1rem;
}

.rank-1 { background: #FFD700; color: #000; }
.rank-2 { background: #C0C0C0; color: #000; }
.rank-3 { background: #CD7F32; color: #fff; }
.rank-other { background: #e5e7eb; color: #374151; }

.percentage-badge {
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-weight: 700;
  font-size: 0.9rem;
}

.percentage-excellent { background: #d1fae5; color: #065f46; }
.percentage-good { background: #dbeafe; color: #1e40af; }
.percentage-average { background: #fef3c7; color: #92400e; }

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.stat-item {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  padding: 1.5rem;
  border-radius: 12px;
  text-align: center;
}

.stat-item-number {
  font-size: 2rem;
  font-weight: 900;
  margin-bottom: 0.5rem;
}

.stat-item-label {
  font-size: 0.9rem;
  opacity: 0.9;
}
</style>

<div class="class-page-header">
  <div class="container">
    <nav aria-label="breadcrumb" style="margin-bottom: 1rem;">
      <ol style="display:flex;gap:8px;list-style:none;padding:0;margin:0;font-size:14px;color:rgba(255,255,255,0.8);">
        <li><a href="../index.php" style="color:#fff;">Home</a></li>
        <li>›</li>
        <li><a href="../academics.php?sec=<?= $section_key ?>&med=<?= $medium_key ?>" style="color:#fff;">Academics</a></li>
        <li>›</li>
        <li><a href="../academics.php#<?= $section_key ?>-panel" style="color:#fff;"><?= htmlspecialchars($section_label) ?></a></li>
        <li>›</li>
        <li><?= htmlspecialchars($medium_label) ?> Medium</li>
        <li>›</li>
        <li><strong>Class <?= $class_no ?></strong></li>
      </ol>
    </nav>
    <div class="class-header-content">
      <h1 style="font-size:clamp(32px,5vw,48px);font-weight:900;margin-bottom:0.5rem;">
        <?= htmlspecialchars($section_label) ?> – <?= htmlspecialchars($medium_label) ?> – Class <?= $class_no ?>
      </h1>
      <p style="font-size:1.2rem;opacity:0.95;">
        <?= htmlspecialchars($class_description) ?>
      </p>
    </div>
  </div>
</div>

<div class="container" style="padding-bottom: 56px;">
  <?php if (!is_db_connected()): ?>
    <div class="alert alert-warning" style="max-width: 800px; margin: 2rem auto; padding: 2rem; border-radius: 12px; background: #fff3cd; border: 2px solid #ffc107;">
      <h4 style="color: #856404; margin-bottom: 1rem;"><i class="bi bi-exclamation-triangle-fill"></i> Database Connection Error</h4>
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
  
  <!-- Class Image - Student Gallery -->
  <div class="class-image-container">
    <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 1rem; color: #0f172a; text-align: center;">
      <i class="bi bi-people-fill"></i> Class <?= $class_no ?> - <?= htmlspecialchars($medium_label) ?> Medium
      <?php if ($class_data && $class_data['section']): ?>
        <span style="font-size: 1.2rem; color: #64748b;">(Section <?= htmlspecialchars($class_data['section']) ?>)</span>
      <?php endif; ?>
    </h2>
    <?php if (is_db_connected() && $all_students_for_gallery && $all_students_for_gallery->num_rows > 0): ?>
      <div class="students-gallery">
        <?php 
        $all_students_for_gallery->data_seek(0);
        while($student = $all_students_for_gallery->fetch_assoc()): 
          $initials = '';
          $name_parts = explode(' ', $student['full_name']);
          foreach ($name_parts as $part) {
            if (!empty($part)) {
              $initials .= strtoupper(substr($part, 0, 1));
              if (strlen($initials) >= 2) break;
            }
          }
          if (empty($initials)) $initials = strtoupper(substr($student['full_name'], 0, 2));
          
          // Check for local student image (try multiple naming conventions)
          $student_image = null;
          $image_paths = [
            '../assets/images/students/student_' . $student['id'] . '.jpg',
            '../assets/images/students/student_' . $student['id'] . '.png',
            '../assets/images/students/user_' . $student['user_id'] . '.jpg',
            '../assets/images/students/user_' . $student['user_id'] . '.png',
          ];
          
          if ($student['roll_no']) {
            $roll_clean = preg_replace('/[^a-zA-Z0-9]/', '_', $student['roll_no']);
            $image_paths[] = '../assets/images/students/roll_' . $roll_clean . '.jpg';
            $image_paths[] = '../assets/images/students/roll_' . $roll_clean . '.png';
          }
          
          foreach ($image_paths as $path) {
            if (file_exists($path)) {
              $student_image = $path;
              break;
            }
          }
          
          // Generate avatar URL if no local image found
          if (!$student_image) {
            $avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($student['full_name']) . "&size=100&background=667eea&color=fff&bold=true";
          }
        ?>
          <div class="student-photo-card">
            <?php if ($student_image): ?>
              <img src="<?= htmlspecialchars($student_image) ?>" 
                   alt="<?= htmlspecialchars($student['full_name']) ?>" 
                   class="student-photo"
                   onerror="this.style.backgroundImage='url(<?= $avatar_url ?>)'; this.style.backgroundSize='cover';">
            <?php else: ?>
              <div class="student-photo" style="background-image: url('<?= $avatar_url ?>'); background-size: cover; background-position: center;">
              </div>
            <?php endif; ?>
            <div class="student-name"><?= htmlspecialchars($student['full_name']) ?></div>
            <?php if ($student['roll_no']): ?>
              <div class="student-roll">Roll: <?= htmlspecialchars($student['roll_no']) ?></div>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div style="text-align: center; padding: 3rem; color: #64748b;">
        <div style="font-size: 3rem; margin-bottom: 1rem;"><i class="bi bi-people-fill"></i></div>
        <p style="font-size: 1.1rem;">No students enrolled in this class yet.</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Statistics -->
  <div class="stats-grid">
    <div class="stat-item">
      <div class="stat-item-number"><?= $total_students ?></div>
      <div class="stat-item-label">Total Students</div>
    </div>
    <div class="stat-item">
      <div class="stat-item-number"><?= ($subjects && is_db_connected()) ? $subjects->num_rows : 0 ?></div>
      <div class="stat-item-label">Subjects</div>
    </div>
    <?php if ($class_data && $class_data['teacher_name']): ?>
    <div class="stat-item" style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
      <?php if (!empty($class_data['teacher_image']) && file_exists(dirname(__DIR__) . '/' . $class_data['teacher_image'])): ?>
        <img src="<?= htmlspecialchars($class_data['teacher_image']) ?>" 
             alt="<?= htmlspecialchars($class_data['teacher_name']) ?>"
             style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 3px solid rgba(255,255,255,0.3); margin-bottom: 0.5rem;">
      <?php else: ?>
        <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 1.5rem; margin-bottom: 0.5rem; border: 3px solid rgba(255,255,255,0.3);">
          <?php
          $names = explode(' ', $class_data['teacher_name']);
          $initials = '';
          foreach ($names as $name) {
            $initials .= strtoupper(substr($name, 0, 1));
          }
          echo substr($initials, 0, 2);
          ?>
        </div>
      <?php endif; ?>
      <div class="stat-item-number" style="font-size: 1.1rem; margin-bottom: 0.25rem;"><?= htmlspecialchars($class_data['teacher_name']) ?></div>
      <div class="stat-item-label">Class Teacher</div>
    </div>
    <?php endif; ?>
  </div>

  <!-- Class Description -->
  <div class="class-info-card">
    <h2 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 1rem; color: #0f172a;">About This Class</h2>
    <p style="color: #64748b; line-height: 1.8; font-size: 1.1rem;">
      <?= htmlspecialchars($class_description) ?>
    </p>
    <?php if ($class_data && $class_data['medium_name']): ?>
    <p style="color: #64748b; line-height: 1.8; margin-top: 1rem;">
      This class follows the <strong><?= htmlspecialchars($class_data['medium_name']) ?> Medium</strong> curriculum, 
      designed to provide comprehensive education aligned with state and national standards. 
      Students receive personalized attention and support to excel academically and develop holistically.
    </p>
    <?php endif; ?>
  </div>

  <!-- Top Students Rankings -->
  <?php if (is_db_connected() && $top_students && $top_students->num_rows > 0): ?>
  <div class="class-info-card">
    <h2 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 1rem; color: #0f172a;">
      <i class="bi bi-trophy-fill"></i> Top Performing Students
    </h2>
    <table class="rankings-table">
      <thead>
        <tr>
          <th style="width: 80px;">Rank</th>
          <th>Student Name</th>
          <th>Roll No</th>
          <th style="text-align: center;">Average %</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $rank = 1;
        $top_students->data_seek(0);
        while($student = $top_students->fetch_assoc()): 
          $percentage = (float)$student['avg_percentage'];
          $rank_class = $rank <= 3 ? "rank-{$rank}" : "rank-other";
          $percent_class = $percentage >= 85 ? "percentage-excellent" : 
                           ($percentage >= 70 ? "percentage-good" : "percentage-average");
        ?>
          <tr>
            <td>
              <span class="rank-badge <?= $rank_class ?>">
                <?php if ($rank <= 3): ?>
                  <?php if ($rank === 1): ?>
                    <i class="bi bi-trophy-fill" style="color: #FFD700;"></i>
                  <?php elseif ($rank === 2): ?>
                    <i class="bi bi-trophy-fill" style="color: #C0C0C0;"></i>
                  <?php else: ?>
                    <i class="bi bi-trophy-fill" style="color: #CD7F32;"></i>
                  <?php endif; ?>
                <?php else: ?>
                  <?= $rank ?>
                <?php endif; ?>
              </span>
            </td>
            <td><strong><?= htmlspecialchars($student['full_name']) ?></strong></td>
            <td><?= htmlspecialchars($student['roll_no'] ?? 'N/A') ?></td>
            <td style="text-align: center;">
              <span class="percentage-badge <?= $percent_class ?>">
                <?= number_format($percentage, 2) ?>%
              </span>
            </td>
          </tr>
        <?php 
        $rank++;
        endwhile; 
        ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="class-info-card">
    <h2 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 1rem; color: #0f172a;">
      <i class="bi bi-trophy-fill"></i> Student Rankings
    </h2>
    <p style="color: #64748b;">Student performance data will be displayed here once grades are recorded.</p>
  </div>
  <?php endif; ?>

  <!-- Subjects -->
  <?php if (is_db_connected() && $subjects && $subjects->num_rows > 0): ?>
  <div class="class-info-card">
    <h2 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 1rem; color: #0f172a;"><i class="bi bi-book-half"></i> Subjects & Teachers</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
      <?php 
      $subjects->data_seek(0);
      while($subject = $subjects->fetch_assoc()): 
      ?>
        <div style="padding: 1.5rem; background: #f8fafc; border-radius: 12px; border-left: 4px solid #667eea; transition: transform 0.2s;">
          <strong style="color: #0f172a; font-size: 1.1rem; display: block; margin-bottom: 0.75rem;"><?= htmlspecialchars($subject['name']) ?></strong>
          <?php if ($subject['teacher_name']): ?>
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-top: 0.75rem;">
              <?php if (!empty($subject['teacher_image']) && file_exists(dirname(__DIR__) . '/' . $subject['teacher_image'])): ?>
                <img src="<?= htmlspecialchars($subject['teacher_image']) ?>" 
                     alt="<?= htmlspecialchars($subject['teacher_name']) ?>"
                     style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #667eea;">
              <?php else: ?>
                <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 1.2rem;">
                  <?php
                  $names = explode(' ', $subject['teacher_name']);
                  $initials = '';
                  foreach ($names as $name) {
                    $initials .= strtoupper(substr($name, 0, 1));
                  }
                  echo substr($initials, 0, 2);
                  ?>
                </div>
              <?php endif; ?>
              <div>
                <div style="color: #0f172a; font-weight: 600; font-size: 0.95rem;"><?= htmlspecialchars($subject['teacher_name']) ?></div>
                <div style="color: #64748b; font-size: 0.85rem;">Teacher</div>
              </div>
            </div>
          <?php else: ?>
            <div style="color: #64748b; font-size: 0.9rem; margin-top: 0.5rem;">Teacher: TBA</div>
          <?php endif; ?>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Weekly Timetable -->
  <?php if (!empty($timetable_data)): ?>
  <div class="class-info-card">
    <h2 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 1rem; color: #0f172a;"><i class="bi bi-calendar"></i> Weekly Timetable</h2>
    <div style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
        <thead>
          <tr>
            <th style="background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; padding: 1rem; text-align: left; font-weight: 700; border-radius: 8px 0 0 0;">Period</th>
            <?php foreach ($days as $day_name => $day_num): ?>
              <th style="background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; padding: 1rem; text-align: center; font-weight: 700;"><?= $day_name ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php for ($period = 1; $period <= 8; $period++): ?>
            <tr>
              <td style="padding: 1rem; background: #f8fafc; font-weight: 700; color: #0f172a; border-right: 2px solid #e5e7eb;">Period <?= $period ?></td>
              <?php foreach ($days as $day_name => $day_num): ?>
                <td style="padding: 1rem; border: 1px solid #e5e7eb; vertical-align: top; min-width: 150px;">
                  <?php if (isset($timetable_data[$day_num][$period])): 
                    $entry = $timetable_data[$day_num][$period];
                  ?>
                    <div style="background: #f8fafc; padding: 0.75rem; border-radius: 8px; border-left: 3px solid #667eea;">
                      <div style="font-weight: 700; color: #0f172a; margin-bottom: 0.5rem; font-size: 0.95rem;">
                        <?= htmlspecialchars($entry['subject_name'] ?? 'Free Period') ?>
                      </div>
                      <?php if ($entry['teacher_name']): ?>
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                          <?php if (!empty($entry['teacher_image']) && file_exists(dirname(__DIR__) . '/' . $entry['teacher_image'])): ?>
                            <img src="<?= htmlspecialchars($entry['teacher_image']) ?>" 
                                 alt="<?= htmlspecialchars($entry['teacher_name']) ?>"
                                 style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;">
                          <?php endif; ?>
                          <span style="color: #64748b; font-size: 0.85rem;"><?= htmlspecialchars($entry['teacher_name']) ?></span>
                        </div>
                      <?php endif; ?>
                      <?php if ($entry['room']): ?>
                        <div style="color: #64748b; font-size: 0.8rem;"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($entry['room']) ?></div>
                      <?php endif; ?>
      </div>
                  <?php else: ?>
                    <div style="color: #9ca3af; font-size: 0.9rem; text-align: center; padding: 0.5rem;">Free</div>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endfor; ?>
        </tbody>
      </table>
      </div>
      </div>
  <?php endif; ?>

  <!-- Back Button -->
  <div style="margin-top: 2rem;">
    <a href="../academics.php?sec=<?= $section_key ?>&med=<?= $medium_key ?>" 
       style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; 
              background: #667eea; color: #fff; border-radius: 10px; text-decoration: none; font-weight: 700;">
      ← Back to Academics
    </a>
  </div>
</div>

<?php include dirname(__DIR__) . '/partials/footer.php'; ?>
