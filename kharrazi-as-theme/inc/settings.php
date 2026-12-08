<?php
/**
 * خرازی آس — رجیستری تنظیمات قالب (نسخه 1.4.1)
 *
 * همه متن‌ها، تصاویر، رنگ‌ها و پیوندهای قابل تغییر قالب در همین فایل
 * تعریف می‌شوند؛ پنل مدیریت (پیشخوان > خرازی آس) و سفارشی‌ساز هر دو از
 * همین رجیستری ساخته می‌شوند و در یک گزینه واحد (khas_options) ذخیره می‌کنند.
 */
if (!defined('ABSPATH')) exit;

/* ----------------------------------------------------------------
 * رجیستری تنظیمات
 * ----------------------------------------------------------------
 * قالب هر فیلد: کلید => آرایه( زبانه، برچسب، مقدار پیش‌فرض، نوع، توضیح )
 * نوع‌ها: text، textarea، url، email، image، color، lines (چند خط «عنوان | مقدار»)
 */
function khas_registry() {
	static $r = null;
	if ($r !== null) return $r;
	$r = array(
		'tabs' => array(
			'general' => 'عمومی و اطلاعات فروشگاه',
			'home'    => 'صفحه نخست',
			'shop'    => 'فروشگاه',
			'contact' => 'تماس با ما',
			'header'  => 'هدر و پنجره‌ها',
			'blog'    => 'وبلاگ و جستجو',
			'footer'  => 'پانوشت و خبرنامه',
			'colors'  => 'رنگ‌ها',
		),
		'fields' => array(
			/* ---- عمومی ---- */
			'top_text'   => array('general', 'متن نوار بالای سایت', 'فروشگاه لوازم خرازی و خیاطی در بومهن', 'text', 'اگر منوی «نوار بالا» تعیین شده باشد، منو جای این متن را می‌گیرد.'),
			'phone'      => array('general', 'تلفن فروشگاه', '09385066182', 'text', 'در پیوند تماس (tel:) ارقام فارسی به لاتین تبدیل می‌شود.'),
			'email'      => array('general', 'ایمیل فروشگاه', 'info@kharrazias.ir', 'email', ''),
			'address'    => array('general', 'آدرس فروشگاه', 'بومهن، پاساژ خسروتاش، زیر لاین طلافروش‌ها', 'text', ''),
			'brand'      => array('general', 'نام برند فروشگاه (برای سئو)', '', 'text', ''),
			'instagram'  => array('general', 'پیوند اینستاگرام', 'https://www.instagram.com/kharrazi_as/', 'url', ''),
			'whatsapp'   => array('general', 'پیوند واتساپ', 'https://wa.me/989385066182', 'url', ''),
			'telegram'   => array('general', 'پیوند تلگرام', 'https://t.me/989385066182', 'url', ''),
			'logo_image' => array('general', 'تصویر لوگوی پیش‌فرض', '', 'image', 'اگر لوگوی سایت در «سفارشی‌سازی > هویت سایت» انتخاب نشده باشد، این تصویر در هدر نمایش داده می‌شود. خالی باشد نام سایت به‌صورت متن نشان داده می‌شود.'),
			'logo_width' => array('general', 'عرض لوگو در هدر (پیکسل)', '140', 'text', 'ارتفاع به‌صورت خودکار متناسب می‌شود.'),
			/* ---- متن‌های عمومی رابط کاربری (این‌ها پیش‌تر در قالب ثابت بودند) ---- */
			'site_home_label'    => array('general', 'برچسب «خانه» در مسیر صفحه', 'خانه', 'text', 'در نان‌آ و پیوند لوگو استفاده می‌شود.'),
			'skip_link_text'     => array('general', 'متن پیوند «پرش به محتوا»', 'پرش به محتوا', 'text', 'برای کاربران صفحه‌خوان؛ خالی باشد پیوند حذف می‌شود.'),
			'header_search_label'=> array('general', 'برچسب دسترس‌پذیری جستجوی هدر', 'جستجو', 'text', 'فقط برای صفحه‌خوان‌ها خوانده می‌شود.'),
			'header_cats_aria'   => array('general', 'برچسب دسترس‌پذیری نوار دسته‌ها', 'دسته‌بندی محصولات', 'text', ''),
			'header_address_prefix' => array('general', 'پیشوند آدرس در هدر', 'آدرس:', 'text', ''),
			'breadcrumb_aria'    => array('general', 'برچسب دسترس‌پذیری نان‌آ', 'مسیر صفحه', 'text', ''),
			'menu_open_label'    => array('general', 'برچسب دکمه باز کردن منو', 'باز کردن منو', 'text', ''),
			'menu_close_label'   => array('general', 'برچسب دکمه بستن منو', 'بستن منو', 'text', ''),
			'dialog_close_label' => array('general', 'برچسب دکمه بستن پنجره‌ها', 'بستن', 'text', ''),
			'pagination_aria'    => array('general', 'برچسب دسترس‌پذیری صفحه‌بندی', 'صفحه‌بندی', 'text', ''),
			'pagination_prev'    => array('general', 'متن دکمه صفحه قبل', '‹ قبلی', 'text', ''),
			'pagination_next'    => array('general', 'متن دکمه صفحه بعد', 'بعدی ›', 'text', ''),
			/* ---- منوی پیش‌فرض (وقتی هنوز منویی ساخته نشده) ---- */
			'nav_home_text'      => array('general', 'منوی پیش‌فرض — خانه', 'صفحه نخست', 'text', ''),
			'nav_shop_text'      => array('general', 'منوی پیش‌فرض — فروشگاه', 'فروشگاه', 'text', ''),
			'nav_news_text'      => array('general', 'منوی پیش‌فرض — اخبار', 'اخبار', 'text', ''),
			'nav_contact_text'   => array('general', 'منوی پیش‌فرض — تماس با ما', 'تماس با ما', 'text', ''),
			'nav_news_link'      => array('general', 'نشانی صفحه اخبار', '', 'url', 'خالی باشد از «برگه نوشته‌ها» یا /news/ استفاده می‌شود.'),
			'nav_contact_link'   => array('general', 'نشانی صفحه تماس با ما', '', 'url', 'خالی باشد برگه‌ای با نامک contact-us یا تماس-با-ما پیدا می‌شود.'),
			/* ---- پیوندهای صفحه‌بندی/دسته‌های هدر ---- */
			'quick_cat_1_label' => array('general', 'نوار دسته‌های هدر — مورد ۱', 'لوازم خیاطی', 'text', 'وقتی منویی برای «منوی دسته‌بندی‌ها» تعیین نشده باشد، این نوار نمایش داده می‌شود.'),
			'quick_cat_1_link'  => array('general', 'نوار دسته‌های هدر — نشانی ۱', '', 'url', 'خالی باشد دسته‌ای با همین عنوان جستجو می‌شود.'),
			'quick_cat_2_label' => array('general', 'نوار دسته‌های هدر — مورد ۲', 'نخ و کاموا', 'text', ''),
			'quick_cat_2_link'  => array('general', 'نوار دسته‌های هدر — نشانی ۲', '', 'url', ''),
			'quick_cat_3_label' => array('general', 'نوار دسته‌های هدر — مورد ۳', 'دکمه و زیپ', 'text', ''),
			'quick_cat_3_link'  => array('general', 'نوار دسته‌های هدر — نشانی ۳', '', 'url', ''),
			'quick_cat_4_label' => array('general', 'نوار دسته‌های هدر — مورد ۴', 'همه محصولات', 'text', ''),
			'quick_cat_4_link'  => array('general', 'نوار دسته‌های هدر — نشانی ۴', '', 'url', 'خالی باشد به صفحه فروشگاه پیوند می‌خورد.'),
			/* ---- صفحه نخست ---- */
			'hero_title'           => array('home', 'بخش اول — عنوان', 'همه لوازم خرازی، یک‌جا و همیشه در دسترس', 'text', ''),
			'hero_text'            => array('home', 'بخش اول — توضیح', 'خرید انواع لوازم خرازی و خیاطی با تنوع بالا، قیمت مناسب و دسترسی سریع', 'textarea', ''),
			'hero_extra'           => array('home', 'بخش اول — متن تکمیلی', 'مناسب مصرف خانگی، خیاط‌ها و هنرجویان', 'text', ''),
			'hero_chip'            => array('home', 'بخش اول — برچسب بالای دکمه', 'ارتباط مستقیم با خرازی آس', 'text', ''),
			'hero_button_text'     => array('home', 'بخش اول — متن دکمه', 'مشاهده محصولات', 'text', ''),
			'hero_button_link'     => array('home', 'بخش اول — نشانی دکمه', '', 'url', 'خالی باشد به صفحه فروشگاه پیوند می‌خورد.'),
			'hero_image'           => array('home', 'بخش اول — تصویر پس‌زمینه', 'assets/images/hero-default.svg', 'image', 'خالی بماند از تصویر زمینه داخلی قالب استفاده می‌شود.'),
			'tile_needle_title'    => array('home', 'کاشی سوزن — عنوان', 'انواع سوزن خیاطی', 'text', ''),
			'tile_needle_text'     => array('home', 'کاشی سوزن — زیرعنوان', 'از 10 هزار تومان', 'text', ''),
			'tile_needle_link'     => array('home', 'کاشی سوزن — نشانی دکمه', '', 'url', 'خالی باشد به صفحه فروشگاه پیوند می‌خورد.'),
			'tile_needle_link_label' => array('home', 'کاشی سوزن — برچسب دکمه', 'مشاهده محصولات سوزن', 'text', 'برای صفحه‌خوان‌ها.'),
			'needle_image'         => array('home', 'کاشی سوزن — تصویر', 'assets/images/promo-default.svg', 'image', ''),
			'tile_buttons_title'   => array('home', 'کاشی دکمه — عنوان', 'انواع دکمه', 'text', ''),
			'tile_buttons_text'    => array('home', 'کاشی دکمه — زیرعنوان', 'بهترین کیفیت', 'text', ''),
			'tile_buttons_link'    => array('home', 'کاشی دکمه — نشانی دکمه', '', 'url', 'خالی باشد به دسته «دکمه» پیوند می‌خورد.'),
			'tile_buttons_link_label' => array('home', 'کاشی دکمه — برچسب دکمه', 'مشاهده دکمه‌ها', 'text', 'برای صفحه‌خوان‌ها.'),
			'button_image'         => array('home', 'کاشی دکمه — تصویر', 'assets/images/promo-default.svg', 'image', ''),
			'sale_title'           => array('home', 'کاشی تخفیف — عنوان', 'تخفیف ویژه خرازی', 'text', ''),
			'sale_text'            => array('home', 'کاشی تخفیف — توضیح', 'منتخبی از محصولات خرازی با قیمت استثنایی', 'textarea', ''),
			'sale_note'            => array('home', 'کاشی تخفیف — یادداشت', 'فرصت محدود', 'text', ''),
			'sale_button_text'     => array('home', 'کاشی تخفیف — متن دکمه', 'خرید با تخفیف', 'text', ''),
			'sale_button_link'     => array('home', 'کاشی تخفیف — نشانی دکمه', '', 'url', 'خالی باشد به صفحه فروشگاه پیوند می‌خورد.'),
			'sale_image'           => array('home', 'کاشی تخفیف — تصویر', 'assets/images/sale-default.svg', 'image', 'این کاشی متن سفید دارد؛ تصویری با زمینه تیره انتخاب کنید یا شفافیت لایه تیره را در فیلد بعدی زیاد کنید.'),
			'sale_overlay'         => array('home', 'کاشی تخفیف — شفافیت لایه تیره', '45', 'text', 'عددی بین ۰ تا ۹۵ (درصد). بیشتر = متن خواناتر روی تصویرهای روشن.'),
			'home_ids'             => array('home', 'شناسه محصولات بخش اول', '', 'text', 'اختیاری — با کاما جدا کنید؛ خالی باشد محصولات به‌صورت خودکار انتخاب می‌شوند.'),
			'products_heading'     => array('home', 'محصولات اول — عنوان', 'محصولات پرفروش خرازی', 'text', ''),
			'products_subtitle'    => array('home', 'محصولات اول — توضیح', 'محبوب‌ترین لوازم خرازی که بیشترین انتخاب مشتریان را داشته‌اند', 'text', ''),
			'categories_heading'   => array('home', 'دسته‌بندی‌ها — عنوان', 'خرید بر اساس دسته‌بندی خرازی', 'text', ''),
			'categories_subtitle'  => array('home', 'دسته‌بندی‌ها — توضیح', 'محصولات خرازی را سریع‌تر و راحت‌تر بر اساس نوع کاربرد انتخاب کنید', 'text', ''),
			'cat1'       => array('home', 'تصویر لوازم هنری', 'assets/images/cat-default.svg', 'image', ''),
			'cat1_label' => array('home', 'عنوان لوازم هنری', 'لوازم هنری', 'text', ''),
			'cat1_link'  => array('home', 'نشانی لوازم هنری', '', 'url', 'خالی باشد پیوند دسته محصول با همین نام ساخته می‌شود.'),
			'cat2'       => array('home', 'تصویر لوازم خیاطی', 'assets/images/cat-default.svg', 'image', ''),
			'cat2_label' => array('home', 'عنوان لوازم خیاطی', 'لوازم خیاطی', 'text', ''),
			'cat2_link'  => array('home', 'نشانی لوازم خیاطی', '', 'url', ''),
			'cat3'       => array('home', 'تصویر دکمه و زیپ', 'assets/images/cat-default.svg', 'image', ''),
			'cat3_label' => array('home', 'عنوان دکمه و زیپ', 'دکمه و زیپ', 'text', ''),
			'cat3_link'  => array('home', 'نشانی دکمه و زیپ', '', 'url', ''),
			'cat4'       => array('home', 'تصویر نخ و کاموا', 'assets/images/cat-default.svg', 'image', ''),
			'cat4_label' => array('home', 'عنوان نخ و کاموا', 'نخ و کاموا', 'text', ''),
			'cat4_link'  => array('home', 'نشانی نخ و کاموا', '', 'url', ''),
			'best_ids'             => array('home', 'شناسه محصولات پرفروش', '', 'text', 'اختیاری — با کاما جدا کنید؛ خالی باشد پرفروش‌ترین‌ها خودکار انتخاب می‌شوند.'),
			'bestselling_heading'  => array('home', 'پرفروش‌ها — عنوان', 'پرفروش‌ترین لوازم خرازی', 'text', ''),
			'bestselling_subtitle' => array('home', 'پرفروش‌ها — توضیح', 'محصولاتی که بیشترین فروش و رضایت مشتریان را داشته‌اند', 'text', ''),
			'promos_heading'       => array('home', 'پیشنهادها — عنوان', 'پیشنهادهای ویژه خرازی آس', 'text', ''),
			'promos_subtitle'      => array('home', 'پیشنهادها — توضیح', 'از اینکه به ما اعتماد کرده اید بسیار سپاسگذاریم.', 'text', ''),
			'promo1'             => array('home', 'پیشنهاد ۱ — تصویر', 'assets/images/promo-default.svg', 'image', ''),
			'promo1_title'       => array('home', 'پیشنهاد ۱ — عنوان', 'تخفیف هفتگی خرازی', 'text', ''),
			'promo1_text'        => array('home', 'پیشنهاد ۱ — درصد تخفیف', '30% OFF', 'text', ''),
			'promo1_description' => array('home', 'پیشنهاد ۱ — توضیح', 'انواع محصولات و لوازم هنری', 'text', ''),
			'promo1_link'        => array('home', 'پیشنهاد ۱ — نشانی', '', 'url', 'خالی باشد پیوند دسته محصول با نامک تعیین‌شده ساخته می‌شود.'),
			'promo2'             => array('home', 'پیشنهاد ۲ — تصویر', 'assets/images/promo-default.svg', 'image', ''),
			'promo2_title'       => array('home', 'پیشنهاد ۲ — عنوان', 'تخفیف مناسبتی', 'text', ''),
			'promo2_text'        => array('home', 'پیشنهاد ۲ — درصد تخفیف', '25% OFF', 'text', ''),
			'promo2_description' => array('home', 'پیشنهاد ۲ — توضیح', 'انواع محصولات نخ و کاموا و خیاطی', 'text', ''),
			'promo2_link'        => array('home', 'پیشنهاد ۲ — نشانی', '', 'url', ''),
			'promo3'             => array('home', 'پیشنهاد ۳ — تصویر', 'assets/images/promo-default.svg', 'image', ''),
			'promo3_title'       => array('home', 'پیشنهاد ۳ — عنوان', 'تخفیف ویژه محصولات منتخب', 'text', ''),
			'promo3_text'        => array('home', 'پیشنهاد ۳ — درصد تخفیف', '40% OFF', 'text', ''),
			'promo3_description' => array('home', 'پیشنهاد ۳ — توضیح', 'انواع دکمه های رنگارنگ و جذاب', 'text', ''),
			'promo3_link'        => array('home', 'پیشنهاد ۳ — نشانی', '', 'url', ''),
			'promo_link_text'      => array('home', 'متن پیوند کارت‌های پیشنهاد', 'مشاهده محصولات', 'text', ''),
			'all_products_button'  => array('home', 'متن دکمه «مشاهده همه محصولات»', 'مشاهده همه محصولات', 'text', ''),
			'about_title'          => array('home', 'درباره ما — عنوان', 'خرید آسان لوازم خرازی با قیمت مناسب', 'text', ''),
			'about_text'           => array('home', 'درباره ما — متن', 'خرازی آس تلاش می‌کند با ارائه تنوع بالا، قیمت منصفانه و دسترسی آسان، تجربه‌ای مطمئن از خرید لوازم خرازی و خیاطی را برای مشتریان فراهم کند.', 'textarea', ''),
			'about_button'         => array('home', 'درباره ما — متن دکمه', 'درباره خرازی آس', 'text', ''),
			'about_button_link'    => array('home', 'درباره ما — نشانی دکمه', '', 'url', 'خالی باشد به صفحه تماس با ما پیوند می‌خورد.'),
			'category_card_link_text' => array('home', 'متن زیر عنوان کارت دسته‌بندی', 'محصولات دسته %s', 'text', 'در %s عنوان دسته قرار می‌گیرد؛ برای حذف متن، فیلد را خالی کنید.'),
			'woocommerce_required_text' => array('home', 'پیام نبود ووکامرس', 'برای نمایش محصولات، ووکامرس را فعال کنید.', 'text', 'فقط وقتی افزونه ووکامرس فعال نیست دیده می‌شود.'),
			'about_image'          => array('home', 'درباره ما — تصویر', 'assets/images/about-default.svg', 'image', ''),
			/* ---- فروشگاه ---- */
			'shop_quick_cats'    => array('shop', 'دسته‌های میان‌بر بالای فروشگاه', "نوارمغزی | نوار-مغزی\nنوارمخمل | نوار-مخمل\nنوارمجلسی | نوار-مجلسی\nنوارگلدوزی | نوار-گلدوزی\nنوارسوآرسکی | نوار-سوآرسکی\nنوارسنگ | نوار-سنگ", 'lines', 'هر خط: عنوان | نامک دسته یا نشانی کامل. اگر دسته پیدا نشود، پیوند به فروشگاه برمی‌گردد. خالی باشد این نوار حذف می‌شود.'),
			'filter_toggle_text' => array('shop', 'متن دکمه بازکردن فیلترها (موبایل)', 'فیلتر محصولات', 'text', ''),
			'filter_price_title' => array('shop', 'فیلتر قیمت — عنوان', 'فیلتر بر اساس قیمت', 'text', ''),
			'filter_min_label'   => array('shop', 'فیلتر قیمت — برچسب کمترین', 'کمترین قیمت', 'text', ''),
			'filter_max_label'   => array('shop', 'فیلتر قیمت — برچسب بیشترین', 'بیشترین قیمت', 'text', ''),
			'filter_apply'       => array('shop', 'فیلتر قیمت — متن دکمه', 'فیلتر', 'text', ''),
			'filter_reset'       => array('shop', 'فیلتر قیمت — متن حذف فیلتر', 'حذف فیلتر قیمت', 'text', ''),
			'filter_cat_title'   => array('shop', 'فیلتر دسته‌بندی — عنوان', 'فیلتر بر اساس دسته‌بندی', 'text', ''),
			'service1_title' => array('shop', 'نوار خدمات ۱ — عنوان', 'پرداخت آنلاین', 'text', ''),
			'service1_text'  => array('shop', 'نوار خدمات ۱ — توضیح', 'پرداخت آنلاین با امنیت کامل از طریق درگاه پرداخت', 'text', ''),
			'service2_title' => array('shop', 'نوار خدمات ۲ — عنوان', 'ارسال سریع', 'text', ''),
			'service2_text'  => array('shop', 'نوار خدمات ۲ — توضیح', 'برای بهترین تجربه خرید', 'text', ''),
			'service3_title' => array('shop', 'نوار خدمات ۳ — عنوان', 'یک تخفیف برای شما', 'text', ''),
			'service3_text'  => array('shop', 'نوار خدمات ۳ — توضیح', 'پیشنهادهای ویژه فروشگاه', 'text', ''),
			'service4_title' => array('shop', 'نوار خدمات ۴ — عنوان', 'پشتیبانی', 'text', ''),
			'service4_text'  => array('shop', 'نوار خدمات ۴ — توضیح', 'برای راهنمایی با ما تماس بگیرید', 'text', ''),
			/* ---- تماس با ما ---- */
			'contact_title'         => array('contact', 'عنوان بنر صفحه تماس', 'تماس با ما', 'text', ''),
			'contact_name_label'    => array('contact', 'برچسب فیلد نام', 'نام و نام خانوادگی', 'text', ''),
			'contact_email_label'   => array('contact', 'برچسب فیلد ایمیل', 'ایمیل', 'text', ''),
			'contact_subject_label' => array('contact', 'برچسب فیلد موضوع', 'عنوان موضوع', 'text', ''),
			'contact_message_label' => array('contact', 'برچسب فیلد پیام', 'پیام شما', 'text', ''),
			'contact_submit_text'   => array('contact', 'متن دکمه ارسال پیام', 'ارسال پیام', 'text', ''),
			'contact_honeypot_label' => array('contact', 'برچسب فیلد تله هرزنامه', 'وب‌سایت', 'text', 'این فیلد برای کاربر پنهان است و فقط ربات‌ها آن را پر می‌کنند.'),
			'contact_map_title'     => array('contact', 'عنوان دسترس‌پذیری نقشه', 'نقشه فروشگاه', 'text', ''),
			'contact_address_title' => array('contact', 'عنوان بخش آدرس', 'آدرس', 'text', ''),
			'contact_phone_title'   => array('contact', 'عنوان بخش تلفن', 'تلفن', 'text', ''),
			'contact_email_title'   => array('contact', 'عنوان بخش ایمیل', 'ایمیل', 'text', ''),
			'contact_faq_image_aria'=> array('contact', 'برچسب دسترس‌پذیری تصویر سوالات متداول', 'دکور فروشگاه', 'text', ''),
			'contact_msg_success'   => array('contact', 'پیام موفقیت فرم تماس', 'پیام شما ارسال شد. به‌زودی با شما تماس می‌گیریم.', 'textarea', ''),
			'contact_msg_invalid'   => array('contact', 'پیام خطای داده ناقص فرم تماس', 'نام، ایمیل درست و متن پیام را کامل وارد کنید.', 'textarea', ''),
			'contact_msg_wait'      => array('contact', 'پیام محدودیت ارسال فرم تماس', 'پیام قبلی شما همین حالا ارسال شده است؛ یک دقیقه دیگر دوباره تلاش کنید.', 'textarea', ''),
			'contact_msg_expired'   => array('contact', 'پیام انقضای فرم تماس', 'زمان صفحه منقضی شده بود؛ صفحه را تازه کنید و پیام را دوباره بفرستید.', 'textarea', ''),
			'contact_msg_error'     => array('contact', 'پیام خطای عمومی فرم تماس', 'ارسال پیام انجام نشد؛ لطفاً دوباره تلاش کنید یا تلفنی با ما تماس بگیرید.', 'textarea', ''),
			'newsletter_email_label' => array('footer', 'برچسب دسترس‌پذیری ایمیل خبرنامه', 'ایمیل شما', 'text', ''),
			'newsletter_msg_success' => array('footer', 'پیام موفقیت خبرنامه', 'عضویت ثبت شد.', 'text', ''),
			'newsletter_msg_exists'  => array('footer', 'پیام ایمیل تکراری خبرنامه', 'این ایمیل پیش‌تر ثبت شده است.', 'text', ''),
			'newsletter_msg_invalid' => array('footer', 'پیام ایمیل نامعتبر خبرنامه', 'نشانی ایمیل درست نیست؛ آن را بررسی کنید.', 'text', ''),
			'newsletter_msg_wait'    => array('footer', 'پیام محدودیت ارسال خبرنامه', 'درخواست قبلی شما ثبت شده است؛ یک دقیقه دیگر دوباره تلاش کنید.', 'text', ''),
			'newsletter_msg_expired' => array('footer', 'پیام انقضای خبرنامه', 'زمان صفحه منقضی شده بود؛ صفحه را تازه کنید و دوباره تلاش کنید.', 'text', ''),
			'newsletter_msg_error'   => array('footer', 'پیام خطای عمومی خبرنامه', 'عضویت انجام نشد؛ دوباره تلاش کنید.', 'text', ''),
			/* ---- برچسب‌های بایگانی، جستجو و صفحه ۴۰۴ ---- */
			'search_results_title'   => array('blog', 'عنوان نتایج جستجو', 'نتایج جستجو برای: %s', 'text', 'در %s عبارت جستجو قرار می‌گیرد.'),
			'search_placeholder_form'=> array('blog', 'متن پیش‌نمایش فرم جستجو', 'جستجو…', 'text', ''),
			'archive_pagination_aria'=> array('blog', 'برچسب دسترس‌پذیری صفحه‌بندی بایگانی', 'صفحه‌بندی نوشته‌ها', 'text', ''),
			'search_pagination_aria' => array('blog', 'برچسب دسترس‌پذیری صفحه‌بندی جستجو', 'صفحه‌بندی نتایج', 'text', ''),
			'error_code_text'        => array('blog', 'متن بزرگ صفحه ۴۰۴', '۴۰۴', 'text', ''),
			'post_nav_aria'          => array('blog', 'برچسب دسترس‌پذیری ناوبری نوشته‌ها', 'ناوبری نوشته‌ها', 'text', ''),
			'post_pages_label'       => array('blog', 'برچسب صفحه‌بندی داخل نوشته', 'صفحه:', 'text', ''),
			'comments_title'         => array('blog', 'عنوان بخش دیدگاه‌ها', 'دیدگاه‌ها', 'text', ''),
			'comments_pagination_aria' => array('blog', 'برچسب دسترس‌پذیری صفحه‌بندی دیدگاه‌ها', 'صفحه‌بندی دیدگاه‌ها', 'text', ''),
			'comments_closed_text'   => array('blog', 'پیام بسته بودن دیدگاه‌ها', 'امکان ثبت دیدگاه وجود ندارد.', 'text', ''),
			'comment_reply_title'    => array('blog', 'عنوان فرم ثبت دیدگاه', 'دیدگاه خود را بنویسید', 'text', ''),
			'comment_submit_text'    => array('blog', 'متن دکمه ارسال دیدگاه', 'ارسال دیدگاه', 'text', ''),
			'comment_notes_before'   => array('blog', 'یادداشت بالای فرم دیدگاه', 'نشانی ایمیل شما منتشر نخواهد شد.', 'text', ''),
			'page_pages_aria'        => array('blog', 'برچسب دسترس‌پذیری صفحه‌بندی برگه', 'صفحه‌بندی برگه', 'text', ''),
			'news_fallback_title'    => array('blog', 'عنوان پیش‌فرض صفحه اخبار', 'اخبار', 'text', 'اگر عنوان برگه نوشته‌ها مشخص نباشد استفاده می‌شود.'),
			'seo_search_desc'        => array('blog', 'توضیح متای نتایج جستجو', 'نتایج جستجو برای «%s» در %s', 'text', 'در %s اول عبارت جستجو و در %s دوم نام سایت قرار می‌گیرد.'),
			'seo_home_desc'          => array('blog', 'توضیح متای صفحه نخست', 'خرید آنلاین محصولات %s', 'text', 'در %s نام سایت قرار می‌گیرد.'),
			'contact_banner_image'  => array('contact', 'تصویر پس‌زمینه بنر تماس', '', 'image', 'اگر خالی باشد، در نبود فایل رسانه قدیمی از تصویر داخلی قالب استفاده می‌شود.'),
			'contact_form_title'    => array('contact', 'عنوان بخش فرم', 'تماس بگیرید', 'text', ''),
			'contact_form_text'     => array('contact', 'متن بالای فرم تماس', 'در خرازی آس، ما تنها فروشنده لوازم نیستیم؛ همراه شما در ساخت زیبایی‌ها هستیم. از یک تعمیر ساده لباس تا پروژه‌های کاردستی، آماده پاسخگویی و راهنمایی شما هستیم.', 'textarea', ''),
			'contact_location_title' => array('contact', 'عنوان بخش لوکیشن', 'لوکیشن فروشگاه', 'text', ''),
			'contact_location_text'  => array('contact', 'متن بخش لوکیشن', 'فروشگاه خرازی آس در مرکز خرید خسروتاش بومهن واقع شده است.', 'textarea', ''),
			'contact_map_embed'      => array('contact', 'نشانی نقشه (iframe)', 'https://maps.google.com/maps?q=Khosro%20Tash%20Mall&t=m&z=10&output=embed&iwloc=near', 'url', 'نشانی کامل نقشه گوگل/نشانه‌ها با خروجی embed.'),
			'contact_map_button'     => array('contact', 'متن دکمه مسیریابی', 'مسیریابی', 'text', ''),
			'contact_map_link'       => array('contact', 'پیوند دکمه مسیریابی', 'https://www.google.com/maps/search/?api=1&query=%D9%BE%D8%A7%D8%B3%D8%A7%DA%98+%D8%AE%D8%B3%D8%B1%D9%88%D8%AA%D8%A7%D8%B4+%D8%A8%D9%88%D9%85%D9%87%D9%86', 'url', ''),
			'faq_title'      => array('contact', 'سوالات متداول — عنوان', 'سوالات متداول قبل از تماس', 'text', ''),
			'faq_text'       => array('contact', 'سوالات متداول — توضیح', 'برای صرفه‌جویی در وقت شما: برای مشاوره خرید، سفارش عمده یا اطلاع از موقعیت فروشگاه با ما تماس بگیرید.', 'textarea', ''),
			'faq_image'      => array('contact', 'سوالات متداول — تصویر', 'assets/images/contact-faq.webp', 'image', 'خالی باشد تصویر داخلی قالب نمایش داده می‌شود.'),
			'faq_items'      => array('contact', 'سوالات متداول — پرسش و پاسخ‌ها', "فروشگاه کجاست؟ | فروشگاه خرازی آس در پاساژ خسروتاش بومهن واقع شده است.\nآیا محصول خاصی را می‌توانم سفارش دهم؟ | برای اطلاع از امکان تهیه محصول مورد نظر، از طریق واتساپ یا تلفن با فروشگاه تماس بگیرید.\nبرای یک پروژه کاردستی نیاز به مشاوره دارم؛ می‌توانید کمکم کنید؟ | برای راهنمایی از طریق واتساپ یا فرم تماس با ما در ارتباط باشید.\nآیا امکان سفارش عمده وجود دارد؟ | برای بررسی شرایط سفارش عمده با فروشگاه تماس بگیرید.\nچگونه از جدیدترین محصولات و تخفیف‌ها باخبر شوم؟ | از طریق اینستاگرام و شبکه‌های اجتماعی خرازی آس یا عضویت در خبرنامه از اخبار فروشگاه باخبر شوید.\nاگر محصولی مشکل داشته باشد، می‌توانم آن را بازگردانم؟ | برای اطلاع از شرایط دقیق بازگشت و تعویض، پیش از ارسال کالا با فروشگاه تماس بگیرید.", 'lines', 'هر خط: سوال | جواب'),
			/* ---- هدر و پنجره‌ها ---- */
			'search_placeholder' => array('header', 'متن پیش‌نمایش جستجوی هدر', 'جستجو در محصولات…', 'text', ''),
			'dialog_wishlist'    => array('header', 'عنوان پنجره علاقه‌مندی‌ها', 'علاقه‌مندی‌ها', 'text', ''),
			'wishlist_hint'      => array('header', 'توضیح پایین پنجره علاقه‌مندی‌ها', 'این فهرست در همین مرورگر ذخیره می‌شود.', 'text', ''),
			'dialog_compare'     => array('header', 'عنوان پنجره مقایسه', 'مقایسه محصولات', 'text', ''),
			'compare_hint'       => array('header', 'توضیح پایین پنجره مقایسه', 'مقایسه در همین مرورگر ذخیره می‌شود. قیمت نهایی را در صفحه محصول ببینید.', 'text', ''),
			'dialog_quick'       => array('header', 'عنوان پنجره نمایش سریع', 'نمایش سریع محصول', 'text', ''),
			'tool_compare_label' => array('header', 'برچسب دکمه مقایسه', 'مقایسه محصولات', 'text', 'برای صفحه‌خوان‌ها و راهنمای ابزار.'),
			'tool_wishlist_label'=> array('header', 'برچسب دکمه علاقه‌مندی‌ها', 'علاقه‌مندی‌ها', 'text', ''),
			'tool_account_label' => array('header', 'برچسب دکمه حساب کاربری', 'حساب کاربری', 'text', ''),
			'tool_cart_label'    => array('header', 'برچسب دکمه سبد خرید', 'سبد خرید', 'text', ''),
			'wishlist_empty_text' => array('header', 'پیام خالی بودن فهرست علاقه‌مندی‌ها', 'فهرست علاقه‌مندی‌ها خالی است.', 'text', ''),
			'compare_empty_text'  => array('header', 'پیام خالی بودن جدول مقایسه', 'محصولی برای مقایسه انتخاب نشده است.', 'text', ''),
			'wishlist_remove_label' => array('header', 'الگوی برچسب حذف از علاقه‌مندی‌ها', 'حذف %s از علاقه‌مندی‌ها', 'text', 'در %s نام محصول قرار می‌گیرد.'),
			'compare_remove_label'  => array('header', 'الگوی برچسب حذف از مقایسه', 'حذف %s از مقایسه', 'text', ''),
			'compare_col_product'   => array('header', 'جدول مقایسه — سرستون محصول', 'محصول', 'text', ''),
			'compare_col_image'     => array('header', 'جدول مقایسه — عنوان سطر تصویر', 'تصویر', 'text', ''),
			'compare_col_price'     => array('header', 'جدول مقایسه — عنوان سطر قیمت', 'قیمت', 'text', ''),
			'compare_col_desc'      => array('header', 'جدول مقایسه — عنوان سطر توضیح', 'توضیح', 'text', ''),
			'compare_col_link'      => array('header', 'جدول مقایسه — عنوان سطر لینک', 'لینک', 'text', ''),
			'compare_col_remove'    => array('header', 'جدول مقایسه — عنوان سطر حذف', 'حذف', 'text', ''),
			'compare_view_product'  => array('header', 'جدول مقایسه — متن دکمه مشاهده', 'مشاهده محصول', 'text', ''),
			'empty_cell_text'       => array('header', 'متن جای‌خالی مقادیر خالی', '—', 'text', ''),
			'footer_social_instagram_text' => array('footer', 'پانوشت — متن پیوند اینستاگرام', 'اینستاگرام', 'text', 'خالی باشد این مورد از فهرست حذف می‌شود (همچنین اگر نشانی اینستاگرام خالی باشد).'),
			'footer_social_whatsapp_text'  => array('footer', 'پانوشت — متن پیوند واتساپ', 'واتساپ', 'text', ''),
			'footer_social_telegram_text'  => array('footer', 'پانوشت — متن پیوند تلگرام', 'تلگرام', 'text', ''),
			'footer_account_dashboard_text'=> array('footer', 'پانوشت — متن «داشبورد کاربر»', 'داشبورد کاربر', 'text', 'خالی باشد این مورد حذف می‌شود.'),
			'footer_account_cart_text'     => array('footer', 'پانوشت — متن «سبد خرید»', 'سبد خرید', 'text', ''),
			'footer_account_checkout_text' => array('footer', 'پانوشت — متن «تسویه حساب»', 'تسویه حساب', 'text', ''),
			'footer_account_orders_text'   => array('footer', 'پانوشت — متن «سفارش‌های من»', 'سفارش‌های من', 'text', 'خالی باشد این مورد حذف می‌شود.'),
			'footer_address_prefix'        => array('footer', 'پانوشت — پیشوند آدرس', 'آدرس:', 'text', ''),
			'footer_trust_empty'           => array('footer', 'پانوشت — پیام خالی بودن ستون نماد اعتماد', 'برای نمایش نماد اعتماد، ابزارک دلخواه را در بخش «نماد اعتماد پانوشت» قرار دهید.', 'textarea', ''),
			'footer_designer_prefix'       => array('footer', 'پانوشت — پیشوند نام طراح', 'طراحی و توسعه:', 'text', ''),
			/* ---- وبلاگ و جستجو ---- */
			'read_more'        => array('blog', 'متن پیوند ادامه مطلب', 'ادامه مطلب', 'text', ''),
			'news_sub_title'   => array('blog', 'سایدبار اخبار — عنوان عضویت', 'همین حالا مشترک شوید!', 'text', ''),
			'news_sub_text'    => array('blog', 'سایدبار اخبار — متن عضویت', 'برای دریافت تازه‌ترین اخبار و محصولات همراه ما باشید.', 'text', ''),
			'sidebar_cats_title'   => array('blog', 'سایدبار اخبار — عنوان دسته‌ها', 'دسته‌ها', 'text', ''),
			'sidebar_products_title' => array('blog', 'سایدبار اخبار — عنوان پرفروش‌ها', 'پرفروش‌ترین محصولات', 'text', ''),
			'news_empty'       => array('blog', 'پیام نبودِ نوشته در صفحه اخبار', 'نوشته‌ای یافت نشد.', 'text', ''),
			'not_found_title'  => array('blog', 'پیام نبودِ نتیجه (بایگانی)', 'موردی یافت نشد.', 'text', ''),
			'search_no_result' => array('blog', 'پیام نبودِ نتیجه جستجو', 'نتیجه‌ای برای «%s» یافت نشد. عبارت دیگری را امتحان کنید.', 'text', 'از %s برای جای عبارت جستجو استفاده کنید.'),
			'back_home_text'   => array('blog', 'متن دکمه بازگشت به صفحه نخست', 'بازگشت به صفحه نخست', 'text', ''),
			'error_title'      => array('blog', 'صفحه 404 — عنوان', 'صفحه پیدا نشد', 'text', ''),
			'error_text'       => array('blog', 'صفحه 404 — توضیح', 'صفحه مورد نظر وجود ندارد یا جابه‌جا شده است. می‌توانید از جستجو استفاده کنید یا به صفحه نخست برگردید.', 'textarea', ''),
			/* ---- پانوشت و خبرنامه ---- */
			'footer_contact_title' => array('footer', 'پانوشت — عنوان ستون تماس', 'تماس با ما', 'text', ''),
			'footer_map_title'     => array('footer', 'پانوشت — عنوان ستون نقشه سایت', 'نقشه سایت', 'text', ''),
			'footer_links_title'   => array('footer', 'پانوشت — عنوان ستون لینک‌های خارجی', 'لینک‌های خارجی', 'text', ''),
			'footer_account_title' => array('footer', 'پانوشت — عنوان ستون حساب کاربری', 'حساب کاربری', 'text', ''),
			'footer_trust_title'   => array('footer', 'پانوشت — عنوان ستون نماد اعتماد', 'نماد اعتماد', 'text', ''),
			'footer_text'          => array('footer', 'پانوشت — متن ستون تماس', 'فروش حضوری در پاساژ خسروتاش و سفارش آنلاین در شرق استان تهران', 'textarea', ''),
			'copyright_text'       => array('footer', 'متن کپی‌رایت', '© {year} · تمام حقوق برای {site} محفوظ است.', 'text', 'از {year} برای سال و {site} برای نام سایت استفاده کنید.'),
			'newsletter_title'       => array('footer', 'خبرنامه — عنوان', 'خرازی آس، فروشگاه لوازم خرازی و خیاطی در بومهن', 'text', ''),
			'newsletter_text'        => array('footer', 'خبرنامه — توضیح', 'فروش حضوری در پاساژ خسروتاش و سفارش آنلاین در شرق استان تهران', 'textarea', ''),
			'newsletter_placeholder' => array('footer', 'خبرنامه — متن پیش‌نمایش فیلد ایمیل', 'رایانامه شما', 'text', ''),
			'newsletter_button'      => array('footer', 'خبرنامه — متن دکمه', 'عضویت اشتراک', 'text', ''),
			'designer_name'  => array('footer', 'نام طراح', 'حسین زارع', 'text', ''),
			'designer_phone' => array('footer', 'تلفن طراح', '09351063668', 'text', ''),
			'designer_email' => array('footer', 'ایمیل طراح', 'hosseinzarec@gmail.com', 'email', ''),
			/* ---- رنگ‌ها ---- */
			'color_accent' => array('colors', 'رنگ تأکیدی (رنگ اصلی قالب)', '#254b4e', 'color', 'دکمه‌ها، پیوندها، قیمت‌ها و برچسب‌ها؛ سایه تیره و روشن آن خودکار ساخته می‌شود.'),
			'color_dark'   => array('colors', 'رنگ تیره (نوار بالا، خبرنامه، پنل دسته‌ها)', '#10231f', 'color', ''),
			'color_ink'    => array('colors', 'رنگ متن اصلی', '#172722', 'color', ''),
			'color_muted'  => array('colors', 'رنگ متن کم‌رنگ (توضیح‌ها)', '#778783', 'color', ''),
			'color_soft'   => array('colors', 'رنگ پس‌زمینه ملایم (کارت‌ها و بخش‌ها)', '#eaf0f1', 'color', ''),
			'color_border' => array('colors', 'رنگ خطوط و کادرها', '#dbe4e5', 'color', ''),
			'color_bg'     => array('colors', 'رنگ پس‌زمینه سایت', '#f9fbfa', 'color', ''),
		),
		/* فیلدهایی که در سفارشی‌ساز هم نمایش داده می‌شوند (سازگاری با نسخه‌های قبل) */
		'customizer' => array(
			'general' => array('top_text', 'phone', 'email', 'address', 'brand', 'instagram', 'whatsapp', 'telegram', 'logo_image', 'color_accent'),
			'hero' => array('hero_title', 'hero_text', 'hero_extra', 'hero_chip', 'hero_button_text', 'hero_image', 'tile_needle_title', 'tile_needle_text', 'needle_image', 'tile_buttons_title', 'tile_buttons_text', 'button_image', 'sale_title', 'sale_text', 'sale_note', 'sale_button_text', 'sale_image', 'home_ids', 'best_ids'),
			'categories' => array('cat1', 'cat2', 'cat3', 'cat4', 'categories_heading', 'categories_subtitle', 'cat1_label', 'cat1_link', 'cat2_label', 'cat2_link', 'cat3_label', 'cat3_link', 'cat4_label', 'cat4_link'),
			'promos' => array('promos_heading', 'promos_subtitle', 'promo1', 'promo2', 'promo3', 'promo1_title', 'promo1_text', 'promo1_description', 'promo1_link', 'promo2_title', 'promo2_text', 'promo2_description', 'promo2_link', 'promo3_title', 'promo3_text', 'promo3_description', 'promo3_link', 'promo_link_text'),
			'about' => array('about_title', 'about_text', 'about_button', 'about_image', 'products_heading', 'products_subtitle', 'bestselling_heading', 'bestselling_subtitle', 'footer_text', 'designer_name', 'designer_phone', 'designer_email'),
		),
	);
	return $r;
}

