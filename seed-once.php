<?php
/**
 * One-time seed script — run once from the command line (php seed-once.php)
 * to populate the portfolio with AnchorPoint's real projects. Safe to delete
 * after running; it will not duplicate rows if run twice (checks by slug).
 */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$pdo = get_db();

$projects = [
    [
        'title' => 'BlackBoxESP',
        'category' => 'WordPress / IT Website',
        'website_url' => 'https://blackboxesp.com',
        'short_description' => 'A modern corporate website for an IT/ESP services provider, built on WordPress with a clean, professional layout.',
        'full_description' => "BlackBoxESP needed a professional online presence that reflected their technical expertise. We designed and built a fast, responsive WordPress website with a custom Elementor layout, clear service pages, and a design system that reinforces trust with enterprise clients.",
        'featured_image' => 'assets/img/blackboxesp.jpg',
        'tags' => ['WordPress Development', 'Elementor Pro', 'Responsive Design', 'Custom Development'],
    ],
    [
        'title' => 'TTC Lanka',
        'category' => 'Company Website',
        'website_url' => 'https://ttclanka.com',
        'short_description' => 'A corporate website for TTC Lanka, showcasing their services with a clean, business-focused design.',
        'full_description' => "TTC Lanka required a straightforward, professional company website to present their services and contact information clearly to potential clients. We delivered a responsive, SEO-friendly site built for easy future updates.",
        'featured_image' => '',
        'tags' => ['WordPress Development', 'Responsive Design', 'Corporate Design'],
    ],
    [
        'title' => 'GETSoda',
        'category' => 'Product Website',
        'website_url' => 'https://getssoda.com',
        'short_description' => 'A vibrant product website for the GETSoda beverage brand, designed to showcase products and brand personality.',
        'full_description' => "GETSoda needed a lively, visually engaging website to match their beverage brand. We built a custom design with strong product imagery, mobile-first layout, and clear calls to action.",
        'featured_image' => '',
        'tags' => ['WordPress Development', 'UI/UX Design', 'Responsive Design'],
    ],
    [
        'title' => 'Young Sparks',
        'category' => 'Property / Investment Website',
        'website_url' => 'https://youngsparks.lk',
        'short_description' => 'A property and villa investment website presenting investment opportunities with clear project information.',
        'full_description' => "Young Sparks needed a trustworthy, informative website to present a villa investment opportunity to potential investors. We built a site with a property grid, investment details, and a direct enquiry flow.",
        'featured_image' => '',
        'tags' => ['WordPress Development', 'Property Grid', 'Responsive Design', 'Custom Development'],
    ],
    [
        'title' => 'GETS Sri Lanka Summit',
        'category' => 'Event / Conference Website',
        'website_url' => 'https://getssrilanka.com',
        'short_description' => 'An event website for the GETS Sri Lanka Summit, built to handle registrations and sponsor information.',
        'full_description' => "The GETS Sri Lanka Summit needed an event website covering speakers, schedule, sponsorship tiers and attendee registration. We built a structured, easy-to-navigate site designed to convert visitors into registered attendees.",
        'featured_image' => 'assets/img/getssrilanka.jpg',
        'tags' => ['WordPress Development', 'Event Website', 'Registration Flow', 'Sponsorship Pages'],
    ],
    [
        'title' => 'Techsa',
        'category' => 'Company Website',
        'website_url' => '',
        'short_description' => 'A technology company portfolio site demonstrating a clean, modern corporate layout.',
        'full_description' => "Techsa is one of AnchorPoint's portfolio projects, demonstrating a modern, mobile-optimized corporate layout with a strong visual identity and clear service presentation.",
        'featured_image' => 'assets/img/techsa.jpg',
        'tags' => ['WordPress Development', 'Mobile Optimization', 'UI/UX Design'],
    ],
];

$inserted = 0;
$skipped = 0;
foreach ($projects as $p) {
    $slug = slugify($p['title']);
    $check = $pdo->prepare("SELECT id FROM projects WHERE slug = ?");
    $check->execute([$slug]);
    if ($check->fetch()) {
        echo "Skipped (already exists): {$p['title']}\n";
        $skipped++;
        continue;
    }
    $now = date('c');
    $stmt = $pdo->prepare("INSERT INTO projects (title, slug, category, website_url, short_description, full_description, featured_image, gallery_images, tags, status, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([
        $p['title'], $slug, $p['category'], $p['website_url'], $p['short_description'], $p['full_description'],
        $p['featured_image'], '[]', json_encode($p['tags']), 'published', $now, $now,
    ]);
    echo "Inserted: {$p['title']}\n";
    $inserted++;
}

echo "\nDone. Inserted: $inserted, Skipped: $skipped\n";
