<?php
/**
 * Front Page Template — AlkaLyfe Sunlit Coastal Living Water Experience
 *
 * @package AlkaLyfe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$img_base      = trailingslashit( get_theme_file_uri( 'assets/images' ) );
$hero_left     = alkalyfe_opt( 'alkalyfe_hero_left', 'Living' );
$hero_right    = alkalyfe_opt( 'alkalyfe_hero_right', 'Hydration' );
$hero_tagline  = alkalyfe_opt( 'alkalyfe_hero_tagline', 'Keep Hydrated. Stay Alkaline. Drink AlkaLyfe.' );
$story_text    = alkalyfe_opt( 'alkalyfe_story_text', 'AlkaLyfe began in Manchester in 2016 from a shared passion for health, athletics, and real hydration. We craft water the way living well demands: naturally sourced, multi-step purified, ionised to pH 9.0+, and enriched with molecular hydrogen — zero additives, pure vitality for everyday performance.' );
$contact_email = alkalyfe_opt( 'alkalyfe_contact_email', 'info@alkalyfe.co.uk' );
$hq_address    = alkalyfe_opt( 'alkalyfe_hq_address', 'Fern Hill Business Centre, Todd St, Bury BL9 5BJ' );
$instagram_url = alkalyfe_opt( 'alkalyfe_instagram_url', 'https://www.instagram.com/alkalyfeuk/' );

$price_500_ot  = '23.99';
$price_500_sub = number_format( (float) alkalyfe_opt( 'alkalyfe_price_500_sub', 21.99 ), 2 );
$price_250_ot  = '22.99';
$price_250_sub = number_format( (float) alkalyfe_opt( 'alkalyfe_price_250_sub', 20.99 ), 2 );

if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' ) ) {
	$p500 = wc_get_product( absint( alkalyfe_opt( 'alkalyfe_product_500ml_id', 702 ) ) );
	if ( $p500 && '' !== $p500->get_price() ) {
		$price_500_ot = number_format( (float) $p500->get_price(), 2 );
	}
	$p250 = wc_get_product( absint( alkalyfe_opt( 'alkalyfe_product_250ml_id', 686 ) ) );
	if ( $p250 && '' !== $p250->get_price() ) {
		$price_250_ot = number_format( (float) $p250->get_price(), 2 );
	}
}
?>

  <main>
    <!-- =========================================================
         ACT 1: SUNLIT SEA-WATER DROP -> REAL BOTTLE HERO
    ========================================================== -->
    <section class="hero" id="hero">
      <div class="hero-ocean-bg" aria-hidden="true">
        <img src="<?php echo esc_url( $img_base . 'hero-ocean.webp' ); ?>" alt="" class="hero-ocean-img" width="1344" height="756" />
        <div class="hero-ocean-wash"></div>
      </div>

      <canvas id="hero-canvas" class="hero-canvas" aria-hidden="true"></canvas>

      <div class="hero-stage">
        <div class="hero-meta-top">
          <span class="hero-eyebrow">9.0+ pH Alkaline Ionised Water</span>
          <span class="meta-dot" aria-hidden="true"></span>
          <span class="hero-eyebrow">Hydrogen-Rich &middot; Crafted in Manchester</span>
        </div>

        <h1 class="hero-title" aria-label="<?php echo esc_attr( $hero_left . ' ' . $hero_right ); ?>">
          <span class="hero-word hero-word-left" id="hero-word-left"><?php echo esc_html( $hero_left ); ?></span>
          <span class="hero-word hero-word-right" id="hero-word-right"><em><?php echo esc_html( $hero_right ); ?></em></span>
        </h1>

        <div class="hero-bottle-wrap" id="hero-bottle-wrap">
          <div class="hero-bottle-sunburst" aria-hidden="true"></div>
          <img
            src="<?php echo esc_url( $img_base . 'real-500ml-tight.webp' ); ?>"
            alt="AlkaLyfe 9.0+ pH Hydrogen-Rich Alkaline Ionised Water 500ml bottle"
            class="hero-bottle-img"
            id="hero-bottle-img"
            width="341"
            height="1148"
          />
          <div class="hero-bottle-ripple" aria-hidden="true"></div>
        </div>

        <div class="hero-bottom-bar">
          <div class="hero-tagline">
            <p><?php echo esc_html( $hero_tagline ); ?></p>
            <span class="hero-subnote">Pure natural mineral balance &middot; Zero additives &middot; Bottled &amp; delivered to order</span>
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

    <!-- =========================================================
         ACT 2: SCROLL-DRIVEN TWIN WATER STREAMS & REAL BOTTLE EDITIONS
    ========================================================== -->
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
          <span class="eyebrow">The Editions</span>
          <h2 class="display-heading">Two Pure Formats. <em>One Crisp Standard.</em></h2>
          <p class="section-lead">
            Every case of AlkaLyfe is bottled, packed, and delivered to order — preserving crisp molecular hydrogen and a naturally smooth 9.0+ alkaline finish.
          </p>
        </div>

        <div class="editions-grid">
          <!-- SKU 1: 24 x 500ml -->
          <article class="edition-card" id="card-500ml" data-sku="500ml">
            <div class="edition-visual edition-visual-500">
              <span class="edition-tag">24 &times; 500ml &middot; 12 Litres</span>
              <div class="water-stage-glow" aria-hidden="true"></div>
              <img
                src="<?php echo esc_url( $img_base . 'real-500ml-tight.webp' ); ?>"
                alt="AlkaLyfe Alkaline Ionised Water 24 x 500ml bottle"
                class="edition-bottle-img bottle-tall"
                loading="lazy"
                width="341"
                height="1148"
              />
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
                  <span class="price-amount" data-price-display="500ml">&pound;<?php echo esc_html( $price_500_ot ); ?></span>
                  <span class="price-caption" data-price-caption="500ml">One-time case</span>
                </div>
              </div>

              <p class="edition-desc">
                Ultra-pure, hydrogen-rich ionised water at pH 9.0+. Crafted for workouts, recovery, and sunlit everyday clarity with a smooth, refreshing finish.
              </p>

              <div class="purchase-mode-toggle" role="tablist" aria-label="Purchase option for 500ml case">
                <button type="button" class="mode-btn is-active" data-sku="500ml" data-mode="onetime" role="tab" aria-selected="true">
                  <span>One-Time</span>
                  <strong>&pound;<?php echo esc_html( $price_500_ot ); ?></strong>
                </button>
                <button type="button" class="mode-btn" data-sku="500ml" data-mode="subscribe" role="tab" aria-selected="false">
                  <span>Subscribe <em>Free Delivery</em></span>
                  <strong>&pound;<?php echo esc_html( $price_500_sub ); ?></strong>
                </button>
              </div>

              <div class="frequency-wrap" data-freq-wrap="500ml" hidden>
                <label class="freq-label" for="freq-500ml">Delivery Schedule</label>
                <select id="freq-500ml" class="freq-select" data-freq-select="500ml">
                  <option value="Every week">Every week</option>
                  <option value="Every 2 weeks" selected>Every 2 weeks</option>
                  <option value="Every 3 weeks">Every 3 weeks</option>
                  <option value="Every month">Every month</option>
                </select>
              </div>

              <button type="button" class="btn-add-case" data-add-sku="500ml">
                <span>Add 500ml Case to Bag</span>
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
              <img
                src="<?php echo esc_url( $img_base . 'real-250ml-tight.webp' ); ?>"
                alt="AlkaLyfe Alkaline Ionised Water 24 x 250ml compact bottle"
                class="edition-bottle-img bottle-compact"
                loading="lazy"
                width="534"
                height="1074"
              />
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
                  <span class="price-amount" data-price-display="250ml">&pound;<?php echo esc_html( $price_250_ot ); ?></span>
                  <span class="price-caption" data-price-caption="250ml">One-time case</span>
                </div>
              </div>

              <p class="edition-desc">
                The same crisp 9.0+ pH hydrogen-rich water in an effortlessly portable 250ml bottle. Ideal for commutes, gym bags, studios, and chilled table service.
              </p>

              <div class="purchase-mode-toggle" role="tablist" aria-label="Purchase option for 250ml case">
                <button type="button" class="mode-btn is-active" data-sku="250ml" data-mode="onetime" role="tab" aria-selected="true">
                  <span>One-Time</span>
                  <strong>&pound;<?php echo esc_html( $price_250_ot ); ?></strong>
                </button>
                <button type="button" class="mode-btn" data-sku="250ml" data-mode="subscribe" role="tab" aria-selected="false">
                  <span>Subscribe <em>Free Delivery</em></span>
                  <strong>&pound;<?php echo esc_html( $price_250_sub ); ?></strong>
                </button>
              </div>

              <div class="frequency-wrap" data-freq-wrap="250ml" hidden>
                <label class="freq-label" for="freq-250ml">Delivery Schedule</label>
                <select id="freq-250ml" class="freq-select" data-freq-select="250ml">
                  <option value="Every week">Every week</option>
                  <option value="Every 2 weeks" selected>Every 2 weeks</option>
                  <option value="Every 3 weeks">Every 3 weeks</option>
                  <option value="Every month">Every month</option>
                </select>
              </div>

              <button type="button" class="btn-add-case" data-add-sku="250ml">
                <span>Add 250ml Case to Bag</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <path d="M5 12h14M13 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </article>
        </div>

        <div class="ritual-banner reveal-up" id="ritual">
          <div class="ritual-copy">
            <span class="eyebrow">Daily Ritual Subscriptions</span>
            <h3 class="ritual-heading">Stay refreshed with each sip, <em>every day.</em></h3>
            <p>
              Set your delivery rhythm from weekly to monthly. Every subscription includes member savings, complimentary UK delivery, and total flexibility to pause or adjust anytime.
            </p>
          </div>
          <ul class="ritual-perks">
            <li>
              <span class="perk-value">10% Off</span>
              <span class="perk-label">Member website savings</span>
            </li>
            <li>
              <span class="perk-value">Free UK</span>
              <span class="perk-label">Delivery on all subscriptions</span>
            </li>
            <li>
              <span class="perk-value">Flexible</span>
              <span class="perk-label">Pause, skip, or edit anytime</span>
            </li>
          </ul>
          <div class="ritual-actions">
            <button type="button" class="btn-primary" id="quick-sub-500">Subscribe 500ml &middot; &pound;<?php echo esc_html( $price_500_sub ); ?></button>
            <button type="button" class="btn-outline-ocean" id="quick-sub-250">Subscribe 250ml &middot; &pound;<?php echo esc_html( $price_250_sub ); ?></button>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         ACT 3: DEEP OCEAN SUNLIT SCROLL-LIT BRAND MANIFESTO
    ========================================================== -->
    <section class="story-section" id="story">
      <div class="story-wave-top" aria-hidden="true">
        <svg viewBox="0 0 1440 90" preserveAspectRatio="none">
          <path d="M0,0 L1440,0 L1440,36 C1140,94 820,6 480,54 C240,86 90,42 0,28 Z" />
        </svg>
      </div>

      <div class="story-caustic-bg" aria-hidden="true">
        <img src="<?php echo esc_url( $img_base . 'nat-hydrogen.webp' ); ?>" alt="" loading="lazy" />
      </div>

      <div class="story-sticky">
        <div class="container story-container">
          <div class="story-top-row">
            <span class="eyebrow eyebrow-light">Our Way of Life</span>
            <span class="eyebrow eyebrow-light">Born in Manchester &middot; Est. 2016</span>
          </div>

          <p class="story-manifesto" id="story-manifesto"><?php echo esc_html( $story_text ); ?></p>

          <div class="story-metrics">
            <div class="metric-item">
              <span class="metric-num">2016</span>
              <span class="metric-desc">Founded in Greater Manchester</span>
            </div>
            <div class="metric-item">
              <span class="metric-num">9.0+</span>
              <span class="metric-desc">Smooth Ionised Alkaline pH</span>
            </div>
            <div class="metric-item">
              <span class="metric-num">30%</span>
              <span class="metric-desc">Recycled BPA-Free rPET Bottles</span>
            </div>
            <div class="metric-item">
              <span class="metric-num">100%</span>
              <span class="metric-desc">Recyclable Bottles &amp; Packaging</span>
            </div>
          </div>
        </div>
      </div>

      <div class="story-wave-bottom" aria-hidden="true">
        <svg viewBox="0 0 1440 90" preserveAspectRatio="none">
          <path d="M0,52 C320,4 640,94 980,44 C1200,12 1350,48 1440,38 L1440,90 L0,90 Z" />
        </svg>
      </div>
    </section>

    <!-- =========================================================
         ACT 4: FOUR LIVING STANDARDS
    ========================================================== -->
    <section class="standards-section" id="standards">
      <div class="container">
        <div class="section-header reveal-up">
          <span class="eyebrow">How We Power Up AlkaLyfe</span>
          <h2 class="display-heading">Four Standards. <em>Zero Compromise.</em></h2>
          <p class="section-lead">
            Carefully selected natural water supplies elevated through multi-step filtration and gentle ionisation — removing contaminants while preserving natural minerals.
          </p>
        </div>

        <div class="standards-grid">
          <article class="standard-card reveal-up">
            <div class="standard-media">
              <img src="<?php echo esc_url( $img_base . 'nat-hydrogen.webp' ); ?>" alt="Sunlit turquoise ocean water with rising sparkling hydrogen micro-bubbles" width="960" height="720" />
            </div>
            <div class="standard-content">
              <span class="standard-tag">Molecular H&#8322;</span>
              <h3>Hydrogen Rich</h3>
              <p>Enriched with dissolved hydrogen for antioxidant benefits that support natural energy, cellular vitality, and faster post-exercise recovery.</p>
            </div>
          </article>

          <article class="standard-card reveal-up">
            <div class="standard-media">
              <img src="<?php echo esc_url( $img_base . 'nat-ionised.webp' ); ?>" alt="Crystal clear water droplet rising from sunlit aquamarine ripples" width="960" height="720" />
            </div>
            <div class="standard-content">
              <span class="standard-tag">Alkaline Balance</span>
              <h3>Ionised to pH 9.0+</h3>
              <p>Ionised to achieve a consistently smooth alkaline pH of 9.0+, helping neutralise everyday acidity and support optimal hydration efficiency.</p>
            </div>
          </article>

          <article class="standard-card reveal-up">
            <div class="standard-media">
              <img src="<?php echo esc_url( $img_base . 'nat-filtration.webp' ); ?>" alt="Clear sunlit mountain spring water flowing over smooth coastal river stones" width="960" height="720" />
            </div>
            <div class="standard-content">
              <span class="standard-tag">Multi-Step Filtration</span>
              <h3>Ultra Purified</h3>
              <p>Stripped clean of heavy metals, fluoride, and chlorine while naturally preserving essential minerals for crisp, light absorption.</p>
            </div>
          </article>

          <article class="standard-card reveal-up">
            <div class="standard-media">
              <img src="<?php echo esc_url( $img_base . 'nat-splash.webp' ); ?>" alt="Chilled AlkaLyfe 500ml bottle surrounded by a fresh splash of pure water" class="splash-focus" width="750" height="1000" />
            </div>
            <div class="standard-content">
              <span class="standard-tag">Bottled to Order</span>
              <h3>Zero Additives</h3>
              <p>No chemicals, no sweeteners, no artificial flavours — just pure, clean water for training, everyday life, cooking, and smoother tea or coffee.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- =========================================================
         ACT 5: VOICES, PARTNERS & FAQS
    ========================================================== -->
    <section class="voices-section" id="voices">
      <div class="container">
        <div class="section-header centered-header reveal-up">
          <span class="eyebrow">Real People, Real Hydration</span>
          <h2 class="display-heading">Loved Across <em>Training &amp; Everyday Life.</em></h2>
        </div>

        <div class="testimonials-grid">
          <blockquote class="voice-card reveal-up">
            <p class="voice-quote">&ldquo;Loving this man — feeling so energised all the time.&rdquo;</p>
            <footer class="voice-meta">
              <span class="voice-author">Tyler River</span>
              <span class="voice-role">Boxer</span>
            </footer>
          </blockquote>

          <blockquote class="voice-card reveal-up">
            <p class="voice-quote">&ldquo;Just thought I&rsquo;d message and say that water is amazing! I&rsquo;ve been suffering from acid reflux and have been reading about drinking a more alkaline-based water to help neutralise the stomach, and it&rsquo;s certainly helped!&rdquo;</p>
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

        <div class="faq-block" id="faqs">
          <div class="faq-visual-col reveal-up">
            <span class="eyebrow">Questions &amp; Answers</span>
            <h2 class="display-heading">Every Drop, <em>Clarified.</em></h2>
            <p class="section-lead">
              Everything you need to know about our natural water source, pH 9.0+ ionisation, storage, and 100% recyclable bottles.
            </p>
            <div class="faq-photo-frame">
              <img src="<?php echo esc_url( $img_base . 'nat-ripple.webp' ); ?>" alt="AlkaLyfe 500ml bottle resting on sunlit rippling water" width="750" height="1125" />
            </div>
          </div>

          <div class="faq-list reveal-up" id="faq-list">
            <div class="faq-item is-open">
              <button type="button" class="faq-trigger" aria-expanded="true">
                <span>What makes AlkaLyfe different from regular bottled water?</span>
                <span class="faq-plus" aria-hidden="true"></span>
              </button>
              <div class="faq-panel" style="max-height: 240px;">
                <p>AlkaLyfe is purified through multi-step filtration to remove heavy metals, fluoride, and chlorine while preserving natural minerals, then ionised to pH 9.0+ and enriched with hydrogen for antioxidant support, smoother taste, and faster hydration.</p>
              </div>
            </div>

            <div class="faq-item">
              <button type="button" class="faq-trigger" aria-expanded="false">
                <span>Is pH 9.0+ alkaline water safe for everyday drinking?</span>
                <span class="faq-plus" aria-hidden="true"></span>
              </button>
              <div class="faq-panel">
                <p>Yes. AlkaLyfe is completely chemical-free with zero additives or artificial ingredients, making it clean and suitable for daily drinking by children, adults, and athletes alike.</p>
              </div>
            </div>

            <div class="faq-item">
              <button type="button" class="faq-trigger" aria-expanded="false">
                <span>Does it have any flavour, and can I use it for tea, coffee, or cooking?</span>
                <span class="faq-plus" aria-hidden="true"></span>
              </button>
              <div class="faq-panel">
                <p>There are zero artificial flavours — just a naturally smooth, crisp finish. Many customers also use AlkaLyfe for cooking and brewing tea or coffee to enhance natural flavours and reduce bitterness.</p>
              </div>
            </div>

            <div class="faq-item">
              <button type="button" class="faq-trigger" aria-expanded="false">
                <span>How should I store my AlkaLyfe bottles?</span>
                <span class="faq-plus" aria-hidden="true"></span>
              </button>
              <div class="faq-panel">
                <p>Store in a cool, dry place away from direct sunlight and extreme heat. Once opened, consume within a few days and refrigerate for an even crisper taste.</p>
              </div>
            </div>

            <div class="faq-item">
              <button type="button" class="faq-trigger" aria-expanded="false">
                <span>Are AlkaLyfe bottles recyclable and BPA-free?</span>
                <span class="faq-plus" aria-hidden="true"></span>
              </button>
              <div class="faq-panel">
                <p>Yes. Our BPA-free bottles are crafted with 30% recycled plastic, and 100% of AlkaLyfe bottles and outer packaging are fully recyclable.</p>
              </div>
            </div>

            <div class="faq-item">
              <button type="button" class="faq-trigger" aria-expanded="false">
                <span>How do UK delivery and subscriptions work?</span>
                <span class="faq-plus" aria-hidden="true"></span>
              </button>
              <div class="faq-panel">
                <p>Within 15 miles of Manchester M1, we offer local van delivery every Tuesday and Friday (order by 4:00 PM the day before; free on orders over &pound;25 and on all subscriptions). Across the rest of the UK, we ship via tracked FedEx (&pound;2.50, or free on all subscriptions) in up to 2 working days. Subscriptions can be paused, skipped, edited, or cancelled with 14 days&rsquo; notice before your next billing date.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         ACT 6: SUNLIT COASTAL DELIVERY SCENE WITH REAL BOTTLES
    ========================================================== -->
    <section class="delivery-scene" id="delivery">
      <div class="delivery-bg-wrap" aria-hidden="true">
        <img src="<?php echo esc_url( $img_base . 'hero-ocean.webp' ); ?>" alt="" class="delivery-bg-img" width="1344" height="756" />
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
              <p><?php echo esc_html( $hq_address ); ?></p>
            </div>
            <div>
              <span class="tier-label">Enquiries &middot; Mon&ndash;Fri 9:00&ndash;17:30</span>
              <p>
                <a href="mailto:<?php echo esc_attr( $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>
                <span class="dot-sep">&middot;</span>
                <a href="<?php echo esc_url( $instagram_url ); ?>" target="_blank" rel="noopener noreferrer">@alkalyfeuk</a>
              </p>
            </div>
          </div>
        </div>

        <div class="delivery-bottles-stage reveal-up" aria-label="AlkaLyfe 500ml and 250ml bottles">
          <div class="coastal-sun-glow" aria-hidden="true"></div>
          <img src="<?php echo esc_url( $img_base . 'real-500ml-tight.webp' ); ?>" alt="AlkaLyfe 500ml bottle" class="coastal-bottle coastal-bottle-back" width="341" height="1148" />
          <img src="<?php echo esc_url( $img_base . 'real-500ml-tight.webp' ); ?>" alt="AlkaLyfe 500ml bottle foreground" class="coastal-bottle coastal-bottle-main" width="341" height="1148" />
          <img src="<?php echo esc_url( $img_base . 'real-250ml-tight.webp' ); ?>" alt="AlkaLyfe 250ml compact bottle" class="coastal-bottle coastal-bottle-small" width="534" height="1074" />
          <div class="coastal-water-shadow" aria-hidden="true"></div>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
