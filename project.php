<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$pdo = get_db();
$slug = trim($_GET['slug'] ?? '');

$project = null;
if ($slug !== '') {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE slug = ? AND status = 'published'");
    $stmt->execute([$slug]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$project) {
    http_response_code(404);
    $pageTitle = 'Project Not Found | AnchorPoint IT Solutions';
    $activePage = 'our-work';
    include __DIR__ . '/includes/header.php';
    ?>
    <section class="page-hero">
      <div class="container">
        <h1>Project Not Found</h1>
        <p>This project may have been unpublished or removed. Browse our full portfolio instead.</p>
        <div style="margin-top:28px;"><a href="/our-work" class="btn btn-primary">Back to Our Work</a></div>
      </div>
    </section>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$tags = decode_tags($project['tags']);
$gallery = decode_gallery($project['gallery_images']);
$hostDisplay = $project['website_url'] ? preg_replace('#^https?://(www\.)?#', '', rtrim($project['website_url'], '/')) : '';

$pageTitle = $project['title'] . ' | AnchorPoint IT Solutions Portfolio';
$pageDescription = $project['short_description'] ?: ('A project developed by AnchorPoint IT Solutions: ' . $project['title']);
$activePage = 'our-work';
include __DIR__ . '/includes/header.php';
?>

<section class="page-hero" style="padding-bottom:40px;">
  <div class="container">
    <span class="eyebrow"><?= e($project['category'] ?: 'Project') ?></span>
    <h1><?= e($project['title']) ?></h1>
    <?php if ($hostDisplay): ?><p class="sub" style="margin-bottom:0;"><?= e($hostDisplay) ?></p><?php endif; ?>
  </div>
</section>

<section class="project-details" style="padding-top:0;">
  <div class="container">
    <?php if ($project['featured_image']): ?>
      <div class="pd-hero-img reveal">
        <img src="/<?= e($project['featured_image']) ?>" alt="<?= e($project['title']) ?>">
      </div>
    <?php endif; ?>

    <?php if ($tags): ?>
      <div class="pd-meta reveal">
        <?php foreach ($tags as $t): ?><span class="project-points"><span><?= e($t) ?></span></span><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($project['short_description']): ?>
      <div class="pd-section reveal">
        <h3>Overview</h3>
        <p><?= nl2br(e($project['short_description'])) ?></p>
      </div>
    <?php endif; ?>

    <?php if ($project['full_description']): ?>
      <div class="pd-section reveal">
        <h3>About This Project</h3>
        <p><?= nl2br(e($project['full_description'])) ?></p>
      </div>
    <?php endif; ?>

    <?php if ($gallery): ?>
      <div class="pd-section reveal">
        <h3>Additional Screenshots</h3>
        <div class="pd-gallery">
          <?php foreach ($gallery as $img): ?>
            <img src="/<?= e($img) ?>" alt="<?= e($project['title']) ?> screenshot" loading="lazy">
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="pd-actions reveal">
      <?php if ($project['website_url']): ?>
        <a href="<?= e($project['website_url']) ?>" target="_blank" rel="noopener" class="btn btn-primary">Visit Website</a>
      <?php endif; ?>
      <a href="/our-work" class="btn btn-outline">Back to Our Work</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
