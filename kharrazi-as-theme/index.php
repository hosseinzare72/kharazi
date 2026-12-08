<?php
/**
 * قالب پیش‌فرض: بایگانی‌ها و نتایج جستجو
 */
if (!defined('ABSPATH')) exit;
get_header();
$is_search = is_search();
?>
<main id="main" class="content-area container">
<?php if ($is_search): ?>
<div class="page-banner banner-slim"><h1><?php echo esc_html(sprintf(khas_opt('search_results_title'), get_search_query())); ?></h1></div>
<?php elseif (is_home() && !is_front_page()): ?>
<div class="page-banner banner-slim"><h1><?php echo esc_html(single_post_title('', false)); ?></h1></div>
<?php elseif (is_archive()): ?>
<div class="page-banner banner-slim"><h1><?php the_archive_title(); ?></h1><?php if (get_the_archive_description()) echo '<div class="archive-desc">' . wp_kses_post(get_the_archive_description()) . '</div>'; ?></div>
<?php endif; ?>
<?php if (have_posts()): ?>
<div class="news-grid"><?php while (have_posts()): the_post(); ?>
<article <?php post_class('news-card'); ?>>
<?php if (has_post_thumbnail()): ?><a class="news-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail('medium_large', array('loading' => 'lazy', 'decoding' => 'async', 'alt' => the_title_attribute(array('echo' => false)))); ?></a><?php endif; ?>
<small><?php echo khas_icon('tag'); ?> <?php the_category('، '); ?></small>
<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
<?php if (!is_search()): ?><div class="news-meta"><?php echo khas_icon('calendar'); ?> <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time></div><?php endif; ?>
<div><?php echo wp_kses_post(get_the_excerpt()); ?></div>
<a class="news-more" href="<?php the_permalink(); ?>"><?php echo esc_html(khas_opt('read_more')); ?> <?php echo khas_icon('arrow-left'); ?></a>
</article>
<?php endwhile; ?></div>
<?php the_posts_pagination(array('mid_size' => 2, 'aria_label' => khas_opt('archive_pagination_aria'), 'prev_text' => khas_opt('pagination_prev'), 'next_text' => khas_opt('pagination_next'))); ?>
<?php else: ?>
<div class="empty-state"><p><?php echo esc_html(khas_opt('not_found_title')); ?></p><?php get_search_form(); ?><p><a class="button" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(khas_opt('back_home_text')); ?></a></p></div>
<?php endif; ?>
</main>
<?php get_footer(); ?>
