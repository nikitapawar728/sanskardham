<?php include __DIR__ . '/partials/header.php'; ?>

<style>
/* About Page Styles */
.about-hero {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 5rem 0;
  color: #fff;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.about-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background: url('assets/images/hero_campus.png') center/cover no-repeat;
  opacity: 0.15;
}

.about-hero-content {
  position: relative;
  z-index: 2;
}

.about-hero h1 {
  font-size: clamp(36px, 5vw, 56px);
  font-weight: 900;
  margin-bottom: 1rem;
  text-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.about-hero p {
  font-size: 1.3rem;
  opacity: 0.95;
  max-width: 800px;
  margin: 0 auto;
}

.about-section {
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

.mission-vision-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 2rem;
  margin-top: 2rem;
}

.mission-card, .vision-card {
  background: #fff;
  border-radius: 20px;
  padding: 2.5rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  border-top: 4px solid;
}

.mission-card {
  border-top-color: #667eea;
}

.vision-card {
  border-top-color: #764ba2;
}

.mission-card:hover, .vision-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 30px rgba(102, 126, 234, 0.2);
}

.mission-icon, .vision-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
  display: block;
}

.mission-card h3, .vision-card h3 {
  font-size: 1.5rem;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 1rem;
}

.mission-card p, .vision-card p {
  color: #64748b;
  line-height: 1.8;
  font-size: 1rem;
}

.principal-section {
  background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
  padding: 4rem 0;
}

.principal-content {
  display: grid;
  grid-template-columns: 300px 1fr;
  gap: 3rem;
  align-items: center;
  max-width: 1000px;
  margin: 0 auto;
}

.principal-photo {
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.principal-photo img {
  width: 100%;
  height: auto;
  display: block;
}

.principal-message-text {
  background: #fff;
  border-radius: 20px;
  padding: 2.5rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.principal-quote {
  font-size: 1.2rem;
  line-height: 1.8;
  color: #0f172a;
  font-style: italic;
  margin-bottom: 1.5rem;
  position: relative;
  padding-left: 2rem;
}

.principal-quote::before {
  content: '"';
  position: absolute;
  left: 0;
  top: -10px;
  font-size: 4rem;
  color: #667eea;
  opacity: 0.3;
  font-family: serif;
}

.principal-signature {
  font-weight: 700;
  color: #0f172a;
  margin-top: 1rem;
}

.principal-signature .role {
  color: #64748b;
  font-weight: 500;
  font-size: 0.9rem;
}

.facilities-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
  margin-top: 2rem;
}

.facility-card {
  background: #fff;
  border-radius: 16px;
  padding: 2rem;
  text-align: center;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  border: 1px solid #e5e7eb;
}

.facility-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
  border-color: #667eea;
}

.facility-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
  display: block;
  transition: all 0.3s ease;
}

.facility-icon i {
  color: #667eea;
  filter: drop-shadow(0 4px 8px rgba(102, 126, 234, 0.2));
  display: inline-block;
}

.facility-card:hover .facility-icon {
  transform: scale(1.1) rotate(-5deg);
}

.facility-card h4 {
  font-size: 1.2rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 0.5rem;
}

.facility-card p {
  color: #64748b;
  font-size: 0.9rem;
  margin: 0;
}

.achievements-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1.5rem;
  margin-top: 2rem;
}

.achievement-card {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  border-radius: 16px;
  padding: 2rem;
  text-align: center;
  box-shadow: 0 4px 20px rgba(102, 126, 234, 0.2);
  transition: all 0.3s ease;
}

.achievement-card:hover {
  transform: translateY(-5px) scale(1.02);
  box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);
}

.achievement-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
  display: block;
  transition: all 0.3s ease;
}

.achievement-icon i {
  filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
  display: inline-block;
}

.achievement-card:hover .achievement-icon {
  transform: scale(1.15) rotate(5deg);
}

.achievement-card h4 {
  font-size: 1.1rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.achievement-card p {
  font-size: 0.9rem;
  opacity: 0.9;
  margin: 0;
}

.values-section {
  background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
  padding: 4rem 0;
}

.values-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-top: 2rem;
}

.value-card {
  background: #fff;
  border-radius: 16px;
  padding: 2rem;
  text-align: center;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
}

.value-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
}

.value-icon {
  font-size: 2.5rem;
  margin-bottom: 1rem;
  transition: all 0.3s ease;
}

.value-icon i {
  color: #667eea;
  filter: drop-shadow(0 4px 8px rgba(102, 126, 234, 0.2));
  display: inline-block;
}

.value-card:hover .value-icon {
  transform: scale(1.15) rotate(5deg);
}

.value-card h4 {
  font-size: 1.1rem;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 0.5rem;
}

.stats-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 4rem 0;
  color: #fff;
}

