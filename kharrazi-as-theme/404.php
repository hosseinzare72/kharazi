<?php
/**
 * قالب صفحه 404
 */
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main" class="content-area container error-404">
<div class="error-code" aria-hidden="true"><?php echo esc_html(khas_opt('error_code_text')); ?></div>
<h1><?php echo esc_html(khas_opt('error_title')); ?></h1>
<p><?php echo esc_html(khas_opt('error_text')); ?></p>
<?php get_search_form(); ?>
<p><a class="button" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(khas_opt('back_home_text')); ?></a></p>
</main>
<?php get_footer(); ?>
