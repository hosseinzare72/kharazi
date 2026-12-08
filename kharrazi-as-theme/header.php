<?php if (!defined('ABSPATH')) exit; ?><!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><?php
/* تگ viewport ممکن است توسط هسته یا افزونه‌ها هم چاپ شود؛ برای پرهیز از
 * تکرار، فقط وقتی چاپ می‌شود که جای دیگری وجود نداشته باشد. */
if (!has_action('wp_head', '_block_template_viewport_meta_tag')) {
	echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
}
wp_head(); ?></head><body <?php body_class(); ?>><?php wp_body_open(); ?><?php $khas_skip = khas_opt('skip_link_text'); ?><?php if ($khas_skip !== ''): ?><a class="skip-link" href="#main"><?php echo esc_html($khas_skip); ?></a><?php endif; ?>
<div id="khas-live" class="screen-reader-text" role="status" aria-live="polite" aria-atomic="true"></div>
<div class="topbar"><div class="container"><?php if (has_nav_menu('top')) wp_nav_menu(array('theme_location' => 'top', 'container' => false, 'menu_class' => 'top-menu')); else { ?><span class="top-text"><?php echo esc_html(khas_opt('top_text')); ?></span><?php } ?><div class="socials"><?php
/* پیوندهای شبکه‌های اجتماعی فقط وقتی چاپ می‌شوند که نشانی‌شان تعیین شده
 * باشد؛ پیش‌تر در پانوشت پیوند خالی ساخته می‌شد. */
$khas_socials = array(
	'instagram' => array('https://www.instagram.com/kharrazi_as/', 'اینستاگرام'),
	'whatsapp'  => array('https://wa.me/989385066182', 'واتساپ'),
	'telegram'  => array('https://t.me/989385066182', 'تلگرام'),
);
foreach ($khas_socials as $khas_social_key => $khas_social) {
	$khas_social_url = khas_opt($khas_social_key, $khas_social[0]);
	if (!$khas_social_url) continue;
	?>
<a href="<?php echo esc_url($khas_social_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($khas_social[1]); ?>"><?php echo khas_icon($khas_social_key); ?></a><?php } ?></div></div></div>
<header class="site-header"><div class="container masthead">
<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="primary-nav" aria-label="<?php echo esc_attr(khas_opt('menu_open_label')); ?>" data-label-open="<?php echo esc_attr(khas_opt('menu_open_label')); ?>" data-label-close="<?php echo esc_attr(khas_opt('menu_close_label')); ?>"><?php echo khas_icon('menu'); ?></button>
<div class="brand"><?php if (has_custom_logo()) { the_custom_logo(); } else { $khas_logo = khas_opt('logo_image', ''); if (!$khas_logo && khas_upload_exists('2025/12/logo1t.png')) $khas_logo = khas_upload('2025/12/logo1t.png'); if ($khas_logo) { $khas_logo_w = absint(khas_opt('logo_width')); if (!$khas_logo_w) $khas_logo_w = 140; ?><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><img src="<?php echo esc_url($khas_logo); ?>" alt="<?php bloginfo('name'); ?>" width="<?php echo esc_attr($khas_logo_w); ?>" height="<?php echo esc_attr(round($khas_logo_w * 0.32)); ?>"></a><?php } else { ?><a class="brand-text" href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a><?php } } ?></div>
<form class="header-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><label class="screen-reader-text" for="search-header"><?php echo esc_html(khas_opt('header_search_label')); ?></label><input id="search-header" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php echo esc_attr(khas_opt('search_placeholder')); ?>"><?php if (class_exists('WooCommerce')) { ?><input type="hidden" name="post_type" value="product"><?php } ?><button type="submit" aria-label="<?php echo esc_attr(khas_opt('header_search_label')); ?>"><?php echo khas_icon('search'); ?></button></form>
<nav class="primary-nav" id="primary-nav" aria-label="<?php echo esc_attr(khas_opt('header_cats_aria')); ?>"><?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-menu', 'fallback_cb' => 'khas_nav_fallback')); ?></nav>
<?php
/* برچسب‌های جعبه‌ابزار هدر (مقایسه، علاقه‌مندی، حساب، سبد) از رجیستری
 * خوانده می‌شوند تا مدیر بتواند متن دکمه‌ها را تغییر دهد. */
