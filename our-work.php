<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$pdo = get_db();

$categoryFilter = trim($_GET['category'] ?? '');

$allPublished = $pdo->query("SELECT category FROM projects WHERE status='published' AND category != ''")->fetchAll(PDO::FETCH_COLUMN);
$categories = array_values(array_unique($allPublished));
sort($categories);

if ($categoryFilter !== '' && in_array($categoryFilter, $categories)) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE status='published' AND category = ? ORDER BY datetime(created_at) DESC");
    $stmt->execute([$categoryFilter]);
} else {
    $categoryFilter = '';
    $stmt = $pdo->query("SELECT * FROM projects WHERE status='published' ORDER BY datetime(created_at) DESC");
}
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Our Work | AnchorPoint IT Solutions';
$pageDescription = 'Explore websites and digital projects developed by AnchorPoint IT Solutions for real businesses across Sri Lanka.';
$activePage = 'our-work';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Our Work</span>
    <h1>Projects We've Built</h1>
    <p>A showcase of websites and digital projects developed by AnchorPoint IT Solutions for real businesses — from company websites to full e-commerce stores.</p>
  </div>
</section>

<section style="padding-top:56px;">
  <div class="container">
    <?php if (!empty($categories)): ?>
      <div class="filters">
        <a href="/our-work" class="filter-btn <?= $categoryFilter === '' ? 'active' : '' ?>">All Projects</a>
        <?php foreach ($categories as $cat): ?>
          <a href="/our-work?category=<?= urlencode($cat) ?>" class="filter-btn <?= $categoryFilter === $cat ? 'active' : '' ?>"><?= e($cat) ?></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (empty($projects)): ?>
      <div class="projects-grid">
        <div class="empty-state">
          <svg width="56" height="56" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="8.5" cy="8.5" r="1.5" stroke="currentColor" stroke-width="1.5"/><path d="m21 15-5-5L5 21" stroke="currentColor" stroke-width="1.5"/></svg>
          <p><?= $categoryFilter ? 'No published projects in this category yet.' : 'No projects have been published yet. Check back soon.' ?></p>
        </div>
      </div>
    <?php else: ?>
      <div class="projects-grid">
        <?php foreach ($projects as $p):
          $tags = decode_tags($p['tags']);
          $hostDisplay = $p['website_url'] ? preg_replace('#^https?://(www\.)?#', '', rtrim($p['website_url'], '/')) : '';
        ?>
          <div class="project-card reveal">
            <div class="project-thumb">
              <?php if ($p['featured_image']): ?>
                <div class="project-thumb-img-wrap"><img src="/<?= e($p['featured_image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></div>
              <?php else: ?>
                <div class="project-placeholder">
                  <svg width="40" height="40" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5"/><circle cx="8.5" cy="8.5" r="1.5" stroke="currentColor" stroke-width="1.5"/><path d="m21 15-5-5L5 21" stroke="currentColor" stroke-width="1.5"/></svg>
                  <span>Image coming soon</span>
                </div>
              <?php endif; ?>
            </div>
            <div class="project-body">
              <?php if ($p['category']): ?><div class="project-cat"><?= e($p['category']) ?></div><?php endif; ?>
              <h3><?= e($p['title']) ?></h3>
              <?php if ($hostDisplay): ?><div class="project-url"><?= e($hostDisplay) ?></div><?php endif; ?>
              <?php if ($p['short_description']): ?><p class="project-desc"><?= e($p['short_description']) ?></p><?php endif; ?>
              <?php if ($tags): ?>
                <div class="project-points">
                  <?php foreach ($tags as $t): ?><span><?= e($t) ?></span><?php endforeach; ?>
                </div>
              <?php endif; ?>
              <div class="project-actions">
                <?php if ($p['website_url']): ?>
                  <a href="<?= e($p['website_url']) ?>" target="_blank" rel="noopener" class="btn btn-primary btn-sm">Visit Website</a>
                <?php endif; ?>
                <a href="/project?slug=<?= urlencode($p['slug']) ?>" class="btn btn-outline btn-sm">View Details</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="work-cta">
  <div class="container">
    <h2>Have a project in mind?</h2>
    <p>Let's build something that works as hard as you do.</p>
    <div class="cta-row">
      <a href="/#contact" class="btn btn-light">Start Your Project</a>
      <a href="https://wa.me/94701064029" target="_blank" rel="noopener" class="btn btn-wa">Chat on WhatsApp</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
