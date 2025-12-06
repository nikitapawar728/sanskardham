// Counter animation on stats
document.querySelectorAll('.stat-num').forEach(el => {
  const target = parseInt(el.dataset.count || el.textContent, 10) || 0;
  let start = 0;
  const step = Math.max(1, Math.round(target / 60)); // ~1s
  const tick = () => {
    start += step;
    if (start >= target) { el.textContent = target.toLocaleString(); return; }
    el.textContent = start.toLocaleString();
    requestAnimationFrame(tick);
  };
  requestAnimationFrame(tick);
});

// Reveal on scroll
const reveal = (sel) => {
  const els = document.querySelectorAll(sel);
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('reveal-in'); io.unobserve(e.target); }
    });
  }, { threshold: 0.08 });
  els.forEach(el => { el.classList.add('reveal'); io.observe(el); });
};
reveal('.feature, .stat, .card, .latest .list li');
