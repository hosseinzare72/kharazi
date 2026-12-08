<?php if (!defined('ABSPATH')) exit; get_header(); $shop = khas_shop_url(); ?>
<main id="main"><section class="hero container"><div class="hero-grid"><?php $hero_bg = khas_bg_image(khas_opt('hero_image'), '', 'hero-default.svg'); ?><div class="hero-main"<?php echo $hero_bg ? ' style="background-image:url(\'' . $hero_bg . '\')"' : ''; ?>><div class="hero-copy"><h1><?php echo esc_html(khas_opt('hero_title')); ?></h1><p><?php echo esc_html(khas_opt('hero_text')); ?></p><p><?php echo esc_html(khas_opt('hero_extra')); ?></p><div class="hero-chip"><?php echo esc_html(khas_opt('hero_chip')); ?></div><a class="button" href="<?php echo esc_url(khas_opt('hero_button_link') ?: $shop); ?>"><?php echo esc_html(khas_opt('hero_button_text')); ?></a></div></div><div class="hero-side"><div class="tile needle" style="background-image:url('<?php echo khas_bg_image(khas_opt('needle_image', ''), '', 'promo-default.svg'); ?>')"><div class="tile-label"><h3><?php echo esc_html(khas_opt('tile_needle_title')); ?></h3><p><?php echo esc_html(khas_opt('tile_needle_text')); ?></p></div><a class="tile-arrow" href="<?php echo esc_url(khas_opt('tile_needle_link') ?: $shop); ?>" aria-label="<?php echo esc_attr(khas_opt('tile_needle_link_label')); ?>"><?php echo khas_icon('arrow-left'); ?></a></div><div class="side-stack"><div class="tile buttons-tile" style="background-image:url('<?php echo khas_bg_image(khas_opt('button_image', ''), '', 'promo-default.svg'); ?>')"><div class="tile-label"><h3><?php echo esc_html(khas_opt('tile_buttons_title')); ?></h3><p><?php echo esc_html(khas_opt('tile_buttons_text')); ?></p></div><a class="tile-arrow" href="<?php echo esc_url(khas_opt('tile_buttons_link') ?: khas_term_url('دکمه')); ?>" aria-label="<?php echo esc_attr(khas_opt('tile_buttons_link_label')); ?>"><?php echo khas_icon('arrow-left'); ?></a></div><?php $sale_bg = khas_bg_image(khas_opt('sale_image', ''), '', 'sale-default.svg'); $sale_ov = (int) khas_opt('sale_overlay'); if ($sale_ov < 0) $sale_ov = 0; if ($sale_ov > 95) $sale_ov = 95; ?><div class="sale-tile" style="background-image:linear-gradient(rgba(16,35,31,.<?php echo sprintf('%02d', $sale_ov); ?>),rgba(16,35,31,.<?php echo sprintf('%02d', $sale_ov); ?>)),url('<?php echo $sale_bg; ?>')"><h3><?php echo esc_html(khas_opt('sale_title')); ?></h3><p><?php echo esc_html(khas_opt('sale_text')); ?></p><p><?php echo esc_html(khas_opt('sale_note')); ?></p><a class="button" href="<?php echo esc_url(khas_opt('sale_button_link') ?: $shop); ?>"><?php echo esc_html(khas_opt('sale_button_text')); ?></a></div></div></div></div></section>
<section class="section product-sections"><div class="container"><div class="section-head"><h2><?php echo esc_html(khas_opt('products_heading')); ?></h2><p><?php echo esc_html(khas_opt('products_subtitle')); ?></p></div><?php if (class_exists('WooCommerce')) khas_home_products('home_ids', 8); else echo '<p>' . esc_html(khas_opt('woocommerce_required_text')) . '</p>'; ?></div></section>
<section class="section category-section"><div class="container category-panel"><div class="section-head"><h2><?php echo esc_html(khas_opt('categories_heading')); ?></h2><p><?php echo esc_html(khas_opt('categories_subtitle')); ?></p></div><div class="categories"><?php
/* چهار کارت دسته‌بندی: تصویر، عنوان و نشانی هر کارت از تنظیمات خوانده
 * می‌شود. اگر نشانی خالی باشد، دسته محصول با همان عنوان جستجو می‌شود.
 * نامک و نام فایل تصویر پیش‌فرض، فقط مقدار پشتیبان است، نه مقدار ثابت. */
