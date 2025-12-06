<?php
// Script to fix all academics pages with database connection error handling

$files = glob(__DIR__ . '/academics_pages/*.php');

// Skip the ones we already fixed
$skip_files = ['primary_english_1.php', 'primary_marathi_1.php'];

$old_pattern = '// Get class ID from database
$class_query = "SELECT c.id, c.name, c.section, m.name AS medium_name, 
                u.full_name AS teacher_name, c.class_teacher_id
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
$stmt->bind_param(\'ss\', $class_name_pattern, $medium_key);
$stmt->execute();
$class_result = $stmt->get_result();
$class_data = $class_result->fetch_assoc();
$class_id = $class_data[\'id\'] ?? null;

// Get all students in this class for gallery
$all_students_query = "SELECT s.id, s.roll_no, u.id AS user_id, u.full_name, u.email, u.gender
                       FROM students s
                       JOIN users u ON u.id = s.user_id
                       WHERE s.class_id = ?
                       ORDER BY s.roll_no ASC, u.full_name ASC";
$all_students_for_gallery = [];
if ($class_id) {
  $stmt = $conn->prepare($all_students_query);
  $stmt->bind_param(\'i\', $class_id);
  $stmt->execute();
  $all_students_for_gallery = $stmt->get_result();
}

// Get students in this class with their average grades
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

$top_students = [];
if ($class_id) {
  $stmt = $conn->prepare($students_query);
  $stmt->bind_param(\'i\', $class_id);
  $stmt->execute();
  $top_students = $stmt->get_result();
}

// Get all students count
$total_students = 0;
if ($class_id) {
  $count_result = $conn->query("SELECT COUNT(*) AS total FROM students WHERE class_id = $class_id");
  $total_students = $count_result->fetch_assoc()[\'total\'] ?? 0;
}

// Get subjects for this class
$subjects_query = "SELECT s.name, u.full_name AS teacher_name
                   FROM subjects s
                   LEFT JOIN teachers t ON t.id = s.teacher_id
                   LEFT JOIN users u ON u.id = t.user_id
                   WHERE s.class_id = ?
                   ORDER BY s.name";
$subjects = [];
if ($class_id) {
  $stmt = $conn->prepare($subjects_query);
  $stmt->bind_param(\'i\', $class_id);
  $stmt->execute();
  $subjects = $stmt->get_result();
}';

$new_pattern = '// Get class ID from database
$class_data = null;
$class_id = null;

if (is_db_connected()) {
    try {
        $class_query = "SELECT c.id, c.name, c.section, m.name AS medium_name, 
                        u.full_name AS teacher_name, c.class_teacher_id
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
            $stmt->bind_param(\'ss\', $class_name_pattern, $medium_key);
            $stmt->execute();
            $class_result = $stmt->get_result();
            $class_data = $class_result->fetch_assoc();
            $class_id = $class_data[\'id\'] ?? null;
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
            $stmt->bind_param(\'i\', $class_id);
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
            $stmt->bind_param(\'i\', $class_id);
            $stmt->execute();
            $top_students = $stmt->get_result();
        }
        
        // Get all students count
        $count_stmt = $conn->prepare("SELECT COUNT(*) AS total FROM students WHERE class_id = ?");
        if ($count_stmt) {
            $count_stmt->bind_param(\'i\', $class_id);
            $count_stmt->execute();
            $count_result = $count_stmt->get_result();
            $total_students = $count_result->fetch_assoc()[\'total\'] ?? 0;
        }
    } catch (Exception $e) {
        $top_students = null;
        $total_students = 0;
    }
}

// Get subjects for this class
$subjects = null;
if ($class_id && is_db_connected()) {
    try {
        $subjects_query = "SELECT s.name, u.full_name AS teacher_name
                           FROM subjects s
                           LEFT JOIN teachers t ON t.id = s.teacher_id
                           LEFT JOIN users u ON u.id = t.user_id
                           WHERE s.class_id = ?
                           ORDER BY s.name";
        $stmt = $conn->prepare($subjects_query);
        if ($stmt) {
            $stmt->bind_param(\'i\', $class_id);
            $stmt->execute();
            $subjects = $stmt->get_result();
        }
    } catch (Exception $e) {
        $subjects = null;
    }
}';

$fixed = 0;
foreach ($files as $file) {
    $basename = basename($file);
    if (in_array($basename, $skip_files)) {
        continue;
    }
    
    $content = file_get_contents($file);
    if (strpos($content, 'is_db_connected()') === false) {
        // Replace the old pattern
        $new_content = str_replace($old_pattern, $new_pattern, $content);
        
        // Add database error message after container opening
        $new_content = preg_replace(
            '/(<div class="container" style="padding-bottom: 56px;">)/',
            '$1\n  <?php if (!is_db_connected()): ?>\n    <div class="alert alert-warning" style="max-width: 800px; margin: 2rem auto; padding: 2rem; border-radius: 12px; background: #fff3cd; border: 2px solid #ffc107;">\n      <h4 style="color: #856404; margin-bottom: 1rem;">⚠️ Database Connection Error</h4>\n      <p style="color: #856404; margin-bottom: 1rem;">\n        <?= htmlspecialchars(get_db_error()) ?>\n      </p>\n      <p style="color: #856404; margin-bottom: 0;">\n        <strong>To fix this:</strong><br>\n        1. Open XAMPP Control Panel<br>\n        2. Start MySQL service<br>\n        3. Refresh this page\n      </p>\n    </div>\n  <?php endif; ?>\n',
            $new_content
        );
        
        // Fix student gallery check
        $new_content = str_replace(
            '<?php if ($all_students_for_gallery && $all_students_for_gallery->num_rows > 0): ?>',
            '<?php if (is_db_connected() && $all_students_for_gallery && $all_students_for_gallery->num_rows > 0): ?>',
            $new_content
        );
        
        // Fix subjects check
        $new_content = str_replace(
            '<?php if ($subjects && $subjects->num_rows > 0): ?>',
            '<?php if ($subjects && is_object($subjects) && $subjects->num_rows > 0): ?>',
            $new_content
        );
        
        // Fix subjects count
        $new_content = str_replace(
            '<?= $subjects->num_rows ?? 0 ?>',
            '<?= ($subjects && is_object($subjects)) ? $subjects->num_rows : 0 ?>',
            $new_content
        );
        
        file_put_contents($file, $new_content);
        $fixed++;
        echo "Fixed: $basename\n";
    }
}

echo "\nTotal files fixed: $fixed\n";
?>

