<?php
require_once __DIR__ . '/config.php';
require_login();

$msg = '';
$err = '';

// Create fees tables if they don't exist
if (is_db_connected()) {
    try {
        // Create fees table
        $conn->query("CREATE TABLE IF NOT EXISTS fees (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            class_id INT UNSIGNED NOT NULL,
            fee_type ENUM('tuition', 'admission', 'library', 'lab', 'sports', 'transport', 'hostel', 'other') NOT NULL DEFAULT 'tuition',
            amount DECIMAL(10,2) NOT NULL,
            description VARCHAR(255) DEFAULT NULL,
            academic_year VARCHAR(20) DEFAULT NULL,
            is_active BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_fees_class (class_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        
        // Create fee_payments table
        $conn->query("CREATE TABLE IF NOT EXISTS fee_payments (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            student_id INT UNSIGNED NOT NULL,
            fee_id INT UNSIGNED NOT NULL,
            amount_paid DECIMAL(10,2) NOT NULL,
            payment_date DATE NOT NULL,
            payment_method ENUM('cash', 'cheque', 'online', 'bank_transfer', 'other') DEFAULT 'cash',
            transaction_id VARCHAR(100) DEFAULT NULL,
            receipt_number VARCHAR(50) DEFAULT NULL,
            status ENUM('pending', 'completed', 'cancelled') DEFAULT 'completed',
            notes TEXT DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_payment_student (student_id),
            KEY idx_payment_fee (fee_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } catch (Exception $e) {
        // Tables might already exist
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_db_connected()) {
    if (isset($_POST['add_fee'])) {
        $class_id = (int)($_POST['class_id'] ?? 0);
        $fee_type = trim($_POST['fee_type'] ?? 'tuition');
        $amount = floatval($_POST['amount'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $academic_year = trim($_POST['academic_year'] ?? date('Y') . '-' . (date('Y') + 1));
        
        if ($class_id > 0 && $amount > 0) {
            $stmt = $conn->prepare("INSERT INTO fees (class_id, fee_type, amount, description, academic_year) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('isdss', $class_id, $fee_type, $amount, $description, $academic_year);
            if ($stmt->execute()) {
                $msg = 'Fee added successfully.';
                $_POST = [];
            } else {
                $err = 'Failed to add fee.';
            }
            $stmt->close();
        } else {
            $err = 'Please fill all required fields with valid values.';
        }
    }
    
    if (isset($_POST['delete_fee'])) {
        $fee_id = (int)($_POST['fee_id'] ?? 0);
        if ($fee_id > 0) {
            $stmt = $conn->prepare("DELETE FROM fees WHERE id = ?");
            $stmt->bind_param('i', $fee_id);
            if ($stmt->execute()) {
                $msg = 'Fee deleted successfully.';
            } else {
                $err = 'Failed to delete fee.';
            }
            $stmt->close();
        }
    }
    
    if (isset($_POST['toggle_fee'])) {
        $fee_id = (int)($_POST['fee_id'] ?? 0);
        if ($fee_id > 0) {
            $stmt = $conn->prepare("UPDATE fees SET is_active = NOT is_active WHERE id = ?");
            $stmt->bind_param('i', $fee_id);
            $stmt->execute();
            $stmt->close();
        }
    }
}

// Get all classes for dropdown
$classes = null;
if (is_db_connected()) {
    $classes = safe_query("SELECT c.id, c.name, c.section, m.name AS medium_name 
                          FROM classes c 
                          LEFT JOIN mediums m ON m.id = c.medium_id 
                          ORDER BY c.name, c.section");
}

// Get all fees
$fees = [];
if (is_db_connected()) {
    $fees_result = safe_query("SELECT f.*, c.name AS class_name, c.section, m.name AS medium_name 
                               FROM fees f 
                               JOIN classes c ON c.id = f.class_id 
                               LEFT JOIN mediums m ON m.id = c.medium_id 
                               ORDER BY c.name, f.fee_type, f.academic_year DESC");
    if ($fees_result) {
        while ($row = $fees_result->fetch_assoc()) {
            $fees[] = $row;
        }
    }
}

// Get fee statistics
$fees_stats = [
    'total_fees' => 0,
    'active_fees' => 0,
    'total_amount' => 0,
    'classes_with_fees' => 0
];

if (is_db_connected()) {
    $result = safe_query("SELECT COUNT(*) AS c FROM fees");
    $fees_stats['total_fees'] = $result ? (int)$result->fetch_assoc()['c'] : 0;
    
    $result = safe_query("SELECT COUNT(*) AS c FROM fees WHERE is_active = 1");
    $fees_stats['active_fees'] = $result ? (int)$result->fetch_assoc()['c'] : 0;
    
    $result = safe_query("SELECT SUM(amount) AS total FROM fees WHERE is_active = 1");
    $total_row = $result ? $result->fetch_assoc() : null;
    $fees_stats['total_amount'] = $total_row && $total_row['total'] ? floatval($total_row['total']) : 0;
    
    $result = safe_query("SELECT COUNT(DISTINCT class_id) AS c FROM fees WHERE is_active = 1");
    $fees_stats['classes_with_fees'] = $result ? (int)$result->fetch_assoc()['c'] : 0;
}

include __DIR__ . '/admin_header.php';
?>

<style>
.fees-hero {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 2rem 0;
  color: #fff;
  margin-bottom: 2rem;
  border-radius: 12px;
}

.fees-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: #fff;
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  text-align: center;
}

.stat-number {
  font-size: 2rem;
  font-weight: 800;
  color: #667eea;
  margin-bottom: 0.5rem;
}

.stat-label {
  color: #64748b;
  font-size: 0.9rem;
}

.fee-card {
  background: #fff;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: 1.5rem;
  margin-bottom: 1rem;
  transition: all 0.2s ease;
}

.fee-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  transform: translateY(-2px);
}

.fee-card.inactive {
  opacity: 0.6;
  background: #f8fafc;
}

.fee-type-badge {
  display: inline-block;
  padding: 0.25rem 0.75rem;
  border-radius: 999px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: capitalize;
}

.fee-type-badge.tuition { background: #dbeafe; color: #1e40af; }
.fee-type-badge.admission { background: #fef3c7; color: #92400e; }
.fee-type-badge.library { background: #d1fae5; color: #065f46; }
.fee-type-badge.lab { background: #fce7f3; color: #9f1239; }
.fee-type-badge.sports { background: #fed7aa; color: #9a3412; }
.fee-type-badge.transport { background: #e0e7ff; color: #3730a3; }
.fee-type-badge.hostel { background: #f3e8ff; color: #6b21a8; }
.fee-type-badge.other { background: #e5e7eb; color: #374151; }
</style>

<div class="fees-hero">
  <div class="container">
    <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem;">💰 Fee Management</h1>
    <p style="opacity: 0.9; margin: 0;">Manage fee structure for all classes</p>
  </div>
</div>

<div class="container">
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

  <?php if (!is_db_connected()): ?>
    <div class="alert alert-warning">
      <strong>⚠️ Database Connection Error:</strong> <?= htmlspecialchars(get_db_error()) ?>
    </div>
  <?php else: ?>
    
    <!-- Statistics -->
    <div class="fees-stats">
      <div class="stat-card">
        <div class="stat-number"><?= number_format($fees_stats['total_fees']) ?></div>
        <div class="stat-label">Total Fee Types</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= number_format($fees_stats['active_fees']) ?></div>
        <div class="stat-label">Active Fees</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">₹<?= number_format($fees_stats['total_amount'], 2) ?></div>
        <div class="stat-label">Total Fee Amount</div>
      </div>
      <div class="stat-card">
        <div class="stat-number"><?= number_format($fees_stats['classes_with_fees']) ?></div>
        <div class="stat-label">Classes with Fees</div>
      </div>
    </div>

    <!-- Add Fee Form -->
    <div class="card mb-4">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">➕ Add New Fee</h5>
      </div>
      <div class="card-body">
        <form method="POST">
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Class <span class="text-danger">*</span></label>
              <select class="form-select" name="class_id" required>
                <option value="">Select Class</option>
                <?php if ($classes): ?>
                  <?php $classes->data_seek(0); while($class = $classes->fetch_assoc()): ?>
                    <option value="<?= $class['id'] ?>" <?= (isset($_POST['class_id']) && $_POST['class_id'] == $class['id']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($class['name'] . ($class['section'] ? ' - ' . $class['section'] : '') . ($class['medium_name'] ? ' (' . $class['medium_name'] . ')' : '')) ?>
                    </option>
                  <?php endwhile; ?>
                <?php endif; ?>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label">Fee Type <span class="text-danger">*</span></label>
              <select class="form-select" name="fee_type" required>
                <option value="tuition">Tuition Fee</option>
                <option value="admission">Admission Fee</option>
                <option value="library">Library Fee</option>
                <option value="lab">Lab Fee</option>
                <option value="sports">Sports Fee</option>
                <option value="transport">Transport Fee</option>
                <option value="hostel">Hostel Fee</option>
                <option value="other">Other</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label">Amount (₹) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="amount" step="0.01" min="0" required 
                     value="<?= htmlspecialchars($_POST['amount'] ?? '') ?>">
            </div>
            <div class="col-md-2">
              <label class="form-label">Academic Year</label>
              <input type="text" class="form-control" name="academic_year" 
                     placeholder="2024-2025" value="<?= htmlspecialchars($_POST['academic_year'] ?? date('Y') . '-' . (date('Y') + 1)) ?>">
            </div>
            <div class="col-md-3">
              <label class="form-label">Description</label>
              <input type="text" class="form-control" name="description" 
                     placeholder="Optional description" value="<?= htmlspecialchars($_POST['description'] ?? '') ?>">
            </div>
          </div>
          <div class="mt-3">
            <button type="submit" name="add_fee" class="btn btn-primary">Add Fee</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Fees List -->
    <div class="card">
      <div class="card-header bg-light">
        <h5 class="mb-0">📋 All Fees</h5>
      </div>
      <div class="card-body">
        <?php if (empty($fees)): ?>
          <div class="text-center py-5 text-muted">
            <p>No fees configured yet. Add your first fee above.</p>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Class</th>
                  <th>Fee Type</th>
                  <th>Amount</th>
                  <th>Academic Year</th>
                  <th>Description</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($fees as $fee): ?>
                  <tr class="<?= !$fee['is_active'] ? 'table-secondary' : '' ?>">
                    <td>
                      <strong><?= htmlspecialchars($fee['class_name']) ?></strong>
                      <?php if ($fee['section']): ?>
                        <span class="text-muted">- <?= htmlspecialchars($fee['section']) ?></span>
                      <?php endif; ?>
                      <?php if ($fee['medium_name']): ?>
                        <br><small class="text-muted">(<?= htmlspecialchars($fee['medium_name']) ?>)</small>
                      <?php endif; ?>
                    </td>
                    <td>
                      <span class="fee-type-badge <?= htmlspecialchars($fee['fee_type']) ?>">
                        <?= htmlspecialchars(ucfirst($fee['fee_type'])) ?>
                      </span>
                    </td>
                    <td><strong>₹<?= number_format($fee['amount'], 2) ?></strong></td>
                    <td><?= htmlspecialchars($fee['academic_year'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($fee['description'] ?? '-') ?></td>
                    <td>
                      <?php if ($fee['is_active']): ?>
                        <span class="badge bg-success">Active</span>
                      <?php else: ?>
                        <span class="badge bg-secondary">Inactive</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <form method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="fee_id" value="<?= $fee['id'] ?>">
                        <button type="submit" name="toggle_fee" class="btn btn-sm btn-<?= $fee['is_active'] ? 'warning' : 'success' ?>">
                          <?= $fee['is_active'] ? 'Deactivate' : 'Activate' ?>
                        </button>
                        <button type="submit" name="delete_fee" class="btn btn-sm btn-danger">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

  <?php endif; ?>
</div>

<?php include __DIR__ . '/admin_footer.php'; ?>