/* مقدار پیش‌فرض یک کلید */
function khas_default($key) {
	$f = khas_registry()['fields'];
	return isset($f[$key]) ? $f[$key][2] : '';
}

/* ----------------------------------------------------------------
 * خواندن تنظیمات: گزینه پنل → تنظیم قدیمی سفارشی‌ساز → پیش‌فرض
 * ----------------------------------------------------------------
 * ترتیب اولویت: آنچه مدیر در پنل/سفارشی‌ساز ذخیره کرده، سپس پیش‌فرض
 * رجیستری، و در آخر مقدار پشتیبانِ فراخوان (فقط اگر رجیستری هم مقداری
 * نداشته باشد). پیش‌تر مقدار پشتیبانِ فراخوان پیش از پیش‌فرض رجیستری
 * بررسی می‌شد و همین باعث می‌شد پنل مدیریت همه فیلدها را خالی نشان دهد.
 */
function khas_opt($key, $default = null) {
	$o = get_option('khas_options', array());
	/* اگر مدیر مقداری (حتی رشته خالی) ذخیره کرده باشد، همان معتبر است؛ این
	 * یعنی خالی‌کردن یک فیلد در پنل واقعاً آن را خالی می‌کند و پیش‌فرض قالب
	 * دوباره برنمی‌گردد. پیش‌تر رشته خالی نادیده گرفته می‌شد و مدیر نمی‌توانست
	 * هیچ متنی را حذف کند. */
	if (is_array($o) && array_key_exists($key, $o) && $o[$key] !== null) return $o[$key];
	/* تنظیمات ثبت‌شده در سفارشی‌ساز نسخه‌های قبلی (theme mod) همچنان معتبرند */
	$legacy = get_theme_mod('khas_' . $key, false);
	if ($legacy !== false && $legacy !== null) return $legacy;
	if (array_key_exists($key, khas_registry()['fields'])) {
		$builtin = khas_default($key);
		if ($builtin !== '' && $builtin !== null) return $builtin;
	}
	if ($default !== null) return $default;
	return khas_default($key);
}

