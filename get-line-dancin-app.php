<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Get Line Dancin' – iOS App & Web Ecosystem | Adam Gumm</title>
  <meta name="description" content="Get Line Dancin': A full-stack iOS app and Laravel web platform for the line dancing community. Events, Shazam song ID, dance games, merchandise, venue advertising, and premium subscriptions.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root{ --night-1:#0f1327; --night-2:#1b2040; --dawn-1:#c8d7ff; --accent:#8b5cf6; --soft:#f8fafc; }
    body{ background: radial-gradient(1400px 500px at 70% -10%, var(--dawn-1), var(--night-2) 50%, var(--night-1) 100%); color:#e9eefc; min-height: 100vh; }
    .hero{ position:relative; padding: 9rem 0 6rem; overflow:hidden; }
    .hero h1 span{ color:var(--accent) }
    .app-card{ background: rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.09); border-radius:1.25rem; box-shadow: 0 20px 60px rgba(0,0,0,.35); }
    .app-icon{ width:72px; height:72px; border-radius:20px; object-fit:cover; }
    .section{ padding: 6rem 0; }
    .muted{ color:#cdd7ff; opacity:.9 }
    .feature-icon{ width:56px; height:56px; border-radius:14px; display:grid; place-items:center; background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.12); }
    .stack-badge{ background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.12); color:#cfe3ff; font-size: 0.75rem; }
    .revenue-badge{ background:rgba(139,92,246,.15); border:1px solid rgba(139,92,246,.3); color:#d4bfff; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; }
    footer{ background: rgba(12,14,29,.6); border-top:1px solid rgba(255,255,255,.08) }
    a.text-soft{ color:#dfe9ff; } a.text-soft:hover{ color:#fff }
    .rounded-3xl{ border-radius: 1.25rem }
    .divider{ border-top: 1px solid rgba(255,255,255,.08); margin: 4rem 0; }
  </style>
</head>
<body>
  <header class="hero" id="top">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <div class="app-card p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-3">
              <img src="/assets/line-dancing-icon.png" alt="Get Line Dancin' App Icon" class="app-icon">
              <div>
                <h1 class="h2 mb-1">Get Line Dancin' <span>iOS App & Web Platform</span></h1>
                <p class="mb-0 muted">A complete ecosystem for the line dancing community &mdash; discover events, learn dances, play games, shop merch, and advertise venues.</p>
              </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <span class="badge stack-badge">SwiftUI</span>
              <span class="badge stack-badge">StoreKit 2</span>
              <span class="badge stack-badge">ShazamKit</span>
              <span class="badge stack-badge">SwiftData</span>
              <span class="badge stack-badge">Laravel 12</span>
              <span class="badge stack-badge">Sanctum API</span>
              <span class="badge stack-badge">Tailwind CSS 4</span>
              <span class="badge stack-badge">Stripe</span>
              <span class="badge stack-badge">Printful</span>
              <span class="badge stack-badge">MySQL</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <a href="https://apps.apple.com/us/app/get-line-dancin/id6480319747" target="_blank" class="btn btn-primary"><i class="bi bi-apple me-2"></i>App Store</a>
              <a href="https://getlinedancing.com" target="_blank" class="btn btn-outline-light"><i class="bi bi-globe me-2"></i>getlinedancing.com</a>
              <a href="/projects/" class="btn btn-outline-light"><i class="bi bi-arrow-left me-2"></i>Back to Projects</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Overview Cards -->
  <section class="section pt-0">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="app-card p-4 h-100">
            <h4 class="h5 mb-3"><i class="bi bi-people-fill me-2" style="color:var(--accent)"></i>Who It's For</h4>
            <p class="mb-0 small muted">Line dancers discovering events and learning new dances. Venue owners promoting their nights. Advertisers reaching a niche, engaged audience.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="app-card p-4 h-100">
            <h4 class="h5 mb-3"><i class="bi bi-puzzle-fill me-2" style="color:var(--accent)"></i>Problem Solved</h4>
            <p class="mb-0 small muted">Event info was scattered across Facebook groups. No central place to find venues, learn dances, or identify songs. Dancers needed one hub for everything.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="app-card p-4 h-100">
            <h4 class="h5 mb-3"><i class="bi bi-graph-up-arrow me-2" style="color:var(--accent)"></i>Revenue Streams</h4>
            <p class="mb-0 small muted">Five monetization channels: premium subscriptions, merchandise sales, venue advertising with analytics, in-app purchases, and affiliate links.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="app-card p-4 h-100">
            <h4 class="h5 mb-3"><i class="bi bi-calendar-event me-2" style="color:var(--accent)"></i>By the Numbers</h4>
            <p class="mb-0 small muted">59 events across Ohio &amp; Michigan. 11+ dances with audio practice tracks. 3 game modes. Print-on-demand merch. Full admin CMS.</p>
          </div>
        </div>
      </div>

      <div class="divider"></div>

      <!-- iOS App Features -->
      <h2 class="h3 mb-4"><i class="bi bi-phone me-2" style="color:var(--accent)"></i>iOS App (SwiftUI)</h2>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-calendar-week text-white fs-5"></i></div>
            <h5>Event Discovery</h5>
            <p class="small muted mb-0">Browse 59 line dancing events with search, date filters, and "Near Me" location-based discovery using CoreLocation and geocoding.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-music-note-list text-white fs-5"></i></div>
            <h5>Dance Library</h5>
            <p class="small muted mb-0">Curated dances with embedded audio practice tracks, variable-speed playback (0.5x&ndash;1.5x), YouTube video lessons, and mastery level tracking.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-soundwave text-white fs-5"></i></div>
            <h5>Shazam Song ID</h5>
            <p class="small muted mb-0">Integrated ShazamKit music recognition. Identify a song playing at a venue and instantly get step sheet links from CopperKnob and tutorial videos.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-controller text-white fs-5"></i></div>
            <h5>Three Dance Games</h5>
            <p class="small muted mb-0"><strong>Dance Tap</strong> (memory sequences), <strong>Speed Round</strong> (race the clock), <strong>Dance Quiz</strong> (trivia). All powered by parsed CopperKnob step sheet data.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-bag-heart text-white fs-5"></i></div>
            <h5>Merch Store</h5>
            <p class="small muted mb-0">Browse and purchase line-dance-themed merchandise. Full cart system with Stripe payment processing and Printful print-on-demand fulfillment.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-star-fill text-white fs-5"></i></div>
            <h5>Premium Subscription</h5>
            <p class="small muted mb-0">StoreKit 2 auto-renewable subscription. Unlocks unlimited game lives and ad-free experience. Status synced to Laravel backend via Sanctum API.</p>
          </div>
        </div>
      </div>

      <div class="divider"></div>

      <!-- Web Platform -->
      <h2 class="h3 mb-4"><i class="bi bi-globe me-2" style="color:var(--accent)"></i>Web Platform (Laravel 12)</h2>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-shield-lock text-white fs-5"></i></div>
            <h5>Auth &amp; Sanctum API</h5>
            <p class="small muted mb-0">User registration and login with Laravel Sanctum token-based auth for the mobile app. Role system: admin, advertiser, standard user.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-pencil-square text-white fs-5"></i></div>
            <h5>Admin CMS</h5>
            <p class="small muted mb-0">Full CRUD management for dances (with AI step sheet parsing), merchandise products (with image uploads), advertiser approvals, and ad moderation.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-megaphone text-white fs-5"></i></div>
            <h5>Venue Advertising</h5>
            <p class="small muted mb-0">Advertisers apply, get approved, and submit ads via API. Ads display in the iOS app with impression and tap analytics tracked per device.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-credit-card text-white fs-5"></i></div>
            <h5>Stripe + Printful Checkout</h5>
            <p class="small muted mb-0">Server-side Stripe PaymentIntent creation with webhook handling. Confirmed orders auto-submit to Printful for print-on-demand fulfillment and shipping.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-robot text-white fs-5"></i></div>
            <h5>AI Step Sheet Parser</h5>
            <p class="small muted mb-0">PHP API that scrapes CopperKnob step sheets and converts choreography notation into structured game data for all three in-app game modes.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <div class="feature-icon mb-3"><i class="bi bi-bar-chart-line text-white fs-5"></i></div>
            <h5>Order &amp; Ad Analytics</h5>
            <p class="small muted mb-0">Admin dashboards for order lifecycle tracking (pending through delivered) and advertisement performance metrics with click-through rate calculations.</p>
          </div>
        </div>
      </div>

      <div class="divider"></div>

      <!-- Monetization -->
      <h2 class="h3 mb-4"><i class="bi bi-cash-stack me-2" style="color:var(--accent)"></i>Five Revenue Channels</h2>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <span class="badge revenue-badge mb-2">Recurring</span>
            <h5>Premium Subscriptions</h5>
            <p class="small muted mb-0">Monthly auto-renewable subscription via StoreKit 2. Unlimited game lives and ad-free experience.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <span class="badge revenue-badge mb-2">Transactional</span>
            <h5>Merchandise Sales</h5>
            <p class="small muted mb-0">Print-on-demand merch via Printful. Zero inventory risk. Stripe handles payments, Printful handles printing and shipping.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <span class="badge revenue-badge mb-2">Recurring</span>
            <h5>Venue Advertising</h5>
            <p class="small muted mb-0">Venues and promoters pay to feature ads in the app. Self-serve submission with admin approval and performance analytics.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <span class="badge revenue-badge mb-2">Consumable</span>
            <h5>In-App Purchases</h5>
            <p class="small muted mb-0">Game lives packs for non-subscribers. StoreKit managed consumable IAP with transaction restoration support.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="app-card p-4 h-100">
            <span class="badge revenue-badge mb-2">Passive</span>
            <h5>Affiliate Links</h5>
            <p class="small muted mb-0">Apple Music and Amazon affiliate links from Shazam song results and dance gear recommendations.</p>
          </div>
        </div>
      </div>

      <div class="divider"></div>

      <!-- Architecture -->
      <div class="row">
        <div class="col-lg-8">
          <div class="app-card p-4 p-md-5">
            <h3 class="h4 mb-3">Architecture Highlights</h3>
            <ul class="muted mb-0">
              <li class="mb-2"><strong>iOS:</strong> SwiftUI with MVVM, SwiftData persistence, StoreKit 2 subscriptions, ShazamKit, CoreLocation, Firebase push notifications.</li>
              <li class="mb-2"><strong>Backend:</strong> Laravel 12 with strict-type PHP, service layer pattern, DTOs, FormRequests, JsonResources, and comprehensive feature tests.</li>
              <li class="mb-2"><strong>API:</strong> RESTful JSON API secured with Laravel Sanctum token auth. Rate-limited public endpoints. Role-based access control.</li>
              <li class="mb-2"><strong>Payments:</strong> Server-side Stripe PaymentIntent with webhook verification. Printful API integration for automated fulfillment.</li>
              <li class="mb-2"><strong>Admin CMS:</strong> Full CRUD for dances, merch, advertisers, advertisements, and orders. Tailwind CSS 4 with Vite bundling.</li>
              <li><strong>Coding Standards:</strong> Verbose Objective-C naming conventions, constructor property promotion, PHP enums for all status fields, zero <code>$guarded</code> usage.</li>
            </ul>
            <p class="mt-3 mb-0 muted small">Year: 2024&ndash;2026 &nbsp;|&nbsp; Status: Active &amp; Published</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <footer class="py-4 mt-5">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
      <div class="small text-muted">&copy; <?php echo date('Y'); ?> Adam Gumm</div>
      <div class="d-flex gap-3">
        <a href="https://apps.apple.com/us/app/get-line-dancin/id6480319747" target="_blank" class="text-soft small"><i class="bi bi-apple me-1"></i>App Store</a>
        <a href="https://getlinedancing.com" target="_blank" class="text-soft small"><i class="bi bi-globe me-1"></i>Website</a>
        <a href="/projects/" class="btn btn-link text-soft">Back to Projects</a>
      </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