.stats-grid-modern {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 2rem;
  margin-top: 2rem;
}

.stat-item-modern {
  text-align: center;
}

.stat-number-modern {
  font-size: 3rem;
  font-weight: 900;
  margin-bottom: 0.5rem;
  display: block;
}

.stat-label-modern {
  font-size: 1rem;
  opacity: 0.9;
}

@media (max-width: 768px) {
  .principal-content {
    grid-template-columns: 1fr;
    text-align: center;
  }
  
  .principal-quote {
    padding-left: 1rem;
  }
  
  .about-hero {
    padding: 3rem 0;
  }
}
</style>

<!-- Hero Section -->
<section class="about-hero">
  <div class="container">
    <div class="about-hero-content">
    <h1>About Sanskardham School</h1>
    <p>Building future-ready students through education, values, and innovation since 2002.</p>
    </div>
  </div>
</section>

<!-- Mission & Vision -->
<section class="about-section">
  <div class="container">
    <h2 class="section-title-modern">Our Mission & Vision</h2>
    <p class="section-subtitle">Guiding principles that shape our educational philosophy</p>
    
    <div class="mission-vision-grid">
      <div class="mission-card">
        <span class="mission-icon"><i class="bi bi-bullseye"></i></span>
        <h3>Our Mission</h3>
        <p>To empower students with holistic education that blends knowledge, creativity, and moral values. We are committed to nurturing well-rounded individuals who excel academically while developing strong character, critical thinking skills, and a sense of social responsibility.</p>
      </div>
      
      <div class="vision-card">
        <span class="vision-icon"><i class="bi bi-star-fill"></i></span>
        <h3>Our Vision</h3>
        <p>To nurture confident individuals who lead with empathy, innovation, and integrity in a global society. We envision a school where every student discovers their unique potential and contributes meaningfully to the world around them.</p>
      </div>
    </div>
  </div>
</section>

<!-- Principal's Message -->
<section class="principal-section">
  <div class="container">
    <div class="principal-content">
      <div class="principal-photo">
        <img src="assets/images/principal.jpg" alt="Principal - Mrs. Anjali Deshmukh" 
             onerror="this.src='https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400&h=500&fit=crop'">
      </div>
      
      <div class="principal-message-text">
        <h2 class="section-title-modern" style="text-align: left; font-size: 2rem; margin-bottom: 1rem;">Message from the Principal</h2>
        <p class="principal-quote">
          At Sanskardham School, we believe education is not just about academics, but about building character, creativity, and community. We strive to make every student a lifelong learner and compassionate human being. Our dedicated faculty works tirelessly to provide an environment where students can explore, innovate, and grow.
        </p>
        <p class="principal-signature">
          — Mrs. Anjali Deshmukh<br>
          <span class="role">Principal, Sanskardham School</span>
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Statistics -->
<section class="stats-section">
  <div class="container">
    <h2 class="section-title-modern" style="color: #fff; -webkit-text-fill-color: #fff;">Our Journey in Numbers</h2>
    <div class="stats-grid-modern">
      <div class="stat-item-modern">
        <span class="stat-number-modern">23+</span>
        <span class="stat-label-modern">Years of Excellence</span>
      </div>
      <div class="stat-item-modern">
        <span class="stat-number-modern">1500+</span>
        <span class="stat-label-modern">Happy Students</span>
      </div>
      <div class="stat-item-modern">
        <span class="stat-number-modern">85+</span>
        <span class="stat-label-modern">Expert Teachers</span>
      </div>
      <div class="stat-item-modern">
        <span class="stat-number-modern">100%</span>
        <span class="stat-label-modern">Pass Rate</span>
      </div>
    </div>
  </div>
</section>

<!-- Campus & Facilities -->
<section class="about-section">
  <div class="container">
    <h2 class="section-title-modern">Our Campus & Facilities</h2>
    <p class="section-subtitle">State-of-the-art infrastructure designed for modern learning</p>
    
    <div class="facilities-grid">
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-flask"></i></span>
        <h4>Science & Computer Labs</h4>
        <p>Fully equipped laboratories for Physics, Chemistry, Biology, and Computer Science with modern equipment and technology.</p>
      </div>
      
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-book"></i></span>
        <h4>Modern Library</h4>
        <p>Extensive collection of books, journals, and digital resources with reading spaces and research facilities.</p>
      </div>
      
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-trophy-fill"></i></span>
        <h4>Sports Ground & Indoor Hall</h4>
        <p>Large playground for outdoor sports and indoor hall for badminton, basketball, and other indoor activities.</p>
      </div>
      
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-palette-fill"></i></span>
        <h4>Art & Music Rooms</h4>
        <p>Dedicated spaces for creative expression with art supplies, musical instruments, and performance areas.</p>
      </div>
      
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-laptop"></i></span>
        <h4>Smart Classrooms</h4>
        <p>Technology-integrated learning spaces with interactive whiteboards, projectors, and digital learning tools.</p>
      </div>
      
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-heart-pulse-fill"></i></span>
        <h4>Health & Wellness</h4>
        <p>Medical room with first aid facilities and counseling services for student well-being.</p>
      </div>
    </div>
  </div>