/* متن قابل تغییر با امکان خالی‌گذاری آگاهانه:
 * اگر مدیر فیلد را در پنل پاک کند، رشته خالی برمی‌گردد (نه پیش‌فرض)؛
 * فقط وقتی برای آن کلید هرگز مقداری ذخیره نشده باشد پیش‌فرض می‌آید.
 * کاربرد: برچسب‌ها و پیام‌هایی که باید بتوان حذف/خالی کرد. */
function khas_opt_raw($key, $default = '') {
	$o = get_option('khas_options', array());
	if (is_array($o) && array_key_exists($key, $o)) return (string) $o[$key];
	$legacy = get_theme_mod('khas_' . $key, false);
	if ($legacy !== false && $legacy !== null) return (string) $legacy;
	if ($default !== '') return $default;
	return (string) khas_default($key);
}

/* رنگ‌ها: مقدار ست‌شده یا پیش‌فرض متغیر CSS */
function khas_color($key, $fallback) {
	$v = khas_opt($key, '');
	return $v ? $v : $fallback;
}

/* ----------------------------------------------------------------
 * پارس خطوط «عنوان | مقدار» (دسته‌های میان‌بر و سوالات متداول)
 * ---------------------------------------------------------------- */
function khas_parse_lines($raw) {
	$out = array();
	foreach (preg_split('/\r\n|\r|\n/', (string) $raw) as $line) {
		$line = trim($line);
		if ($line === '') continue;
		$parts = array_map('trim', explode('|', $line, 2));
		$out[] = array($parts[0], isset($parts[1]) ? $parts[1] : '');
	}
	return $out;
}

