<?php
require_once __DIR__ . '/config.php';

$message = '';
$error = '';
$success = false;
$classes = null;

// Get available classes
if (is_db_connected()) {
    $classes = safe_query("SELECT c.id, c.name, c.section, m.name AS medium_name 
                          FROM classes c 
                          LEFT JOIN mediums m ON m.id=c.medium_id 
                          ORDER BY c.name, c.section");
} else {
    $error = 'Database connection error. Please ensure MySQL is running in XAMPP.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_name = trim($_POST['student_name'] ?? '');
    $parent_name = trim($_POST['parent_name'] ?? '');
    $parent_contact = trim($_POST['parent_contact'] ?? '');
    $parent_email = trim($_POST['parent_email'] ?? '');
    $parent_address = trim($_POST['parent_address'] ?? '');
    $class_id = intval($_POST['class_applied'] ?? 0);
    $student_dob = trim($_POST['student_dob'] ?? '');
    $student_gender = trim($_POST['student_gender'] ?? '');
    $previous_school = trim($_POST['previous_school'] ?? '');
    $msg = trim($_POST['message'] ?? '');

    // Validation
    if (empty($student_name) || empty($parent_name) || empty($parent_contact)) {
        $error = 'Please fill all required fields.';
    } elseif (!filter_var($parent_email, FILTER_VALIDATE_EMAIL) && !empty($parent_email)) {
        $error = 'Please enter a valid email address.';
    } elseif ($class_id <= 0) {
        $error = 'Please select a class.';
    } elseif (!is_db_connected()) {
        $error = 'Database connection error. Please ensure MySQL is running in XAMPP and try again.';
    } else {
        // Insert admission application
        try {
        $stmt = $conn->prepare("INSERT INTO admissions (student_name, parent_contact, class_applied_id, message, status) VALUES (?, ?, ?, ?, 'new')");
        $stmt->bind_param('ssis', $student_name, $parent_contact, $class_id, $msg);
        if ($stmt->execute()) {
                $message = 'Application submitted successfully! We will contact you soon at ' . htmlspecialchars($parent_contact) . '.';
                $success = true;
                // Clear form data
                $_POST = [];
        } else {
                $error = 'Failed to submit application. Please try again.';
        }
        $stmt->close();
        } catch (Exception $e) {
            $error = 'Failed to submit application. Please try again.';
        }
    }
}
?>

<?php include __DIR__ . '/partials/header.php'; ?>

<style>
.admission-form-container {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 60px 0;
  margin-bottom: 40px;
}
.admission-form-container h1 {
  color: #fff;
  font-weight: 800;
  margin-bottom: 10px;
}
.admission-form-container p {
  color: rgba(255,255,255,0.9);
  font-size: 1.1rem;
}
.form-section {
  background: #fff;
  border-radius: 16px;
  padding: 2rem;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  margin-bottom: 2rem;
}
.form-section-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 1.5rem;
  padding-bottom: 0.75rem;
  border-bottom: 2px solid #e5e7eb;
}
.required-label::after {
  content: " *";
  color: #ef4444;
}
.help-text {
  font-size: 0.875rem;
  color: #64748b;
  margin-top: 0.25rem;
}
.documents-list {
  background: #f8fafc;
  padding: 1.5rem;
  border-radius: 10px;
  margin-top: 1rem;
}
.documents-list ul {
  margin: 0;
  padding-left: 1.5rem;
}
.documents-list li {
  margin-bottom: 0.5rem;
  color: #475569;
}
</style>

<div class="admission-form-container">
  <div class="container text-center">
    <h1>School Admission Application</h1>
    <p>Apply for admission to Sanskardham School - Excellence in Education</p>
  </div>
</div>