</section>

<!-- Core Values -->
<section class="values-section">
  <div class="container">
    <h2 class="section-title-modern">Our Core Values</h2>
    <p class="section-subtitle">Principles that guide everything we do</p>
    
    <div class="values-grid">
      <div class="value-card">
        <span class="value-icon"><i class="bi bi-mortarboard-fill"></i></span>
        <h4>Excellence</h4>
        <p>Striving for the highest standards in all endeavors</p>
      </div>
      
      <div class="value-card">
        <span class="value-icon"><i class="bi bi-handshake"></i></span>
        <h4>Integrity</h4>
        <p>Honesty and ethical behavior in all actions</p>
      </div>
      
      <div class="value-card">
        <span class="value-icon"><i class="bi bi-lightbulb-fill"></i></span>
        <h4>Innovation</h4>
        <p>Embracing new ideas and creative solutions</p>
      </div>
      
      <div class="value-card">
        <span class="value-icon"><i class="bi bi-heart-fill"></i></span>
        <h4>Compassion</h4>
        <p>Caring for others and showing empathy</p>
      </div>
      
      <div class="value-card">
        <span class="value-icon"><i class="bi bi-globe"></i></span>
        <h4>Global Mindset</h4>
        <p>Preparing students for a connected world</p>
      </div>
      
      <div class="value-card">
        <span class="value-icon"><i class="bi bi-star-fill"></i></span>
        <h4>Respect</h4>
        <p>Valuing diversity and individual differences</p>
      </div>
    </div>
  </div>
</section>

<!-- Academic Excellence -->
<section class="about-section">
  <div class="container">
    <h2 class="section-title-modern">Academic Excellence</h2>
    <p class="section-subtitle">A balanced curriculum combining rigor with experiential learning</p>
    
    <div class="facilities-grid">
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-book-half"></i></span>
        <h4>Comprehensive Curriculum</h4>
        <p>Aligned with state and national standards, covering all core subjects and electives.</p>
      </div>
      
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-flask"></i></span>
        <h4>Experiential Learning</h4>
        <p>Hands-on projects, group work, and real-world applications to enhance understanding.</p>
      </div>
      
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-chat-dots-fill"></i></span>
        <h4>Language Programs</h4>
        <p>Enhanced communication skills through reading, writing, and speaking programs.</p>
      </div>
      
      <div class="facility-card">
        <span class="facility-icon"><i class="bi bi-bullseye"></i></span>
        <h4>Personalized Attention</h4>
        <p>Small class sizes ensuring individual attention and customized learning paths.</p>
      </div>
    </div>
  </div>
</section>

<!-- Achievements -->
<section class="about-section" style="background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);">
  <div class="container">
    <h2 class="section-title-modern">Achievements & Recognition</h2>
    <p class="section-subtitle">Celebrating our students' success and school's accomplishments</p>
    
    <div class="achievements-grid">
      <div class="achievement-card">
        <span class="achievement-icon"><i class="bi bi-trophy-fill" style="color: #f59e0b;"></i></span>
        <h4>100% SSC Pass Rate</h4>
        <p>Consistent excellent results for the last 5 consecutive years</p>
      </div>
      
      <div class="achievement-card">
        <span class="achievement-icon"><i class="bi bi-trophy-fill" style="color: #FFD700;"></i></span>
        <h4>Regional Science Fair</h4>
        <p>Multiple winners at regional and state level competitions</p>
      </div>
      
      <div class="achievement-card">
        <span class="achievement-icon"><i class="bi bi-music-note-beamed" style="color: #ec4899;"></i></span>
        <h4>Cultural Championship</h4>
        <p>District Cultural Championship winners in 2024</p>
      </div>
      
      <div class="achievement-card">
        <span class="achievement-icon"><i class="bi bi-trophy" style="color: #10b981;"></i></span>
        <h4>Sports Excellence</h4>
        <p>U-14 Football District Champions and various sports achievements</p>
      </div>
      
      <div class="achievement-card">
        <span class="achievement-icon"><i class="bi bi-palette-fill" style="color: #8b5cf6;"></i></span>
        <h4>Art & Creativity</h4>
        <p>State Level Drawing Competition - 1st Prize winners</p>
      </div>
      
      <div class="achievement-card">
        <span class="achievement-icon"><i class="bi bi-book-half" style="color: #3b82f6;"></i></span>
        <h4>Academic Honors</h4>
        <p>CBSE Regional Science Expo Merit certificates and distinctions</p>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
