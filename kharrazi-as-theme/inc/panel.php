<?php
/**
 * خرازی آس — پنل مدیریت قالب (نسخه 1.4.1)
 *
 * منوی «خرازی آس» در پیشخوان با زبانه‌های تنظیمات کامل قالب:
 * متن‌ها، تصاویر، رنگ‌ها، پیوندها و ... در یک گزینه واحد ذخیره می‌شود
 * (همان گزینه‌ای که سفارشی‌ساز هم می‌نویسد) و اعضای خبرنامه زیر همین منو می‌آیند.
 */
if (!defined('ABSPATH')) exit;

/* ----------------------------------------------------------------
 * منوهای پیشخوان
 * ---------------------------------------------------------------- */
function khas_admin_menu() {
	add_menu_page('قالب خرازی آس', 'خرازی آس', 'manage_options', 'khas-panel', 'khas_render_panel', 'dashicons-store', 58);
	add_submenu_page('khas-panel', 'تنظیمات قالب خرازی آس', 'تنظیمات قالب', 'manage_options', 'khas-panel', 'khas_render_panel');
	add_submenu_page('khas-panel', 'راهنمای قالب خرازی آس', 'راهنمای قالب', 'manage_options', 'khas-guide', 'khas_render_guide');
}
add_action('admin_menu', 'khas_admin_menu');

add_action('admin_init', function () {
	register_setting('khas_group', 'khas_options', array(
		'type' => 'array',
		'sanitize_callback' => 'khas_sanitize_options',
		'default' => array(),
	));
});

/* سبک و اسکریپت فقط در صفحات خود قالب */
function khas_admin_assets($hook) {
	if (strpos((string) $hook, 'khas-') === false) return;
	wp_enqueue_media();
	wp_enqueue_style('khas-admin-panel', get_template_directory_uri() . '/assets/admin-panel.css', array(), KHAS_VERSION);
	wp_enqueue_script('khas-admin-panel', get_template_directory_uri() . '/assets/admin-panel.js', array(), KHAS_VERSION, true);
	wp_set_script_translations('khas-admin-panel', 'kharrazi-as');
}
add_action('admin_enqueue_scripts', 'khas_admin_assets');

/* ----------------------------------------------------------------
 * صفحه تنظیمات
 * ---------------------------------------------------------------- */
function khas_render_panel() {
	if (!current_user_can('manage_options')) return;
	$reg = khas_registry();
	$tab_keys = array();
	foreach ($reg['fields'] as $key => $f) $tab_keys[$f[0]][] = $key;
	?>
	<div class="wrap khas-panel" dir="rtl">
		<h1 class="khas-panel-title"><?php echo khas_icon('bag'); ?> تنظیمات قالب خرازی آس</h1>
		<?php if (isset($_GET['khas_msg']) && sanitize_key(wp_unslash($_GET['khas_msg'])) === 'reset'): ?>
			<div class="notice notice-success is-dismissible"><p>تنظیمات این زبانه به حالت پیش‌فرض برگشت.</p></div>
		<?php endif; ?>
		<?php settings_errors('khas_group'); ?>

		<div class="khas-quicklinks">
			<a class="button" href="<?php echo esc_url(admin_url('customize.php')); ?>">سفارشی‌سازی زنده</a>
			<a class="button" href="<?php echo esc_url(admin_url('nav-menus.php')); ?>">فهرست‌ها (منوها)</a>
			<a class="button" href="<?php echo esc_url(admin_url('widgets.php')); ?>">ابزارک‌ها</a>
			<a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=khas_subscriber')); ?>">اعضای خبرنامه</a>
			<a class="button" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener noreferrer">نمایش سایت</a>
			<a class="button button-primary" href="<?php echo esc_url(admin_url('admin.php?page=khas-guide')); ?>">راهنمای قالب</a>
		</div>

		<nav class="khas-tabs" aria-label="زبانه‌های تنظیمات قالب">
			<?php $first = true; foreach ($reg['tabs'] as $id => $label): ?>
				<button type="button" class="khas-tab-btn<?php echo $first ? ' is-active' : ''; ?>" data-tab="<?php echo esc_attr($id); ?>"<?php echo $first ? ' aria-current="true"' : ''; ?>><?php echo esc_html($label); ?></button>
			<?php $first = false; endforeach; ?>
		</nav>

		<form method="post" action="options.php">
			<?php settings_fields('khas_group'); ?>
			<?php foreach ($reg['tabs'] as $id => $label): ?>
				<div class="khas-tab-panel" data-tab="<?php echo esc_attr($id); ?>"<?php if ($id !== array_key_first($reg['tabs'])) echo ' hidden'; ?>>
					<h2 class="khas-tab-heading"><?php echo esc_html($label); ?></h2>
					<div class="khas-fields">
						<?php foreach ($tab_keys[$id] as $key) khas_render_field($key, $reg['fields'][$key]); ?>
					</div>
					<div class="khas-tab-foot">
						<p class="khas-reset-note">برگرداندن همه فیلدهای این زبانه به حالت پیش‌فرض:</p>
						<span class="khas-reset-form">
							<a class="button khas-reset-btn" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=khas_reset_tab&tab=' . $id), 'khas_reset_tab')); ?>"
								data-confirm="همه فیلدهای زبانه «<?php echo esc_attr($label); ?>» به حالت پیش‌فرض برمی‌گردد. ادامه می‌دهید؟">بازنشانی این زبانه</a>
						</span>
					</div>
				</div>
			<?php endforeach; ?>
			<p class="submit">
				<button type="submit" class="button button-primary button-hero">ذخیره همه تنظیمات</button>
			</p>
		</form>
	</div>
	<?php
}

