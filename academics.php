<?php include __DIR__ . '/partials/header.php'; ?>

<?php
// ----- Config: sections, mediums, and classes -----
$sections = [
  'Primary (I–V)'             => ['key' => 'primary',   'classes' => [1,2,3,4], 'icon' => '<i class="bi bi-mortarboard-fill"></i>', 'desc' => 'Foundational learning with play-based activities, basic literacy, and numeracy skills.'],
  'Middle (VI–VIII)'          => ['key' => 'middle',    'classes' => [6,7,8], 'icon' => '<i class="bi bi-book-half"></i>', 'desc' => 'Building on fundamentals with structured subjects and skill development.'],
  'Secondary (IX–X)'          => ['key' => 'secondary', 'classes' => [9,10], 'icon' => '<i class="bi bi-book"></i>', 'desc' => 'Board preparation with intensive curriculum and exam-focused learning.'],
  'Senior Secondary (XI–XII)' => ['key' => 'senior',    'classes' => [11,12], 'icon' => '<i class="bi bi-bullseye"></i>', 'desc' => 'Specialized streams preparing students for higher education and careers.'],
];
$mediums = ['Marathi','Hindi','English'];

// Helper to make safe IDs
function idify($s) { return preg_replace('/[^a-z0-9]+/i', '-', strtolower($s)); }
?>

<style>
/* Academics Page Styles */
.academics-hero {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 5rem 0;
  color: #fff;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.academics-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: url('assets/images/hero_campus.png') center/cover no-repeat;
  opacity: 0.15;
}

.academics-hero-content {
  position: relative;
  z-index: 2;
}

.academics-hero h1 {
  font-size: clamp(36px, 5vw, 56px);
  font-weight: 900;
  margin-bottom: 1rem;
  text-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.academics-hero p {
  font-size: 1.3rem;
  opacity: 0.95;
  max-width: 800px;
  margin: 0 auto;
}

.academics-overview {
  background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
  padding: 3rem 0;
}

.overview-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 2rem;
  margin-top: 2rem;
}

.overview-item {
  text-align: center;
  background: #fff;
  padding: 2rem;
  border-radius: 16px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.overview-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
  display: block;
  transition: all 0.3s ease;
}

.overview-icon i {
  color: #667eea;
  filter: drop-shadow(0 4px 8px rgba(102, 126, 234, 0.2));
  display: inline-block;
}

.overview-item:hover .overview-icon {
  transform: scale(1.15) rotate(5deg);
}

.overview-number {
  font-size: 2.5rem;
  font-weight: 900;
  color: #667eea;
  margin-bottom: 0.5rem;
  display: block;
}

.overview-label {
  color: #64748b;
  font-weight: 600;
}

.academics-sections {
  padding: 4rem 0;
}

.section-title-modern {
  text-align: center;
  font-size: clamp(28px, 4vw, 40px);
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
  font-size: 1.1rem;
  margin-bottom: 3rem;
  max-width: 700px;
  margin-left: auto;
  margin-right: auto;
}

.section-card-modern {
  background: #fff;
  border-radius: 20px;
  padding: 2rem;
  margin-bottom: 1.5rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  border: 2px solid transparent;
  cursor: pointer;
}

.section-card-modern:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 30px rgba(102, 126, 234, 0.2);
  border-color: #667eea;
}

.section-card-modern.active {
  border-color: #667eea;
  background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
}

.section-header {
  display: flex;
  align-items: center;
  gap: 1.5rem;
  margin-bottom: 1rem;
}

.section-icon {
  font-size: 3.5rem;
  flex-shrink: 0;
  transition: all 0.3s ease;
}

