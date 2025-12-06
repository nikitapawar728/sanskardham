<?php
require_once __DIR__ . '/config.php';
require_login();

$msg = '';
$err = '';

// Handle settings updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $setting_key = trim($_POST['setting_key'] ?? '');
    $setting_value = trim($_POST['setting_value'] ?? '');
    
    if ($setting_key && $setting_value !== '') {
        // For demo purposes, we'll store settings in a simple table
        // In production, you might want a dedicated settings table
        
        // Check if setting exists
        $check = $conn->query("SHOW TABLES LIKE 'settings'");
        if ($check->num_rows === 0) {
            // Create settings table if it doesn't exist
            $conn->query("CREATE TABLE settings (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) NOT NULL UNIQUE,
                setting_value TEXT,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
        
        // Insert or update setting
        $stmt = $conn->prepare("INSERT INTO settings (setting_key, setting_value) 
                                VALUES (?, ?) 
                                ON DUPLICATE KEY UPDATE setting_value = ?");
        $stmt->bind_param('sss', $setting_key, $setting_value, $setting_value);
        if ($stmt->execute()) {
            $msg = 'Setting updated successfully.';
        } else {
            $err = 'Failed to update setting.';
        }
        $stmt->close();
    }
}

// Get all settings
$settings_table_exists = $conn->query("SHOW TABLES LIKE 'settings'");
$settings = [];
if ($settings_table_exists->num_rows > 0) {
    $settings_result = $conn->query("SELECT setting_key, setting_value FROM settings");
    while ($row = $settings_result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Default settings
$default_settings = [
    'school_name' => 'Sanskardham School',
    'school_email' => 'info@sanskardham.edu',
    'school_phone' => '+91-XXXXXXXXXX',
    'school_address' => 'School Address, City, State, PIN',
    'admission_start_date' => date('Y-m-d'),
    'admission_end_date' => date('Y-m-d', strtotime('+3 months')),
    'admission_fee' => '5000',
    'website_url' => '/sanskardham',
    'timezone' => 'Asia/Kolkata',
];
?>

<?php include __DIR__ . '/admin_header.php'; ?>

<style>
.settings-section {
  background: #fff;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  border: 1px solid #e5e7eb;
  margin-bottom: 1.5rem;
}
.settings-section-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 1.5rem;
  padding-bottom: 0.75rem;
  border-bottom: 2px solid #e5e7eb;
}
.setting-item {
  margin-bottom: 1.5rem;
}
.setting-item:last-child {
  margin-bottom: 0;
}
.setting-label {
  font-weight: 600;
  color: #374151;
  margin-bottom: 0.5rem;
  display: block;
}
.setting-input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 8px;
  font-size: 1rem;
}
.setting-input:focus {
  outline: none;
  border-color: #0d6efd;
  box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
}
.setting-description {
  font-size: 0.875rem;
  color: #6b7280;
  margin-top: 0.25rem;
}
.btn-save {
  background: #0d6efd;
  color: #fff;
  border: none;
  padding: 0.75rem 2rem;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}
.btn-save:hover {
  background: #0b5ed7;
  transform: translateY(-1px);
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0" style="font-weight: 800;">⚙️ Settings</h2>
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

<!-- School Information -->
<div class="settings-section">
  <h3 class="settings-section-title">🏫 School Information</h3>
  <form method="post">
    <input type="hidden" name="setting_key" value="school_name">
    <div class="setting-item">
      <label class="setting-label">School Name</label>
      <input type="text" class="setting-input" name="setting_value" 
             value="<?= htmlspecialchars($settings['school_name'] ?? $default_settings['school_name']) ?>" required>
    </div>
    <button type="submit" class="btn-save">Save School Name</button>
  </form>

  <form method="post" class="mt-4">
    <input type="hidden" name="setting_key" value="school_email">
    <div class="setting-item">
      <label class="setting-label">School Email</label>
      <input type="email" class="setting-input" name="setting_value" 
             value="<?= htmlspecialchars($settings['school_email'] ?? $default_settings['school_email']) ?>" required>
      <div class="setting-description">Official email address for school communications</div>
    </div>
    <button type="submit" class="btn-save">Save Email</button>
  </form>

  <form method="post" class="mt-4">
    <input type="hidden" name="setting_key" value="school_phone">
    <div class="setting-item">
      <label class="setting-label">School Phone</label>
      <input type="tel" class="setting-input" name="setting_value" 
             value="<?= htmlspecialchars($settings['school_phone'] ?? $default_settings['school_phone']) ?>" required>
      <div class="setting-description">Primary contact number</div>
    </div>
    <button type="submit" class="btn-save">Save Phone</button>
  </form>

  <form method="post" class="mt-4">
    <input type="hidden" name="setting_key" value="school_address">
    <div class="setting-item">
      <label class="setting-label">School Address</label>
      <textarea class="setting-input" name="setting_value" rows="3" required><?= htmlspecialchars($settings['school_address'] ?? $default_settings['school_address']) ?></textarea>
      <div class="setting-description">Complete school address</div>
    </div>
    <button type="submit" class="btn-save">Save Address</button>
  </form>
</div>

<!-- Admission Settings -->
<div class="settings-section">
  <h3 class="settings-section-title">📋 Admission Settings</h3>
  
  <form method="post">
    <input type="hidden" name="setting_key" value="admission_start_date">
    <div class="setting-item">
      <label class="setting-label">Admission Start Date</label>
      <input type="date" class="setting-input" name="setting_value" 
             value="<?= htmlspecialchars($settings['admission_start_date'] ?? $default_settings['admission_start_date']) ?>" required>
      <div class="setting-description">When admissions open for the academic year</div>
    </div>
    <button type="submit" class="btn-save">Save Start Date</button>
  </form>

  <form method="post" class="mt-4">
    <input type="hidden" name="setting_key" value="admission_end_date">
    <div class="setting-item">
      <label class="setting-label">Admission End Date</label>
      <input type="date" class="setting-input" name="setting_value" 
             value="<?= htmlspecialchars($settings['admission_end_date'] ?? $default_settings['admission_end_date']) ?>" required>
      <div class="setting-description">Last date for accepting applications</div>
    </div>
    <button type="submit" class="btn-save">Save End Date</button>
  </form>

  <form method="post" class="mt-4">
    <input type="hidden" name="setting_key" value="admission_fee">
    <div class="setting-item">
      <label class="setting-label">Admission Fee (₹)</label>
      <input type="number" class="setting-input" name="setting_value" 
             value="<?= htmlspecialchars($settings['admission_fee'] ?? $default_settings['admission_fee']) ?>" required>
      <div class="setting-description">Application fee amount</div>
    </div>
    <button type="submit" class="btn-save">Save Fee</button>
  </form>
</div>

<!-- System Settings -->
<div class="settings-section">
  <h3 class="settings-section-title">🔧 System Settings</h3>
  
  <form method="post">
    <input type="hidden" name="setting_key" value="website_url">
    <div class="setting-item">
      <label class="setting-label">Website URL</label>
      <input type="text" class="setting-input" name="setting_value" 
             value="<?= htmlspecialchars($settings['website_url'] ?? $default_settings['website_url']) ?>" required>
      <div class="setting-description">Base URL for the website</div>
    </div>
    <button type="submit" class="btn-save">Save URL</button>
  </form>

  <form method="post" class="mt-4">
    <input type="hidden" name="setting_key" value="timezone">
    <div class="setting-item">
      <label class="setting-label">Timezone</label>
      <select class="setting-input" name="setting_value" required>
        <option value="Asia/Kolkata" <?= ($settings['timezone'] ?? $default_settings['timezone']) === 'Asia/Kolkata' ? 'selected' : '' ?>>Asia/Kolkata (IST)</option>
        <option value="Asia/Dubai" <?= ($settings['timezone'] ?? $default_settings['timezone']) === 'Asia/Dubai' ? 'selected' : '' ?>>Asia/Dubai</option>
        <option value="UTC" <?= ($settings['timezone'] ?? $default_settings['timezone']) === 'UTC' ? 'selected' : '' ?>>UTC</option>
      </select>
      <div class="setting-description">System timezone</div>
    </div>
    <button type="submit" class="btn-save">Save Timezone</button>
  </form>
</div>

<!-- Current Settings Display -->
<div class="settings-section">
  <h3 class="settings-section-title">📊 Current Settings Summary</h3>
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>Setting</th>
          <th>Value</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $all_settings = array_merge($default_settings, $settings);
        foreach ($all_settings as $key => $value): 
        ?>
          <tr>
            <td><strong><?= htmlspecialchars(ucwords(str_replace('_', ' ', $key))) ?></strong></td>
            <td><?= htmlspecialchars($value) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/admin_footer.php'; ?>

