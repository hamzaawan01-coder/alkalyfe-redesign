<?php
/**
 * Standard Interior Page Template (Compatible with Gutenberg & Elementor)
 *
 * @package AlkaLyfe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="wp-inner-main">
  <div class="container wp-inner-container">
    <?php
    while ( have_posts() ) :
      the_post();
      ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class( 'wp-page-article' ); ?>>
        <header class="wp-page-header">
          <span class="eyebrow">AlkaLyfe UK</span>
          <h1 class="display-heading"><?php the_title(); ?></h1>
        </header>
        <div class="wp-page-content">
          <?php the_content(); ?>
        </div>
      </article>
      <?php
    endwhile;
    ?>
  </div>
</main>
<?php
get_footer();
