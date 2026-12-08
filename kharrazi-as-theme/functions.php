<?php
/**
 * خرازی آس — فایل توابع قالب
 * نسخه 1.4.0
 */
if (!defined('ABSPATH')) exit;

define('KHAS_VERSION', '1.4.1');

/* رجیستری تنظیمات و پنل مدیریت (پیشخوان > خرازی آس) */
require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/panel.php';
define('KHAS_PLACEHOLDER', get_template_directory_uri() . '/assets/images/placeholder.svg');
/* جانشین تصاویر پس‌زمینه (بنر و کاشی‌ها): الگوی ساده بدون نوشته «تصویر محصول». */
define('KHAS_PLACEHOLDER_BG', get_template_directory_uri() . '/assets/images/placeholder-bg.svg');

/* ----------------------------------------------------------------
 * راه‌اندازی قالب
 * ---------------------------------------------------------------- */
function khas_setup() {
	load_theme_textdomain('kharrazi-as', get_template_directory() . '/languages');
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('align-wide');
	add_theme_support('responsive-embeds');
	add_theme_support('custom-logo', array('height' => 80, 'width' => 250, 'flex-height' => true, 'flex-width' => true));
	add_theme_support('automatic-feed-links');
	add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
	add_theme_support('woocommerce');
	add_theme_support('wc-product-gallery-zoom');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');
	register_nav_menus(array('primary' => 'منوی اصلی', 'top' => 'منوی نوار بالا', 'categories' => 'منوی دسته‌بندی‌ها', 'footer' => 'منوی پانوشت'));
}
add_action('after_setup_theme', 'khas_setup');

function khas_assets() {
	wp_enqueue_style('khas-style', get_stylesheet_uri(), array(), KHAS_VERSION);
	wp_enqueue_script('khas-main', get_template_directory_uri() . '/assets/main.js', array(), KHAS_VERSION, true);
	/* متن‌های پویا و برچسب‌های صفحه‌خوان اسکریپت هم از تنظیمات پنل می‌آیند
	 * تا هیچ متنی در جاوااسکریپت ثابت نماند. */
	$config = array(
		'menuLabelOpen'   => khas_opt('menu_open_label'),
		'menuLabelClose'  => khas_opt('menu_close_label'),
		'wishlistEmpty'   => khas_opt('wishlist_empty_text'),
		'compareEmpty'    => khas_opt('compare_empty_text'),
		'removeWishlist'  => khas_opt('wishlist_remove_label'),
		'removeCompare'   => khas_opt('compare_remove_label'),
		'compareColProduct' => khas_opt('compare_col_product'),
		'compareColImage'   => khas_opt('compare_col_image'),
		'compareColPrice'   => khas_opt('compare_col_price'),
		'compareColDesc'    => khas_opt('compare_col_desc'),
		'compareColLink'    => khas_opt('compare_col_link'),
		'compareColRemove'  => khas_opt('compare_col_remove'),
		'compareViewProduct'=> khas_opt('compare_view_product'),
		'dash'            => (string) khas_opt('empty_cell_text'),
	);
	wp_localize_script('khas-main', 'khasI18n', $config);
}
add_action('wp_enqueue_scripts', 'khas_assets');

/* اصلاح جزئیات آرشیو محصولات: تیتر تکراری و عنوان صفحه */
add_filter('woocommerce_show_page_title', function ($show) {
	/* قالب خودش تیتر صفحه را در بنر نمایش می‌دهد؛ تیتر دوم ووکامرس حذف می‌شود. */
	return false;
});
add_filter('woocommerce_page_title', function ($title) {
	/* نامک /shop/ در نصب فارسی معمولاً به «فروشگاه» ترجمه نشده است. */
	if (function_exists('is_shop') && is_shop() && ($title === 'Shop' || $title === '')) {
		$id = function_exists('wc_get_page_id') ? wc_get_page_id('shop') : 0;
		if ($id && get_post($id) && get_the_title($id) && get_the_title($id) !== 'Shop') {
			$title = get_the_title($id);
		} else {
			$title = khas_opt('nav_shop_text');
		}
	}
	return $title;
});

/* ----------------------------------------------------------------
 * توابع کمکی
 * ----------------------------------------------------------------
 * خواندن تنظیمات (khas_opt) در inc/settings.php تعریف شده است: مقدار
 * پنل مدیریت → تنظیم قدیمی سفارشی‌ساز → مقدار پیش‌فرض رجیستری. */

/* نشانی رسانه‌ها از پیکربندی واقعی وردپرس خوانده می‌شود تا در نصب‌های
 * مولتی‌سایت یا مسیرهای سفارشی آپلود هم درست کار کند. */
function khas_upload($path) {
	$u = wp_upload_dir();
	return trailingslashit($u['baseurl']) . ltrim($path, '/');
}
function khas_upload_exists($path) {
	if (!$path) return false;
	$u = wp_upload_dir();
	return file_exists(trailingslashit($u['basedir']) . ltrim($path, '/'));
}
/* اگر فایل پیش‌فرض در رسانه‌های سایت موجود نباشد، تصویر جانشین داخلی قالب
 * نمایش داده می‌شود تا هیچ‌وقت تصویر شکسته دیده نشود. */
function khas_media($path) {
	if ($path && khas_upload_exists($path)) return khas_upload($path);
	return KHAS_PLACEHOLDER;
}
/* نسخه سازگار برای تصاویر پس‌زمینه (CSS): نشانی بدون کوتیشن که در
 * background-image امن باشد. مقدار سفارشی‌ساز نشانی کامل است (https://…) و
 * همان‌طور که هست استفاده می‌شود؛ فقط مسیرهای نسبی رسانه بررسی و در نبود
 * فایل با تصویر جانشین جایگزین می‌شوند تا تصویر انتخابی کاربر گم نشود. */
function khas_theme_asset_exists($rel) {
	$rel = ltrim((string) $rel, '/');
	if ($rel === '') return false;
	return file_exists(get_template_directory() . '/' . $rel);
}
/* نشانی امن برای تصویر: مسیر داخلی قالب، نشانی کامل، یا فایل رسانه.
 * مسیرهای داخلی قالب (assets/images/…) پیش‌تر به‌عنوان «فایل رسانه» جستجو
 * می‌شدند و پیدا نمی‌شدند؛ اکنون مستقیم به پوشه قالب نگاشت می‌شوند. */