.section-icon i {
  background: linear-gradient(135deg, #667eea, #764ba2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  filter: drop-shadow(0 4px 8px rgba(102, 126, 234, 0.2));
  display: inline-block;
}

.section-card-modern:hover .section-icon {
  transform: scale(1.1) rotate(-5deg);
}

.section-info h3 {
  font-size: 1.8rem;
  font-weight: 900;
  color: #0f172a;
  margin-bottom: 0.5rem;
}

.section-info p {
  color: #64748b;
  margin: 0;
  line-height: 1.6;
}

.section-toggle-icon {
  margin-left: auto;
  font-size: 1.5rem;
  transition: transform 0.3s ease;
  color: #667eea;
}

.section-card-modern.active .section-toggle-icon {
  transform: rotate(180deg);
}

.collapse-panel-modern {
  margin-top: 1.5rem;
  padding-top: 1.5rem;
  border-top: 2px solid #e5e7eb;
  animation: slideDown 0.3s ease;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.medium-select-label {
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 1rem;
  font-size: 1.1rem;
}

.medium-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.medium-card-modern {
  background: #fff;
  border: 2px solid #e5e7eb;
  border-radius: 16px;
  padding: 1.5rem;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.medium-card-modern::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(135deg, #667eea, #764ba2);
  transform: scaleX(0);
  transition: transform 0.3s ease;
}

.medium-card-modern:hover::before,
.medium-card-modern.active::before {
  transform: scaleX(1);
}

.medium-card-modern:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.15);
  border-color: #667eea;
}

.medium-card-modern.active {
  border-color: #667eea;
  background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
}

.medium-card-modern b {
  font-size: 1.2rem;
  color: #0f172a;
  display: block;
  margin-bottom: 0.5rem;
}

.class-links-modern {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
  gap: 0.75rem;
  margin-top: 1rem;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.class-link-modern {
  display: block;
  padding: 0.75rem 1rem;
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  text-decoration: none;
  border-radius: 10px;
  text-align: center;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
}

.class-link-modern:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
  color: #fff;
  text-decoration: none;
}

@media (max-width: 768px) {
  .section-header {
    flex-direction: column;
    text-align: center;
  }
  
  .section-toggle-icon {
    margin-left: 0;
  }
  
  .medium-row {
    grid-template-columns: 1fr;
  }
}
</style>

<!-- Hero Section -->
<section class="academics-hero">
  <div class="container">
    <div class="academics-hero-content">
      <h1>Our Academic Programs</h1>
      <p>Comprehensive curriculum designed to nurture every student's potential across all mediums and grade levels.</p>
    </div>
  </div>
</section>

<!-- Overview Section -->
<section class="academics-overview">
  <div class="container">
    <h2 class="section-title-modern" style="color: #0f172a; -webkit-text-fill-color: #0f172a;">Academic Highlights</h2>
    <div class="overview-grid">
      <div class="overview-item">
        <span class="overview-icon"><i class="bi bi-book-half"></i></span>
        <span class="overview-number">4</span>
        <span class="overview-label">Sections</span>
      </div>
      <div class="overview-item">
        <span class="overview-icon"><i class="bi bi-globe"></i></span>
        <span class="overview-number">3</span>
        <span class="overview-label">Mediums</span>
      </div>
      <div class="overview-item">
        <span class="overview-icon"><i class="bi bi-mortarboard-fill"></i></span>
        <span class="overview-number">32</span>
        <span class="overview-label">Classes</span>
      </div>
      <div class="overview-item">
        <span class="overview-icon"><i class="bi bi-person-badge-fill"></i></span>
        <span class="overview-number">85+</span>
        <span class="overview-label">Expert Teachers</span>
      </div>
    </div>
  </div>
</section>

<!-- Academic Sections -->
<section class="academics-sections">
  <div class="container">
    <h2 class="section-title-modern">Explore Our Academic Structure</h2>
    <p class="section-subtitle">Select a section to view available classes and mediums</p>

    <div class="academics-container">
    <?php foreach ($sections as $label => $conf):
      $secId   = idify($conf['key']);
      $panelId = $secId . '-panel';
    ?>
        <!-- Section Card -->
        <div class="section-card-modern"
           role="button"
           tabindex="0"
           aria-controls="<?= $panelId ?>"
           aria-expanded="false"
           data-target="#<?= $panelId ?>">
          <div class="section-header">
            <span class="section-icon"><?= $conf['icon'] ?></span>
            <div class="section-info">
              <h3><?= htmlspecialchars($label) ?></h3>
              <p><?= $conf['desc'] ?></p>
            </div>
            <span class="section-toggle-icon">▼</span>
      </div>

      <!-- Collapsible panel for Medium -> Class -->
          <div class="collapse-panel-modern" id="<?= $panelId ?>" hidden>
            <div class="medium-select-label">Select Medium of Instruction</div>

        <div class="medium-row">
          <?php foreach ($mediums as $m):
            $mKey = strtolower($m);
            $mId  = $secId . '-' . $mKey;
          ?>
                <div class="medium-card-modern"
                 role="button"
                 tabindex="0"
                 aria-controls="<?= $mId ?>-classes"
                 aria-expanded="false"
                 data-target="#<?= $mId ?>-classes">
              <b><?= htmlspecialchars($m) ?> Medium</b>
                  <div class="class-links-modern" id="<?= $mId ?>-classes" hidden>
                <?php foreach ($conf['classes'] as $cls):
                  // Link into the academics_pages folder: {sectionKey}_{medium}_{class}.php
                  $href = 'academics_pages/' . $conf['key'] . '_' . $mKey . '_' . $cls . '.php';
                ?>
                      <a href="<?= htmlspecialchars($href) ?>" class="class-link-modern">Class <?= $cls ?></a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
            </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</section>

<script>
  // Helpers
  function $(sel, root=document){ return root.querySelector(sel); }
  function $all(sel, root=document){ return Array.from(root.querySelectorAll(sel)); }

  // Open/close helpers that do not rely on extra CSS
  function show(el){ el.hidden = false; }
  function hide(el){ el.hidden = true; }
  function toggle(el){ el.hidden = !el.hidden; }

  // Click + keyboard toggle
  document.addEventListener('click', handleToggle);
  document.addEventListener('keydown', function(e){
    if((e.key === 'Enter' || e.key === ' ') && e.target.matches('[data-target]')){
      e.preventDefault();
      handleToggle({ target: e.target });
    }
  });

  function handleToggle(e){
    // Don't handle clicks on class links
    if(e.target.closest('.class-link-modern')) return;
    
    const t = e.target.closest('[data-target]');
    if(!t) return;
    const sel = t.getAttribute('data-target');
    const el  = document.querySelector(sel);
    if(!el) return;

    // Section card clicked
    if(t.classList.contains('section-card-modern')){
      // close other panels
      $all('.collapse-panel-modern').forEach(p => { 
        if(p !== el) {
          hide(p);
          const parentCard = p.closest('.section-card-modern');
          if(parentCard) {
            parentCard.classList.remove('active');
            parentCard.setAttribute('aria-expanded','false');
          }
        }
      });
      $all('.section-card-modern').forEach(btn => {
        if(btn !== t) {
          btn.classList.remove('active');
          btn.setAttribute('aria-expanded','false');
        }
      });

      // toggle this one
      const willOpen = el.hidden;
      if(willOpen) {
        show(el);
        t.classList.add('active');
      } else {
        hide(el);
        t.classList.remove('active');
      }
      t.setAttribute('aria-expanded', willOpen ? 'true' : 'false');

      if(willOpen) el.scrollIntoView({ behavior:'smooth', block:'center' });
      return;
    }

    // Medium card clicked
    if(t.classList.contains('medium-card-modern')){
      const willOpen = el.hidden;
      if(willOpen) {
        show(el);
        t.classList.add('active');
      } else {
        hide(el);
        t.classList.remove('active');
      }
      t.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    }
  }

  // Auto-open correct panel/medium when returning with ?sec=...&med=...
  (function () {
    const params = new URLSearchParams(window.location.search);
    const sec = params.get('sec');   // primary|middle|secondary|senior
    const med = params.get('med');   // marathi|hindi|english
    if (!sec) return;

    const panel = document.getElementById(sec + '-panel');
    const toggleBtn = document.querySelector('[data-target="#' + sec + '-panel"]');

    if (panel && toggleBtn) {
      show(panel);
      toggleBtn.classList.add('active');
      toggleBtn.setAttribute('aria-expanded','true');

      if (med) {
        const box = document.getElementById(sec + '-' + med + '-classes');
        const medBtn = document.querySelector('[data-target="#' + sec + '-' + med + '-classes"]');
        if (box && medBtn) {
          show(box);
          medBtn.classList.add('active');
          medBtn.setAttribute('aria-expanded','true');
        }
      }
      panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  })();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