$khas_tools = array(
	'compare'  => khas_opt('tool_compare_label', 'مقایسه محصولات'),
	'wishlist' => khas_opt('tool_wishlist_label', 'علاقه‌مندی‌ها'),
	'account'  => khas_opt('tool_account_label', 'حساب کاربری'),
	'cart'     => khas_opt('tool_cart_label', 'سبد خرید'),
);
?>
<div class="actions"><button type="button" class="compare-open" aria-label="<?php echo esc_attr($khas_tools['compare']); ?>"><?php echo khas_icon('compare'); ?><span class="tool-count" data-tool="compare" hidden>0</span></button><button type="button" class="wishlist-open" aria-label="<?php echo esc_attr($khas_tools['wishlist']); ?>"><?php echo khas_icon('heart'); ?><span class="tool-count" data-tool="wishlist" hidden>0</span></button><?php if (class_exists('WooCommerce')) { ?><a aria-label="<?php echo esc_attr($khas_tools['account']); ?>" href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>"><?php echo khas_icon('user'); ?></a><a aria-label="<?php echo esc_attr($khas_tools['cart']); ?>" href="<?php echo esc_url(wc_get_cart_url()); ?>"><?php echo khas_icon('cart'); echo khas_cart_count_html(); ?></a><?php } ?></div>
</div><div class="navline"><div class="container"><nav class="quick-categories" aria-label="<?php echo esc_attr(khas_opt('header_cats_aria')); ?>"><?php if (has_nav_menu('categories')) { wp_nav_menu(array('theme_location' => 'categories', 'container' => false, 'menu_class' => 'category-menu')); } else {
	/* نوار دسته‌های میان‌بر هدر کاملاً از تنظیمات خوانده می‌شود؛ هر مورد
	 * برچسب و نشانی جدا دارد و مورد خالی چاپ نمی‌شود. */
	for ($khas_qc = 1; $khas_qc <= 4; $khas_qc++) {
		$khas_qc_label = khas_opt('quick_cat_' . $khas_qc . '_label');
		if ($khas_qc_label === '') continue;
		$khas_qc_link = khas_opt('quick_cat_' . $khas_qc . '_link');
		if (!$khas_qc_link) $khas_qc_link = ($khas_qc === 4) ? khas_shop_url() : khas_term_url(get_term_by('name', $khas_qc_label, 'product_cat') ? get_term_by('name', $khas_qc_label, 'product_cat')->slug : '');
		?><a href="<?php echo esc_url($khas_qc_link); ?>"><?php echo esc_html($khas_qc_label); ?></a><?php
	}
} ?></nav><div class="header-contact"><?php echo khas_icon('pin'); ?><span><?php echo esc_html(khas_opt('header_address_prefix')); ?> <?php echo esc_html(khas_opt('address')); ?></span><a href="tel:<?php echo esc_attr(khas_tel(khas_opt('phone'))); ?>"><?php echo khas_icon('phone'); ?><span><?php echo esc_html(khas_opt('phone')); ?></span></a></div></div></div></header>
<dialog id="wishlist-dialog" aria-labelledby="wishlist-title"><div class="dialog-head"><h2 id="wishlist-title"><?php echo esc_html(khas_opt('dialog_wishlist')); ?></h2><button type="button" class="wishlist-close" data-close="wishlist-dialog" aria-label="<?php echo esc_attr(khas_opt('dialog_close_label')); ?>"><?php echo khas_icon('close'); ?></button></div><div id="wishlist-list"></div><p class="wishlist-hint"><?php echo esc_html(khas_opt('wishlist_hint')); ?></p></dialog>
<dialog id="compare-dialog" aria-labelledby="compare-title"><div class="dialog-head"><h2 id="compare-title"><?php echo esc_html(khas_opt('dialog_compare')); ?></h2><button type="button" data-close="compare-dialog" aria-label="<?php echo esc_attr(khas_opt('dialog_close_label')); ?>"><?php echo khas_icon('close'); ?></button></div><div id="compare-list"></div><p class="wishlist-hint"><?php echo esc_html(khas_opt('compare_hint')); ?></p></dialog>
<dialog id="quick-dialog" aria-labelledby="quick-title"><div class="dialog-head"><h2 id="quick-title"><?php echo esc_html(khas_opt('dialog_quick')); ?></h2><button type="button" data-close="quick-dialog" aria-label="<?php echo esc_attr(khas_opt('dialog_close_label')); ?>"><?php echo khas_icon('close'); ?></button></div><div id="quick-content"></div></dialog>
