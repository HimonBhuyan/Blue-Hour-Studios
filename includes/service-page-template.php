<?php
/**
 * Blue Hour Creative Studios - Dedicated SEO Service Page Renderer
 * Styled in the Root Barrel Artisanal Scrapbook & Torn Paper Design System
 *
 * Expects $servicePage array with:
 * - slug, title, pageTitle, pageDesc, kicker, headline_main, headline_accent,
 * - lead, overview_title, overview_paragraphs (array), local_focus_title, local_focus_text,
 * - deliverables (array of [icon, title, desc]),
 * - ideal_for (array of strings),
 * - faqs (array of [q, a]),
 * - related_project_ids (array)
 */

require_once __DIR__ . '/init.php';

$pageTitle = $servicePage['pageTitle'];
$pageDesc = $servicePage['pageDesc'];
$pageOgDesc = $servicePage['pageDesc'];
$activePage = 'services';
$customCanonicalPath = '/' . trim($servicePage['slug'], '/') . '/';

require_once __DIR__ . '/header.php';

// Filter related projects (up to 6 showcase Polaroids)
$relatedProjects = [];
if (!empty($servicePage['related_project_ids'])) {
    foreach ($servicePage['related_project_ids'] as $rid) {
        foreach ($projects as $proj) {
            if ($proj['id'] === $rid) {
                $relatedProjects[] = $proj;
                break;
            }
        }
    }
}
if (empty($relatedProjects)) {
    $relatedProjects = array_slice($projects, 0, 3);
} else {
    $relatedProjects = array_slice($relatedProjects, 0, 6);
}
?>

  <!-- ========================================================================
       1. SERVICE LANDING HERO (ROOT BARREL SCRAPBOOK STYLE)
       ======================================================================== -->
  <section style="padding: 4.5rem 0 3.75rem; position: relative; z-index: 2;">
    <div class="container">
      <div style="max-width: 840px;">
        <div class="script-kicker" style="font-size: 1.45rem; margin-bottom: 0.4rem; flex-wrap: wrap;">
          <a href="index.php" style="color: var(--text-muted);">Home</a>
          <span style="color: var(--accent-orange);">&bull;</span>
          <a href="services.php" style="color: var(--text-muted);">Services</a>
          <span style="color: var(--accent-orange);">&bull;</span>
          <span><?= htmlspecialchars($servicePage['title']) ?></span>
        </div>

        <div style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 600; color: var(--accent-orange); letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 0.6rem;">
          <?= htmlspecialchars($servicePage['kicker']) ?>
        </div>

        <h1 style="font-family: var(--font-hand); font-size: clamp(2.85rem, 5.2vw, 4.35rem); font-weight: 700; color: var(--text-light); line-height: 1.07; margin-bottom: 1.15rem;">
          <?= htmlspecialchars($servicePage['headline_main']) ?> <br>
          <span class="script-highlight"><?= htmlspecialchars($servicePage['headline_accent']) ?></span>
          <img src="assets/images/doodle_crown.svg" alt="Crown" class="doodle-crown-icon" style="margin-left: 8px;">
        </h1>

        <p style="font-family: var(--font-body); font-size: 1.08rem; color: var(--text-muted); line-height: 1.65; margin-bottom: 2rem; max-width: 720px;">
          <?= htmlspecialchars($servicePage['lead']) ?>
        </p>

        <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
          <a href="contact.php?service=<?= urlencode($servicePage['title']) ?>" class="btn-orange-solid">
            <span>Request a Free Consultation</span>
            <i class="fa-solid fa-arrow-right" style="font-size: 0.85rem;"></i>
          </a>
          <a href="https://wa.me/917002201534?text=<?= rawurlencode('Hi Blue Hour Creative Studios, I am interested in ' . $servicePage['title'] . ' services.') ?>"
             target="_blank" rel="noopener noreferrer" class="btn-craft-outline">
            <i class="fa-brands fa-whatsapp" style="color: #25d366; font-size: 1.1rem;"></i>
            <span>Chat on WhatsApp</span>
          </a>
          <a href="pricing.php" class="btn-craft-outline" style="border-color: rgba(232,141,56,0.28);">
            <i class="fa-solid fa-tags" style="color: var(--accent-orange); font-size: 0.9rem;"></i>
            <span>View Pricing</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Torn Paper Divider (Dark to Kraft) -->
  <div class="torn-divider torn-kraft-top" aria-hidden="true"></div>

  <!-- ========================================================================
       2. OVERVIEW, LOCAL IMPACT & DELIVERABLES (KRAFT PAPER SECTION)
       ======================================================================== -->
  <section class="kraft-disciplines-section">
    <div class="container">

      <!-- Split Editorial Overview & Local Focus Pinned Sheet -->
      <div class="timeline-grid" style="margin-bottom: 4.5rem;">

        <!-- Left: Overview Card on Kraft -->
        <div style="position: relative; background: #FFFDF9; border: 1px solid var(--bg-kraft-border); border-radius: 8px; padding: 2.35rem 2rem; box-shadow: 0 14px 32px rgba(80,60,40,0.10);">
          <span class="washi-tape washi-tape-top"></span>

          <div class="script-kicker" style="color: var(--accent-orange-deep); margin-bottom: 0.35rem; font-size: 1.35rem;">
            <span>01 // Service Overview</span>
          </div>
          <h2 style="font-family: var(--font-hand); font-size: 2.2rem; font-weight: 700; color: #211913; line-height: 1.12; margin-bottom: 1.1rem;">
            <?= htmlspecialchars($servicePage['overview_title']) ?>
          </h2>

          <?php foreach ($servicePage['overview_paragraphs'] as $para): ?>
            <p style="font-family: var(--font-body); color: #5C4B3A; line-height: 1.72; margin-bottom: 1rem; font-size: 0.95rem;">
              <?= htmlspecialchars($para) ?>
            </p>
          <?php endforeach; ?>
        </div>

        <!-- Right: Local Impact Pinned Sheet -->
        <div class="pinned-event-sheet" style="transform: rotate(0.9deg);">
          <img src="assets/images/doodle_pushpin.svg" alt="Pin" class="pinned-pushpin">

          <div class="script-kicker" style="color: var(--accent-orange-deep); margin-bottom: 0.25rem; font-size: 1.35rem;">
            <span>02 // Local &amp; Regional Impact</span>
          </div>
          <div class="pinned-title" style="font-size: 2rem; margin-bottom: 1rem;">
            <?= htmlspecialchars($servicePage['local_focus_title']) ?>
          </div>

          <p style="font-family: var(--font-body); color: #4A3E31; line-height: 1.65; margin-bottom: 1.35rem; font-size: 0.94rem;">
            <?= htmlspecialchars($servicePage['local_focus_text']) ?>
          </p>

          <div style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--accent-orange-deep); margin-bottom: 0.75rem;">
            Who We Serve:
          </div>
          <ul class="notepad-checklist">
            <?php foreach ($servicePage['ideal_for'] as $audience): ?>
              <li class="notepad-item" style="font-size: 1.12rem; align-items: flex-start;">
                <i class="fa-solid fa-check" style="margin-top: 6px; flex-shrink: 0;"></i>
                <span><?= htmlspecialchars($audience) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

      </div>

      <!-- 03 // Core Deliverables Scrapbook Grid -->
      <div class="section-head-kraft" style="margin-bottom: 2.25rem;">
        <div>
          <div class="script-kicker" style="color: var(--accent-orange-deep); margin-bottom: 0.25rem;">
            <span>03 // What We Deliver</span>
          </div>
          <h2 class="disciplines-headline">
            <span>Core Deliverables &amp; Capabilities</span>
            <img src="assets/images/doodle_arrow.svg" alt="Arrow" class="doodle-arrow-icon">
          </h2>
        </div>
        <p style="font-family: var(--font-body); font-size: 0.96rem; color: var(--text-kraft-muted); max-width: 420px;">
          Every deliverable is handcrafted cleanly without template bloat, engineered for speed and real conversions.
        </p>
      </div>

      <div class="scrapbook-cards-grid">
        <?php foreach ($servicePage['deliverables'] as $idx => $item): ?>
          <div class="srv-scrap-card" style="position: relative; background: #FFFDF9; border: 1px solid var(--bg-kraft-border); border-radius: 8px; padding: 1.85rem 1.65rem; box-shadow: 0 12px 28px rgba(80,60,40,0.10); transform: rotate(<?= ($idx % 2 === 0) ? '-0.6deg' : '0.6deg' ?>); transition: transform 0.25s ease, box-shadow 0.25s ease;">
            <span class="washi-tape washi-tape-top" style="width: 72px; height: 22px; top: -11px;"></span>

            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
              <div class="discipline-icon-box" style="margin-bottom: 0;">
                <i class="<?= htmlspecialchars($item['icon']) ?>"></i>
              </div>
              <span style="font-family: var(--font-mono); font-size: 0.72rem; font-weight: 700; background: #F4E8D3; color: var(--accent-orange-deep); padding: 0.25rem 0.65rem; border-radius: 4px; border: 1px dashed rgba(160,120,70,0.4);">
                0<?= $idx + 1 ?>
              </span>
            </div>

            <h3 style="font-family: var(--font-hand); font-size: 1.65rem; font-weight: 700; color: #211913; line-height: 1.15; margin-bottom: 0.5rem;">
              <?= htmlspecialchars($item['title']) ?>
            </h3>
            <p style="font-family: var(--font-body); font-size: 0.9rem; color: #5C4B3A; line-height: 1.58;">
              <?= htmlspecialchars($item['desc']) ?>
            </p>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- Torn Paper Divider (Kraft to Dark) -->
  <div class="torn-divider torn-kraft-bottom" aria-hidden="true"></div>

  <!-- ========================================================================
       3. RELATED POLAROID CASE STUDIES & FAQS (DARK / STUDIO SECTION)
       ======================================================================== -->
  <section class="polaroids-showcase-section">
    <div class="container">

      <!-- 04 // Related Work -->
      <div class="specials-head-row" style="margin-bottom: 3rem;">
        <div class="specials-title-wrap">
          <div class="script-kicker">
            <span>04 // Proven Track Record</span>
          </div>
          <div class="specials-main-title">
            <span>Recent <?= htmlspecialchars($servicePage['title']) ?> Work</span>
            <img src="assets/images/doodle_crown.svg" alt="Crown" class="doodle-crown-icon">
          </div>
          <p class="specials-sub-title">
            Click any pinned Polaroid below to inspect its blueprint, deliverables, and live deployment.
          </p>
        </div>

        <a href="works.php" class="btn-craft-outline">
          <span>View All 20+ Builds</span>
          <i class="fa-solid fa-arrow-right" style="font-size: 0.75rem; margin-left: 4px;"></i>
        </a>
      </div>

      <div class="polaroids-grid" style="margin-bottom: 4.5rem;">
        <?php foreach ($relatedProjects as $idx => $proj): ?>
          <div class="polaroid-card" data-project-open="<?= htmlspecialchars($proj['id']) ?>" id="projCard_<?= htmlspecialchars($proj['id']) ?>">
            <span class="washi-tape washi-tape-top"></span>

            <div class="polaroid-photo-frame">
              <img src="<?= htmlspecialchars($proj['image']) ?>?v=<?= file_exists($proj['image']) ? filemtime($proj['image']) : time() ?>" alt="<?= htmlspecialchars($proj['title']) ?>" loading="lazy">
              <span class="polaroid-badge"><?= htmlspecialchars($proj['category_label'] ?? 'Solution') ?></span>
              <span class="polaroid-stamp">PRJ // <?= sprintf('%02d', $idx + 1) ?></span>
            </div>

            <div class="polaroid-chin">
              <span class="polaroid-client"><?= htmlspecialchars($proj['client'] ?? 'Client Confidential') ?></span>
              <h3 class="polaroid-title"><?= htmlspecialchars($proj['title']) ?></h3>
              <p class="polaroid-desc"><?= htmlspecialchars($proj['description']) ?></p>

              <?php if (!empty($proj['tags'])): ?>
                <div class="polaroid-tags">
                  <?php foreach (array_slice($proj['tags'], 0, 3) as $tag): ?>
                    <span class="polaroid-tag"><?= htmlspecialchars($tag) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <div class="polaroid-actions">
                <button type="button" class="btn-open-case" data-project-open="<?= htmlspecialchars($proj['id']) ?>">
                  <span>Inspect Blueprint</span>
                  <i class="fa-solid fa-arrow-right" style="font-size: 0.8rem; margin-left: 4px;"></i>
                </button>

                <?php if (!empty($proj['live']) && $proj['live'] !== '#'): ?>
                  <a href="<?= htmlspecialchars($proj['live']) ?>" target="_blank" rel="noopener noreferrer" class="btn-live-circle" title="Open Live Site" aria-label="Open Live Site" onclick="event.stopPropagation();">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- 05 // Frequently Asked Questions -->
      <?php if (!empty($servicePage['faqs'])): ?>
        <div style="margin-bottom: 4rem;">
          <div class="script-kicker" style="margin-bottom: 0.35rem;">
            <span>05 // Frequently Asked Questions</span>
          </div>
          <h2 style="font-family: var(--font-hand); font-size: clamp(2.1rem, 4vw, 3rem); font-weight: 700; color: var(--text-light); margin-bottom: 2rem;">
            Common Questions About <?= htmlspecialchars($servicePage['title']) ?>
          </h2>

          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 310px), 1fr)); gap: 1.5rem;">
            <?php foreach ($servicePage['faqs'] as $faq): ?>
              <div class="spotlight-dark-card" style="background: var(--bg-dark-card); border: 1px solid var(--bg-dark-border); border-radius: 10px; padding: 1.85rem; box-shadow: 0 10px 26px rgba(0,0,0,0.22);">
                <h3 style="font-family: var(--font-hand); font-size: 1.5rem; font-weight: 700; margin-bottom: 0.65rem; color: var(--accent-orange); line-height: 1.2;">
                  <?= htmlspecialchars($faq['q']) ?>
                </h3>
                <p style="font-family: var(--font-body); color: var(--text-muted); font-size: 0.92rem; line-height: 1.65;">
                  <?= htmlspecialchars($faq['a']) ?>
                </p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <!-- Internal Links Directory -->
      <div class="spotlight-dark-card" style="background: var(--bg-dark-card); border: 1px dashed rgba(232,141,56,0.4); border-radius: 10px; padding: 2rem;">
        <h3 style="font-family: var(--font-hand); font-size: 1.65rem; font-weight: 700; margin-bottom: 1rem; color: var(--text-light);">
          Explore All Specialized Services at Blue Hour Creative Studios
        </h3>
        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
          <a href="/website-development/" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">Website Development</a>
          <a href="/ecommerce-development/" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">E-Commerce Development</a>
          <a href="/social-media-management/" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">Social Media Management</a>
          <a href="/branding-design/" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">Branding &amp; Visual Identity</a>
          <a href="/seo-digital-marketing/" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">SEO &amp; Digital Marketing</a>
          <a href="services.php#service_qr_food_ordering" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">QR Food Ordering</a>
          <a href="services.php#service_clinic_automation" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">Clinic Automation</a>
          <a href="services.php#service_ai_automation" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">AI Pipelines</a>
          <a href="services.php#service_erp_systems" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">ERP Systems</a>
          <a href="works.php" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">Portfolio</a>
          <a href="pricing.php" class="btn-craft-outline" style="padding: 0.45rem 1.05rem; font-size: 0.85rem;">Pricing</a>
        </div>
      </div>

    </div>
  </section>

  <!-- Torn Paper Divider (Dark to Kraft) -->
  <div class="torn-divider torn-kraft-top" aria-hidden="true"></div>

  <!-- ========================================================================
       4. CTA BANNER (KRAFT SECTION)
       ======================================================================== -->
  <section class="reserve-table-section">
    <div class="container">
      <div class="reserve-table-card">
        <span class="washi-tape washi-tape-top"></span>
        <div class="reserve-copy">
          <div class="script-kicker" style="color: var(--accent-orange-deep); margin-bottom: 0.35rem;">
            <span>Start Your Project</span>
            <img src="assets/images/doodle_crown.svg" alt="Crown" class="doodle-crown-icon" style="width: 28px; height: 22px;">
          </div>
          <h2>Ready to Elevate Your Brand with <?= htmlspecialchars($servicePage['title']) ?>?</h2>
          <p>
            Speak directly with our founders in Guwahati &amp; New Delhi. Call or WhatsApp <strong>+91 7002201534</strong> or submit your project brief online.
          </p>
        </div>
        <div class="reserve-actions">
          <a href="https://wa.me/917002201534?text=<?= rawurlencode('Hi Blue Hour Creative Studios, I would like to discuss ' . $servicePage['title']) ?>"
             target="_blank" rel="noopener noreferrer" class="btn-craft-outline" style="color: #2B2118; border-color: rgba(90,70,50,0.45);">
            <i class="fa-brands fa-whatsapp" style="color: #25d366; font-size: 1.15rem;"></i>
            <span>WhatsApp Instant Desk</span>
          </a>
          <a href="contact.php?service=<?= urlencode($servicePage['title']) ?>" class="btn-orange-solid">
            <span>Contact Us Today</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Torn Paper Divider (Kraft to Dark) -->
  <div class="torn-divider torn-dark-top" aria-hidden="true"></div>

<?php require_once __DIR__ . '/footer.php'; ?>