/* دسته‌های میان‌بر فروشگاه: «عنوان | نامک یا نشانی» → پیوند امن */
function khas_quick_cats() {
	$out = array();
	foreach (khas_parse_lines(khas_opt('shop_quick_cats')) as $row) {
		$label = $row[0];
		$target = $row[1];
		if ($label === '' && $target === '') continue;
		$link = '';
		if ($target !== '' && preg_match('#^https?://#i', $target)) {
			$link = $target;
		} elseif ($target !== '') {
			$term = get_term_by('slug', $target, 'product_cat');
			if ($term && !is_wp_error($term)) { $t = get_term_link($term); if (!is_wp_error($t)) $link = $t; }
		}
		if (!$link && $label !== '') {
			$term = get_term_by('name', $label, 'product_cat');
			if ($term && !is_wp_error($term)) { $t = get_term_link($term); if (!is_wp_error($t)) $link = $t; }
		}
		if (!$link) $link = khas_shop_url();
		$out[] = array($label !== '' ? $label : $target, $link);
	}
	return $out;
}

/* ----------------------------------------------------------------
 * پاک‌سازی مقادیر بر اساس نوع
 * ---------------------------------------------------------------- */
function khas_sanitize_for($type) {
	switch ($type) {
		case 'image':
		case 'url':     return 'esc_url_raw';
		case 'email':   return 'sanitize_email';
		case 'color':   return 'sanitize_hex_color';
		case 'textarea': return 'sanitize_textarea_field';
		case 'lines':   return null; // جداگانه در khas_sanitize_options
		default:        return 'sanitize_text_field';
	}
}

