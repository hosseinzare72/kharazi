<?php
/**
 * فرم جستجو
 */
if (!defined('ABSPATH')) exit;
/* شناسه یکتا: اگر دو فرم جستجو در یک صفحه چاپ شوند (مثلاً فرم ۴۰۴ و فرم
 * نوار کناری) شناسه‌ها تکراری نشوند. */
static $khas_sf_n = 0;
$khas_sf_n++;
$khas_sf_id = 'search-form-input' . ($khas_sf_n > 1 ? '-' . $khas_sf_n : '');
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
<label class="screen-reader-text" for="<?php echo esc_attr($khas_sf_id); ?>"><?php echo esc_html(khas_opt('header_search_label')); ?></label>
<input id="<?php echo esc_attr($khas_sf_id); ?>" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php echo esc_attr(khas_opt('search_placeholder_form')); ?>">
<button type="submit" aria-label="<?php echo esc_attr(khas_opt('header_search_label')); ?>"><?php echo khas_icon('search'); ?></button>
</form>
