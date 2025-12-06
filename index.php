<?php include __DIR__ . '/partials/header.php'; ?>

<?php
$notices = [
  ['title' => 'PTM for Primary Section – 12 Nov', 'link' => '#'],
  ['title' => 'Term-I Unit Test Schedule (Classes 6–10)', 'link' => '#'],
  ['title' => 'Winter Bus Timing from 15 Nov', 'link' => '#'],
];

$events = [
  ['date' => '14 Nov', 'title' => 'Children\'s Day Celebration', 'where' => 'Main Ground', 'link' => '#'],
  ['date' => '22 Nov', 'title' => 'Science Activity Fair', 'where' => 'Lab Block',   'link' => '#'],
  ['date' => '29 Nov', 'title' => 'Inter-house Sports Meet',   'where' => 'Sports Ground', 'link' => '#'],
];

$achievements = [
  'U-14 Football — District Champions',
  'CBSE Regional Science Expo — Merit',
  'State Level Drawing — 1st Prize',
  '100% Board Results among top performers',
];

$stats = [
  ['num'=>'1500+','label'=>'Students', 'icon'=>'<i class="bi bi-people-fill"></i>', 'color'=>'#3b82f6'],
  ['num'=>'85+','label'=>'Teachers', 'icon'=>'<i class="bi bi-person-badge-fill"></i>', 'color'=>'#10b981'],
  ['num'=>'25+','label'=>'Clubs & Sports', 'icon'=>'<i class="bi bi-trophy-fill"></i>', 'color'=>'#f59e0b'],
  ['num'=>'30+','label'=>'Labs / Smart Rooms', 'icon'=>'<i class="bi bi-flask"></i>', 'color'=>'#8b5cf6'],
];

$features = [
  ['icon'=>'<i class="bi bi-mortarboard-fill"></i>', 'title'=>'Quality Education', 'desc'=>'Comprehensive curriculum designed for holistic development', 'color'=>'#3b82f6', 'bg'=>'#eff6ff'],
  ['icon'=>'<i class="bi bi-trophy-fill"></i>', 'title'=>'Excellence', 'desc'=>'Proven track record of academic achievements and excellence', 'color'=>'#f59e0b', 'bg'=>'#fffbeb'],
  ['icon'=>'<i class="bi bi-building"></i>', 'title'=>'Modern Campus', 'desc'=>'State-of-the-art facilities and infrastructure', 'color'=>'#10b981', 'bg'=>'#ecfdf5'],
  ['icon'=>'<i class="bi bi-lightbulb-fill"></i>', 'title'=>'Innovation', 'desc'=>'Technology-integrated learning environment', 'color'=>'#8b5cf6', 'bg'=>'#f5f3ff'],
  ['icon'=>'<i class="bi bi-handshake"></i>', 'title'=>'Community', 'desc'=>'Strong parent-teacher collaboration and support', 'color'=>'#ef4444', 'bg'=>'#fef2f2'],
  ['icon'=>'<i class="bi bi-star-fill"></i>', 'title'=>'Character Building', 'desc'=>'Focus on values, ethics, and leadership skills', 'color'=>'#ec4899', 'bg'=>'#fdf2f8'],
];
?>

<style>
/* Enhanced Hero Section */
.hero-modern {
  position: relative;
  min-height: 90vh;
  display: flex;
  align-items: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
  overflow: hidden;
}

.hero-modern::before {
  content: '';
  position: absolute;
  inset: 0;
  background: url('assets/images/hero_campus.png') center/cover no-repeat;
  opacity: 0.15;
  background-size: cover;
  background-position: center;
}

.hero-modern::after {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1), transparent 50%);
}

.hero-content {
  position: relative;
  z-index: 2;
  color: #fff;
  max-width: 960px;
  margin: 0 auto;
}

.hero-title {
  font-size: clamp(42px, 7vw, 72px);
  font-weight: 900;
  margin-bottom: 1.5rem;
  line-height: 1.1;
  text-shadow: 0 4px 20px rgba(0,0,0,0.3);
  animation: fadeInUp 0.8s ease-out;
}

.hero-subtitle {
  font-size: clamp(18px, 2.5vw, 24px);
  margin-bottom: 2rem;
  opacity: 0.95;
  line-height: 1.6;
  animation: fadeInUp 0.8s ease-out 0.2s both;
}

