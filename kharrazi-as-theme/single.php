<?php
/**
 * صفحه نوشته (اخبار)
 */
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main" class="content-area container"><?php while (have_posts()): the_post(); ?>
<article <?php post_class('single-post'); ?>>
<header class="entry-header"><h1><?php the_title(); ?></h1><div class="entry-meta"><span><?php echo khas_icon('calendar'); ?> <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time></span><span><?php echo khas_icon('user'); ?> <?php the_author_posts_link(); ?></span><?php if (get_the_category()): ?><span><?php echo khas_icon('tag'); ?> <?php the_category('، '); ?></span><?php endif; ?></div></header>
<?php if (has_post_thumbnail()): ?><figure class="entry-thumb"><?php the_post_thumbnail('large', array('decoding' => 'async', 'alt' => the_title_attribute(array('echo' => false)))); ?></figure><?php endif; ?>
<div class="entry-content"><?php the_content(); wp_link_pages(array('before' => '<nav class="page-links" aria-label="' . esc_attr(khas_opt('archive_pagination_aria')) . '">' . esc_html(khas_opt('post_pages_label')) . ' ', 'after' => '</nav>')); ?></div>
<?php if (get_the_tags()): ?><div class="entry-tags"><?php echo khas_icon('tag'); ?> <?php the_tags('', '، '); ?></div><?php endif; ?>
<nav class="post-navigation" aria-label="<?php echo esc_attr(khas_opt('post_nav_aria')); ?>"><?php previous_post_link('%link', '‹ %title'); next_post_link('%link', '%title ›'); ?></nav>
</article>
<?php if (comments_open() || get_comments_number()) comments_template(); endwhile; ?></main>
<?php get_footer(); ?>
