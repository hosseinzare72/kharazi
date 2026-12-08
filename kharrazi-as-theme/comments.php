<?php
/**
 * قالب دیدگاه‌ها
 */
if (!defined('ABSPATH')) exit;
if (post_password_required()) return;
?>
<section id="comments" class="comments-area">
<?php if (have_comments()): ?>
<h2><?php echo esc_html(khas_opt('comments_title')); ?> (<?php echo esc_html(get_comments_number()); ?>)</h2>
<ul class="comment-list">
<?php
wp_list_comments(array(
	'style' => 'ul',
	'short_ping' => true,
	'avatar_size' => 48,
));
?>
</ul>
<?php the_comments_pagination(array('aria_label' => khas_opt('comments_pagination_aria'), 'prev_text' => khas_opt('pagination_prev'), 'next_text' => khas_opt('pagination_next'))); ?>
<?php endif; ?>
<?php if (!comments_open() && get_comments_number()): ?>
<p class="no-comments"><?php echo esc_html(khas_opt('comments_closed_text')); ?></p>
<?php endif; ?>
<?php
comment_form(array(
	'title_reply' => khas_opt('comment_reply_title'),
	'label_submit' => khas_opt('comment_submit_text'),
	'comment_notes_before' => '<p class="comment-notes">' . esc_html(khas_opt('comment_notes_before')) . '</p>',
));
?>
</section>
