<?php
/**
 * قالب برگه
 */
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main" class="content-area container"><?php while (have_posts()): the_post(); ?><article <?php post_class(); ?>><h1><?php the_title(); ?></h1><?php if (has_post_thumbnail()) the_post_thumbnail('large', array('decoding' => 'async')); ?><div class="entry-content"><?php the_content(); wp_link_pages(array('before' => '<nav class="page-links" aria-label="' . esc_attr(khas_opt('page_pages_aria')) . '">' . esc_html(khas_opt('post_pages_label')) . ' ', 'after' => '</nav>')); ?></div></article><?php if (comments_open() || get_comments_number()) comments_template(); endwhile; ?></main>
<?php get_footer(); ?>