.hero-buttons {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  animation: fadeInUp 0.8s ease-out 0.4s both;
}

.hero-btn {
  padding: 1rem 2rem;
  border-radius: 12px;
  font-weight: 700;
  font-size: 1.1rem;
  text-decoration: none;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
}

.hero-btn-primary {
  background: #fff;
  color: #667eea;
  box-shadow: 0 8px 24px rgba(0,0,0,0.2);
}

.hero-btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 32px rgba(0,0,0,0.3);
  color: #764ba2;
}

.hero-btn-secondary {
  background: rgba(255,255,255,0.15);
  color: #fff;
  border: 2px solid rgba(255,255,255,0.3);
  backdrop-filter: blur(10px);
}

.hero-btn-secondary:hover {
  background: rgba(255,255,255,0.25);
  transform: translateY(-2px);
}

/* Floating shapes animation */
.floating-shapes {
  position: absolute;
  width: 100%;
  height: 100%;
  overflow: hidden;
  z-index: 1;
}

.shape {
  position: absolute;
  opacity: 0.1;
  animation: float 20s infinite ease-in-out;
}

.shape-1 { width: 200px; height: 200px; background: #fff; border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; top: 10%; left: 10%; animation-delay: 0s; }
.shape-2 { width: 150px; height: 150px; background: #fff; border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; top: 60%; right: 15%; animation-delay: 5s; }
.shape-3 { width: 100px; height: 100px; background: #fff; border-radius: 50%; bottom: 20%; left: 20%; animation-delay: 10s; }

@keyframes float {
  0%, 100% { transform: translate(0, 0) rotate(0deg); }
  33% { transform: translate(30px, -30px) rotate(120deg); }
  66% { transform: translate(-20px, 20px) rotate(240deg); }
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Sparkle animation for icons */
@keyframes sparkle {
  0%, 100% { 
    opacity: 1;
    transform: scale(1);
  }
  50% { 
    opacity: 0.8;
    transform: scale(1.1);
  }
}

.stat-card:hover .stat-icon-large i,
.feature-card:hover .feature-icon i {
  animation: sparkle 1.5s ease-in-out infinite;
}

/* Achievements Ticker Enhanced */
.achievements-ticker {
  background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
  padding: 1rem 0;
  overflow: hidden;
  position: relative;
}

.ticker-wrapper {
  display: flex;
  width: 100%;
  overflow: hidden;
}

.ticker-content {
  display: inline-flex;
  gap: 3rem;
  white-space: nowrap;
  animation: scroll 30s linear infinite;
  will-change: transform;
}

.ticker-item {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  color: #fbbf24;
  font-weight: 600;
  font-size: 1rem;
  flex-shrink: 0;
}

@keyframes scroll {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}

/* Stats Section Enhanced */
.stats-modern {
  background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
  padding: 5rem 0;
  position: relative;
  overflow: hidden;
}

.stats-modern::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 500px;
  height: 500px;
  background: radial-gradient(circle, rgba(102, 126, 234, 0.1), transparent 70%);
  border-radius: 50%;
  animation: pulse 8s ease-in-out infinite;
}

.stats-modern::after {
  content: '';
  position: absolute;
  bottom: -30%;
  left: -5%;
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, rgba(118, 75, 162, 0.1), transparent 70%);
  border-radius: 50%;
  animation: pulse 10s ease-in-out infinite reverse;
}

@keyframes pulse {
  0%, 100% { transform: scale(1); opacity: 0.5; }
  50% { transform: scale(1.1); opacity: 0.8; }
}

.stats-grid-modern {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 2rem;
  margin-top: 2rem;
}

.stat-card {
  background: #fff;
  border-radius: 20px;
  padding: 2rem;
  text-align: center;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  border: 2px solid transparent;
  position: relative;
  overflow: hidden;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, var(--card-color), var(--card-color-dark));
  transform: scaleX(0);
  transition: transform 0.3s ease;
}

.stat-card:hover::before {
  transform: scaleX(1);
}

.stat-card:hover {
  transform: translateY(-10px) scale(1.02);
  box-shadow: 0 20px 40px rgba(102, 126, 234, 0.25);
  border-color: var(--card-color);
}

.stat-icon-large {
  font-size: 3rem;
  margin-bottom: 1rem;
  display: block;
  transition: all 0.3s ease;
}

.stat-icon-large i {
  color: var(--icon-color);
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.15));
  display: inline-block;
}

