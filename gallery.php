<?php include __DIR__ . '/partials/header.php'; ?>

<?php
// Get all images from gallery folder
$gallery_dir = __DIR__ . '/assets/images/gallery/';
$gallery_images = [];

if (is_dir($gallery_dir)) {
    $files = scandir($gallery_dir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $gallery_images[] = [
                    'filename' => $file,
                    'path' => 'assets/images/gallery/' . $file,
                    'name' => pathinfo($file, PATHINFO_FILENAME)
                ];
            }
        }
    }
    // Sort by filename
    usort($gallery_images, function($a, $b) {
        return strcmp($a['filename'], $b['filename']);
    });
}

// Also include main school images
$main_images = [
    ['filename' => 'hero_campus.png', 'path' => 'assets/images/hero_campus.png', 'name' => 'School Campus'],
    ['filename' => 'principal.jpg', 'path' => 'assets/images/principal.jpg', 'name' => 'Principal']
];

$all_images = array_merge($main_images, $gallery_images);
?>

<style>
.gallery-hero {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 4rem 0;
  color: #fff;
  text-align: center;
  margin-bottom: 3rem;
}

.gallery-hero h1 {
  font-size: clamp(32px, 5vw, 48px);
  font-weight: 900;
  margin-bottom: 1rem;
}

.gallery-hero p {
  font-size: 1.2rem;
  opacity: 0.95;
}

.gallery-container {
  padding-bottom: 56px;
}

.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-top: 2rem;
}

.gallery-item {
  position: relative;
  background: #fff;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  cursor: pointer;
}

.gallery-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 30px rgba(102, 126, 234, 0.2);
}

.gallery-image {
  width: 100%;
  height: 250px;
  object-fit: cover;
  display: block;
}

.gallery-caption {
  padding: 1rem;
  background: #fff;
}

.gallery-caption-title {
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 0.25rem;
  font-size: 1rem;
}

.gallery-empty {
  text-align: center;
  padding: 4rem 2rem;
  color: #64748b;
}

.gallery-empty-icon {
  font-size: 4rem;
  margin-bottom: 1rem;
}

/* Lightbox Modal */
.modal-backdrop {
  background: rgba(0, 0, 0, 0.9);
}

.modal-content {
  background: transparent;
  border: none;
}

.modal-body {
  padding: 0;
  text-align: center;
}

.modal-body img {
  max-width: 100%;
  max-height: 90vh;
  border-radius: 8px;
}

.modal-header {
  border: none;
  padding-bottom: 0;
}

.modal-header .btn-close {
  filter: invert(1);
  opacity: 0.8;
}

.modal-title {
  color: #fff;
  font-weight: 700;
}

.filter-tabs {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 2px solid #e5e7eb;
}

.filter-btn {
  padding: 0.5rem 1.5rem;
  border: 2px solid #667eea;
  background: transparent;
  color: #667eea;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.filter-btn:hover,
.filter-btn.active {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  border-color: transparent;
}
</style>

<div class="gallery-hero">
  <div class="container">
    <h1>📸 School Gallery</h1>
    <p>Explore our campus, facilities, events, and moments that make Sanskardham special</p>
  </div>
</div>

<div class="container gallery-container">
  <?php if (count($all_images) > 0): ?>
    <div class="filter-tabs">
      <button class="filter-btn active" data-filter="all">All Images</button>
      <button class="filter-btn" data-filter="campus">Campus</button>
      <button class="filter-btn" data-filter="events">Events</button>
      <button class="filter-btn" data-filter="facilities">Facilities</button>
    </div>

    <div class="gallery-grid" id="galleryGrid">
      <?php foreach ($all_images as $index => $image): 
        $image_id = 'img_' . $index;
        $filter_class = 'all'; // Default filter
        $name_lower = strtolower($image['name']);
        if (strpos($name_lower, 'campus') !== false || strpos($name_lower, 'school') !== false) {
          $filter_class .= ' campus';
        } elseif (strpos($name_lower, 'event') !== false || strpos($name_lower, 'celebration') !== false || strpos($name_lower, 'festival') !== false) {
          $filter_class .= ' events';
        } elseif (strpos($name_lower, 'lab') !== false || strpos($name_lower, 'library') !== false || strpos($name_lower, 'facility') !== false || strpos($name_lower, 'sports') !== false) {
          $filter_class .= ' facilities';
        }
      ?>
        <div class="gallery-item <?= $filter_class ?>" data-bs-toggle="modal" data-bs-target="#imageModal<?= $index ?>">
          <img src="<?= htmlspecialchars($image['path']) ?>" 
               alt="<?= htmlspecialchars($image['name']) ?>" 
               class="gallery-image"
               onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'300\' height=\'250\'%3E%3Crect fill=\'%23ddd\' width=\'300\' height=\'250\'/%3E%3Ctext fill=\'%23999\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\'%3EImage not found%3C/text%3E%3C/svg%3E';">
          <div class="gallery-caption">
            <div class="gallery-caption-title"><?= htmlspecialchars($image['name']) ?></div>
          </div>
        </div>

        <!-- Modal for each image -->
        <div class="modal fade" id="imageModal<?= $index ?>" tabindex="-1" aria-labelledby="imageModalLabel<?= $index ?>" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel<?= $index ?>"><?= htmlspecialchars($image['name']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <img src="<?= htmlspecialchars($image['path']) ?>" 
                     alt="<?= htmlspecialchars($image['name']) ?>"
                     style="width: 100%; border-radius: 8px;">
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="gallery-empty">
      <div class="gallery-empty-icon">📷</div>
      <h3>No images available yet</h3>
      <p>Check back soon to see our school gallery!</p>
      <p class="mt-3"><small>Images can be added to: <code>assets/images/gallery/</code></small></p>
    </div>
  <?php endif; ?>
</div>

<script>
// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
  const filterBtns = document.querySelectorAll('.filter-btn');
  const galleryItems = document.querySelectorAll('.gallery-item');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      // Update active button
      filterBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      const filter = this.getAttribute('data-filter');

      // Filter items
      galleryItems.forEach(item => {
        if (filter === 'all' || item.classList.contains(filter)) {
          item.style.display = 'block';
          setTimeout(() => {
            item.style.opacity = '1';
            item.style.transform = 'scale(1)';
          }, 10);
        } else {
          item.style.opacity = '0';
          item.style.transform = 'scale(0.8)';
          setTimeout(() => {
            item.style.display = 'none';
          }, 300);
        }
      });
    });
  });
});
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>