/* پاک‌سازی کل گزینه khas_options هنگام ذخیره از پنل مدیریت */
function khas_sanitize_options($in) {
	$clean = array();
	if (!is_array($in)) return $clean;
	foreach (khas_registry()['fields'] as $key => $f) {
		if (!array_key_exists($key, $in)) continue;
		$type = $f[3];
		$v = $in[$key];
		if ($type === 'lines') {
			$lines = array();
			foreach (preg_split('/\r\n|\r|\n/', (string) $v) as $line) {
				$line = sanitize_text_field($line);
				if (trim($line) !== '') $lines[] = trim($line);
			}
			$clean[$key] = implode("\n", $lines);
		} elseif ($type === 'color') {
			$c = sanitize_hex_color((string) $v);
			$clean[$key] = $c ? $c : '';
		} elseif ($type === 'email') {
			$clean[$key] = sanitize_email((string) $v);
		} elseif ($type === 'image' || $type === 'url') {
			/* مقدار خالی آگاهانه ذخیره می‌شود: مدیر وقتی تصویر یا پیوندی را
			 * «حذف» می‌کند انتظار دارد همان حذف بماند. حذف کلید باعث می‌شد
			 * پیش‌فرض رجیستری دوباره برگردد و فیلد خالی‌شدنی نباشد.
			 * در خواندن، khas_image()/khas_bg_image() برای تصویر خالی،
			 * تصویر داخلی قالب را نشان می‌دهند تا چیدمان نشکند. */
			$clean[$key] = esc_url_raw(trim((string) $v));
			if ($clean[$key] === '') $clean[$key] = '';
		} elseif ($type === 'textarea') {
			$clean[$key] = sanitize_textarea_field((string) $v);
		} else {
			$clean[$key] = sanitize_text_field((string) $v);
		}
	}
	return $clean;
}

