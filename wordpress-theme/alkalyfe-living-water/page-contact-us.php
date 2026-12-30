<?php
/**
 * Template Name: AlkaLyfe — Contact & UK Delivery
 * Contact & Delivery Page Template — Bury HQ & UK Postcode Checker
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
        <span class="eyebrow eyebrow-light">Manchester Headquarters &amp; UK Support</span>
        <h1 class="display-heading">Contact &amp; <em>UK Delivery.</em></h1>
        <p class="section-lead">
          Questions about orders, subscriptions, gyms, or wholesale stockists? Our Bury team responds within 48 hours (Monday–Friday, 9:00 AM–5:30 PM).
        </p>
      </div>
      <div class="page-wave" aria-hidden="true"><svg viewBox="0 0 1440 72" preserveAspectRatio="none"><path d="M0,40 C360,8 720,70 1080,32 C1260,14 1360,34 1440,30 L1440,72 L0,72 Z" /></svg></div>
    </section>

    <section class="content-band">
      <div class="container split-grid" style="align-items:start;">
        <div class="info-card">
          <span class="eyebrow">Send an Enquiry</span>
          <h3>Get in Touch</h3>
          <p style="margin-bottom:1.25rem;">Reach us for customer support, local Manchester van delivery questions, or gym &amp; hospitality wholesale partnerships.</p>
          <form class="contact-form" id="contact-enquiry-form">
            <div class="form-field">
              <label for="c-name">Your Name</label>
              <input type="text" id="c-name" required placeholder="Full name" />
            </div>
            <div class="form-field">
              <label for="c-email">Email Address</label>
              <input type="email" id="c-email" required placeholder="you@example.co.uk" />
            </div>
            <div class="form-field">
              <label for="c-topic">Enquiry Type</label>
              <select id="c-topic">
                <option>Order / Delivery Question</option>
                <option>Subscription Support</option>
                <option>Gym, Café &amp; Wholesale Stockist Enquiry</option>
                <option>General Question</option>
              </select>
            </div>
            <div class="form-field">
              <label for="c-msg">Message</label>
              <textarea id="c-msg" rows="4" required placeholder="How can we help?"></textarea>
            </div>
            <button type="submit" class="btn-primary">Send Message</button>
            <div class="form-status" id="contact-form-status" hidden></div>
          </form>
        </div>

        <div style="display:grid;gap:1.5rem;">
          <div class="info-card">
            <span class="eyebrow">Check Your Postcode</span>
            <h3>UK Delivery Checker</h3>
            <p>Check whether you qualify for Greater Manchester local Tue/Fri van runs or UK-wide 48hr tracked FedEx.</p>
            <form class="postcode-form" id="postcode-form" novalidate>
              <label for="postcode-input" class="sr-only">UK Postcode</label>
              <input type="text" id="postcode-input" class="postcode-input" placeholder="e.g. M1 1AE or BL9 5BJ" maxlength="10" />
              <button type="submit" class="btn-postcode">Check</button>
            </form>
            <div class="postcode-result" id="postcode-result" aria-live="polite">
              <div class="postcode-default-notes">
                <div class="delivery-tier"><span class="tier-label">Local &middot; Within 15 Miles of Manchester M1</span><strong>Tue &amp; Fri Van Runs (4 PM day-before cut-off) &middot; Free over &pound;25</strong></div>
                <div class="delivery-tier"><span class="tier-label">48hr &amp; UK-Wide Tracked FedEx</span><strong>&pound;2.50 per order (Up to 2 working days) &middot; FREE on Subscriptions</strong></div>
              </div>
            </div>
          </div>

          <div class="info-card">
            <span class="eyebrow">Direct Details</span>
            <h3>AlkaLyfe UK Office</h3>
            <ul>
              <li><strong>Address:</strong> Fern Hill Business Centre, Todd St, Fernhill, Bury BL9 5BJ, UK</li>
              <li><strong>Email:</strong> <a href="mailto:info@alkalyfe.co.uk" style="color:var(--ocean-vibrant);font-weight:600;">info@alkalyfe.co.uk</a></li>
              <li><strong>Hours:</strong> Monday – Friday, 9:00 AM – 5:30 PM (up to 48-hour response)</li>
              <li><strong>Instagram:</strong> <a href="https://www.instagram.com/alkalyfeuk/" target="_blank" rel="noopener noreferrer" style="color:var(--ocean-vibrant);font-weight:600;">@alkalyfeuk</a></li>
            </ul>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
