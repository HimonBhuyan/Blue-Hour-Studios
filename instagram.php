<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Instagram Studio Journal (@bluehourcreative.studio)';
$pageDesc = 'Follow @bluehourcreative.studio on Instagram and watch our official studio reel — creative digital marketing, social media management, and strategy.';
$activePage = 'instagram';

$instaUrl = $agency['socials']['instagram'] ?? 'https://www.instagram.com/bluehourcreative.studio/';
$reelUrl = 'https://www.instagram.com/reel/DffIXWVzvp2/?utm_source=ig_web_copy_link&evlk=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==';

require_once __DIR__ . '/includes/header.php';
?>

  <!-- ========================================================================
       1. INSTAGRAM HERO HEADER (ROOT BARREL SCRAPBOOK STYLE)
       ======================================================================== -->
  <section style="padding: 4.5rem 0 3.5rem; position: relative; z-index: 2;">
    <div class="container">
      <div style="max-width: 820px;">
        <div class="script-kicker" style="font-size: 1.45rem; margin-bottom: 0.4rem;">
          <a href="index.php" style="color: var(--text-muted);">Home</a>
          <span style="color: var(--accent-orange);">&bull;</span>
          <span>@bluehourcreative.studio</span>
        </div>

        <h1 style="font-family: var(--font-hand); font-size: clamp(3rem, 5.5vw, 4.5rem); font-weight: 700; color: #FFFDF9; line-height: 1.06; margin-bottom: 1rem;">
          Blue Hour on <span class="script-highlight">Instagram.</span>
          <img src="assets/images/doodle_crown.svg" alt="Crown" class="doodle-crown-icon" style="margin-left: 8px;">
        </h1>

        <p style="font-family: var(--font-body); font-size: 1.08rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 2rem;">
          Elevating brands through creative digital marketing, social media management, cinematic reels, and behind-the-scenes software &amp; AI builds.
        </p>

        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
          <a href="<?= htmlspecialchars($reelUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-orange-solid">
            <i class="fa-solid fa-play"></i>
            <span>Watch Official Reel</span>
          </a>
          <a href="<?= htmlspecialchars($instaUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-craft-outline">
            <i class="fa-brands fa-instagram" style="color: var(--accent-orange);"></i>
            <span>Follow @bluehourcreative.studio</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Torn Paper Divider (Dark to Kraft) -->
  <div class="torn-divider torn-kraft-top" aria-hidden="true"></div>

  <!-- ========================================================================
       2. PINNED INSTAGRAM PROFILE DOSSIER (KRAFT PAPER SECTION)
       ======================================================================== -->
  <section class="kraft-disciplines-section">
    <div class="container">

      <div class="insta-profile-banner" style="background: #FFFDF9; margin-bottom: 1rem;">
        <span class="washi-tape washi-tape-top"></span>
        <img src="assets/images/doodle_pushpin.svg" alt="" class="pinned-pushpin" style="top: -12px; right: 24px;" aria-hidden="true">

        <div class="insta-profile-left">
          <div class="insta-avatar-ring" style="width: 96px; height: 96px;">
            <div class="insta-avatar-inner">
              <img src="assets/images/blue_hour_symbol.png" alt="Blue Hour Creative Studio">
            </div>
          </div>

          <div>
            <div style="display: flex; align-items: center; gap: 0.7rem; flex-wrap: wrap; margin-bottom: 0.35rem;">
              <h2 style="font-family: var(--font-display); font-size: 1.55rem; font-weight: 700; color: #211913; margin: 0;">bluehourcreative.studio</h2>
              <span class="polaroid-tag" style="background: var(--accent-orange); color: #FFFDF9; border: none;">DIGITAL CREATOR</span>
            </div>
            <p style="font-family: var(--font-body); font-size: 0.96rem; font-weight: 700; color: #2B2118; margin-bottom: 0.35rem;">
              Blue Hour Creative Studio
            </p>
            <p style="font-family: var(--font-body); font-size: 0.92rem; color: #5C4B3A; max-width: 600px; line-height: 1.55; margin-bottom: 0.65rem;">
              ✨ Elevating brands through creative digital marketing &amp; strategy<br>
              📈 Social Media Management &bull; Content Strategy &bull; Growth &amp; Bespoke Code
            </p>
            <a href="https://theblue-hour-studios.vercel.app" target="_blank" rel="noopener noreferrer" style="font-family: var(--font-mono); font-size: 0.78rem; color: var(--accent-orange-deep); font-weight: 600;">
              <i class="fa-solid fa-link" style="margin-right: 4px;"></i> theblue-hour-studios.vercel.app
            </a>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.65rem; min-width: 210px;">
          <a href="<?= htmlspecialchars($instaUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-orange-solid" style="justify-content: center;">
            <i class="fa-brands fa-instagram"></i>
            <span>Open Instagram Profile</span>
          </a>
          <a href="https://wa.me/918473891457?text=Hi%20Blue%20Hour%20Creative%20Studio,%20I%20saw%20your%20Instagram%20and%20would%20like%20to%20discuss%20a%20project" target="_blank" rel="noopener noreferrer" class="btn-craft-outline" style="color: #2B2118; border-color: rgba(90,70,50,0.4); justify-content: center;">
            <i class="fa-brands fa-whatsapp" style="color: #25d366;"></i>
            <span>DM / WhatsApp Growth Desk</span>
          </a>
        </div>
      </div>

    </div>
  </section>

  <!-- Torn Paper Divider (Kraft to Dark) -->
  <div class="torn-divider torn-kraft-bottom" aria-hidden="true"></div>

  <!-- ========================================================================
       3. OFFICIAL INSTAGRAM FEED REEL (DARK SECTION — 1 REAL POST)
       ======================================================================== -->
  <section class="polaroids-showcase-section">
    <div class="container">

      <div class="specials-head-row" style="margin-bottom: 3rem;">
        <div class="specials-title-wrap">
          <div class="script-kicker">
            <i class="fa-brands fa-instagram"></i>
            <span>Official Feed &bull; 1 Reel Live</span>
          </div>
          <div class="specials-main-title">
            <span>Featured Studio Reel</span>
            <img src="assets/images/doodle_crown.svg" alt="Crown" class="doodle-crown-icon">
          </div>
          <p class="specials-sub-title">
            Click our pinned <span class="circled-text">Reel</span> below to watch directly on Instagram.
          </p>
        </div>

        <a href="<?= htmlspecialchars($instaUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-craft-outline">
          <span>@bluehourcreative.studio</span>
          <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 0.75rem; margin-left: 4px;"></i>
        </a>
      </div>

      <div class="insta-spotlight-grid">
        <a href="<?= htmlspecialchars($reelUrl) ?>" target="_blank" rel="noopener noreferrer" class="insta-polaroid-card">
          <span class="washi-tape washi-tape-top" style="width: 64px; height: 20px; top: -10px;"></span>

          <div class="insta-photo-frame">
            <img src="assets/images/insta_studio_post.jpg" alt="Blue Hour Creative Studios Official Reel" loading="lazy">
            <span class="insta-type-badge"><i class="fa-solid fa-clapperboard"></i> PINNED REEL</span>
            <div class="insta-play-overlay">
              <span class="insta-play-circle"><i class="fa-solid fa-play"></i></span>
            </div>
          </div>

          <div class="insta-chin">
            <div class="insta-caption-title">Blue Hour. Creative Studios — Official Reel</div>
            <p style="font-family: var(--font-body); font-size: 0.84rem; color: #4A3E31; line-height: 1.45; margin-bottom: 0.65rem;">
              Elevating brands through creative digital marketing, custom code architecture, and high-ROAS content strategy.
            </p>
            <div class="insta-caption-meta">
              <span>@bluehourcreative.studio</span>
              <span style="color: var(--accent-orange-deep); font-weight: 700;">Watch Reel &rarr;</span>
            </div>
          </div>
        </a>

        <div class="pinned-event-sheet" style="transform: rotate(0.9deg);">
          <img src="assets/images/doodle_pushpin.svg" alt="" class="pinned-pushpin" aria-hidden="true">

          <div class="script-kicker" style="color: var(--accent-orange-deep); margin-bottom: 0.35rem; font-size: 1.4rem;">
            <i class="fa-solid fa-film"></i>
            <span>Reel Spotlight &bull; Official Drop</span>
          </div>

          <div class="pinned-title">Now Playing on @bluehourcreative.studio</div>

          <p style="font-family: var(--font-body); font-size: 0.98rem; color: #3D2F22; line-height: 1.65; margin-bottom: 1.5rem;">
            This is our flagship introductory reel on Instagram showcasing Blue Hour Creative Studio's visual identity and mission: bridging deep engineering with creative digital marketing.
          </p>

          <ul class="notepad-checklist" style="margin-bottom: 1.75rem;">
            <li class="notepad-item" style="font-size: 1.18rem;"><i class="fa-solid fa-check"></i> Social Media Management &amp; Strategy</li>
            <li class="notepad-item" style="font-size: 1.18rem;"><i class="fa-solid fa-check"></i> High-Converting D2C Websites &amp; Apps</li>
            <li class="notepad-item" style="font-size: 1.18rem;"><i class="fa-solid fa-check"></i> QR Food Ordering, Clinic &amp; AI Pipelines</li>
          </ul>

          <div style="display: flex; gap: 0.9rem; flex-wrap: wrap;">
            <a href="<?= htmlspecialchars($reelUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-orange-solid">
              <i class="fa-solid fa-play"></i>
              <span>Watch Reel Now</span>
            </a>
            <a href="<?= htmlspecialchars($instaUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-craft-outline" style="color: #2B2118; border-color: rgba(90,70,50,0.45);">
              <i class="fa-brands fa-instagram" style="color: var(--accent-orange-deep);"></i>
              <span>Follow for More Drops</span>
            </a>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Torn Paper Divider (Dark to Kraft) -->
  <div class="torn-divider torn-kraft-top" aria-hidden="true"></div>

  <!-- ========================================================================
       4. SOCIAL GROWTH CTA (KRAFT SECTION)
       ======================================================================== -->
  <section class="reserve-table-section">
    <div class="container">
      <div class="reserve-table-card">
        <span class="washi-tape washi-tape-top"></span>
        <div class="reserve-copy">
          <div class="script-kicker" style="color: var(--accent-orange-deep); margin-bottom: 0.35rem;">
            <span>Content, Reels &amp; Performance Ads</span>
            <img src="assets/images/doodle_crown.svg" alt="Crown" class="doodle-crown-icon" style="width: 28px; height: 22px;">
          </div>
          <h2>Want Your Brand Feed Looking Iconic?</h2>
          <p>
            From full Instagram management and cinematic reel production to high-ROAS Meta ad funnels &mdash; partner with our creative team today.
          </p>
        </div>
        <div class="reserve-actions">
          <a href="<?= htmlspecialchars($instaUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-orange-solid">
            <i class="fa-brands fa-instagram"></i>
            <span>Message Us on Instagram</span>
          </a>
          <a href="pricing.php" class="btn-craft-outline" style="color: #2B2118; border-color: rgba(90,70,50,0.45);">
            <span>View Retainer Packages</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Torn Paper Divider (Kraft to Dark) -->
  <div class="torn-divider torn-dark-top" aria-hidden="true"></div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