.stat-card:hover .stat-icon-large {
  transform: scale(1.1) rotate(5deg);
}

.stat-number-modern {
  font-size: 2.5rem;
  font-weight: 900;
  background: linear-gradient(135deg, #667eea, #764ba2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  margin-bottom: 0.5rem;
}

.stat-label-modern {
  color: #64748b;
  font-weight: 600;
  font-size: 1rem;
}

/* Features Section */
.features-modern {
  padding: 6rem 0;
  background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
  position: relative;
}

.section-title {
  text-align: center;
  font-size: clamp(32px, 4vw, 48px);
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
  font-size: 1.2rem;
  margin-bottom: 3rem;
  max-width: 700px;
  margin-left: auto;
  margin-right: auto;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 2rem;
  margin-top: 3rem;
}

.feature-card {
  background: #fff;
  border-radius: 20px;
  padding: 2.5rem;
  text-align: center;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  border: 2px solid transparent;
  position: relative;
  overflow: hidden;
}

.feature-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: var(--feature-bg);
  opacity: 0;
  transition: opacity 0.3s ease;
  z-index: 0;
}

.feature-card > * {
  position: relative;
  z-index: 1;
}

.feature-card:hover::before {
  opacity: 0.05;
}

.feature-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 12px 40px rgba(102, 126, 234, 0.2);
  border-color: var(--feature-color);
}

.feature-icon {
  font-size: 3.5rem;
  margin-bottom: 1.5rem;
  display: block;
  transition: all 0.3s ease;
}

.feature-icon i {
  color: var(--feature-color);
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.15));
  display: inline-block;
}

.feature-card:hover .feature-icon {
  transform: scale(1.15) rotate(-5deg);
}

.feature-title {
  font-size: 1.5rem;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 1rem;
}

.feature-desc {
  color: #64748b;
  line-height: 1.6;
}

/* Notices & Events Section */
.notices-events {
  background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
  padding: 5rem 0;
}

.notices-events-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 2rem;
  margin-top: 2rem;
}

.notice-card, .event-card {
  background: #fff;
  border-radius: 16px;
  padding: 1.5rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  border-left: 4px solid #667eea;
  position: relative;
  overflow: hidden;
}

.notice-card::before, .event-card::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 4px;
  background: linear-gradient(180deg, #667eea, #764ba2);
  transition: width 0.3s ease;
}

.notice-card:hover::before, .event-card:hover::before {
  width: 100%;
  opacity: 0.05;
}

.notice-card:hover, .event-card:hover {
  transform: translateX(5px) translateY(-2px);
  box-shadow: 0 8px 30px rgba(102, 126, 234, 0.25);
  border-left-color: #764ba2;
}

.event-date {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  font-weight: 700;
  display: inline-block;
  margin-bottom: 1rem;
}

.event-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 0.5rem;
}

.event-location {
  color: #64748b;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

/* CTA Section Enhanced */
.cta-modern {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 4rem 0;
  margin-top: 4rem;
  position: relative;
  overflow: hidden;
}

.cta-modern::before {
  content: '';
  position: absolute;
  inset: 0;
  background: url('assets/images/hero_campus.png') center/cover no-repeat;
  opacity: 0.1;
  background-size: cover;
  background-position: center;
}

.cta-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #fff;
}

.cta-title {
  font-size: clamp(28px, 4vw, 40px);
  font-weight: 900;
  margin-bottom: 1rem;
}

.cta-text {
  font-size: 1.2rem;
  opacity: 0.95;
  margin-bottom: 2rem;
}

.cta-buttons {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
}