/* ----------------------------------------------------------------
 * مهاجرت یک‌باره تنظیمات سفارشی‌ساز قدیمی (theme mod) به گزینه پنل
 * ---------------------------------------------------------------- */
function khas_maybe_migrate() {
	if (get_option('khas_options', false) !== false) return;
	$o = array();
	foreach (array_keys(khas_registry()['fields']) as $key) {
		if ($key === 'color_accent') continue;
		$legacy = get_theme_mod('khas_' . $key, false);
		if ($legacy !== false && $legacy !== '') $o[$key] = $legacy;
	}
	$accent = get_theme_mod('khas_accent', false);
	if ($accent) $o['color_accent'] = $accent;
	add_option('khas_options', $o);
}
add_action('admin_init', 'khas_maybe_migrate');

/* ----------------------------------------------------------------
 * رنگ‌های قالب: چاپ متغیرهای CSS از تنظیمات پنل
 * (جانشین تابع قدیمی khas_inline_color — اکنون کل پالت قابل تغییر است)
 * ---------------------------------------------------------------- */
function khas_css_vars() {
	$out = '';
	$accent = khas_opt('color_accent', '');
	if ($accent && strtolower($accent) !== '#254b4e') {
		$hex = ltrim($accent, '#');
		if (strlen($hex) === 3) $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		$rgb = hexdec(substr($hex, 0, 2)) . ',' . hexdec(substr($hex, 2, 2)) . ',' . hexdec(substr($hex, 4, 2));
		$out .= '--primary:' . $accent . ';--accent:' . $accent . ';--accent-dark:' . khas_shade_hex($accent, -30) . ';--accent-soft:' . khas_shade_hex($accent, 18) . ';--accent-fade:rgba(' . $rgb . ',.85);';
	}
	$palette = array(
		'--dark'   => array('color_dark', '#10231f'),
		'--ink'    => array('color_ink', '#172722'),
		'--muted'  => array('color_muted', '#778783'),
		'--soft'   => array('color_soft', '#eaf0f1'),
		'--border' => array('color_border', '#dbe4e5'),
		'--bg'     => array('color_bg', '#f9fbfa'),
	);
	foreach ($palette as $var => $pair) {
		$v = khas_opt($pair[0], '');
		if ($v && strtolower($v) !== strtolower($pair[1])) $out .= $var . ':' . $v . ';';
	}
	if ($out) echo '<style id="khas-vars">:root{' . esc_html($out) . '}</style>' . "\n";
}
add_action('wp_head', 'khas_css_vars', 99);
