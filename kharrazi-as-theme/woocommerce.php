<?php
/**
 * قالب ووکامرس
 */
if (!defined('ABSPATH')) exit;
get_header();
?>
<main id="main" class="content-area container">
<?php if (is_shop() || is_product_taxonomy()): ?>
<div class="page-banner"><h1><?php woocommerce_page_title(); ?></h1><nav class="breadcrumb" aria-label="<?php echo esc_attr(khas_opt('breadcrumb_aria')); ?>"><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(khas_opt('site_home_label')); ?></a> <span aria-hidden="true">‹</span> <span><?php woocommerce_page_title(); ?></span></nav></div>
<div class="shop-cat-nav"><?php
/* پیوندهای میان‌بر دسته‌ها از تنظیمات پنل (زبانه «فروشگاه») خوانده می‌شوند؛
 * قالب هر خط: «عنوان | نامک دسته یا نشانی کامل». اگر دسته پیدا نشود، پیوند
 * به فروشگاه برمی‌گردد تا هیچ پیوند مرده‌ای ساخته نشود. خالی بودن فیلد یعنی
 * این نوار نمایش داده نشود. */
foreach (khas_quick_cats() as $qc) {
	echo '<a href="' . esc_url($qc[1]) . '">' . esc_html($qc[0]) . '</a>';
}
?></div>
<button type="button" class="filter-toggle" aria-expanded="false" aria-controls="shop-filters"><?php echo esc_html(khas_opt('filter_toggle_text')); ?> <?php echo khas_icon('menu'); ?></button>
<div class="shop-layout">
<aside class="shop-sidebar" id="shop-filters">
<details open><summary><?php echo esc_html(khas_opt('filter_price_title')); ?></summary>
<?php
$filter_action = is_shop() ? wc_get_page_permalink('shop') : get_term_link(get_queried_object());
if (is_wp_error($filter_action) || !$filter_action) $filter_action = wc_get_page_permalink('shop');
/* فرم GET رشته پرس‌وجوی action را دور می‌ریزد؛ پارامترهای آن (پیوند یکتای
 * ساده مثل ?post_type=product یا ?product_cat=…) و پارامترهای فعال صفحه
 * (جستجو، مرتب‌سازی، فیلترهای ویژگی) به‌صورت فیلد پنهان حفظ می‌شوند تا
 * فیلتر قیمت نتیجه جستجو یا دسته را از دست ندهد. */
$keep = array();
$action_query = wp_parse_url($filter_action, PHP_URL_QUERY);
if ($action_query) wp_parse_str($action_query, $keep);
foreach ($_GET as $gk => $gv) {
	$gk = sanitize_key($gk);
	if (is_array($gv)) continue;
	if (in_array($gk, array('s', 'post_type', 'orderby', 'product_cat', 'product_tag', 'rating_filter'), true) || strpos($gk, 'filter_') === 0 || strpos($gk, 'query_type_') === 0) {
		$keep[$gk] = sanitize_text_field(wp_unslash($gv));
	}
}
unset($keep['min_price'], $keep['max_price'], $keep['paged'], $keep['product-page']);
$filter_action = strtok($filter_action, '?');
$min_val = isset($_GET['min_price']) ? sanitize_text_field(wp_unslash($_GET['min_price'])) : '';
$max_val = isset($_GET['max_price']) ? sanitize_text_field(wp_unslash($_GET['max_price'])) : '';
?>
<form class="price-filter" method="get" action="<?php echo esc_url($filter_action); ?>"><?php foreach ($keep as $hk => $hv) { if (is_scalar($hv)) echo '<input type="hidden" name="' . esc_attr($hk) . '" value="' . esc_attr($hv) . '">'; } ?><label><?php echo esc_html(khas_opt('filter_min_label')); ?> <input type="number" name="min_price" min="0" step="any" inputmode="numeric" value="<?php echo esc_attr($min_val); ?>"></label><label><?php echo esc_html(khas_opt('filter_max_label')); ?> <input type="number" name="max_price" min="0" step="any" inputmode="numeric" value="<?php echo esc_attr($max_val); ?>"></label><button type="submit" class="button"><?php echo esc_html(khas_opt('filter_apply')); ?></button><?php if ($min_val !== '' || $max_val !== '') { ?> <a class="price-filter-reset" href="<?php echo esc_url(add_query_arg(array_map('rawurlencode', $keep), $filter_action)); ?>"><?php echo esc_html(khas_opt('filter_reset')); ?></a><?php } ?></form>
</details>
<details open><summary><?php echo esc_html(khas_opt('filter_cat_title')); ?></summary><ul><?php $current_term = is_product_category() ? get_queried_object_id() : 0; $terms = get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 60)); if (!is_wp_error($terms)) foreach ($terms as $term) { $url = get_term_link($term); if (!is_wp_error($url)) { $is_current = ((int) $term->term_id === (int) $current_term); echo '<li' . ($is_current ? ' class="current-cat"' : '') . '><a href="' . esc_url($url) . '"' . ($is_current ? ' aria-current="page"' : '') . '>' . esc_html($term->name) . ' <span>' . esc_html(number_format_i18n($term->count)) . '</span></a></li>'; } } ?></ul></details>
</aside>
<div class="shop-products"><?php if (function_exists('woocommerce_output_all_notices')) woocommerce_output_all_notices(); woocommerce_content(); ?></div>
</div>
<?php else: ?>
<?php if (function_exists('woocommerce_output_all_notices')) woocommerce_output_all_notices(); woocommerce_content(); endif; ?>
</main>
<?php if (is_shop() || is_product_taxonomy()): ?>
<section class="services"><div class="container">
<div><b><?php echo khas_icon('card'); ?></b><h3><?php echo esc_html(khas_opt('service1_title')); ?></h3><p><?php echo esc_html(khas_opt('service1_text')); ?></p></div>
<div><b><?php echo khas_icon('truck'); ?></b><h3><?php echo esc_html(khas_opt('service2_title')); ?></h3><p><?php echo esc_html(khas_opt('service2_text')); ?></p></div>
<div><b><?php echo khas_icon('percent'); ?></b><h3><?php echo esc_html(khas_opt('service3_title')); ?></h3><p><?php echo esc_html(khas_opt('service3_text')); ?></p></div>
<div><b><?php echo khas_icon('phone'); ?></b><h3><?php echo esc_html(khas_opt('service4_title')); ?></h3><p><?php echo esc_html(khas_opt('service4_text')); ?></p></div>
</div></section>
<?php endif; get_footer(); ?>
