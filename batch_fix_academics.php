<?php
// Batch fix script for all academics pages
// Run this via browser: http://localhost/sanskardham/batch_fix_academics.php

$files = glob(__DIR__ . '/academics_pages/*.php');
$skip_files = ['primary_english_1.php', 'primary_marathi_1.php', 'primary_hindi_1.php'];
$fixed = 0;
$errors = [];

foreach ($files as $file) {
    $basename = basename($file);
    if (in_array($basename, $skip_files)) {
        continue;
    }
    
    $content = file_get_contents($file);
    
    // Skip if already fixed
    if (strpos($content, 'is_db_connected()') !== false) {
        continue;
    }
    
    // Replace database connection code
    $patterns = [
        // Main database query block
        '/\$class_query = "SELECT c\.id, c\.name, c\.section, m\.name AS medium_name,.*?LIMIT 1";\s*\n\s*\n\$class_name_pattern = "Grade " \. \$class_no \. "%";\s*\n\$stmt = \$conn->prepare\(\$class_query\);\s*\n\$stmt->bind_param\(\'ss\', \$class_name_pattern, \$medium_key\);\s*\n\$stmt->execute\(\);\s*\n\$class_result = \$stmt->get_result\(\);\s*\n\$class_data = \$class_result->fetch_assoc\(\);\s*\n\$class_id = \$class_data\[\'id\'\] \?\? null;/s' => 
        '$class_data = null;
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
        $class_data = null;
        $class_id = null;
    }
}',
        
        // Students gallery query
        '/\$all_students_for_gallery = \[\];\s*\nif \(\$class_id\) \{\s*\n  \$stmt = \$conn->prepare\(\$all_students_query\);\s*\n  \$stmt->bind_param\(\'i\', \$class_id\);\s*\n  \$stmt->execute\(\);\s*\n  \$all_students_for_gallery = \$stmt->get_result\(\);\s*\n\}/s' =>
        '$all_students_for_gallery = null;
if ($class_id && is_db_connected()) {
    try {
        $stmt = $conn->prepare($all_students_query);
        if ($stmt) {
            $stmt->bind_param(\'i\', $class_id);
            $stmt->execute();
            $all_students_for_gallery = $stmt->get_result();
        }
    } catch (Exception $e) {
        $all_students_for_gallery = null;
    }
}',
        
        // Top students query
        '/\$top_students = \[\];\s*\nif \(\$class_id\) \{\s*\n  \$stmt = \$conn->prepare\(\$students_query\);\s*\n  \$stmt->bind_param\(\'i\', \$class_id\);\s*\n  \$stmt->execute\(\);\s*\n  \$top_students = \$stmt->get_result\(\);\s*\n\}\s*\n\s*\/\/ Get all students count\s*\n\$total_students = 0;\s*\nif \(\$class_id\) \{\s*\n  \$count_result = \$conn->query\("SELECT COUNT\(\*\) AS total FROM students WHERE class_id = \$class_id"\);\s*\n  \$total_students = \$count_result->fetch_assoc\(\)\[\'total\'\] \?\? 0;\s*\n\}/s' =>
        '$top_students = null;
$total_students = 0;

if ($class_id && is_db_connected()) {
    try {
        $stmt = $conn->prepare($students_query);
        if ($stmt) {
            $stmt->bind_param(\'i\', $class_id);
            $stmt->execute();
            $top_students = $stmt->get_result();
        }
        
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
}',
        
        // Subjects query
        '/\$subjects = \[\];\s*\nif \(\$class_id\) \{\s*\n  \$stmt = \$conn->prepare\(\$subjects_query\);\s*\n  \$stmt->bind_param\(\'i\', \$class_id\);\s*\n  \$stmt->execute\(\);\s*\n  \$subjects = \$stmt->get_result\(\);\s*\n\}/s' =>
        '$subjects = null;
if ($class_id && is_db_connected()) {
    try {
        $stmt = $conn->prepare($subjects_query);
        if ($stmt) {
            $stmt->bind_param(\'i\', $class_id);
            $stmt->execute();
            $subjects = $stmt->get_result();
        }
    } catch (Exception $e) {
        $subjects = null;
    }
}',
    ];
    
    $new_content = $content;
    foreach ($patterns as $pattern => $replacement) {
        $new_content = preg_replace($pattern, $replacement, $new_content);
    }
    
    // Add error message
    if (strpos($new_content, 'is_db_connected()') !== false && strpos($new_content, 'Database Connection Error') === false) {
        $new_content = preg_replace(
            '/(<div class="container" style="padding-bottom: 56px;">)/',
            '$1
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
',
            $new_content
        );
    }
    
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
    
    if ($new_content !== $content) {
        if (file_put_contents($file, $new_content)) {
            $fixed++;
            echo "✓ Fixed: $basename<br>";
        } else {
            $errors[] = $basename;
            echo "✗ Error fixing: $basename<br>";
        }
    }
}

echo "<br><strong>Total files fixed: $fixed</strong><br>";
if (!empty($errors)) {
    echo "<br><strong>Errors:</strong> " . implode(', ', $errors);
}
?>