/* یک فیلد تنظیمات بر اساس نوع */
function khas_render_field($key, $f) {
	list($tab, $label, $default, $type, $desc) = $f;
	/* مقدار ذخیره‌شده؛ اگر مدیر هنوز چیزی ذخیره نکرده باشد همان مقدار
	 * پیش‌فرض رجیستری در فیلد دیده می‌شود (پیش‌تر فرم کاملاً خالی بود و
	 * مدیر نمی‌دانست چه متنی روی سایت است). */
	$saved = khas_opt_raw($key, '');
	$value = $saved !== '' ? $saved : (string) $default;
	$is_default = ($saved === '' || $saved === (string) $default);
	$id = 'khas-f-' . $key;
	?>
	<div class="khas-field khas-field-<?php echo esc_attr($type); ?>">
		<label class="khas-field-label" for="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></label>
		<div class="khas-field-input">
			<?php if ($type === 'textarea'): ?>
				<textarea id="<?php echo esc_attr($id); ?>" name="khas_options[<?php echo esc_attr($key); ?>]" rows="3" class="large-text"><?php echo esc_textarea($value); ?></textarea>
			<?php elseif ($type === 'lines'): ?>
				<textarea id="<?php echo esc_attr($id); ?>" name="khas_options[<?php echo esc_attr($key); ?>]" rows="<?php echo max(4, substr_count((string) $value, "\n") + 2); ?>" class="large-text code" dir="auto"><?php echo esc_textarea($value); ?></textarea>
			<?php elseif ($type === 'image'): ?>
				<div class="khas-media" data-key="<?php echo esc_attr($key); ?>">
					<input type="hidden" id="<?php echo esc_attr($id); ?>" name="khas_options[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($saved); ?>">
					<span class="khas-media-preview<?php echo $saved ? '' : ' is-empty'; ?>">
						<?php if ($saved): ?><img src="<?php echo esc_url($saved); ?>" alt=""><?php endif; ?>
					</span>
					<span class="khas-media-buttons">
						<button type="button" class="button khas-media-select">انتخاب تصویر</button>
						<button type="button" class="button khas-media-remove" <?php echo $saved ? '' : 'style="display:none"'; ?>>حذف</button>
					</span>
				</div>
			<?php elseif ($type === 'color'): ?>
				<span class="khas-color-field">
					<input type="color" id="<?php echo esc_attr($id); ?>" value="<?php echo esc_attr($value ? $value : $default); ?>" data-colorinput="<?php echo esc_attr($key); ?>" aria-label="<?php echo esc_attr($label); ?>">
					<input type="text" class="khas-color-hex" data-hexfor="<?php echo esc_attr($key); ?>" name="khas_options[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($saved); ?>" placeholder="مثلاً #254b4e (خالی = پیش‌فرض)" spellcheck="false">
				</span>
			<?php else: ?>
				<input type="<?php echo esc_attr($type === 'email' ? 'email' : ($type === 'url' ? 'url' : 'text')); ?>" id="<?php echo esc_attr($id); ?>" name="khas_options[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($value); ?>" class="regular-text"<?php echo $type === 'url' ? ' dir="ltr"' : ''; ?>>
			<?php endif; ?>
			<?php if ($desc): ?><p class="description"><?php echo esc_html($desc); ?></p><?php endif; ?>
			<?php if ($is_default && $value !== ''): ?><p class="khas-default-note">مقدار پیش‌فرض قالب — برای تغییر، متن بالا را ویرایش و ذخیره کنید.</p><?php endif; ?>
		</div>
	</div>
	<?php
}