@media (max-width: 768px) {
  .hero-modern { min-height: 70vh; }
  .stats-grid-modern { grid-template-columns: repeat(2, 1fr); }
  .features-grid { grid-template-columns: 1fr; }
  .notices-events-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Hero Section -->
<section class="hero-modern">
  <div class="floating-shapes">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
  </div>
  <div class="container">
    <div class="hero-content">
      <h1 class="hero-title">Excellence in Education</h1>
      <p class="hero-subtitle">
        Empowering young minds with quality education, modern facilities, and a nurturing environment. 
        Join Sanskardham School and shape your future.
    </p>
      <div class="hero-buttons">
        <a href="admissions.php" class="hero-btn hero-btn-primary">
          <i class="bi bi-mortarboard-fill"></i> Apply for Admission
        </a>
        <a href="academics.php" class="hero-btn hero-btn-secondary">
          Explore Academics
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Achievements Ticker -->
<section class="achievements-ticker">
  <div class="container" style="overflow: hidden; position: relative;">
    <div class="ticker-wrapper">
      <div class="ticker-content">
        <?php foreach ($achievements as $a): ?>
          <div class="ticker-item">
            <i class="bi bi-trophy-fill"></i>
            <span><?= htmlspecialchars($a) ?></span>
          </div>
        <?php endforeach; ?>
      <?php foreach ($achievements as $a): ?>
          <div class="ticker-item">
            <i class="bi bi-trophy-fill"></i>
            <span><?= htmlspecialchars($a) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Stats Section -->
<section class="stats-modern">
  <div class="container">
    <h2 class="section-title">Our Excellence in Numbers</h2>
    <p class="section-subtitle">Building futures with dedication and excellence</p>
    <div class="stats-grid-modern">
      <?php foreach ($stats as $s): 
        $color = $s['color'] ?? '#667eea';
        $colorDark = $color;
      ?>
        <div class="stat-card" style="--card-color: <?= $color ?>; --card-color-dark: <?= $colorDark ?>; --icon-color: <?= $color ?>; --icon-color-dark: <?= $colorDark ?>;">
          <span class="stat-icon-large" style="color: <?= $color ?>;"><?= $s['icon'] ?></span>
          <div class="stat-number-modern"><?= htmlspecialchars($s['num']) ?></div>
          <div class="stat-label-modern"><?= htmlspecialchars($s['label']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="features-modern">
  <div class="container">
    <h2 class="section-title">Why Choose Sanskardham?</h2>
    <p class="section-subtitle">We provide the best learning environment for your child's holistic development</p>
    <div class="features-grid">
      <?php foreach ($features as $f): 
        $color = $f['color'] ?? '#667eea';
        $colorDark = $color;
        $bg = $f['bg'] ?? '#f8fafc';
      ?>
        <div class="feature-card" style="--feature-color: <?= $color ?>; --feature-color-dark: <?= $colorDark ?>; --feature-bg: <?= $bg ?>;">
          <span class="feature-icon" style="color: <?= $color ?>;"><?= $f['icon'] ?></span>
          <h3 class="feature-title"><?= htmlspecialchars($f['title']) ?></h3>
          <p class="feature-desc"><?= htmlspecialchars($f['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Notices & Events -->
<section class="notices-events">
  <div class="container">
    <div class="notices-events-grid">
      <div>
        <h2 class="section-title" style="text-align: left; font-size: 2rem;"><i class="bi bi-megaphone-fill"></i> Latest Notices</h2>
        <?php foreach ($notices as $notice): ?>
          <div class="notice-card">
            <h4 style="font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">
              <?= htmlspecialchars($notice['title']) ?>
            </h4>
            <a href="<?= htmlspecialchars($notice['link']) ?>" style="color: #667eea; font-weight: 600; text-decoration: none;">
              Read More →
            </a>
          </div>
        <?php endforeach; ?>
      </div>
      
      <div>
        <h2 class="section-title" style="text-align: left; font-size: 2rem;"><i class="bi bi-calendar-event"></i> Upcoming Events</h2>
        <?php foreach ($events as $event): ?>
          <div class="event-card">
            <span class="event-date"><?= htmlspecialchars($event['date']) ?></span>
            <h4 class="event-title"><?= htmlspecialchars($event['title']) ?></h4>
            <div class="event-location">
              <i class="bi bi-geo-alt-fill"></i>
              <span><?= htmlspecialchars($event['where']) ?></span>
            </div>
            <a href="<?= htmlspecialchars($event['link']) ?>" style="color: #667eea; font-weight: 600; text-decoration: none; margin-top: 0.5rem; display: inline-block;">
              Learn More →
            </a>
      </div>
    <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Final CTA -->
<section class="cta-modern">
  <div class="container">
    <div class="cta-content">
      <h2 class="cta-title">Admissions Open for Academic Year 2025–26</h2>
      <p class="cta-text">Join our community of learners and achievers. Apply online or visit our campus office.</p>
      <div class="cta-buttons">
        <a href="admissions.php" class="hero-btn hero-btn-primary">
          <i class="bi bi-star-fill"></i> Apply Now
        </a>
        <a href="contact.php" class="hero-btn hero-btn-secondary">
          Contact Us
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Location & Map Section -->
<section style="padding: 4rem 0; background: #f8fafc;">
  <div class="container">
    <h2 class="section-title" style="text-align: center; margin-bottom: 1rem;"><i class="bi bi-geo-alt-fill"></i> Find Us</h2>
    <p class="section-subtitle" style="text-align: center; margin-bottom: 3rem;">Visit our campus or get directions</p>
    
    <div class="row g-4">
      <div class="col-md-4">
        <div style="background: #fff; border-radius: 16px; padding: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); height: 100%;">
          <h3 style="font-size: 1.5rem; font-weight: 800; color: #0f172a; margin-bottom: 1.5rem;"><i class="bi bi-geo-alt-fill"></i> School Address</h3>
          <div style="margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem;">
              <i class="bi bi-geo-alt-fill" style="font-size: 1.5rem;"></i>
              <div>
                <strong style="color: #0f172a; display: block; margin-bottom: 0.25rem;">Location</strong>
                <div style="color: #64748b; line-height: 1.6;">
                  123 Education Road, Shivaji Nagar<br>
                  Pune, Maharashtra 411005<br>
                  India
                </div>
              </div>
            </div>
            
            <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem;">
              <i class="bi bi-telephone-fill" style="font-size: 1.5rem;"></i>
              <div>
                <strong style="color: #0f172a; display: block; margin-bottom: 0.25rem;">Phone</strong>
                <div style="color: #64748b;">
                  +91 90210 12345<br>
                  +91 90210 12346
                </div>
              </div>
            </div>
            
            <div style="display: flex; align-items: flex-start; gap: 1rem;">
              <i class="bi bi-envelope-fill" style="font-size: 1.5rem;"></i>
              <div>
                <strong style="color: #0f172a; display: block; margin-bottom: 0.25rem;">Email</strong>
                <div style="color: #64748b;">
                  info@sanskardham.edu.in<br>
                  admissions@sanskardham.edu.in
                </div>
              </div>
            </div>
          </div>
          
          <div style="margin-top: 2rem;">
            <a href="contact.php" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; border-radius: 10px; text-decoration: none; font-weight: 700; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
              <i class="bi bi-envelope"></i> Contact Us
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-md-8">
        <div style="background: #fff; border-radius: 16px; padding: 0; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; height: 100%;">
          <div style="width: 100%; height: 450px; position: relative;">
            <!-- Google Maps Embed -->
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
          <div style="padding: 1.5rem; background: #f8fafc; border-top: 1px solid #e5e7eb;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
    <div>
                <strong style="color: #0f172a; display: block; margin-bottom: 0.25rem;"><i class="bi bi-clock-fill"></i> Office Hours</strong>
                <div style="color: #64748b; font-size: 0.9rem;">
                  Monday - Saturday: 8:00 AM - 4:00 PM<br>
                  Sunday: Closed
                </div>
              </div>
              <a href="https://www.google.com/maps/dir/?api=1&destination=18.5204303,73.856743" 
                 target="_blank" 
                 style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: #667eea; color: #fff; border-radius: 10px; text-decoration: none; font-weight: 700; transition: transform 0.2s;" 
                 onmouseover="this.style.transform='translateY(-2px)'" 
                 onmouseout="this.style.transform='translateY(0)'">
                <i class="bi bi-compass"></i> Get Directions
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
// Ensure ticker animation works smoothly
document.addEventListener('DOMContentLoaded', function() {
  const ticker = document.querySelector('.ticker-content');
  if (ticker) {
    // Force browser to recognize animation
    ticker.style.animation = 'scroll 30s linear infinite';
  }
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
