<?php
require_once __DIR__ . '/config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? 'General Inquiry');
    $msg = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($msg)) {
        $error = 'Please fill all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (!is_db_connected()) {
        $error = 'Database connection error. Please ensure MySQL is running in XAMPP and try again.';
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $name, $email, $subject, $msg);
            if ($stmt->execute()) {
                $message = 'Thank you for your message! We will get back to you soon.';
                $_POST = []; // Clear form
            } else {
                $error = 'Failed to send message. Please try again.';
            }
            $stmt->close();
        } catch (Exception $e) {
            $error = 'Failed to send message. Please try again.';
        }
    }
}
?>

<?php include __DIR__ . '/partials/header.php'; ?>

<style>
.contact-hero {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 4rem 0;
  color: #fff;
  text-align: center;
  margin-bottom: 3rem;
}

.contact-hero h1 {
  font-size: clamp(32px, 5vw, 48px);
  font-weight: 900;
  margin-bottom: 1rem;
}

.contact-hero p {
  font-size: 1.2rem;
  opacity: 0.95;
}

.contact-form-card {
  background: #fff;
  border-radius: 16px;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  margin-bottom: 2rem;
}

.contact-info-card {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  border-radius: 16px;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  height: 100%;
}

.contact-info-item {
  margin-bottom: 1.5rem;
  display: flex;
  align-items: flex-start;
  gap: 1rem;
}

.contact-info-icon {
  font-size: 1.5rem;
  width: 40px;
  height: 40px;
  background: rgba(255,255,255,0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all 0.3s ease;
}

.contact-info-icon i {
  color: #fff;
  filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}

.contact-info-item:hover .contact-info-icon {
  background: rgba(255,255,255,0.3);
  transform: scale(1.1) rotate(5deg);
}

.map-container {
  border-radius: 16px;
  overflow: hidden;
  margin-top: 2rem;
  height: 300px;
  background: #e5e7eb;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #64748b;
}
</style>

<div class="contact-hero">
  <div class="container">
    <h1>Get in Touch</h1>
    <p>We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
  </div>
</div>

<div class="container" style="padding-bottom: 56px;">
  <?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <?= htmlspecialchars($message) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
  
  <?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
      <?= htmlspecialchars($error) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">
    <div class="col-md-7">
      <div class="contact-form-card">
        <h3 style="font-weight: 800; margin-bottom: 1.5rem; color: #0f172a;"><i class="bi bi-envelope-fill"></i> Send us a Message</h3>
            <form method="post">
              <div class="mb-3">
            <label class="form-label" style="font-weight: 600;">Your Name <span style="color: #ef4444;">*</span></label>
            <input type="text" name="name" class="form-control" 
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label" style="font-weight: 600;">Email Address <span style="color: #ef4444;">*</span></label>
            <input type="email" name="email" class="form-control" 
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
              </div>
              <div class="mb-3">
            <label class="form-label" style="font-weight: 600;">Subject</label>
            <input type="text" name="subject" class="form-control" 
                   value="<?= htmlspecialchars($_POST['subject'] ?? 'General Inquiry') ?>" 
                   placeholder="General Inquiry">
              </div>
              <div class="mb-3">
            <label class="form-label" style="font-weight: 600;">Message <span style="color: #ef4444;">*</span></label>
            <textarea name="message" class="form-control" rows="5" required 
                      placeholder="Tell us how we can help you..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
              </div>
          <button class="btn btn-primary w-100" name="send" style="padding: 0.75rem; font-weight: 700; font-size: 1.1rem;">
            Send Message
          </button>
            </form>
      </div>
    </div>
    
    <div class="col-md-5">
      <div class="contact-info-card">
        <h3 style="font-weight: 800; margin-bottom: 1.5rem;"><i class="bi bi-geo-alt-fill"></i> Reach Us</h3>
        
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
          <div>
            <strong style="display: block; margin-bottom: 0.25rem;">Address</strong>
            <div style="opacity: 0.9;">123 Education Road, Shivaji Nagar<br>Pune, Maharashtra 411005</div>
          </div>
        </div>
        
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="bi bi-telephone-fill"></i></div>
          <div>
            <strong style="display: block; margin-bottom: 0.25rem;">Phone</strong>
            <div style="opacity: 0.9;">+91 90210 12345<br>+91 90210 12346</div>
          </div>
        </div>
        
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="bi bi-envelope"></i></div>
          <div>
            <strong style="display: block; margin-bottom: 0.25rem;">Email</strong>
            <div style="opacity: 0.9;">info@sanskardham.edu.in<br>admissions@sanskardham.edu.in</div>
          </div>
        </div>
        
        <div class="contact-info-item">
          <div class="contact-info-icon"><i class="bi bi-clock-fill"></i></div>
          <div>
            <strong style="display: block; margin-bottom: 0.25rem;">Office Hours</strong>
            <div style="opacity: 0.9;">Monday - Saturday: 8:00 AM - 4:00 PM<br>Sunday: Closed</div>
      </div>
        </div>
      </div>
      
      <div class="map-container" style="height: 400px;">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3782.265588856342!2d73.856743!3d18.5204303!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTjCsDMxJzEzLjUiTiA3M8KwNTEnMjQuMyJF!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin"
          width="100%" 
          height="100%" 
          style="border:0; border-radius: 16px;" 
          allowfullscreen="" 
          loading="lazy" 
          referrerpolicy="no-referrer-when-downgrade"
          title="Sanskardham School Location">
        </iframe>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