/* ----------------------------------------------------------------
 * بازنشانی یک زبانه به پیش‌فرض‌ها
 * ---------------------------------------------------------------- */
add_action('admin_post_khas_reset_tab', function () {
	if (!current_user_can('manage_options')) wp_die('دسترسی ندارید.');
	check_admin_referer('khas_reset_tab');
	$tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : '';
	$reg = khas_registry();
	if (!isset($reg['tabs'][$tab])) wp_safe_redirect(admin_url('admin.php?page=khas-panel'));
	$o = get_option('khas_options', array());
	if (!is_array($o)) $o = array();
	foreach ($reg['fields'] as $key => $f) if ($f[0] === $tab) unset($o[$key]);
	update_option('khas_options', $o);
	wp_safe_redirect(add_query_arg(array('page' => 'khas-panel', 'khas_msg' => 'reset'), admin_url('admin.php')));
	exit;
});

/* ----------------------------------------------------------------
 * صفحه راهنما
 * ---------------------------------------------------------------- */
function khas_render_guide() {
	if (!current_user_can('manage_options')) return;
	?>
	<div class="wrap khas-guide" dir="rtl">
		<h1>راهنمای قالب خرازی آس</h1>
		<div class="khas-guide-body">
			<h2>تنظیمات قالب کجاست؟</h2>
			<p>همه متن‌ها، تصاویر، رنگ‌ها و پیوندهای قالب در <a href="<?php echo esc_url(admin_url('admin.php?page=khas-panel')); ?>">تنظیمات قالب</a> و در هشت زبانه دسته‌بندی شده‌اند: «عمومی و اطلاعات فروشگاه»، «صفحه نخست»، «فروشگاه»، «تماس با ما»، «هدر و پنجره‌ها»، «وبلاگ و جستجو»، «پانوشت و خبرنامه» و «رنگ‌ها».</p>
			<p><strong>نکته مهم درباره خالی‌کردن فیلدها:</strong> هر فیلد با آنچه همین حالا روی سایت است پر شده و زیر آن نوشته شده «مقدار پیش‌فرض قالب»؛ یعنی فیلد خالی به‌معنای «متن روی سایت وجود ندارد» نیست. اگر متنی را پاک کنید و ذخیره کنید، همان پاک‌شدن اعمال می‌شود (برای برچسب‌ها، پیام‌ها و پیوندها). برای بازگرداندن یک فیلد به مقدار اولیه، دکمه «بازنشانی این زبانه» در پایین همان زبانه را بزنید. تنها استثنا تصاویر است: اگر تصویری را حذف کنید، برای اینکه چیدمان نشکند، تصویر زمینه داخلی قالب نمایش داده می‌شود.</p>
			<h2>چه چیزهایی قابل تغییر است؟</h2>
			<p>هیچ متن، تصویر یا پیوندی در کد قالب ثابت نمانده است: لوگو و عرض آن، متن نوار بالا، تلفن/ایمیل/آدرس، شبکه‌های اجتماعی، چهار کارت دسته‌بندی صفحه نخست، کاشی‌های سوزن و دکمه و تخفیف، سه کارت پیشنهاد ویژه، بخش درباره ما، همه دکمه‌ها و نشانی‌هایشان، برچسب‌های جستجو و حساب کاربری، متن‌های پانوشت (شامل سه لینک اجتماعی و چهار لینک حساب کاربری)، پیام‌های فرم تماس و خبرنامه، سوالات متداول، برچسب‌های صفحه ۴۰۴ و نتایج جستجو و همه رنگ‌ها.</p>
			<h2>دکمه‌ها و پیوندها</h2>
			<p>هر دکمه دو فیلد دارد: «متن دکمه» و «نشانی دکمه». اگر نشانی را خالی بگذارید، پیوند پیش‌فرض همان بخش (مثلاً صفحه فروشگاه) استفاده می‌شود تا هیچ دکمه‌ای بی‌مقصد نماند. برای لینک‌های پانوشت، متن هر مورد جداگانه قابل تغییر است و اگر متن یا نشانی یک مورد را خالی کنید، همان مورد از فهرست حذف می‌شود.</p>
			<h2>سفارشی‌ساز و تفاوت آن با پنل</h2>
			<p>بخش مهمی از همین تنظیمات در <a href="<?php echo esc_url(admin_url('customize.php')); ?>">سفارشی‌سازی زنده</a> (نمایش > سفارشی‌سازی > تنظیمات خرازی آس) هم با پیش‌نمایش هم‌زمان موجود است. هر دو محل روی یک‌جای واحدی می‌نویسند؛ یعنی تغییری که در سفارشی‌ساز بدهید در پنل دیده می‌شود و برعکس. تنظیماتی که فقط در پنل هست: دسته‌های میان‌بر فروشگاه، سوالات متداول، متن‌های رابط کاربری، نوار خدمات فروشگاه و بازنشانی زبانه‌ها.</p>
			<h2>لوگو، منوها و ابزارک‌ها</h2>
			<p>لوگوی اصلی در سفارشی‌سازی > هویت سایت انتخاب می‌شود؛ «تصویر لوگوی پیش‌فرض» در زبانه عمومی فقط زمانی نمایش داده می‌شود که لوگوی سایت انتخاب نشده باشد. جایگاه‌های منو (اصلی، نوار بالا، دسته‌بندی‌ها، پانوشت) در <a href="<?php echo esc_url(admin_url('nav-menus.php')); ?>">نمایش > فهرست‌ها</a> تنظیم می‌شوند و ستون «نماد اعتماد» پانوشت با <a href="<?php echo esc_url(admin_url('widgets.php')); ?>">ابزارک‌ها</a> پر می‌شود.</p>
			<h2>فروشگاه و صفحه نخست</h2>
			<p>در زبانه «صفحه نخست» می‌توانید شناسه محصولات دلخواه را با کاما در دو فیلد «شناسه محصولات بخش اول» و «شناسه محصولات پرفروش» وارد کنید؛ اگر خالی بمانند محصولات به‌صورت خودکار انتخاب می‌شوند. درصد تخفیف‌های کارت‌های پیشنهاد فقط متن تبلیغاتی است و قیمت واقعی محصولات را تغییر نمی‌دهد. دسته‌های میان‌بر بالای فروشگاه با قالب «عنوان | نامک دسته یا نشانی کامل» در هر خط وارد می‌شوند و اگر دسته‌ای پیدا نشود، پیوند به فروشگاه برمی‌گردد تا پیوند مرده‌ای ساخته نشود.</p>
			<h2>فرم تماس، خبرنامه و رنگ‌ها</h2>
			<p>پیام‌های فرم تماس به ایمیل مدیر سایت می‌روند و عضویت‌های خبرنامه در بخش <a href="<?php echo esc_url(admin_url('edit.php?post_type=khas_subscriber')); ?>">اعضای خبرنامه</a> همین منو ثبت می‌شوند؛ این فرم‌ها ضداسپم کامل نیستند و ارسال واقعی ایمیل به پیکربندی سرور وابسته است. در زبانه «رنگ‌ها» رنگ تأکیدی و شش رنگ دیگر پالت قالب قابل تغییرند؛ سایه تیره و روشنِ رنگ تأکیدی خودکار ساخته می‌شود و اگر همه فیلدهای رنگ خالی بمانند، پالت پیش‌فرض قالب استفاده می‌شود.</p>
			<h2>پیش از استفاده روی سایت اصلی</h2>
			<p>از فایل‌ها و پایگاه داده پشتیبان کامل بگیرید، تغییرها را ابتدا روی نسخه آزمایشی بررسی کنید و پس از هر تغییر، صفحه‌های اصلی سایت را در موبایل و دسکتاپ بازبینی کنید. این قالب وابسته به ووکامرس است و رسانه‌ها و داده‌های فروشگاه داخل بسته قالب نیستند.</p>
		</div>
	</div>
	<?php
}
