<?php
/**
 * Main Index Fallback Template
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
    <?php if ( have_posts() ) : ?>
      <div class="wp-posts-grid">
        <?php
        while ( have_posts() ) :
          the_post();
          ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class( 'wp-post-card' ); ?>>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <div class="wp-post-excerpt"><?php the_excerpt(); ?></div>
          </article>
          <?php
        endwhile;
        ?>
      </div>
    <?php else : ?>
      <p><?php esc_html_e( 'No content found.', 'alkalyfe' ); ?></p>
    <?php endif; ?>
  </div>
</main>
<?php
get_footer();
