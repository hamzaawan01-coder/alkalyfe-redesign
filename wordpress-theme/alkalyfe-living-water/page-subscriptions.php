<?php
/**
 * Template Name: AlkaLyfe — Subscriptions
 * Subscriptions Page Template — AlkaLyfe Recurring Hydration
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
      <div class="page-hero-bg" aria-hidden="true"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nat-ionised.webp' ) ); ?>" alt="" /></div>
      <div class="container page-hero-inner">
        <span class="eyebrow eyebrow-light">Now Offering Subscriptions</span>
        <h1 class="display-heading">Stay Refreshed With Each Sip, <em>Every Day.</em></h1>
        <p class="section-lead">
          Never run out of pH 9.0+ hydrogen-rich water. Save &pound;2 on every case, get FREE UK delivery on every drop, and stay in complete control of your schedule.
        </p>
      </div>
      <div class="page-wave" aria-hidden="true"><svg viewBox="0 0 1440 72" preserveAspectRatio="none"><path d="M0,40 C360,8 720,70 1080,32 C1260,14 1360,34 1440,30 L1440,72 L0,72 Z" /></svg></div>
    </section>

    <section class="content-band">
      <div class="container">
        <div class="section-header centered-header">
          <span class="eyebrow">How It Works</span>
          <h2 class="display-heading">Three Simple Steps to <em>Effortless Hydration.</em></h2>
        </div>

        <div class="editorial-card-grid">
          <div class="info-card">
            <span class="eyebrow">Step 01</span>
            <h3>Choose Your Format</h3>
            <p>Select either the <strong>24 &times; 500ml Case (&pound;21.99 &middot; &pound;0.92/bottle)</strong> for daily training &amp; home, or the <strong>24 &times; 250ml Case (&pound;20.99 &middot; &pound;0.87/bottle)</strong> for on-the-go convenience.</p>
          </div>
          <div class="info-card">
            <span class="eyebrow">Step 02</span>
            <h3>Pick Your Rhythm</h3>
            <p>Set deliveries <strong>Every week</strong>, <strong>Every 2 weeks</strong>, <strong>Every 3 weeks</strong>, or <strong>Every month</strong>. Every order is bottled, packed, and dispatched fresh to order.</p>
          </div>
          <div class="info-card">
            <span class="eyebrow">Step 03</span>
            <h3>Stay in Control</h3>
            <p>Enjoy <strong>FREE UK Delivery</strong> on every recurring order. Pause, skip a delivery, update your address, or change products before your next billing date. <em>(14-day notice for cancellations per our Subscription Policy.)</em></p>
          </div>
        </div>
      </div>
    </section>

    <section class="content-band is-sand">
      <div class="container">
        <div class="section-header centered-header">
          <span class="eyebrow">Compare Options</span>
          <h2 class="display-heading">Subscribe vs. <em>One-Time Purchase.</em></h2>
        </div>

        <div class="compare-table-wrap">
          <table class="compare-table">
            <thead>
              <tr>
                <th>Benefit</th>
                <th class="col-alkalyfe">AlkaLyfe Subscription</th>
                <th>One-Time Case</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>24 &times; 500ml Case Price</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">&pound;21.99</span> (&pound;0.92 / bottle)</td>
                <td>&pound;23.99 (&pound;1.00 / bottle)</td>
              </tr>
              <tr>
                <td><strong>24 &times; 250ml Case Price</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">&pound;20.99</span> (&pound;0.87 / bottle)</td>
                <td>&pound;22.99 (&pound;0.96 / bottle)</td>
              </tr>
              <tr>
                <td><strong>UK Tracked Delivery</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">FREE on all subscriptions</span></td>
                <td>&pound;2.50 FedEx (Free local over &pound;25)</td>
              </tr>
              <tr>
                <td><strong>Flexible Frequency</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">Weekly, 2-weekly, 3-weekly, or Monthly</span></td>
                <td>Reorder manually</td>
              </tr>
              <tr>
                <td><strong>Pause, Skip, or Edit</strong></td>
                <td class="col-alkalyfe"><span class="check-yes">Anytime before next billing date</span></td>
                <td>N/A</td>
              </tr>
              <tr>
                <td><strong>Cancellation Policy</strong></td>
                <td class="col-alkalyfe">Simple 14-day cancellation notice</td>
                <td>No commitment</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="ritual-banner" style="margin-top:3rem;">
          <div class="ritual-copy">
            <span class="eyebrow">Ready to Start?</span>
            <h3 class="ritual-heading">Start your AlkaLyfe ritual <em>today.</em></h3>
            <p>Dispatched within 48 hours of order confirmation with live email &amp; SMS tracking across the UK.</p>
          </div>
          <div class="ritual-actions" style="grid-column:auto;justify-content:flex-end;">
            <button type="button" class="btn-primary" data-quick-sub="500ml">Subscribe 500ml &middot; &pound;21.99</button>
            <button type="button" class="btn-outline-ocean" data-quick-sub="250ml">Subscribe 250ml &middot; &pound;20.99</button>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