function khas_asset_url($path) {
	$path = trim((string) $path);
	if ($path === '') return '';
	if (preg_match('#^https?://#i', $path) || strpos($path, '//') === 0) return $path;
	if (strpos($path, 'assets/') === 0 || strpos($path, '/assets/') === 0) {
		return get_template_directory_uri() . '/' . ltrim($path, '/');
	}
	if (khas_upload_exists($path)) return khas_upload($path);
	if (khas_theme_asset_exists($path)) return get_template_directory_uri() . '/' . ltrim($path, '/');
	return '';
}
function khas_bg_image($path, $fallback = '', $theme_fallback = '') {
	$path = (string) $path;
	$url = '';
	if ($path !== '') $url = khas_asset_url($path);
	if (!$url && (string) $fallback !== '') $url = khas_asset_url($fallback);
	if (!$url && $theme_fallback) {
		$theme_rel = 'assets/images/' . ltrim($theme_fallback, '/');
		if (khas_theme_asset_exists($theme_rel)) $url = get_template_directory_uri() . '/' . $theme_rel;
	}
	if (!$url && ($path !== '' || $fallback !== '')) $url = KHAS_PLACEHOLDER_BG;
	if (!$url) return '';
	/* پرانتز و کوتیشن در نشانی رسانه می‌تواند قاعده CSS را بشکند. */
	return esc_url(str_replace(array('"', "'", '(', ')'), array('%22', '%27', '%28', '%29'), $url));
}
function khas_shop_url() { return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/shop/'); }
function khas_image($key, $fallback = '') {
	$v = khas_opt($key, '');
	if ($v) {
		$url = khas_asset_url($v);
		if ($url) return $url;
	}
	if ($fallback) {
		$url = khas_asset_url($fallback);
		if ($url) return $url;
		return khas_media($fallback);
	}
	return KHAS_PLACEHOLDER;
}
function khas_term_url($slug) {
	$term = get_term_by('slug', $slug, 'product_cat');
	if ($term && !is_wp_error($term)) {
		$link = get_term_link($term);
		if (!is_wp_error($link)) return $link;
	}
	return khas_shop_url();
}

/* شماره تلفن برای پیوند tel: — ارقام فارسی و عربی به لاتین تبدیل می‌شوند؛
 * پیش‌تر شماره واردشده با ارقام فارسی (۰۹۳…) پیوند خالی tel: می‌ساخت. */
function khas_latin_digits($text) {
	return strtr((string) $text, array(
		'۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
		'٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
	));
}
function khas_tel($phone) {
	return preg_replace('/[^0-9+]/', '', khas_latin_digits($phone));
}

/* فیلتر قیمت نوار کناری فروشگاه: ووکامرس فیلد خالی max_price را «۰» حساب
 * می‌کند؛ یعنی اگر کاربر فقط کمترین قیمت را وارد می‌کرد هیچ محصولی نمایش
 * داده نمی‌شد. فیلدهای خالی/نامعتبر حذف، ارقام فارسی تبدیل و جای کمینه و
 * بیشینه در صورت وارونه‌بودن عوض می‌شود. */
function khas_clean_price_filter() {
	if (is_admin()) return;
	foreach (array('min_price', 'max_price') as $k) {
		if (!isset($_GET[$k])) continue;
		$v = preg_replace('/[^0-9.]/', '', khas_latin_digits(wp_unslash($_GET[$k])));
		if ($v === '' || !is_numeric($v)) unset($_GET[$k]);
		else $_GET[$k] = $v;
	}
	if (isset($_GET['min_price'], $_GET['max_price']) && (float) $_GET['min_price'] > (float) $_GET['max_price']) {
		$tmp = $_GET['min_price'];
		$_GET['min_price'] = $_GET['max_price'];
		$_GET['max_price'] = $tmp;
	}
}
add_action('init', 'khas_clean_price_filter', 1);

/* ----------------------------------------------------------------
 * آیکون‌های SVG داخلی (بدون افزونه و بدون فونت آیکون)
 * ---------------------------------------------------------------- */
function khas_icon($name, $class = '') {
	static $icons = array(
		'heart'      => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>',
		'compare'    => '<path d="M8 3 4 7l4 4"/><path d="M4 7h16"/><path d="m16 21 4-4-4-4"/><path d="M20 17H4"/>',
		'eye'        => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>',
		'search'     => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
		'user'       => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
		'cart'       => '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>',
		'menu'       => '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/>',
		'close'      => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
		'instagram'  => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
		'whatsapp'   => '<path d="M12 2a10 10 0 0 0-8.5 15.3L2 22l4.9-1.4A10 10 0 1 0 12 2zm5 13.3c-.2.6-1.2 1.1-1.7 1.2-.4.1-1 .1-1.6-.1-.3-.1-.8-.2-1.3-.4-2.3-1-3.8-3.3-3.9-3.5-.1-.1-1-1.3-1-2.5 0-1.2.6-1.8.9-2 .2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .6l-.4.6c-.1.2-.3.4-.1.7.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l2 1c.3.1.5.2.5.4.1.1.1.7-.1 1.3z"/>',
		'telegram'   => '<path d="m22 2-11 11"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/>',
		'phone'      => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'pin'        => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
		'mail'       => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
		'arrow-left' => '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
		'calendar'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/>',
		'tag'        => '<path d="M12 2H2v10l9.3 9.3a1 1 0 0 0 1.4 0l8.6-8.6a1 1 0 0 0 0-1.4L12 2z"/><circle cx="7" cy="7" r="1"/>',
		'bag'        => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
		'truck'      => '<path d="M14 18V6a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h2"/><path d="M14 9h4l4 4v4a1 1 0 0 1-1 1h-1"/><circle cx="7" cy="18" r="2"/><path d="M9 18h6"/><circle cx="17" cy="18" r="2"/>',
		'percent'    => '<path d="m19 5-14 14"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
		'card'       => '<rect x="2" y="4" width="20" height="16" rx="3"/><path d="M2 10h20"/>',
		'chevron'    => '<path d="m9 18 6-6-6-6"/>',
	);
	$fill = array('whatsapp');
	$is_fill = in_array($name, $fill, true);
	$paths = isset($icons[$name]) ? $icons[$name] : '';
	if (!$paths) return '';
	return '<svg class="khas-icon' . ($class ? ' ' . esc_attr($class) : '') . '" width="24" height="24" viewBox="0 0 24 24" fill="' . ($is_fill ? 'currentColor' : 'none') . '" stroke="' . ($is_fill ? 'none' : 'currentColor') . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
}

/* ----------------------------------------------------------------
 * سفارشی‌ساز — ساخته‌شده از رجیستری تنظیمات (inc/settings.php)
 * ----------------------------------------------------------------
 * تنظیمات روی گزینه واحد khas_options ذخیره می‌شوند؛ همان گزینه‌ای که
 * پنل مدیریت (پیشخوان > خرازی آس) می‌نویسد. پس سفارشی‌ساز و پنل همیشه
 * همگام‌اند. فیلدهای نوع lines (چند خطی) فقط در پنل مدیریت ویرایش می‌شوند. */
function khas_customize($c) {
	$c->add_panel('khas_panel', array('title' => 'تنظیمات خرازی آس', 'priority' => 30));
	$sections = array('general' => 'اطلاعات و شبکه‌های اجتماعی', 'hero' => 'بخش اول صفحه اصلی', 'categories' => 'تصاویر دسته‌بندی‌ها', 'promos' => 'پیشنهادهای ویژه', 'about' => 'درباره و پانوشت');
	foreach ($sections as $id => $label) { $c->add_section('khas_' . $id, array('title' => $label, 'panel' => 'khas_panel')); }
	$fields = khas_registry()['fields'];
	foreach (khas_registry()['customizer'] as $section => $keys) {
		foreach ($keys as $key) {
			if (!isset($fields[$key])) continue;
			list(, $label, $default, $type) = $fields[$key];
			if ($type === 'lines') continue;
			$id = 'khas_options[' . $key . ']';
			$c->add_setting($id, array('default' => $default, 'type' => 'option', 'sanitize_callback' => khas_sanitize_for($type)));
			if ($type === 'image') {
				$c->add_control(new WP_Customize_Image_Control($c, $id, array('label' => $label, 'section' => 'khas_' . $section)));
			} elseif ($type === 'color') {
				$c->add_control(new WP_Customize_Color_Control($c, $id, array('label' => $label, 'section' => 'khas_' . $section)));
			} else {
				$c->add_control($id, array('label' => $label, 'section' => 'khas_' . $section, 'type' => $type === 'textarea' ? 'textarea' : ($type === 'email' ? 'email' : ($type === 'url' ? 'url' : 'text'))));
			}
		}
	}
}
add_action('customize_register', 'khas_customize');

/* محاسبه سایه تیره/روشن رنگ تأکیدی برای یکدست‌شدن کل قالب.
 * پیش‌تر فقط --accent عوض می‌شد و بیشتر اجزا (پیوندها، قیمت، دکمه‌ها) که از
 * --primary و سایه‌های تیره/روشن استفاده می‌کنند رنگ قدیمی را نگه می‌داشتند. */
function khas_shade_hex($hex, $percent) {
	$hex = ltrim($hex, '#');
	if (strlen($hex) === 3) $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	$out = '#';
	for ($i = 0; $i < 3; $i++) {
		$c = hexdec(substr($hex, $i * 2, 2));
		$c = $percent < 0 ? $c * (1 + $percent / 100) : $c + (255 - $c) * ($percent / 100);
		$out .= str_pad(dechex((int) max(0, min(255, round($c)))), 2, '0', STR_PAD_LEFT);
	}
	return $out;
}
/* چاپ متغیرهای رنگ از تنظیمات پنل در wp_head به khas_css_vars در
 * inc/settings.php منتقل شد؛ اکنون کل پالت (نه فقط رنگ تأکیدی) قابل تغییر است. */

function khas_nav_fallback() {
	/* نشانی صفحه اخبار از تنظیمات «برگه نوشته‌ها» خوانده می‌شود تا با
	 * نامک دلخواه هم درست باشد؛ در نبود آن به /news/ برمی‌گردد. */
	$posts_page = (int) get_option('page_for_posts');
	/* ترتیب: نشانی تنظیمات پنل → برگه نوشته‌ها → مسیر پیش‌فرض */
	$news_url = khas_opt('nav_news_link');
	if (!$news_url) $news_url = $posts_page ? get_permalink($posts_page) : home_url('/news/');
	$contact_url = khas_opt('nav_contact_link');
	if (!$contact_url) $contact_url = khas_contact_url();
	$items = array(
		array(khas_opt('nav_home_text'), home_url('/')),
		array(khas_opt('nav_shop_text'), khas_shop_url()),
		array(khas_opt('nav_news_text'), $news_url),
		array(khas_opt('nav_contact_text'), $contact_url),
	);
	echo '<ul class="nav-menu">';
	foreach ($items as $it) {
		if ($it[0] === '' || !$it[1]) continue;
		echo '<li><a href="' . esc_url($it[1]) . '">' . esc_html($it[0]) . '</a></li>';
	}
	echo '</ul>';
}

/* نشانی برگه تماس: قالب برگه را با نامک contact-us بازسازی می‌کند، اما اگر
 * برگه با نامک دیگری ساخته شده باشد، همان برگه پیدا و پیوند داده می‌شود. */
function khas_contact_url() {
	$custom = khas_opt('nav_contact_link');
	if ($custom) return $custom;
	$page = get_page_by_path('contact-us');
	if ($page && $page->post_status === 'publish') return get_permalink($page);
	foreach (array('تماس-با-ما', 'contact', 'تماس') as $slug) {
		$page = get_page_by_path($slug);
		if ($page && $page->post_status === 'publish') return get_permalink($page);
	}
	return home_url('/contact-us/');
}

add_filter('loop_shop_columns', function () { return 4; });

/* اعلام سازگاری HPOS مخصوص افزونه‌هاست؛ فراخوانی آن از قالب در هر بارگذاری
 * خطای «is not a known WordPress plugin» در گزارش‌های ووکامرس ثبت می‌کرد و
 * حذف شد. قالب با جدول سفارش‌ها کاری ندارد و با HPOS سازگار است. */

/* ----------------------------------------------------------------
 * فرم تماس
 * ---------------------------------------------------------------- */
function khas_contact_send() {
	$back = wp_get_referer();
	if (!$back || wp_validate_redirect($back, '') === '') $back = khas_contact_url();
	$back = remove_query_arg('contact_status', $back);
	/* nonce نامعتبر (معمولاً صفحه کش‌شده یا باز ماندن طولانی صفحه): به‌جای
	 * صفحه سفید «درخواست معتبر نیست»، کاربر به فرم برمی‌گردد با پیام راهنما. */
	if (!isset($_POST['khas_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['khas_nonce'])), 'khas_contact')) {
		wp_safe_redirect(add_query_arg('contact_status', 'expired', $back) . '#contact-form');
		exit;
	}
	$name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
	$email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
	$subject = isset($_POST['subject']) ? sanitize_text_field(wp_unslash($_POST['subject'])) : '';
	$message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
	$trap = isset($_POST['website']) ? sanitize_text_field(wp_unslash($_POST['website'])) : '';
	$ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
	$key = 'khas_contact_' . md5($ip);
	if ($trap) {
		$status = 'success'; // ربات: بدون ارسال، بدون سرنخ
	} elseif (!$name || !is_email($email) || !$message || strlen($message) >= 10000) {
		$status = 'invalid';
	} elseif (get_transient($key)) {
		$status = 'wait';
	} else {
		if ($subject === '') $subject = 'بدون عنوان';
		$body = "نام: $name\nایمیل: $email\n\n$message";
		$ok = wp_mail(get_option('admin_email'), 'پیام سایت: ' . $subject, $body, array('Reply-To: ' . $email));
		$status = $ok ? 'success' : 'error';
		/* محدودیت درخواست فقط برای ارسال موفق اعمال می‌شود تا خطای موقت
		 * ایمیل، کاربر را یک دقیقه پشت فرم حبس نکند. */
		if ($ok) set_transient($key, 1, 60);
	}
	wp_safe_redirect(add_query_arg('contact_status', $status, $back) . '#contact-form');
	exit;
}
add_action('admin_post_nopriv_khas_contact', 'khas_contact_send');
add_action('admin_post_khas_contact', 'khas_contact_send');

/* ----------------------------------------------------------------
 * خبرنامه — بخش‌های مستقل از صفحه‌ساز
 * ---------------------------------------------------------------- */
add_action('init', function () {
	register_post_type('khas_subscriber', array(
		'labels' => array('name' => 'اعضای خبرنامه', 'singular_name' => 'عضو خبرنامه'),
		'public' => false, 'show_ui' => true, 'show_in_menu' => 'khas-panel', 'supports' => array('title'),
		'capability_type' => 'post',
		'capabilities' => array('edit_post' => 'manage_options', 'read_post' => 'manage_options', 'delete_post' => 'manage_options', 'edit_posts' => 'manage_options', 'edit_others_posts' => 'manage_options', 'publish_posts' => 'manage_options', 'read_private_posts' => 'manage_options', 'delete_posts' => 'manage_options', 'delete_private_posts' => 'manage_options', 'delete_published_posts' => 'manage_options', 'delete_others_posts' => 'manage_options', 'edit_private_posts' => 'manage_options', 'edit_published_posts' => 'manage_options', 'create_posts' => 'manage_options'),
		'map_meta_cap' => false,
	));
});

function khas_subscribe() {
	$back = wp_get_referer();
	if (!$back || wp_validate_redirect($back, '') === '') $back = home_url('/');
	$back = remove_query_arg('subscribe_status', $back);
	if (!isset($_POST['khas_sub_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['khas_sub_nonce'])), 'khas_subscribe')) {
		wp_safe_redirect(add_query_arg('subscribe_status', 'expired', $back) . '#newsletter');
		exit;
	}
	$email = isset($_POST['subscriber_email']) ? strtolower(sanitize_email(wp_unslash($_POST['subscriber_email']))) : '';
	$trap = isset($_POST['subscriber_website']) ? sanitize_text_field(wp_unslash($_POST['subscriber_website'])) : '';
	$ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '';
	$key = 'khas_sub_' . md5($ip);
	if ($trap) {
		$status = 'success';
	} elseif (!is_email($email)) {
		/* ایمیل نادرست خطای کاربر است و محدودیت زمانی نمی‌گیرد. */
		$status = 'invalid';
	} elseif (get_transient($key)) {
		/* پیش‌تر در این حالت پیام «عضویت انجام نشد» نمایش داده می‌شد و
		 * محدودیت ۶۰ ثانیه‌ای با ۱۰ ثانیه بازنویسی می‌شد. */
		$status = 'wait';
	} else {
		$query = new WP_Query(array('post_type' => 'khas_subscriber', 'post_status' => array('private', 'publish', 'draft', 'pending'), 'title' => $email, 'posts_per_page' => 1, 'fields' => 'ids', 'no_found_rows' => true));
		if ($query->have_posts()) {
			$status = 'exists';
		} else {
			$id = wp_insert_post(array('post_type' => 'khas_subscriber', 'post_status' => 'private', 'post_title' => $email), true);
			$status = is_wp_error($id) ? 'error' : 'success';
		}
		/* محدودیت درخواست پس از ثبت موفق یا تشخیص تکراری؛ پس از خطای سرور کوتاه. */
		set_transient($key, 1, $status === 'error' ? 10 : 60);
	}
	wp_safe_redirect(add_query_arg('subscribe_status', $status, $back) . '#newsletter');
	exit;
}
add_action('admin_post_nopriv_khas_subscribe', 'khas_subscribe');
add_action('admin_post_khas_subscribe', 'khas_subscribe');

function khas_newsletter() {
	$status = isset($_GET['subscribe_status']) ? sanitize_key(wp_unslash($_GET['subscribe_status'])) : '';
	?>
	<section id="newsletter" class="newsletter"><div class="container newsletter-inner"><div><h2><?php echo esc_html(khas_opt('newsletter_title')); ?></h2><p><?php echo esc_html(khas_opt('newsletter_text')); ?></p></div><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="khas_subscribe"><?php wp_nonce_field('khas_subscribe', 'khas_sub_nonce'); ?><input name="subscriber_website" tabindex="-1" autocomplete="off" class="screen-reader-text" aria-hidden="true"><label class="screen-reader-text" for="subscriber-email"><?php echo esc_html(khas_opt('newsletter_email_label')); ?></label><input id="subscriber-email" name="subscriber_email" type="email" placeholder="<?php echo esc_attr(khas_opt('newsletter_placeholder')); ?>" required><button type="submit"><?php echo esc_html(khas_opt('newsletter_button')); ?></button><?php $msgs = array('success' => khas_opt('newsletter_msg_success'), 'exists' => khas_opt('newsletter_msg_exists'), 'invalid' => khas_opt('newsletter_msg_invalid'), 'wait' => khas_opt('newsletter_msg_wait'), 'expired' => khas_opt('newsletter_msg_expired'), 'error' => khas_opt('newsletter_msg_error')); if (isset($msgs[$status])) echo '<span role="status" class="newsletter-status is-' . esc_attr($status) . '">' . esc_html($msgs[$status]) . '</span>'; ?></form></div></section>
	<?php
}

/* ----------------------------------------------------------------
 * رفع تکرار aria-describedby در حلقه‌های هم‌زمان
 * ----------------------------------------------------------------
 * ووکامرس برای هر دکمه «افزودن به سبد» یک عنصر راهنما با شناسه
 * woocommerce_loop_add_to_cart_link_describedby_{ID} می‌سازد. اگر همان محصول
 * در یک صفحه دو بار (مثلاً بخش محصولات صفحه نخست و ویجت) نمایش داده شود،
 * شناسه تکراری می‌شود و اعتبار HTML و صفحه‌خوان آسیب می‌بیند. راه‌حل کامل:
 * در فیلتر آرگومان‌ها، متن راهنمای نمونه‌های تکراری حذف می‌شود که در قالب
 * ووکامرس هم ارجاع دکمه و هم عنصر راهنما را حذف می‌کند (دسترس‌پذیری دکمه
 * با aria-label خودش حفظ می‌شود و هیچ متنی از صفحه حذف نمی‌شود). فیلتر
 * پیوند زیر فقط پشتیبان نسخه‌های قدیمی‌تر ووکامرس است: اگر در آن‌ها ارجاع
 * برای نمونه تکراری باقی مانده بود، ارجاع حذف می‌شود — نه تغییر نام؛ چون
 * تغییر نام به شناسه‌ای می‌رسد که عنصری با آن وجود ندارد. */
function khas_loop_add_to_cart_link($link, $product, $args) {
	if (!$product || !is_a($product, 'WC_Product')) return $link;
	$id = $product->get_id();
	$describedby = 'aria-describedby="woocommerce_loop_add_to_cart_link_describedby_' . $id . '"';
	if (strpos($link, $describedby) === false) return $link;
	static $seen = array();
	if (!isset($seen[$id])) {
		$seen[$id] = 1;
		return $link;
	}
	$seen[$id]++;
	/* نمونه تکراری: حذف کامل ارجاع به‌جای تغییر نام (ارجاع آویزان نسازد). */
	return str_replace(' ' . $describedby, '', $link);
}
add_filter('woocommerce_loop_add_to_cart_link', 'khas_loop_add_to_cart_link', 10, 3);

add_filter('woocommerce_loop_add_to_cart_args', function ($args, $product) {
	static $seen = array();
	if (!$product || !is_a($product, 'WC_Product')) return $args;
	$id = $product->get_id();
	if (!isset($seen[$id])) { $seen[$id] = 1; return $args; }
	$seen[$id]++;
	unset($args['aria-describedby_text']);
	return $args;
}, 10, 2);

/* ----------------------------------------------------------------
 * ابزارهای محصول: علاقه‌مندی، مقایسه، نمایش سریع
 * ---------------------------------------------------------------- */
function khas_product_tools() {
	global $product;
	if (!$product || !is_a($product, 'WC_Product')) {
		$product = function_exists('wc_get_product') ? wc_get_product(get_the_ID()) : null;
	}
	if (!$product) return;
	$img = wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_thumbnail');
	if (!$img) $img = wc_placeholder_img_src('woocommerce_thumbnail');
	/* قیمت و توضیح خروجی HTML دارند؛ موجودیت‌های &quot; و &#039; درون مقدار
	 * data-* توسط مرورگر آشکارسازی می‌شوند و متن دکمه‌ها را خراب می‌کنند.
	 * اینجا پیش از esc_attr رمزگشایی می‌شوند تا مقدار نهایی دقیقاً متن خالص باشد. */
	$price = wp_strip_all_tags($product->get_price_html());
	$price = html_entity_decode($price, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	$price = trim(preg_replace('/\s+/u', ' ', $price));
	$desc = wp_trim_words(wp_strip_all_tags($product->get_short_description()), 35);
	$desc = html_entity_decode($desc, ENT_QUOTES | ENT_HTML5, 'UTF-8');
	$attrs = ' data-id="' . esc_attr($product->get_id()) . '" data-name="' . esc_attr($product->get_name()) . '" data-url="' . esc_url(get_permalink($product->get_id())) . '" data-image="' . esc_url($img) . '" data-price="' . esc_attr($price) . '" data-description="' . esc_attr($desc) . '"';
	echo '<div class="product-tools"><button type="button" class="save-product" aria-label="افزودن به علاقه‌مندی‌ها" aria-pressed="false"' . $attrs . '>' . khas_icon('heart') . '</button><button type="button" class="compare-product" aria-label="افزودن به مقایسه" aria-pressed="false"' . $attrs . '>' . khas_icon('compare') . '</button><button type="button" class="quick-product" aria-label="نمایش سریع"' . $attrs . '>' . khas_icon('eye') . '</button></div>';
}
add_action('woocommerce_after_shop_loop_item', 'khas_product_tools', 30);

/* تیتر کارت محصول: پیوند و تیتر خالی ووکامرس را پر می‌کند (سازگاری با نسخه‌های
 * مختلف ووکامرس که ممکن است پیوند کارت را نبندند). */
add_action('woocommerce_after_shop_loop_item', function () {
	if (!function_exists('woocommerce_template_loop_product_link_close')) return;
	if (!has_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close')) {
		woocommerce_template_loop_product_link_close();
	}
}, 100);

/* فهرست شناسه محصولات پیش‌فرض: از تنظیمات «شناسه محصولات بخش اول» خوانده
 * می‌شود تا هیچ شناسه‌ای در کد ثابت نماند. */
function khas_default_products() {
	$raw = (string) khas_opt('home_ids');
	$ids = array();
	foreach (preg_split('/[\s,،]+/u', $raw, -1, PREG_SPLIT_NO_EMPTY) as $v) {
		$id = absint($v);
		if ($id) $ids[] = $id;
	}
	return $ids;
}

add_action('widgets_init', function () {
	register_sidebar(array(
		'name' => 'نماد اعتماد پانوشت',
		'id' => 'footer-trust',
		'description' => 'نماد اعتماد، تصویر یا متن دلخواه برای ستون چهارم پانوشت.',
		'before_widget' => '<div class="footer-widget">',
		'after_widget' => '</div>',
		/* سطح تیتر هم‌سطح تیتر ستون‌های پانوشت (h3) انتخاب شد تا ساختار
		 * تیترهای صفحه پیوسته بماند. */
		'before_title' => '<h3>',
		'after_title' => '</h3>',
	));
});

function khas_home_products($key, $count, $popular = false) {
	if (!class_exists('WooCommerce')) return;
	$raw = (string) khas_opt($key, '');
	$pieces = preg_split('/[\s,،]+/u', $raw, -1, PREG_SPLIT_NO_EMPTY);
	$ids = array();
	foreach ($pieces as $v) {
		$id = absint($v);
		if ($id && get_post_type($id) === 'product' && get_post_status($id) === 'publish') $ids[] = $id;
	}
	if ($ids) {
		$ids = array_slice(array_unique($ids), 0, 24);
		/* orderby=post__in ترتیب شناسه‌های واردشده را حفظ می‌کند. */
		echo do_shortcode('[products ids="' . esc_attr(implode(',', $ids)) . '" columns="4" orderby="post__in" order="ASC"]');
	} elseif ($popular) {
		echo do_shortcode('[products limit="' . (int) $count . '" columns="4" best_selling="true"]');
	} else {
		echo do_shortcode('[products limit="' . (int) $count . '" columns="4" orderby="menu_order" order="ASC"]');
	}
}

function khas_product_short() {
	global $product;
	if ($product && $product->get_short_description()) {
		echo '<p class="product-short">' . esc_html(wp_trim_words(wp_strip_all_tags($product->get_short_description()), 12, '…')) . '</p>';
	}
}
add_action('woocommerce_after_shop_loop_item_title', 'khas_product_short', 5);

function khas_stock_badge() {
	global $product;
	if ($product && !$product->is_in_stock()) echo '<span class="khas-out-stock">ناموجود</span>';
}
add_action('woocommerce_before_shop_loop_item_title', 'khas_stock_badge', 11);

/* ----------------------------------------------------------------
 * به‌روزرسانی زنده شمارنده سبد خرید در هدر (AJAX ووکامرس)
 * ---------------------------------------------------------------- */
function khas_cart_count_html() {
	$count = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="khas-cart-count' . ($count ? '' : ' is-empty') . '">' . esc_html($count) . '</span>';
}
add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
	$fragments['span.khas-cart-count'] = khas_cart_count_html();
	return $fragments;
});

/* خلاصه نوشته‌ها برای کارت‌های خبری */
add_filter('excerpt_length', function () { return 24; }, 999);
add_filter('excerpt_more', function () { return ' …'; }, 999);

/* ----------------------------------------------------------------
 * سئو — بدون نیاز به افزونه (در صورت فعال بودن افزونه سئو، غیرفعال می‌شود)
 * ---------------------------------------------------------------- */
function khas_seo_active() {
	return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION');
}

function khas_trim_desc($text, $chars = 160) {
	$text = trim(preg_replace('/\s+/u', ' ', wp_strip_all_tags((string) $text)));
	if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $chars) {
		$text = function_exists('mb_substr') ? mb_substr($text, 0, $chars - 1, 'UTF-8') : substr($text, 0, $chars);
		$text = rtrim($text) . ' …';
	}
	return $text;
}

function khas_current_url() {
	/* برای نوشته/برگه/محصول، نشانی رسمی خود وردپرس (trailing slash و
	 * رمزگذاری یکسان) استفاده می‌شود تا canonical قالب با canonical هسته
	 * تعارض نداشته باشد. برای بایگانی‌ها از get_pagenum_link استفاده می‌شود
	 * چون با هر سبک پیوند یکتا (زیبا یا ساده) و پارامترهای جستجو درست
	 * ساخته می‌شود؛ ساخت دستی مسیر با پیوند ساده (?cat=…) به نشانی نادرست
	 * می‌رسید. */
	if (is_singular()) {
		$post_id = get_queried_object_id();
		if ($post_id) {
			$url = get_permalink($post_id);
			if (get_query_var('page') > 1) $url = add_query_arg('page', (int) get_query_var('page'), $url);
			return esc_url_raw($url);
		}
	}
	$paged = max(1, (int) get_query_var('paged'));
	return esc_url_raw(get_pagenum_link($paged));
}

function khas_meta_description_text() {
	$d = '';
	if (is_front_page()) {
		$page_for_front = get_option('page_on_front');
		if ($page_for_front && get_post($page_for_front) && has_excerpt($page_for_front)) {
			$d = get_the_excerpt($page_for_front);
		} elseif (khas_opt('hero_text')) {
			$d = khas_opt('hero_text');
		} else {
			$d = get_bloginfo('description');
		}
	} elseif (is_singular()) {
		$post = get_post();
		if ($post) $d = has_excerpt($post) ? get_the_excerpt($post) : wp_trim_words(wp_strip_all_tags(strip_shortcodes($post->post_content)), 40, '');
	} elseif (is_home() && !is_front_page()) {
		$posts_page = (int) get_option('page_for_posts');
		$d = ($posts_page && has_excerpt($posts_page)) ? get_the_excerpt($posts_page) : get_bloginfo('description');
	} elseif (function_exists('is_shop') && is_shop() && !is_search()) {
		$shop_id = function_exists('wc_get_page_id') ? wc_get_page_id('shop') : 0;
		if ($shop_id > 0 && has_excerpt($shop_id)) $d = get_the_excerpt($shop_id);
		else $d = sprintf(khas_opt('seo_home_desc'), get_bloginfo('name')) . (get_bloginfo('description') ? ' — ' . get_bloginfo('description') : '');
	} elseif (is_category() || is_tag() || is_tax()) {
		$d = term_description();
		if (!trim(wp_strip_all_tags((string) $d))) $d = single_term_title('', false) . ' — ' . get_bloginfo('name');
	} elseif (is_search()) {
		$d = sprintf(khas_opt('seo_search_desc'), get_search_query(false), get_bloginfo('name'));
	} elseif (is_archive()) {
		$d = wp_strip_all_tags(get_the_archive_title()) . ' — ' . get_bloginfo('name');
	}
	return khas_trim_desc($d);
}

function khas_og_image_url() {
	$img = '';
	if (is_singular()) $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
	if (!$img && is_front_page()) $img = khas_image('hero_image');
	if (!$img) {
		$logo_id = get_theme_mod('custom_logo');
		if ($logo_id) $img = wp_get_attachment_image_url($logo_id, 'full');
	}
	return $img ? esc_url_raw($img) : '';
}

function khas_breadcrumb_items() {
	$items = array(array('name' => get_bloginfo('name'), 'url' => home_url('/')));
	if (function_exists('is_product') && is_product()) {
		$shop_id = function_exists('wc_get_page_id') ? wc_get_page_id('shop') : 0;
		if ($shop_id && get_post($shop_id)) $items[] = array('name' => get_the_title($shop_id), 'url' => get_permalink($shop_id));
		$terms = get_the_terms(get_the_ID(), 'product_cat');
		if ($terms && !is_wp_error($terms)) {
			$t = $terms[0];
			$chain = array();
			while ($t && $t->parent) {
				$parent = get_term($t->parent, 'product_cat');
				if (!$parent || is_wp_error($parent)) break;
				$chain[] = $parent;
				$t = $parent;
			}
			foreach (array_reverse($chain) as $a) {
				$link = get_term_link($a);
				if (!is_wp_error($link)) $items[] = array('name' => $a->name, 'url' => $link);
			}
			$link = get_term_link($terms[0]);
			if (!is_wp_error($link)) $items[] = array('name' => $terms[0]->name, 'url' => $link);
		}
		$items[] = array('name' => get_the_title(), 'url' => get_permalink());
	} elseif (is_singular('post')) {
		$posts_page = (int) get_option('page_for_posts');
		if ($posts_page && get_post($posts_page)) $items[] = array('name' => get_the_title($posts_page), 'url' => get_permalink($posts_page));
		$cats = get_the_category();
		if ($cats) {
			$link = get_category_link($cats[0]);
			if (!is_wp_error($link)) $items[] = array('name' => $cats[0]->name, 'url' => $link);
		}
		$items[] = array('name' => get_the_title(), 'url' => get_permalink());
	} elseif (is_page()) {
		foreach (array_reverse(get_ancestors(get_the_ID(), 'page')) as $aid) {
			$items[] = array('name' => get_the_title($aid), 'url' => get_permalink($aid));
		}
		$items[] = array('name' => get_the_title(), 'url' => get_permalink());
	} elseif (function_exists('is_shop') && is_shop()) {
		$shop_id = function_exists('wc_get_page_id') ? wc_get_page_id('shop') : 0;
		$items[] = array('name' => ($shop_id && get_post($shop_id)) ? get_the_title($shop_id) : khas_opt('nav_shop_text'), 'url' => khas_shop_url());
	} elseif (function_exists('is_product_taxonomy') && is_product_taxonomy()) {
		$q = get_queried_object();
		if ($q && !is_wp_error($q)) {
			$link = get_term_link($q);
			if (!is_wp_error($link)) $items[] = array('name' => $q->name, 'url' => $link);
		}
	} elseif (is_home() && !is_front_page()) {
		$posts_page = (int) get_option('page_for_posts');
		$items[] = array('name' => ($posts_page && get_post($posts_page)) ? get_the_title($posts_page) : khas_opt('nav_news_text'), 'url' => $posts_page ? get_permalink($posts_page) : home_url('/'));
	} elseif (is_category() || is_tag() || is_tax()) {
		$q = get_queried_object();
		if ($q && !is_wp_error($q)) {
			$link = get_term_link($q);
			if (!is_wp_error($link)) $items[] = array('name' => $q->name, 'url' => $link);
		}
	} elseif (is_post_type_archive()) {
		$items[] = array('name' => post_type_archive_title('', false), 'url' => get_post_type_archive_link(get_query_var('post_type')));
	} elseif (is_archive()) {
		$items[] = array('name' => wp_strip_all_tags(get_the_archive_title()), 'url' => get_pagenum_link(1));
	}
	return $items;
}

/* noindex برای نتایج جستجو و صفحه 404 از طریق فیلتر هسته (بدون تگ robots تکراری).
 * فیلتر باید هنگام بارگذاری قالب ثبت شود چون هسته تگ robots را در اولویت ۱
 * از wp_head چاپ می‌کند و ثبت دیرهنگام بی‌اثر است. پیش‌فرض‌های هسته مثل
 * max-image-preview حفظ می‌شوند و فقط وضعیت ایندکس تنظیم می‌شود. */
function khas_robots($robots) {
	if (khas_seo_active()) return $robots;
	if (is_search() || is_404()) {
		$robots['noindex'] = true;
		$robots['follow'] = true;
		unset($robots['noarchive']);
	}
	return $robots;
}
add_filter('wp_robots', 'khas_robots', 999);

function khas_seo_head() {
	/* پیش‌بارگذاری فونت برای سرعت نمایش (LCP) */
	echo '<link rel="preload" href="' . esc_url(get_template_directory_uri() . '/assets/fonts/Vazirmatn-Regular.woff2') . '" as="font" type="font/woff2" crossorigin>' . "\n";
	/* رنگ نوار مرورگر از تنظیمات «رنگ‌ها» خوانده می‌شود (پیش‌تر ثابت بود). */
	echo '<meta name="theme-color" content="' . esc_attr(khas_color('color_dark', '#10231f')) . '">' . "\n";
	if (khas_seo_active()) return; // افزونه سئو فعال است؛ از متاهای آن استفاده می‌شود

	/* ربات‌ها: نتایج جستجو و صفحه 404 ایندکس نشوند. هسته وردپرس خودش تگ
	 * robots را چاپ می‌کند؛ پس به‌جای تگ جداگانه، فقط فیلتر هسته تغییر داده
	 * می‌شود (تگ تکراری/متناقض ساخته نمی‌شود).
	 * توجه: فیلتر wp_robots در سطح بالای فایل ثبت شده است، نه اینجا؛ زیرا
	 * هسته تگ robots را در اولویت ۱ از wp_head چاپ می‌کند و افزودن فیلتر
	 * در اولویت ۲ دیگر اثری روی خروجی همین صفحه ندارد. */

	$desc = khas_meta_description_text();
	if ($desc) echo '<meta name="description" content="' . esc_attr($desc) . '">' . "\n";

	/* canonical: هسته وردپرس برای نوشته‌ها و برگه‌ها هم تگ canonical چاپ
	 * می‌کند؛ برای پرهیز از دو تگ متضاد، تگ هسته برداشته می‌شود. */
	remove_action('wp_head', 'rel_canonical');
	$canonical = khas_current_url();
	if ($canonical) echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\n";

	/* Open Graph */
	$type = 'website';
	if (function_exists('is_product') && is_product()) $type = 'product';
	elseif (is_singular('post')) $type = 'article';
	$img = khas_og_image_url();
	echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
	echo '<meta property="og:locale" content="' . esc_attr(get_locale()) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr($type) . '">' . "\n";
	if ($canonical) echo '<meta property="og:url" content="' . esc_url($canonical) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
	if ($desc) echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
	if ($img) {
		echo '<meta property="og:image" content="' . esc_url($img) . '">' . "\n";
		echo '<meta property="og:image:alt" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
	}

	/* توییتر / X */
	echo '<meta name="twitter:card" content="' . ($img ? 'summary_large_image' : 'summary') . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
	if ($desc) echo '<meta name="twitter:description" content="' . esc_attr($desc) . '">' . "\n";
	if ($img) echo '<meta name="twitter:image" content="' . esc_url($img) . '">' . "\n";

	/* داده ساخت‌یافته JSON-LD */
	$graph = array();

	$org = array('@type' => 'OnlineStore', '@id' => home_url('/#organization'), 'name' => get_bloginfo('name'), 'url' => home_url('/'), 'telephone' => khas_opt('phone', '09385066182'), 'email' => khas_opt('email', 'info@kharrazias.ir'), 'address' => array('@type' => 'PostalAddress', 'streetAddress' => khas_opt('address', 'بومهن، پاساژ خسروتاش، زیر لاین طلافروش‌ها'), 'addressCountry' => 'IR'));
	$same = array();
	foreach (array('instagram', 'whatsapp', 'telegram') as $net) {
		$u = khas_opt($net, '');
		if ($u) $same[] = $u;
	}
	if ($same) $org['sameAs'] = $same;
	/* لوگوی سازمان باید لوگوی سایت باشد، نه تصویر شاخص صفحه جاری. */
	$logo_id = get_theme_mod('custom_logo');
	$logo = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : '';
	if (!$logo && khas_upload_exists('2025/12/logo1t.png')) $logo = khas_upload('2025/12/logo1t.png');
	if ($logo) $org['logo'] = esc_url_raw($logo);
	$graph[] = $org;

	$graph[] = array('@type' => 'WebSite', '@id' => home_url('/#website'), 'url' => home_url('/'), 'name' => get_bloginfo('name'), 'inLanguage' => str_replace('_', '-', get_locale()), 'publisher' => array('@id' => home_url('/#organization')), 'potentialAction' => array('@type' => 'SearchAction', 'target' => array('@type' => 'EntryPoint', 'urlTemplate' => home_url('/') . '?s={search_term_string}&post_type=product'), 'query-input' => 'required name=search_term_string'));

	$crumbs = khas_breadcrumb_items();
	if (count($crumbs) > 1 && !is_404() && !is_search()) {
		$elements = array();
		$pos = 1;
		foreach ($crumbs as $c) {
			$elements[] = array('@type' => 'ListItem', 'position' => $pos++, 'name' => $c['name'], 'item' => $c['url']);
		}
		$graph[] = array('@type' => 'BreadcrumbList', '@id' => $canonical ? $canonical . '#breadcrumb' : home_url('/#breadcrumb'), 'itemListElement' => $elements);
	}

	if (function_exists('is_product') && is_product()) {
		$product = wc_get_product(get_the_ID());
		if ($product) {
			/* شناسه و برند فروشگاه در اسکیمای محصول */
			$brand_name = khas_opt('brand', get_bloginfo('name'));
			if (!$brand_name) $brand_name = get_bloginfo('name');
			$p_brand = array('@type' => 'Brand', 'name' => $brand_name);
			$images = array();
			$main = wp_get_attachment_image_url($product->get_image_id(), 'large');
			if ($main) $images[] = $main;
			foreach (array_slice($product->get_gallery_image_ids(), 0, 4) as $gid) {
				$u = wp_get_attachment_image_url($gid, 'large');
				if ($u) $images[] = $u;
			}
			$p = array('@type' => 'Product', '@id' => get_permalink() . '#product', 'name' => $product->get_name(), 'url' => get_permalink());
			if ($product->get_sku()) $p['sku'] = $product->get_sku();
			if ($images) $p['image'] = $images;
			$pd = $product->get_short_description() ? $product->get_short_description() : $product->get_description();
			if ($pd) $p['description'] = khas_trim_desc(wp_strip_all_tags($pd), 300);
			/* ارز: گوگل فقط کد ISO 4217 می‌پذیرد و «IRT» خودش کد ISO نیست.
			 * برای همین تومان و هزار تومان به ریال (IRR) با تبدیل دقیق ارزش
			 * نگاشت می‌شوند: ۱ تومان = ۱۰ ریال و ۱ هزار تومان = ۱۰۰۰۰ ریال.
			 * ارزش عددی داده ساخت‌یافته با قیمت نمایش‌داده‌شده یکسان می‌ماند
			 * و فقط واحد به کد مجاز تغییر می‌کند. سایر واحدهای سه‌حرفی
			 * بدون تغییر گزارش می‌شوند. */
			$schema_currency = get_woocommerce_currency();
			$schema_price = function_exists('wc_get_price_to_display') ? wc_get_price_to_display($product) : (float) $product->get_price();
			if ($schema_currency === 'IRT') {
				$schema_currency = 'IRR';
				$schema_price = $schema_price * 10;
			} elseif ($schema_currency === 'IRHT') {
				$schema_currency = 'IRR';
				$schema_price = $schema_price * 10000;
			} elseif (!preg_match('/^[A-Z]{3}$/', (string) $schema_currency)) {
				$schema_currency = 'IRR';
			}
			$offers = array('@type' => 'Offer', 'url' => get_permalink(), 'priceCurrency' => $schema_currency, 'availability' => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock', 'itemCondition' => 'https://schema.org/NewCondition');
			if ($schema_price) $offers['price'] = number_format($schema_price, 2, '.', '');
			/* موجودی عددی برای محصولات دارای مدیریت انبار */
			if ($product->managing_stock() && $product->get_stock_quantity() !== null) {
				$offers['inventoryLevel'] = array('@type' => 'QuantitativeValue', 'value' => (int) $product->get_stock_quantity());
			}
			$p['offers'] = $offers;
			$p['brand'] = $p_brand;
			/* reviewCount ویژگی معتبر Product نیست و فقط داخل AggregateRating می‌آید. */
			if ($product->get_review_count()) {
				$p['aggregateRating'] = array('@type' => 'AggregateRating', 'ratingValue' => (float) $product->get_average_rating(), 'reviewCount' => (int) $product->get_review_count());
			}
			$graph[] = $p;
		}
	} elseif (is_singular('post')) {
		$post = get_post();
		if ($post) {
			$a = array('@type' => 'Article', '@id' => get_permalink() . '#article', 'headline' => khas_trim_desc(get_the_title($post), 110), 'datePublished' => get_the_date('c', $post), 'dateModified' => get_the_modified_date('c', $post), 'author' => array('@type' => 'Person', 'name' => get_the_author_meta('display_name', $post->post_author)), 'mainEntityOfPage' => get_permalink(), 'publisher' => array('@id' => home_url('/#organization')));
			$t = get_the_post_thumbnail_url($post, 'large');
			if ($t) $a['image'] = $t;
			$graph[] = $a;
		}
	}

	if ($graph) {
		echo '<script type="application/ld+json">' . wp_json_encode(array('@context' => 'https://schema.org', '@graph' => $graph), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
	}
}
add_action('wp_head', 'khas_seo_head', 2);

/* حفظ واحدهای پولی فروشگاه در صورت غیرفعال‌شدن افزونه فارسی‌ساز. این فیلتر فقط نمایش نام واحد است و مبلغ را تبدیل نمی‌کند. */
add_filter('woocommerce_currencies', function ($currencies) {
	if (!isset($currencies['IRT'])) $currencies['IRT'] = 'تومان ایران';
	if (!isset($currencies['IRHT'])) $currencies['IRHT'] = 'هزار تومان ایران';
	return $currencies;
});
add_filter('woocommerce_currency_symbol', function ($symbol, $currency) {
	if ($currency === 'IRT') return 'تومان';
	if ($currency === 'IRHT') return 'هزار تومان';
	return $symbol;
}, 10, 2);

function khas_torob_login() {
	$plugins = (array) get_option('active_plugins', array());
	if (is_multisite()) $plugins = array_merge($plugins, array_keys((array) get_site_option('active_sitewide_plugins', array())));
	$active = false;
	foreach ($plugins as $plugin) {
		if (strpos($plugin, 'products-extractor-for-woocommerce/') === 0) { $active = true; break; }
	}
	if ($active) {
		$target = class_exists('WooCommerce') ? wp_make_link_relative(wc_get_page_permalink('myaccount')) : '/';
		$url = add_query_arg('redirect_to', $target, rest_url('torob-api/v1/login/start'));
		echo '<p class="khas-torob-login"><a class="button" href="' . esc_url($url) . '">ورود با ترب</a></p>';
	}
}
add_action('woocommerce_login_form_end', 'khas_torob_login');

function khas_single_tools() {
	echo '<div class="single-product-tools">';
	khas_product_tools();
	echo '</div>';
}
add_action('woocommerce_after_add_to_cart_form', 'khas_single_tools', 20);

/* سفارشی‌ساز «بخش دوم» (عناوین و پیوندهای بخش‌ها) با بازطراحی 1.4.0 در
 * همان khas_customize بالای فایل ادغام شد؛ همه فیلدها از رجیستری تنظیمات
 * ساخته می‌شوند و روی گزینه واحد khas_options ذخیره می‌شوند. */