<div class="container" style="padding-bottom: 56px;">
  <?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($message) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
  
  <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($error) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <form method="post" id="admissionForm">
    <!-- Student Information -->
    <div class="form-section">
      <h3 class="form-section-title"><i class="bi bi-person-fill"></i> Student Information</h3>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label required-label">Student Full Name</label>
          <input type="text" class="form-control" name="student_name" 
                 value="<?= htmlspecialchars($_POST['student_name'] ?? '') ?>" required>
          </div>
        <div class="col-md-3">
          <label class="form-label">Date of Birth</label>
          <input type="date" class="form-control" name="student_dob" 
                 value="<?= htmlspecialchars($_POST['student_dob'] ?? '') ?>">
          </div>
        <div class="col-md-3">
          <label class="form-label">Gender</label>
          <select class="form-select" name="student_gender">
            <option value="">Select</option>
            <option value="male" <?= ($_POST['student_gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
            <option value="female" <?= ($_POST['student_gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
            <option value="other" <?= ($_POST['student_gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
            </select>
          </div>
        <div class="col-md-12">
          <label class="form-label">Previous School Name</label>
          <input type="text" class="form-control" name="previous_school" 
                 value="<?= htmlspecialchars($_POST['previous_school'] ?? '') ?>"
                 placeholder="If applicable">
        </div>
      </div>
    </div>

    <!-- Parent/Guardian Information -->
    <div class="form-section">
      <h3 class="form-section-title"><i class="bi bi-people-fill"></i> Parent/Guardian Information</h3>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label required-label">Parent/Guardian Full Name</label>
          <input type="text" class="form-control" name="parent_name" 
                 value="<?= htmlspecialchars($_POST['parent_name'] ?? '') ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label required-label">Contact Number</label>
          <input type="tel" class="form-control" name="parent_contact" 
                 value="<?= htmlspecialchars($_POST['parent_contact'] ?? '') ?>" 
                 placeholder="+91-XXXXXXXXXX" required>
          <div class="help-text">We will contact you on this number</div>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" name="parent_email" 
                 value="<?= htmlspecialchars($_POST['parent_email'] ?? '') ?>"
                 placeholder="parent@example.com">
        </div>
        <div class="col-md-6">
          <label class="form-label">Address</label>
          <input type="text" class="form-control" name="parent_address" 
                 value="<?= htmlspecialchars($_POST['parent_address'] ?? '') ?>"
                 placeholder="Complete address">
        </div>
      </div>
    </div>

    <!-- Class Selection -->
    <div class="form-section">
      <h3 class="form-section-title"><i class="bi bi-book-half"></i> Class Selection</h3>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label required-label">Class Applying For</label>
          <select class="form-select" name="class_applied" required <?= !is_db_connected() ? 'disabled' : '' ?>>
            <option value=""><?= is_db_connected() ? '-- Select Class --' : 'Database connection error - Please start MySQL' ?></option>
            <?php if (is_db_connected() && $classes): ?>
              <?php 
              $classes->data_seek(0); // Reset pointer
              while($class = $classes->fetch_assoc()): 
                $class_display = $class['name'] . ($class['section'] ? ' - ' . $class['section'] : '');
                if ($class['medium_name']) {
                  $class_display .= ' (' . $class['medium_name'] . ')';
                }
              ?>
                <option value="<?= (int)$class['id'] ?>" 
                        <?= (isset($_POST['class_applied']) && (int)$_POST['class_applied'] === (int)$class['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($class_display) ?>
                </option>
              <?php endwhile; ?>
            <?php endif; ?>
          </select>
          <div class="help-text">Select the class your child wants to join</div>
        </div>
      </div>
    </div>

    <!-- Additional Information -->
    <div class="form-section">
      <h3 class="form-section-title"><i class="bi bi-chat-dots-fill"></i> Additional Information</h3>
      <div class="row g-3">
        <div class="col-md-12">
          <label class="form-label">Message / Special Requirements</label>
          <textarea class="form-control" name="message" rows="4" 
                    placeholder="Any additional information or special requirements..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
          </div>
      </div>
    </div>

    <!-- Documents Required -->
    <div class="form-section">
      <h3 class="form-section-title"><i class="bi bi-file-earmark-text-fill"></i> Required Documents</h3>
      <div class="documents-list">
        <p class="mb-2"><strong>Please keep the following documents ready:</strong></p>
        <ul>
          <li>Birth Certificate (Original + Copy)</li>
          <li>Previous Class Report Card / Transfer Certificate</li>
          <li>Aadhaar Card Copy (Student & Parent)</li>
          <li>Passport Size Photographs (2 copies)</li>
          <li>Address Proof</li>
          <li>Medical Certificate (if required)</li>
        </ul>
        <p class="mb-0 mt-2"><small><strong>Note:</strong> Documents will be verified during admission process.</small></p>
  </div>
    </div>

    <!-- Submit Button -->
    <div class="text-center mb-4">
      <button type="submit" class="btn btn-primary btn-lg px-5">
        <span style="font-size: 1.1rem;"><i class="bi bi-check-circle-fill"></i> Submit Application</span>
      </button>
      <p class="text-muted mt-3">
        <small>By submitting this form, you agree to provide accurate information. Our team will contact you within 2-3 business days.</small>
      </p>
    </div>
  </form>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