$khas_cats = array(
	array('cat1', 'لوازم هنری', 'لوازم-بافتنی-و-هنری', 'cat-default.svg'),
	array('cat2', 'لوازم خیاطی', 'لوازم-خیاطی', 'cat-default.svg'),
	array('cat3', 'دکمه و زیپ', 'دکمه', 'cat-default.svg'),
	array('cat4', 'نخ و کاموا', 'نخ-و-کاموا', 'cat-default.svg'),
);
foreach ($khas_cats as $item):
	$cat_label = khas_opt($item[0] . '_label');
	$cat_link = khas_opt($item[0] . '_link');
	if (!$cat_link) {
		$cat_term = get_term_by('name', $cat_label, 'product_cat');
		$cat_link = $cat_term && !is_wp_error($cat_term) ? khas_term_url($cat_term->slug) : khas_term_url($item[2]);
	}
	?>
<a class="category-card" href="<?php echo esc_url($cat_link); ?>"><div class="category-image"><img src="<?php echo esc_url(khas_image($item[0], 'assets/images/' . $item[3])); ?>" alt="<?php echo esc_attr($cat_label); ?>" loading="lazy" width="300" height="300"></div><div class="cat-label"><h3><?php echo esc_html($cat_label); ?></h3><span><?php echo esc_html(str_replace('%s', $cat_label, khas_opt('category_card_link_text'))); ?> <?php echo khas_icon('arrow-left'); ?></span></div></a><?php endforeach; ?></div></div></section>
<section class="section product-sections"><div class="container"><div class="section-head"><h2><?php echo esc_html(khas_opt('bestselling_heading')); ?></h2><p><?php echo esc_html(khas_opt('bestselling_subtitle')); ?></p></div><?php if (class_exists('WooCommerce')) khas_home_products('best_ids', 4, true); ?></div></section>
<section class="section"><div class="container"><div class="section-head"><h2><?php echo esc_html(khas_opt('promos_heading')); ?></h2><p><?php echo esc_html(khas_opt('promos_subtitle')); ?></p></div><div class="promos"><?php
$khas_promos = array(
	array('promo1', 'لوازم-بافتنی-و-هنری', 'promo-default.svg'),
	array('promo2', 'نخ-و-کاموا', 'promo-default.svg'),
	array('promo3', 'دکمه', 'promo-default.svg'),
);
foreach ($khas_promos as $p):
	$promo_title = khas_opt($p[0] . '_title');
	$promo_link = khas_opt($p[0] . '_link');
	if (!$promo_link) $promo_link = khas_term_url($p[1]);
	?>
<article class="promo-card"><img class="promo-image" src="<?php echo esc_url(khas_image($p[0], 'assets/images/' . $p[2])); ?>" alt="<?php echo esc_attr($promo_title); ?>" loading="lazy" width="200" height="200"><div><h3><?php echo esc_html($promo_title); ?></h3><p class="promo-off" dir="ltr"><?php echo esc_html(khas_opt($p[0] . '_text')); ?></p><p><?php echo esc_html(khas_opt($p[0] . '_description')); ?></p><a href="<?php echo esc_url($promo_link); ?>"><?php echo esc_html(khas_opt('promo_link_text')); ?> <?php echo khas_icon('arrow-left'); ?></a></div></article><?php endforeach; ?></div><div class="section-foot"><a class="button" href="<?php echo esc_url($shop); ?>"><?php echo esc_html(khas_opt('all_products_button')); ?></a></div></div></section>
<section class="section"><div class="container about-grid"><div><h2><?php echo esc_html(khas_opt('about_title')); ?></h2><p><?php echo esc_html(khas_opt('about_text')); ?></p><a class="button" href="<?php echo esc_url(khas_opt('about_button_link') ?: khas_contact_url()); ?>"><?php echo esc_html(khas_opt('about_button')); ?></a></div><div class="about-image" role="img" aria-label="<?php echo esc_attr(khas_opt('about_title')); ?>" style="background-image:url('<?php echo khas_bg_image(khas_opt('about_image', ''), '', 'about-default.svg'); ?>')"></div></div></section><?php khas_newsletter(); ?></main><?php get_footer(); ?>
