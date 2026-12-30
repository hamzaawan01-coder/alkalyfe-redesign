<?php
/**
 * Template Name: AlkaLyfe — Shop Water
 * Shop Page Template — AlkaLyfe 24x500ml & 24x250ml Editions
 *
 * @package AlkaLyfe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main>
    <section class="page-hero">
      <div class="page-hero-bg" aria-hidden="true"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-ocean.webp' ) ); ?>" alt="" /></div>
      <div class="container page-hero-inner">
        <span class="eyebrow eyebrow-light">Official AlkaLyfe Store</span>
        <h1 class="display-heading">Shop 9.0+ pH <em>Alkaline Water.</em></h1>
        <p class="section-lead">
          Ultra-pure, hydrogen-rich ionised water bottled, packed, and delivered to order across the UK. Choose your format below — one-time or recurring delivery.
        </p>
      </div>
      <div class="page-wave" aria-hidden="true"><svg viewBox="0 0 1440 72" preserveAspectRatio="none"><path d="M0,40 C360,8 720,70 1080,32 C1260,14 1360,34 1440,30 L1440,72 L0,72 Z" /></svg></div>
    </section>

    <section class="content-band">
      <div class="container">
        <div class="editions-grid">
          <!-- 24 x 500ml -->
          <article class="edition-card is-lit" id="card-500ml" data-sku="500ml">
            <div class="edition-visual edition-visual-500">
              <span class="edition-tag">Best Value &middot; 24 &times; 500ml (12L)</span>
              <div class="water-stage-glow" aria-hidden="true"></div>
              <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/real-500ml-tight.webp' ) ); ?>" alt="AlkaLyfe 24 x 500ml Bottle" class="edition-bottle-img bottle-tall" width="341" height="1148" />
              <div class="bottle-water-ring" aria-hidden="true"></div>
              <div class="edition-specs-bar"><span>pH 9.0+ Alkaline</span><span>Hydrogen Rich</span><span>Zero Additives</span></div>
            </div>
            <div class="edition-body">
              <div class="edition-title-row">
                <div>
                  <h2 class="edition-name">The 500ml Case</h2>
                  <p class="edition-subtitle">24 &times; 500ml Bottles &middot; 12 Litres Total</p>
                </div>
                <div class="edition-price-display">
                  <span class="price-amount" data-price-display="500ml">&pound;21.99</span>
                  <span class="price-caption" data-price-caption="500ml">&pound;0.92/bottle &middot; Free UK delivery</span>
                </div>
              </div>
              <p class="edition-desc">
                Ultra-pure, hydrogen-rich, ionised water at pH 9.0+. Heavy-metal, fluoride, and chlorine free with zero additives — just clean, crisp hydration for workouts, recovery, and daily clarity.
              </p>
              <div class="purchase-mode-toggle" role="tablist">
                <button type="button" class="mode-btn is-active" data-sku="500ml" data-mode="subscribe" role="tab" aria-selected="true"><span>Subscribe <em>Free Delivery</em></span><strong>&pound;21.99</strong></button>
                <button type="button" class="mode-btn" data-sku="500ml" data-mode="onetime" role="tab" aria-selected="false"><span>One-Time</span><strong>&pound;23.99</strong></button>
              </div>
              <div class="pack-qty-row">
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
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
              </button>
            </div>
          </article>

          <!-- 24 x 250ml -->
          <article class="edition-card is-lit" id="card-250ml" data-sku="250ml">
            <div class="edition-visual edition-visual-250">
              <span class="edition-tag">Compact &middot; 24 &times; 250ml (6L)</span>
              <div class="water-stage-glow" aria-hidden="true"></div>
              <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/real-250ml-tight.webp' ) ); ?>" alt="AlkaLyfe 24 x 250ml Bottle" class="edition-bottle-img bottle-compact" width="534" height="1074" />
              <div class="bottle-water-ring" aria-hidden="true"></div>
              <div class="edition-specs-bar"><span>pH 9.0+ Alkaline</span><span>Hydrogen Rich</span><span>Compact 250ml</span></div>
            </div>
            <div class="edition-body">
              <div class="edition-title-row">
                <div>
                  <h2 class="edition-name">The 250ml Case</h2>
                  <p class="edition-subtitle">24 &times; 250ml Bottles &middot; 6 Litres Total</p>
                </div>
                <div class="edition-price-display">
                  <span class="price-amount" data-price-display="250ml">&pound;20.99</span>
                  <span class="price-caption" data-price-caption="250ml">&pound;0.87/bottle &middot; Free UK delivery</span>
                </div>
              </div>
              <p class="edition-desc">
                AlkaLyfe Hydrogen-Rich Ionised Water pH 9.0+ in a portable 250ml bottle. Heavy-metal, fluoride, and chlorine free with zero artificial ingredients — built for meetings, lunchboxes, and studios.
              </p>
              <div class="purchase-mode-toggle" role="tablist">
                <button type="button" class="mode-btn is-active" data-sku="250ml" data-mode="subscribe" role="tab" aria-selected="true"><span>Subscribe <em>Free Delivery</em></span><strong>&pound;20.99</strong></button>
                <button type="button" class="mode-btn" data-sku="250ml" data-mode="onetime" role="tab" aria-selected="false"><span>One-Time</span><strong>&pound;22.99</strong></button>
              </div>
              <div class="pack-qty-row">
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
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 5l7 7-7 7" /></svg>
              </button>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="content-band is-sand">
      <div class="container">
        <div class="editorial-card-grid">
          <div class="info-card">
            <span class="eyebrow">Product Standards</span>
            <h3>What&rsquo;s Inside Every Bottle</h3>
            <ul>
              <li>Hydrogen-rich — supports energy, recovery &amp; cellular performance</li>
              <li>Ionised &amp; Alkaline (pH 9.0+) — promotes internal balance</li>
              <li>Fluoride-free, chlorine-free &amp; heavy-metal-free</li>
              <li>Zero additives — no chemicals, sweeteners, or gimmicks</li>
              <li>Clean, crisp, naturally smooth taste</li>
            </ul>
          </div>
          <div class="info-card">
            <span class="eyebrow">Sustainability</span>
            <h3>Light on the Planet</h3>
            <p>At AlkaLyfe, we keep hydration light on the planet. Our BPA-free bottles are crafted with <strong>30% recycled plastic (rPET)</strong>, and <strong>100% of our bottles and packaging are fully recyclable</strong>.</p>
            <p style="margin-top:0.85rem;">Store in a cool, dry place away from direct sunlight; refrigerate once opened and enjoy within a few days.</p>
          </div>
          <div class="info-card">
            <span class="eyebrow">UK Dispatch &amp; Payments</span>
            <h3>Fast Tracked Delivery</h3>
            <ul>
              <li><strong>Local (15 miles of Manchester M1):</strong> Tue &amp; Fri van runs (4 PM day-before cut-off), free over &pound;25 &amp; free on all subscriptions</li>
              <li><strong>UK-Wide FedEx:</strong> &pound;2.50 tracked (up to 2 working days), always free on subscriptions</li>
              <li>Apple Pay, Google Pay, Shop Pay, PayPal, Visa, Mastercard, Maestro &amp; Amex</li>
            </ul>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
