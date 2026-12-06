<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db.php';

$pdo = get_db();
$featuredProjects = $pdo->query("SELECT * FROM projects WHERE status='published' ORDER BY datetime(created_at) DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'AnchorPoint IT Solutions | Complete Digital Solutions to Build and Grow Your Business';
$pageDescription = 'From website and e-commerce development to SEO, digital design and ongoing website support — AnchorPoint IT Solutions provides the digital solutions your business needs to grow and succeed online.';
$activePage = 'home';
include __DIR__ . '/includes/header.php';
?>

<!-- ================= HERO ================= -->
<section class="hero">
  <span class="hero-shape s1"></span>
  <span class="hero-shape s2"></span>
  <div class="container hero-container">
    <div class="eyebrow-pill">DIGITAL EXCELLENCE, BUILT FOR YOU</div>
    <h1>Complete Digital Solutions to Build and Grow Your Business</h1>
    <p class="hero-desc">From website and e-commerce development to SEO, digital design and ongoing website support, we provide the digital solutions your business needs to grow and succeed online.</p>
    <div class="hero-cta-row">
      <a href="#contact" class="btn btn-primary">Start Your Project <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
      <a href="/our-work" class="btn btn-outline">View Our Work</a>
    </div>
    <div class="hero-services">
      <span class="hero-service-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M3 5h18M3 12h18M3 19h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>Web Development</span>
      <span class="hero-service-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="9" cy="20" r="1.5" stroke="currentColor" stroke-width="1.6"/><circle cx="18" cy="20" r="1.5" stroke="currentColor" stroke-width="1.6"/><path d="M2 3h2l2.4 12.4a2 2 0 0 0 2 1.6h8.4a2 2 0 0 0 2-1.6L21 7H6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>E-Commerce</span>
      <span class="hero-service-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.8"/><path d="m21 21-4.3-4.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>SEO</span>
      <span class="hero-service-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 3v3M12 18v3M4.2 4.2l2.2 2.2M17.6 17.6l2.2 2.2M3 12h3M18 12h3M4.2 19.8l2.2-2.2M17.6 6.4l2.2-2.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.6"/></svg>Digital Design</span>
      <span class="hero-service-badge"><svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 2 3 6v6c0 5 3.8 8.7 9 10 5.2-1.3 9-5 9-10V6l-9-4Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>Website Support</span>
    </div>
  </div>
</section>

<!-- ================= ABOUT ================= -->
<section class="about" id="about">
  <div class="container">
    <div class="about-copy reveal">
      <span class="eyebrow">About AnchorPoint</span>
      <h2>A digital partner focused on real business results</h2>
      <p>AnchorPoint IT Solutions is a Sri Lankan digital agency helping businesses launch, grow and manage their online presence. We combine clean design, solid development and practical digital marketing so your website actually brings in customers — not just looks good.</p>
      <p>From a first-time business website to a full e-commerce store, we handle the technical side so you can focus on running your business.</p>
    </div>
    <div class="about-values reveal">
      <div class="value-card">
        <h4><span class="dot"></span>Quality-First Development</h4>
        <p>Every project is built on clean code and modern standards — fast, secure and easy to maintain.</p>
      </div>
      <div class="value-card">
        <h4><span class="dot"></span>Clear Communication</h4>
        <p>No technical jargon. We explain what we're building and why, every step of the way.</p>
      </div>
      <div class="value-card">
        <h4><span class="dot"></span>Ongoing Support</h4>
        <p>We don't disappear after launch. Updates, fixes and improvements whenever you need them.</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= SERVICES ================= -->
<section id="services">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">What We Do</span>
      <h2>Services built around your growth</h2>
      <p>A complete set of digital services under one roof, so every part of your online presence works together.</p>
    </div>
    <div class="services-grid">
      <div class="service-card reveal">
        <div class="service-num">01</div>
        <h3>Website Development</h3>
        <p>Custom, responsive websites built on WordPress or modern code — fast, SEO-friendly and easy to update.</p>
        <ul class="service-points">
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Custom WordPress &amp; Elementor builds</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Fully responsive on every device</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Built for speed and search engines</li>
        </ul>
        <button class="view-details" type="button">Learn More <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <div class="service-detail"><div class="service-detail-inner">We plan the structure, design the pages and build everything on a stack that's simple for you to manage afterwards. <span class="service-cta-line">Launch in as little as 2–3 weeks.</span></div></div>
      </div>

      <div class="service-card reveal">
        <div class="service-num">02</div>
        <h3>E-Commerce Development</h3>
        <p>Full online stores with WooCommerce — product catalogs, payments, shipping and inventory, ready to sell.</p>
        <ul class="service-points">
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Secure payment gateway integration</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Product, cart &amp; checkout setup</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Inventory &amp; order management</li>
        </ul>
        <button class="view-details" type="button">Learn More <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <div class="service-detail"><div class="service-detail-inner">From a small product catalog to a full multi-category store, we set it up so you can manage orders and inventory without touching any code.</div></div>
      </div>

      <div class="service-card reveal">
        <div class="service-num">03</div>
        <h3>SEO Optimization</h3>
        <p>On-page and technical SEO to help the right customers find your business on Google.</p>
        <ul class="service-points">
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Keyword &amp; competitor research</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>On-page optimization &amp; site speed</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Monthly performance reporting</li>
        </ul>
        <button class="view-details" type="button">Learn More <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <div class="service-detail"><div class="service-detail-inner">We audit your current site, fix what's holding it back, and build an ongoing plan to keep climbing the rankings.</div></div>
      </div>

      <div class="service-card reveal">
        <div class="service-num">04</div>
        <h3>Digital Design</h3>
        <p>Branding, UI/UX and marketing graphics that make your business look as good as it performs.</p>
        <ul class="service-points">
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Logo &amp; brand identity</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>UI/UX design for web &amp; app</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Social media &amp; marketing assets</li>
        </ul>
        <button class="view-details" type="button">Learn More <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <div class="service-detail"><div class="service-detail-inner">Consistent, professional visuals across your website, social media and print — designed to match your brand.</div></div>
      </div>

      <div class="service-card reveal">
        <div class="service-num">05</div>
        <h3>Website Support</h3>
        <p>Ongoing maintenance, updates and fixes so your website keeps running smoothly after launch.</p>
        <ul class="service-points">
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Security &amp; software updates</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Content changes &amp; small edits</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Uptime &amp; backup monitoring</li>
        </ul>
        <button class="view-details" type="button">Learn More <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <div class="service-detail"><div class="service-detail-inner">Flexible monthly support plans so you always have someone to call when something needs changing.</div></div>
      </div>

      <div class="service-card reveal">
        <div class="service-num">06</div>
        <h3>Custom Development</h3>
        <p>Custom functionality, integrations and tools for businesses that need something beyond a template.</p>
        <ul class="service-points">
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Custom plugins &amp; integrations</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Booking, forms &amp; registration systems</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>API &amp; third-party connections</li>
        </ul>
        <button class="view-details" type="button">Learn More <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <div class="service-detail"><div class="service-detail-inner">If it's not a standard feature, we build it — tailored to exactly how your business operates.</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ================= PRICING ================= -->
<section id="pricing" style="background:var(--bg-soft);">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Pricing</span>
      <h2>Simple packages, honest pricing</h2>
      <p>Every business is different — these are starting points. Get a free, no-obligation quote for your exact project.</p>
    </div>
    <div class="pricing-grid">
      <div class="price-card reveal">
        <h3>Starter Website</h3>
        <p class="price-best">Best for new businesses</p>
        <span class="price-from">Starting From</span>
        <div class="price-amount">LKR 45,000</div>
        <ul class="price-list">
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Up to 5 pages</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Mobile-responsive design</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Contact form &amp; basic SEO</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>1 month free support</li>
        </ul>
        <a href="#contact" class="btn btn-outline">Get Started</a>
      </div>
      <div class="price-card featured reveal">
        <span class="price-badge">Most Popular</span>
        <h3>Business Website</h3>
        <p class="price-best">Best for growing businesses</p>
        <span class="price-from">Starting From</span>
        <div class="price-amount">LKR 95,000</div>
        <ul class="price-list">
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Up to 12 pages</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Custom design &amp; animations</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>On-page SEO setup</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>3 months free support</li>
        </ul>
        <a href="#contact" class="btn btn-primary">Get Started</a>
      </div>
      <div class="price-card reveal">
        <h3>E-Commerce Store</h3>
        <p class="price-best">Best for online selling</p>
        <span class="price-from">Starting From</span>
        <div class="price-amount">LKR 150,000</div>
        <ul class="price-list">
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Unlimited products</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Payment gateway integration</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>Inventory &amp; order management</li>
          <li><svg width="15" height="15" viewBox="0 0 16 16" fill="none"><path d="M3 8.5 6 11l7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>3 months free support</li>
        </ul>
        <a href="#contact" class="btn btn-outline">Get Started</a>
      </div>
    </div>
    <p class="pricing-note reveal">Need something custom? <a href="#contact">Talk to us</a> about your exact requirements.</p>
  </div>
</section>

<!-- ================= WHY CHOOSE US ================= -->
<section class="why">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Why Choose Us</span>
      <h2>Built on trust, delivered with care</h2>
    </div>
    <div class="why-grid">
      <div class="why-card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 3 4 6.5v5.5c0 5 3.4 8.9 8 9.9 4.6-1 8-4.9 8-9.9V6.5L12 3Z" stroke="currentColor" stroke-width="1.6"/></svg></div>
        <h4>Reliable &amp; Transparent</h4>
        <p>Clear timelines, honest pricing and regular updates — no surprises.</p>
      </div>
      <div class="why-card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M13 2 3 14h7l-1 8 11-14h-7l0-6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg></div>
        <h4>Fast Turnaround</h4>
        <p>Most websites go live within 2–4 weeks without cutting corners.</p>
      </div>
      <div class="why-card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></div>
        <h4>Dedicated Support</h4>
        <p>A real person to call, not a ticket number — before and after launch.</p>
      </div>
      <div class="why-card reveal">
        <div class="icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 2v4M12 18v4M2 12h4M18 12h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="12" r="5" stroke="currentColor" stroke-width="1.6"/></svg></div>
        <h4>Results-Driven</h4>
        <p>Websites designed to convert visitors into customers, not just look nice.</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= HOW WE WORK ================= -->
<section>
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">How We Work</span>
      <h2>A simple, transparent process</h2>
    </div>
    <div class="process-row">
      <div class="process-step reveal"><div class="process-num">1</div><h4>Discovery</h4><p>We learn about your business, goals and audience.</p></div>
      <div class="process-step reveal"><div class="process-num">2</div><h4>Planning</h4><p>We map out structure, content and design direction.</p></div>
      <div class="process-step reveal"><div class="process-num">3</div><h4>Design &amp; Build</h4><p>We design and develop your site, with your feedback along the way.</p></div>
      <div class="process-step reveal"><div class="process-num">4</div><h4>Testing</h4><p>Every page, form and link is tested across devices.</p></div>
      <div class="process-step reveal"><div class="process-num">5</div><h4>Launch &amp; Support</h4><p>We go live, then stay on to support and improve.</p></div>
    </div>
  </div>
</section>

<!-- ================= SELECTED WORK (homepage preview, dynamic) ================= -->
<section style="background:var(--bg-soft);">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Our Work</span>
      <h2>Projects we're proud of</h2>
      <p>A selection of websites and digital projects built for real businesses.</p>
    </div>
    <?php if (empty($featuredProjects)): ?>
      <p style="text-align:center;color:var(--ink-500);">New project showcases are coming soon.</p>
    <?php else: ?>
      <div class="work-grid">
        <?php foreach ($featuredProjects as $p): ?>
          <div class="work-card reveal">
            <div class="work-thumb">
              <?php if ($p['featured_image']): ?>
                <img src="/<?= e($p['featured_image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
              <?php endif; ?>
            </div>
            <div class="work-body">
              <div class="work-cat"><?= e($p['category']) ?></div>
              <h3><?= e($p['title']) ?></h3>
              <p><?= e($p['short_description']) ?></p>
              <a href="/project?slug=<?= urlencode($p['slug']) ?>">View Details <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="work-more reveal"><a href="/our-work" class="btn btn-primary">View All Projects</a></div>
  </div>
</section>

<!-- ================= TESTIMONIALS ================= -->
<section class="testimonials">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Client Feedback</span>
      <h2>What our clients say</h2>
    </div>
    <div class="testi-grid">
      <div class="testi-card reveal">
        <p class="testi-quote">"AnchorPoint delivered our website on time and it looked exactly how we imagined. Communication throughout the project was excellent."</p>
        <div class="testi-who">
          <div class="testi-avatar">KU</div>
          <div><strong>Kasun Udawaththa</strong><span>Business Owner</span></div>
        </div>
      </div>
      <div class="testi-card reveal">
        <p class="testi-quote">"Professional, responsive and genuinely easy to work with. They understood what we needed and handled the technical side completely."</p>
        <div class="testi-who">
          <div class="testi-avatar">ST</div>
          <div><strong>Shashika Tharinda</strong><span>Entrepreneur</span></div>
        </div>
      </div>
      <div class="testi-card reveal">
        <p class="testi-quote">"Our new site is fast, looks great on mobile, and we're already getting more enquiries. Highly recommend AnchorPoint."</p>
        <div class="testi-who">
          <div class="testi-avatar">KS</div>
          <div><strong>Kavindu Sasanka</strong><span>Business Owner</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= FINAL CTA ================= -->
<section class="final-cta">
  <div class="container">
    <h2>Ready to grow your business online?</h2>
    <p>Let's talk about your project — get a free, no-obligation quote within 24 hours.</p>
    <div class="cta-row">
      <a href="#contact" class="btn btn-light">Get a Free Quote</a>
      <a href="https://wa.me/94701064029" target="_blank" rel="noopener" class="btn btn-wa">Chat on WhatsApp</a>
    </div>
  </div>
</section>

<!-- ================= CONTACT ================= -->
<section id="contact">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">Get In Touch</span>
      <h2>Tell us about your project</h2>
      <p>Fill in the form and we'll get back to you within 24 hours with a free quote.</p>
    </div>
    <div class="contact-grid-wrap">
      <div class="contact-info-card reveal">
        <h3>Contact Information</h3>
        <div class="contact-info-item">
          <span class="icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-7.4 7-12a7 7 0 1 0-14 0c0 4.6 7 12 7 12Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="9" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg></span>
          <div><strong>Address</strong><br><span>Nittambuwa, Sri Lanka</span></div>
        </div>
        <div class="contact-info-item">
          <span class="icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 5a2 2 0 0 1 2-2h2.3l2 5-2 1.4a12 12 0 0 0 5.3 5.3l1.4-2 5 2V19a2 2 0 0 1-2 2h-1C9.2 21 3 14.8 3 7V5Z" stroke="currentColor" stroke-width="1.6"/></svg></span>
          <div><strong>Phone</strong><br><a href="tel:+94701064029">070 106 4029</a></div>
        </div>
        <div class="contact-info-item">
          <span class="icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="m3 7 9 6 9-6" stroke="currentColor" stroke-width="1.6"/></svg></span>
          <div><strong>Email</strong><br><a href="mailto:info@apointit.com">info@apointit.com</a></div>
        </div>
      </div>

      <form class="contact-form reveal" id="contact-form" novalidate>
        <div class="form-row">
          <div class="field">
            <label for="f-name">Full Name</label>
            <input type="text" id="f-name" name="name" placeholder="Your name">
            <div class="error-msg">Please enter your name (min 2 characters).</div>
          </div>
          <div class="field">
            <label for="f-email">Email Address</label>
            <input type="email" id="f-email" name="email" placeholder="you@example.com">
            <div class="error-msg">Please enter a valid email address.</div>
          </div>
        </div>
        <div class="form-row">
          <div class="field">
            <label for="f-phone">Phone Number</label>
            <input type="text" id="f-phone" name="phone" placeholder="07X XXX XXXX">
            <div class="error-msg">Please enter a valid phone number.</div>
          </div>
          <div class="field">
            <label for="f-service">Service Needed</label>
            <select id="f-service" name="service">
              <option value="">Select a service</option>
              <option>Website Development</option>
              <option>E-Commerce Development</option>
              <option>SEO Optimization</option>
              <option>Digital Design</option>
              <option>Website Support</option>
              <option>Custom Development</option>
            </select>
            <div class="error-msg">Please select a service.</div>
          </div>
        </div>
        <div class="field">
          <label for="f-details">Project Details</label>
          <textarea id="f-details" name="details" placeholder="Tell us a bit about your project..."></textarea>
          <div class="error-msg">Please provide a few details (min 10 characters).</div>
        </div>
        <button type="submit" class="btn btn-primary">Send Message</button>

        <div class="form-success" id="form-success">
          <div class="icon-circle"><svg width="28" height="28" viewBox="0 0 24 24" fill="none"><path d="m4 12 6 6L20 6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
          <h3>Message Sent!</h3>
          <p>Thanks for reaching out — we'll get back to you within 24 hours.</p>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="faq">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow">FAQ</span>
      <h2>Frequently asked questions</h2>
    </div>
    <div class="faq-list">
      <div class="faq-item reveal">
        <button class="faq-q">How long does a website take to build?<svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 2v12M2 8h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
        <div class="faq-a"><div class="faq-a-inner">Most business websites take 2–4 weeks from kickoff to launch, depending on scope and how quickly content is provided.</div></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q">Do you offer ongoing support after launch?<svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 2v12M2 8h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
        <div class="faq-a"><div class="faq-a-inner">Yes — every project includes an initial free support period, and we offer flexible monthly support plans after that.</div></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q">Can you redesign my existing website?<svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 2v12M2 8h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
        <div class="faq-a"><div class="faq-a-inner">Absolutely. We can redesign, rebuild or improve an existing site while keeping what's already working well.</div></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q">What do I need to provide to get started?<svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 2v12M2 8h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
        <div class="faq-a"><div class="faq-a-inner">Your logo (if you have one), any brand colours, and a general idea of your content. We can guide you through the rest.</div></div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
