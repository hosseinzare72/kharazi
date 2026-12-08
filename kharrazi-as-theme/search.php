<?php
/**
 * قالب نتایج جستجو
 */
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main" class="content-area container">
<div class="page-banner banner-slim"><h1><?php echo esc_html(sprintf(khas_opt('search_results_title'), get_search_query())); ?></h1></div>
<?php
/* جستجوی محصولات از فرم هدر با post_type=product ارسال می‌شود؛ در این حالت
 * کارت‌های محصول با قالب ووکامرس نمایش داده می‌شوند تا دکمه خرید، قیمت و
 * ابزارهای محصول دیده شوند. */
$khas_is_product_search = (isset($_GET['post_type']) && sanitize_key(wp_unslash($_GET['post_type'])) === 'product');
?>
<?php if (have_posts() && $khas_is_product_search && function_exists('woocommerce_product_loop_start')): ?>
<div class="woocommerce shop-products"><ul class="products columns-4">
<?php while (have_posts()): the_post(); ?>
<?php wc_get_template_part('content', 'product'); ?>
<?php endwhile; ?>
</ul></div>
<?php the_posts_pagination(array('mid_size' => 2, 'aria_label' => khas_opt('search_pagination_aria'), 'prev_text' => khas_opt('pagination_prev'), 'next_text' => khas_opt('pagination_next'))); ?>
<?php elseif (have_posts()): ?>
<div class="news-grid"><?php while (have_posts()): the_post(); ?>
<article <?php post_class('news-card'); ?>>
<?php if (has_post_thumbnail()): ?><a class="news-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail('medium_large', array('loading' => 'lazy', 'decoding' => 'async', 'alt' => the_title_attribute(array('echo' => false)))); ?></a><?php endif; ?>
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<div><?php echo wp_kses_post(get_the_excerpt()); ?></div>
<a class="news-more" href="<?php the_permalink(); ?>"><?php echo esc_html(khas_opt('read_more')); ?> <?php echo khas_icon('arrow-left'); ?></a>
</article>
<?php endwhile; ?></div>
<?php the_posts_pagination(array('mid_size' => 2, 'aria_label' => khas_opt('search_pagination_aria'), 'prev_text' => khas_opt('pagination_prev'), 'next_text' => khas_opt('pagination_next'))); ?>
<?php else: ?>
<div class="empty-state"><p><?php echo esc_html(sprintf(khas_opt('search_no_result'), get_search_query())); ?></p><?php get_search_form(); ?></div>
<?php endif; ?>
</main>
<?php get_footer(); ?>
