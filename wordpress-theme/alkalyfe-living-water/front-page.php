<?php
/**
 * Front Page Template — AlkaLyfe Sunlit Coastal Home
 *
 * @package AlkaLyfe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main>
    <!-- ACT 1: SUNLIT SEA-WATER HERO -->
    <section class="hero" id="hero">
      <div class="hero-ocean-bg" aria-hidden="true">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-ocean.webp' ) ); ?>" alt="" class="hero-ocean-img" width="1344" height="756" />
        <div class="hero-ocean-wash"></div>
      </div>

      <canvas id="hero-canvas" class="hero-canvas" aria-hidden="true"></canvas>

      <div class="hero-stage">
        <div class="hero-meta-top">
          <span class="hero-eyebrow">9.0+ pH Alkaline Ionised Water</span>
          <span class="meta-dot" aria-hidden="true"></span>
          <span class="hero-eyebrow">Hydrogen-Rich &middot; Crafted in Manchester</span>
        </div>

        <h1 class="hero-title" aria-label="Living Hydration">
          <span class="hero-word hero-word-left" id="hero-word-left">Living</span>
          <span class="hero-word hero-word-right" id="hero-word-right"><em>Hydration</em></span>
        </h1>

        <div class="hero-bottle-wrap" id="hero-bottle-wrap">
          <div class="hero-bottle-sunburst" aria-hidden="true"></div>
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/real-500ml-tight.webp' ) ); ?>" alt="AlkaLyfe 9.0+ pH Hydrogen-Rich Alkaline Ionised Water 500ml bottle" class="hero-bottle-img" id="hero-bottle-img" width="341" height="1148" />
          <div class="hero-bottle-ripple" aria-hidden="true"></div>
        </div>

        <div class="hero-bottom-bar">
          <div class="hero-tagline">
            <p>Keep Hydrated. Stay Alkaline. Drink AlkaLyfe.</p>
            <span class="hero-subnote">Hydrogen-rich &middot; Zero additives &middot; Fluoride &amp; heavy-metal free &middot; Bottled to order</span>
          </div>

          <div class="hero-cta-group">
            <a href="#editions" class="btn-primary">Shop Editions</a>
            <button type="button" class="btn-glass-light" id="replay-drop-btn" aria-label="Replay water drop splash">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
              </svg>
              <span>Replay Drop</span>
            </button>
          </div>
        </div>
      </div>

      <div class="hero-wave-divider" aria-hidden="true">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
          <path class="wave-back" d="M0,48 C240,104 480,10 760,56 C1040,102 1260,30 1440,58 L1440,110 L0,110 Z" />
          <path class="wave-front" d="M0,66 C280,16 560,106 880,58 C1140,18 1310,74 1440,62 L1440,110 L0,110 Z" />
        </svg>
      </div>
    </section>

    <!-- ACT 2: SUBSCRIBE-FIRST EDITIONS + MULTI-PACK SELECTOR -->
    <section class="editions-section" id="editions">
      <div class="drop-conduit" id="drop-conduit" aria-hidden="true">
        <svg class="conduit-svg" viewBox="0 0 1000 170" preserveAspectRatio="none">
          <path class="conduit-track" d="M500 0 L500 50 C500 92 260 84 260 128 L260 170" />
          <path class="conduit-track" d="M500 0 L500 50 C500 92 740 84 740 128 L740 170" />
          <path class="conduit-fill" id="conduit-left" d="M500 0 L500 50 C500 92 260 84 260 128 L260 170" />
          <path class="conduit-fill" id="conduit-right" d="M500 0 L500 50 C500 92 740 84 740 128 L740 170" />
          <circle class="conduit-drop" id="drop-left" r="6" cx="500" cy="0" />
          <circle class="conduit-drop" id="drop-right" r="6" cx="500" cy="0" />
        </svg>
      </div>

      <div class="container">
        <div class="section-header centered-header reveal-up">
          <span class="eyebrow">The Way of Life &middot; Shop Editions</span>
          <h2 class="display-heading">Two Pure Formats. <em>From &pound;0.87 a Bottle.</em></h2>
          <p class="section-lead">
            Pure, clean taste you can enjoy any time of the day. Every case of AlkaLyfe is bottled, packed, and delivered to order — preserving molecular hydrogen and a smooth 9.0+ alkaline finish.
          </p>
        </div>

        <div class="editions-grid">
          <!-- SKU 1: 24 x 500ml -->
          <article class="edition-card" id="card-500ml" data-sku="500ml">
            <div class="edition-visual edition-visual-500">
              <span class="edition-tag">24 &times; 500ml &middot; 12 Litres</span>
              <div class="water-stage-glow" aria-hidden="true"></div>
              <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/real-500ml-tight.webp' ) ); ?>" alt="AlkaLyfe Alkaline Ionised Water 24 x 500ml bottle" class="edition-bottle-img bottle-tall" loading="lazy" width="341" height="1148" />
              <div class="bottle-water-ring" aria-hidden="true"></div>
              <div class="edition-specs-bar">
                <span>pH 9.0+ Alkaline</span>
                <span>Hydrogen Rich</span>
                <span>Zero Additives</span>
              </div>
            </div>

            <div class="edition-body">
              <div class="edition-title-row">
                <div>
                  <h3 class="edition-name">The 500ml Case</h3>
                  <p class="edition-subtitle">Daily Performance &amp; Training &middot; 24 Bottles</p>
                </div>
                <div class="edition-price-display">
                  <span class="price-amount" data-price-display="500ml">&pound;21.99</span>
                  <span class="price-caption" data-price-caption="500ml">&pound;0.92/bottle &middot; Free UK delivery</span>
                </div>
              </div>

              <p class="edition-desc">
                Ultra-pure, hydrogen-rich ionised water at pH 9.0+. Heavy-metal, fluoride, and chlorine free with zero additives — hydration that supports your energy, focus, and recovery.
              </p>

              <div class="purchase-mode-toggle" role="tablist" aria-label="Purchase option for 500ml case">
                <button type="button" class="mode-btn is-active" data-sku="500ml" data-mode="subscribe" role="tab" aria-selected="true">
                  <span>Subscribe <em>Free Delivery</em></span>
                  <strong>&pound;21.99</strong>
                </button>
                <button type="button" class="mode-btn" data-sku="500ml" data-mode="onetime" role="tab" aria-selected="false">
                  <span>One-Time</span>
                  <strong>&pound;23.99</strong>
                </button>
              </div>

              <div class="pack-qty-row" aria-label="Select number of 500ml cases">
                <button type="button" class="pack-qty-btn is-active" data-sku="500ml" data-cases="1">1 Case<small>24 bottles</small></button>
                <button type="button" class="pack-qty-btn" data-sku="500ml" data-cases="2">2 Cases<small>48 · Free local</small></button>
                <button type="button" class="pack-qty-btn" data-sku="500ml" data-cases="3">3 Cases<small>72 bottles</small></button>
              </div>

              <div class="frequency-wrap" data-freq-wrap="500ml">
                <label class="freq-label" for="freq-500ml">Delivery Schedule</label>
                <select id="freq-500ml" class="freq-select" data-freq-select="500ml">
                  <option value="Every week">Every week</option>
                  <option value="Every 2 weeks" selected>Every 2 weeks</option>
                  <option value="Every 3 weeks">Every 3 weeks</option>
                  <option value="Every month">Every month</option>
                </select>
              </div>

              <button type="button" class="btn-add-case" data-add-sku="500ml">
                <span>Subscribe 1 &times; 500ml Case (&pound;21.99)</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="M5 12h14M13 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </article>

          <!-- SKU 2: 24 x 250ml -->
          <article class="edition-card" id="card-250ml" data-sku="250ml">
            <div class="edition-visual edition-visual-250">
              <span class="edition-tag">24 &times; 250ml &middot; 6 Litres</span>
              <div class="water-stage-glow" aria-hidden="true"></div>
              <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/real-250ml-tight.webp' ) ); ?>" alt="AlkaLyfe Alkaline Ionised Water 24 x 250ml compact bottle" class="edition-bottle-img bottle-compact" loading="lazy" width="534" height="1074" />
              <div class="bottle-water-ring" aria-hidden="true"></div>
              <div class="edition-specs-bar">
                <span>pH 9.0+ Alkaline</span>
                <span>Hydrogen Rich</span>
                <span>Compact 250ml</span>
              </div>
            </div>

            <div class="edition-body">
              <div class="edition-title-row">
                <div>
                  <h3 class="edition-name">The 250ml Case</h3>
                  <p class="edition-subtitle">On-The-Go, Studio &amp; Hospitality &middot; 24 Bottles</p>
                </div>
                <div class="edition-price-display">
                  <span class="price-amount" data-price-display="250ml">&pound;20.99</span>
                  <span class="price-caption" data-price-caption="250ml">&pound;0.87/bottle &middot; Free UK delivery</span>
                </div>
              </div>

              <p class="edition-desc">
                AlkaLyfe Hydrogen-Rich Ionised Water pH 9.0+ in a compact grab-and-go bottle. Ideal for commutes, children, gym bags, studios, and hospitality tables.
              </p>

              <div class="purchase-mode-toggle" role="tablist" aria-label="Purchase option for 250ml case">
                <button type="button" class="mode-btn is-active" data-sku="250ml" data-mode="subscribe" role="tab" aria-selected="true">
                  <span>Subscribe <em>Free Delivery</em></span>
                  <strong>&pound;20.99</strong>
                </button>
                <button type="button" class="mode-btn" data-sku="250ml" data-mode="onetime" role="tab" aria-selected="false">
                  <span>One-Time</span>
                  <strong>&pound;22.99</strong>
                </button>
              </div>

              <div class="pack-qty-row" aria-label="Select number of 250ml cases">
                <button type="button" class="pack-qty-btn is-active" data-sku="250ml" data-cases="1">1 Case<small>24 bottles</small></button>
                <button type="button" class="pack-qty-btn" data-sku="250ml" data-cases="2">2 Cases<small>48 · Free local</small></button>
                <button type="button" class="pack-qty-btn" data-sku="250ml" data-cases="3">3 Cases<small>72 bottles</small></button>
              </div>

              <div class="frequency-wrap" data-freq-wrap="250ml">
                <label class="freq-label" for="freq-250ml">Delivery Schedule</label>
                <select id="freq-250ml" class="freq-select" data-freq-select="250ml">
                  <option value="Every week">Every week</option>
                  <option value="Every 2 weeks" selected>Every 2 weeks</option>
                  <option value="Every 3 weeks">Every 3 weeks</option>
                  <option value="Every month">Every month</option>
                </select>
              </div>

              <button type="button" class="btn-add-case" data-add-sku="250ml">
                <span>Subscribe 1 &times; 250ml Case (&pound;20.99)</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="M5 12h14M13 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </article>
        </div>

        <div class="ritual-banner reveal-up" id="ritual">
          <div class="ritual-copy">
            <span class="eyebrow">Now Offering Subscriptions</span>
            <h3 class="ritual-heading">Stay refreshed with each sip, <em>every day.</em></h3>
            <p>
              Save &pound;2 on every case with complimentary UK delivery on all subscriptions. Choose weekly, 2-weekly, 3-weekly, or monthly delivery and pause, skip, or edit anytime.
            </p>
          </div>
          <ul class="ritual-perks">
            <li><span class="perk-value">Save &pound;2</span><span class="perk-label">On every recurring case</span></li>
            <li><span class="perk-value">Free UK</span><span class="perk-label">Delivery on all subscriptions</span></li>
            <li><span class="perk-value">Flexible</span><span class="perk-label">Pause, skip, or edit anytime</span></li>
          </ul>
          <div class="ritual-actions">
            <button type="button" class="btn-primary" data-quick-sub="500ml">Subscribe 500ml &middot; &pound;21.99</button>
            <a href="<?php echo esc_url( home_url( '/subscriptions/' ) ); ?>" class="btn-outline-ocean">See How Subscriptions Work</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ACT 2.5: WHY ALKALYFE COMPARISON TABLE (ACTIPH-BEATING DIFFERENTIATION) -->
    <section class="compare-section" id="compare">
      <div class="container">
        <div class="section-header centered-header reveal-up">
          <span class="eyebrow">The AlkaLyfe Difference</span>
          <h2 class="display-heading">Not All Alkaline Water <em>Is Created Equal.</em></h2>
          <p class="section-lead">
            Many high-pH brands add synthetic bicarbonate salts to raise pH. AlkaLyfe purifies natural water, preserves natural minerals, ionises to pH 9.0+, and enriches every bottle with molecular hydrogen.
          </p>
        </div>

        <div class="compare-table-wrap reveal-up">
          <table class="compare-table">
            <thead>
              <tr>
                <th>Hydration Standard</th>
                <th class="col-alkalyfe">AlkaLyfe (pH 9.0+)</th>
                <th>Other UK Alkaline Waters</th>
                <th>Standard Tap / Bottled</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Molecular Hydrogen-Rich (H&#8322;)</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">&#10003; Enriched with H&#8322;</span></td>
                <td><span class="check-no">&times; Not included</span></td>
                <td><span class="check-no">&times; None</span></td>
              </tr>
              <tr>
                <td><strong>Zero Additives / No Added Salts</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">&#10003; 100% Zero Additives</span></td>
                <td>Often adds bicarbonate salts</td>
                <td>May contain chlorine / fluoride</td>
              </tr>
              <tr>
                <td><strong>Consistently Ionised to pH 9.0+</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">&#10003; pH 9.0+</span></td>
                <td>pH 9+</td>
                <td>Neutral / mildly acidic (pH 6.5–7.5)</td>
              </tr>
              <tr>
                <td><strong>Fluoride, Chlorine &amp; Heavy-Metal Free</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">&#10003; Multi-step purified</span></td>
                <td>Varies by brand</td>
                <td><span class="check-no">&times; Trace residues common</span></td>
              </tr>
              <tr>
                <td><strong>Bottled &amp; Packed to Order</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">&#10003; Fresh to order</span></td>
                <td>Long-term warehouse stock</td>
                <td>Warehouse / shelf stored</td>
              </tr>
              <tr>
                <td><strong>Standard UK Tracked Delivery</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">&pound;2.50 FedEx (Free on Subs)</span></td>
                <td>Up to &pound;4.99 under &pound;25</td>
                <td>Varies</td>
              </tr>
              <tr>
                <td><strong>Sustainable Packaging</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">30% rPET &middot; 100% Recyclable</span></td>
                <td>Mixed plastic / glass</td>
                <td>Virgin plastic common</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ACT 3: DEEP OCEAN SCROLL-LIT BRAND MANIFESTO -->
    <section class="story-section" id="story">
      <div class="story-wave-top" aria-hidden="true">
        <svg viewBox="0 0 1440 90" preserveAspectRatio="none"><path d="M0,0 L1440,0 L1440,36 C1140,94 820,6 480,54 C240,86 90,42 0,28 Z" /></svg>
      </div>
      <div class="story-caustic-bg" aria-hidden="true"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nat-hydrogen.webp' ) ); ?>" alt="" loading="lazy" /></div>

      <div class="story-sticky">
        <div class="container story-container">
          <div class="story-top-row">
            <span class="eyebrow eyebrow-light">Our Way of Life</span>
            <span class="eyebrow eyebrow-light">Born in Manchester &middot; Est. 2016</span>
          </div>

          <p class="story-manifesto" id="story-manifesto">
            AlkaLyfe was born in Manchester in 2016 from a shared passion for health, athletics, and real hydration. With a pH of 9.0+, our hydrogen-rich ionised water is crafted to improve hydration efficiency, aid recovery, and fuel optimal performance every single day.
          </p>

          <div class="story-metrics">
            <div class="metric-item"><span class="metric-num">2016</span><span class="metric-desc">Founded in Greater Manchester</span></div>
            <div class="metric-item"><span class="metric-num">9.0+</span><span class="metric-desc">Smooth Ionised Alkaline pH</span></div>
            <div class="metric-item"><span class="metric-num">30%</span><span class="metric-desc">Recycled BPA-Free rPET Bottles</span></div>
            <div class="metric-item"><span class="metric-num">100%</span><span class="metric-desc">Recyclable Bottles &amp; Packaging</span></div>
          </div>
        </div>
      </div>

      <div class="story-wave-bottom" aria-hidden="true">
        <svg viewBox="0 0 1440 90" preserveAspectRatio="none"><path d="M0,52 C320,4 640,94 980,44 C1200,12 1350,48 1440,38 L1440,90 L0,90 Z" /></svg>
      </div>
    </section>

    <!-- ACT 4: FOUR LIVING STANDARDS -->
    <section class="standards-section" id="standards">
      <div class="container">
        <div class="section-header reveal-up">
          <span class="eyebrow">How We Power Up AlkaLyfe</span>
          <h2 class="display-heading">Four Standards. <em>Zero Compromise.</em></h2>
          <p class="section-lead">
            Carefully selected natural water supplies elevated through multi-step filtration and ionisation — removing contaminants while preserving essential minerals.
          </p>
        </div>

        <div class="standards-grid">
          <article class="standard-card reveal-up">
            <div class="standard-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nat-hydrogen.webp' ) ); ?>" alt="Sunlit turquoise ocean water with rising sparkling hydrogen bubbles" width="960" height="720" /></div>
            <div class="standard-content">
              <span class="standard-tag">Molecular H&#8322;</span>
              <h3>Hydrogen Rich</h3>
              <p>Enriched with dissolved hydrogen for antioxidant benefits that support energy, cellular performance, and faster post-exercise recovery.</p>
            </div>
          </article>

          <article class="standard-card reveal-up">
            <div class="standard-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nat-ionised.webp' ) ); ?>" alt="Crystal clear water droplet rising from sunlit aquamarine ripples" width="960" height="720" /></div>
            <div class="standard-content">
              <span class="standard-tag">Alkaline Balance</span>
              <h3>Ionised to pH 9.0+</h3>
              <p>Consistently high alkaline pH of 9.0+, supporting internal balance, smooth digestion, and optimal daily hydration efficiency.</p>
            </div>
          </article>

          <article class="standard-card reveal-up">
            <div class="standard-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nat-filtration.webp' ) ); ?>" alt="Clear sunlit mountain spring water flowing over smooth coastal river stones" width="960" height="720" /></div>
            <div class="standard-content">
              <span class="standard-tag">Multi-Step Filtration</span>
              <h3>Ultra Purified</h3>
              <p>Stripped clean of heavy metals, fluoride, and chlorine while naturally preserving essential minerals for crisp, light absorption.</p>
            </div>
          </article>

          <article class="standard-card reveal-up">
            <div class="standard-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nat-splash.webp' ) ); ?>" alt="Chilled AlkaLyfe 500ml bottle surrounded by a fresh splash of pure water" class="splash-focus" width="750" height="1000" /></div>
            <div class="standard-content">
              <span class="standard-tag">Bottled to Order</span>
              <h3>Zero Additives</h3>
              <p>No chemicals, no sweeteners, no artificial flavours — ideal for training, everyday life, cooking, and smoother tea or coffee.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ACT 5: BENEFIT-TAGGED VOICES & PARTNERS -->
    <section class="voices-section" id="voices">
      <div class="container">
        <div class="section-header centered-header reveal-up">
          <span class="eyebrow">Real People, Real Hydration</span>
          <h2 class="display-heading">Loved Across <em>Training &amp; Everyday Life.</em></h2>
        </div>

        <div class="testimonials-grid">
          <blockquote class="voice-card reveal-up">
            <span class="voice-benefit-tag">Energy &amp; Training</span>
            <p class="voice-quote">&ldquo;Loving this man — feeling so energised all the time.&rdquo;</p>
            <footer class="voice-meta">
              <span class="voice-author">Tyler River</span>
              <span class="voice-role">Boxer</span>
            </footer>
          </blockquote>

          <blockquote class="voice-card reveal-up">
            <span class="voice-benefit-tag">Acid Reflux &amp; Balance</span>
            <p class="voice-quote">&ldquo;Hey, just thought I&rsquo;d message and say that water is amazing! I&rsquo;ve been suffering from acid reflux and have been reading about drinking a more alkaline-based water to help neutralise the stomach, and it&rsquo;s certainly helped!&rdquo;</p>
            <footer class="voice-meta">
              <span class="voice-author">Nina</span>
              <span class="voice-role">Nutritionist</span>
            </footer>
          </blockquote>
        </div>

        <div class="partners-strip reveal-up">
          <span class="eyebrow">Our Clients &amp; Partners</span>
          <div class="partners-logos">
            <span class="partner-mark">Reg Gym</span>
            <span class="partner-sep" aria-hidden="true"></span>
            <span class="partner-mark">30G</span>
            <span class="partner-sep" aria-hidden="true"></span>
            <span class="partner-mark">Bando Boxes</span>
            <span class="partner-sep" aria-hidden="true"></span>
            <span class="partner-mark">Rise &amp; Roast</span>
          </div>
        </div>

        <div style="text-align:center;margin-top:2.5rem;">
          <a href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>" class="btn-outline-ocean">Read All 11 FAQs &amp; pH Testing Guide &rarr;</a>
        </div>
      </div>
    </section>

    <!-- ACT 6: SUNLIT COASTAL DELIVERY SCENE -->
    <section class="delivery-scene" id="delivery">
      <div class="delivery-bg-wrap" aria-hidden="true">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-ocean.webp' ) ); ?>" alt="" class="delivery-bg-img" width="1344" height="756" />
        <div class="delivery-scrim"></div>
      </div>

      <div class="container delivery-layout">
        <div class="delivery-glass-card reveal-up">
          <span class="eyebrow">Where to Buy &amp; Dispatch</span>
          <h2 class="delivery-heading">Fresh to Your <em>UK Doorstep.</em></h2>
          <p class="delivery-lead">
            Enter your UK postcode to check Greater Manchester Tuesday &amp; Friday van runs or tracked UK-wide FedEx delivery.
          </p>

          <form class="postcode-form" id="postcode-form" novalidate>
            <label for="postcode-input" class="sr-only">UK Postcode</label>
            <input type="text" id="postcode-input" class="postcode-input" placeholder="e.g. M1 1AE or BL9 5BJ" autocomplete="postal-code" maxlength="10" />
            <button type="submit" class="btn-postcode">Check</button>
          </form>

          <div class="postcode-result" id="postcode-result" aria-live="polite">
            <div class="postcode-default-notes">
              <div class="delivery-tier">
                <span class="tier-label">Local &middot; Within 15 Miles of Manchester M1</span>
                <strong>Tue &amp; Fri Van Delivery &middot; Free over &pound;25</strong>
              </div>
              <div class="delivery-tier">
                <span class="tier-label">UK-Wide Tracked</span>
                <strong>48hr FedEx &middot; &pound;2.50 (Free on Subscriptions)</strong>
              </div>
            </div>
          </div>

          <div class="delivery-contact-strip">
            <div>
              <span class="tier-label">Manchester Headquarters</span>
              <p>Fern Hill Business Centre, Todd St, Fernhill, Bury BL9 5BJ</p>
            </div>
            <div>
              <span class="tier-label">Enquiries &middot; Mon&ndash;Fri 9:00&ndash;17:30</span>
              <p>
                <a href="mailto:info@alkalyfe.co.uk">info@alkalyfe.co.uk</a>
                <span class="dot-sep">&middot;</span>
                <a href="https://www.instagram.com/alkalyfeuk/" target="_blank" rel="noopener noreferrer">@alkalyfeuk</a>
              </p>
            </div>
          </div>
        </div>

        <div class="delivery-bottles-stage reveal-up" aria-label="AlkaLyfe 500ml and 250ml bottles">
          <div class="coastal-sun-glow" aria-hidden="true"></div>
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/real-500ml-tight.webp' ) ); ?>" alt="AlkaLyfe 500ml bottle" class="coastal-bottle coastal-bottle-back" width="341" height="1148" />
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/real-500ml-tight.webp' ) ); ?>" alt="AlkaLyfe 500ml bottle foreground" class="coastal-bottle coastal-bottle-main" width="341" height="1148" />
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/real-250ml-tight.webp' ) ); ?>" alt="AlkaLyfe 250ml compact bottle" class="coastal-bottle coastal-bottle-small" width="534" height="1074" />
          <div class="coastal-water-shadow" aria-hidden="true"></div>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
