<?php
require_once __DIR__ . '/config.php';
require_login();

$msg = '';
$err = '';

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $admission_id = (int)($_POST['admission_id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    
    if ($admission_id > 0 && in_array($status, ['new', 'review', 'accepted', 'rejected'])) {
        $stmt = $conn->prepare("UPDATE admissions SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $status, $admission_id);
        if ($stmt->execute()) {
            $msg = 'Admission status updated successfully.';
        } else {
            $err = 'Failed to update status.';
        }
        $stmt->close();
    }
}

// Delete admission
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM admissions WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $msg = 'Admission application deleted.';
    } else {
        $err = 'Failed to delete.';
    }
    $stmt->close();
}

// Filter by status
$status_filter = $_GET['status'] ?? 'all';
$status_where = '';
if ($status_filter !== 'all') {
    $status_where = "WHERE a.status = '" . $conn->real_escape_string($status_filter) . "'";
}

// Get admissions list
$admissions = $conn->query("SELECT a.*, c.name AS class_name, c.section, m.name AS medium_name
                            FROM admissions a
                            LEFT JOIN classes c ON c.id = a.class_applied_id
                            LEFT JOIN mediums m ON m.id = c.medium_id
                            $status_where
                            ORDER BY a.created_at DESC");
?>

<?php include __DIR__ . '/admin_header.php'; ?>

<style>
.admission-card {
  background: #fff;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  border: 1px solid #e5e7eb;
  margin-bottom: 1rem;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.admission-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}
.status-badge {
  display: inline-block;
  padding: 0.5rem 1rem;
  border-radius: 999px;
  font-size: 0.875rem;
  font-weight: 600;
}
.status-badge.new { background: #dbeafe; color: #1e40af; }
.status-badge.review { background: #fef3c7; color: #92400e; }
.status-badge.accepted { background: #d1fae5; color: #065f46; }
.status-badge.rejected { background: #fee2e2; color: #991b1b; }
.action-buttons {
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
}
.action-btn {
  padding: 0.5rem 1rem;
  border-radius: 8px;
  border: none;
  font-weight: 600;
  font-size: 0.875rem;
  cursor: pointer;
  transition: all 0.2s ease;
}
.action-btn:hover {
  transform: translateY(-1px);
}
.btn-review { background: #fbbf24; color: #78350f; }
.btn-accept { background: #22c55e; color: #fff; }
.btn-reject { background: #ef4444; color: #fff; }
.btn-delete { background: #6b7280; color: #fff; }
.filter-tabs {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 1.5rem;
  flex-wrap: wrap;
}
.filter-tab {
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.2s ease;
}
.filter-tab.active {
  background: #0d6efd;
  color: #fff;
}
.filter-tab:not(.active) {
  background: #f3f4f6;
  color: #374151;
}
.filter-tab:not(.active):hover {
  background: #e5e7eb;
}
.info-row {
  display: flex;
  gap: 2rem;
  margin-bottom: 0.75rem;
  flex-wrap: wrap;
}
.info-label {
  font-weight: 600;
  color: #64748b;
  min-width: 120px;
}
.info-value {
  color: #0f172a;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="mb-0" style="font-weight: 800;">📋 Admission Applications</h2>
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

<!-- Filter Tabs -->
<div class="filter-tabs">
  <a href="?status=all" class="filter-tab <?= $status_filter === 'all' ? 'active' : '' ?>">
    All (<?= $conn->query("SELECT COUNT(*) FROM admissions")->fetch_array()[0] ?>)
  </a>
  <a href="?status=new" class="filter-tab <?= $status_filter === 'new' ? 'active' : '' ?>">
    New (<?= $conn->query("SELECT COUNT(*) FROM admissions WHERE status='new'")->fetch_array()[0] ?>)
  </a>
  <a href="?status=review" class="filter-tab <?= $status_filter === 'review' ? 'active' : '' ?>">
    Under Review (<?= $conn->query("SELECT COUNT(*) FROM admissions WHERE status='review'")->fetch_array()[0] ?>)
  </a>
  <a href="?status=accepted" class="filter-tab <?= $status_filter === 'accepted' ? 'active' : '' ?>">
    Accepted (<?= $conn->query("SELECT COUNT(*) FROM admissions WHERE status='accepted'")->fetch_array()[0] ?>)
  </a>
  <a href="?status=rejected" class="filter-tab <?= $status_filter === 'rejected' ? 'active' : '' ?>">
    Rejected (<?= $conn->query("SELECT COUNT(*) FROM admissions WHERE status='rejected'")->fetch_array()[0] ?>)
  </a>
</div>

<!-- Admissions List -->
<?php if ($admissions->num_rows > 0): ?>
  <?php while($adm = $admissions->fetch_assoc()): ?>
    <div class="admission-card">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <h4 class="mb-1" style="font-weight: 700; color: #0f172a;">
            <?= htmlspecialchars($adm['student_name']) ?>
          </h4>
          <div class="text-muted small">Applied on <?= date('M d, Y h:i A', strtotime($adm['created_at'])) ?></div>
        </div>
        <span class="status-badge <?= htmlspecialchars($adm['status']) ?>">
          <?= ucfirst($adm['status']) ?>
        </span>
      </div>

      <div class="info-row">
        <div>
          <span class="info-label">Parent Contact:</span>
          <span class="info-value"><?= htmlspecialchars($adm['parent_contact']) ?></span>
        </div>
        <div>
          <span class="info-label">Class Applied:</span>
          <span class="info-value">
            <?php 
            $class_display = $adm['class_name'] ?? 'Not specified';
            if ($adm['section']) $class_display .= ' - ' . $adm['section'];
            if ($adm['medium_name']) $class_display .= ' (' . $adm['medium_name'] . ')';
            echo htmlspecialchars($class_display);
            ?>
          </span>
        </div>
      </div>

      <?php if ($adm['message']): ?>
        <div class="mb-3">
          <span class="info-label">Message:</span>
          <div class="info-value" style="margin-top: 0.25rem;">
            <?= nl2br(htmlspecialchars($adm['message'])) ?>
          </div>
        </div>
      <?php endif; ?>

      <div class="action-buttons">
        <?php if ($adm['status'] === 'new'): ?>
          <form method="post" style="display: inline;">
            <input type="hidden" name="admission_id" value="<?= (int)$adm['id'] ?>">
            <input type="hidden" name="status" value="review">
            <button type="submit" class="action-btn btn-review" name="action" value="update">Move to Review</button>
          </form>
        <?php endif; ?>
        
        <?php if ($adm['status'] !== 'accepted'): ?>
          <form method="post" style="display: inline;">
            <input type="hidden" name="admission_id" value="<?= (int)$adm['id'] ?>">
            <input type="hidden" name="status" value="accepted">
            <button type="submit" class="action-btn btn-accept" name="action" value="update" 
                    onclick="return confirm('Accept this application?')">Accept</button>
          </form>
        <?php endif; ?>
        
        <?php if ($adm['status'] !== 'rejected'): ?>
          <form method="post" style="display: inline;">
            <input type="hidden" name="admission_id" value="<?= (int)$adm['id'] ?>">
            <input type="hidden" name="status" value="rejected">
            <button type="submit" class="action-btn btn-reject" name="action" value="update"
                    onclick="return confirm('Reject this application?')">Reject</button>
          </form>
        <?php endif; ?>
        
        <a href="?delete=<?= (int)$adm['id'] ?>" 
           class="action-btn btn-delete" 
           onclick="return confirm('Delete this application permanently?')">Delete</a>
      </div>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <div class="text-center py-5">
    <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
    <h4 class="text-muted">No applications found</h4>
    <p class="text-muted">There are no admission applications in this category.</p>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/admin_footer.php'; ?>

