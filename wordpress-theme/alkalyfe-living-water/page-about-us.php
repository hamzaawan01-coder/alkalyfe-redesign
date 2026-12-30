<?php
/**
 * Template Name: AlkaLyfe — About Us
 * About Us Page Template — AlkaLyfe Story Since 2016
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
      <div class="page-hero-bg" aria-hidden="true"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nat-filtration.webp' ) ); ?>" alt="" /></div>
      <div class="container page-hero-inner">
        <span class="eyebrow eyebrow-light">Manchester &middot; Est. 2016</span>
        <h1 class="display-heading">AlkaLyfe — <em>The Way of Life.</em></h1>
        <p class="section-lead">
          Keep Hydrated. Stay Alkaline. Drink AlkaLyfe. Built from a shared passion for athletics, wellness, and pure, purposeful hydration.
        </p>
      </div>
      <div class="page-wave" aria-hidden="true"><svg viewBox="0 0 1440 72" preserveAspectRatio="none"><path d="M0,40 C360,8 720,70 1080,32 C1260,14 1360,34 1440,30 L1440,72 L0,72 Z" /></svg></div>
    </section>

    <section class="content-band">
      <div class="container split-grid">
        <div>
          <span class="eyebrow">How It Started</span>
          <h2 class="display-heading">Born From Health, Fitness &amp; <em>Real Hydration.</em></h2>
          <p style="margin-top:1.25rem;color:var(--text-body);">
            AlkaLyfe was born from a shared passion for health, fitness, and real hydration. Our founders first discovered alkaline water back in 2016 and quickly realised there was a gap in the UK market for a truly premium alkaline water brand without synthetic gimmicks.
          </p>
          <p style="margin-top:1rem;color:var(--text-body);">
            With backgrounds in athletics and business and a lifelong commitment to wellness, they understood how vital clean, effective hydration is not only for performance but for everyday life. That insight led to the creation of AlkaLyfe — water which is clean, crisp, hydrogen-rich, and most importantly, ionised to pH 9.0+.
          </p>
          <p style="margin-top:1rem;color:var(--text-body);">
            <strong>Our goal is simple:</strong> to provide fuel for optimal performance, each day — so staying hydrated becomes not just a habit, but a lifestyle.
          </p>
          <div style="margin-top:1.75rem;">
            <a href="<?php echo esc_url( ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>" class="btn-primary">Shop AlkaLyfe Water</a>
          </div>
        </div>
        <div class="faq-photo-frame" style="margin-top:0;max-width:460px;margin-inline:auto;">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/nat-splash.webp' ) ); ?>" alt="AlkaLyfe 500ml chilled bottle with pure water splash" width="750" height="1000" />
        </div>
      </div>
    </section>

    <section class="content-band is-sand">
      <div class="container">
        <div class="section-header centered-header">
          <span class="eyebrow">Our Three Pillars</span>
          <h2 class="display-heading">How We Power Up <em>AlkaLyfe.</em></h2>
        </div>
        <div class="editorial-card-grid">
          <div class="info-card">
            <span class="eyebrow">01 &middot; H&#8322; Enriched</span>
            <h3>Hydrogen Rich</h3>
            <p>Dissolved molecular hydrogen provides crisp antioxidant support that helps fuel daily energy, recovery, and cellular performance.</p>
          </div>
          <div class="info-card">
            <span class="eyebrow">02 &middot; Alkaline Balance</span>
            <h3>Ionised to pH 9.0+</h3>
            <p>Carefully ionised to a smooth, consistent pH of 9.0+ to help balance everyday acidity, improve hydration efficiency, and support wellbeing.</p>
          </div>
          <div class="info-card">
            <span class="eyebrow">03 &middot; Zero Compromise</span>
            <h3>Ultra Purified</h3>
            <p>Sourced from carefully selected natural water supplies and multi-step filtered to remove heavy metals, fluoride, and chlorine while preserving natural minerals.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="content-band">
      <div class="container">
        <div class="section-header centered-header">
          <span class="eyebrow">Community &amp; Partners</span>
          <h2 class="display-heading">Trusted Across <em>Greater Manchester &amp; the UK.</em></h2>
        </div>
        <div class="testimonials-grid">
          <blockquote class="voice-card">
            <span class="voice-benefit-tag">Energy &amp; Training</span>
            <p class="voice-quote">&ldquo;Loving this man — feeling so energised all the time.&rdquo;</p>
            <footer class="voice-meta"><span class="voice-author">Tyler River</span><span class="voice-role">Boxer</span></footer>
          </blockquote>
          <blockquote class="voice-card">
            <span class="voice-benefit-tag">Acid Reflux &amp; Balance</span>
            <p class="voice-quote">&ldquo;Hey, just thought I&rsquo;d message and say that water is amazing! I&rsquo;ve been suffering from acid reflux and have been reading about drinking a more alkaline-based water to help neutralise the stomach, and it&rsquo;s certainly helped!&rdquo;</p>
            <footer class="voice-meta"><span class="voice-author">Nina</span><span class="voice-role">Nutritionist</span></footer>
          </blockquote>
        </div>

        <div class="partners-strip">
          <span class="eyebrow">Our Clients &amp; Partners</span>
          <div class="partners-logos">
            <span class="partner-mark">Reg Gym</span><span class="partner-sep"></span>
            <span class="partner-mark">30G</span><span class="partner-sep"></span>
            <span class="partner-mark">Bando Boxes</span><span class="partner-sep"></span>
            <span class="partner-mark">Rise &amp; Roast</span>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php
get_footer();
