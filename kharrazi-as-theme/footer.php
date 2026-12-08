<?php if (!defined('ABSPATH')) exit; if (!is_front_page()) khas_newsletter(); ?>
<footer class="footer"><div class="container">
<div class="footer-intro"><div><h3><?php echo esc_html(khas_opt('footer_contact_title')); ?></h3><p><?php echo esc_html(khas_opt('footer_text')); ?></p></div><ul class="footer-contact"><li><?php echo khas_icon('pin'); ?><span><?php echo esc_html(khas_opt('footer_address_prefix')); ?> <?php echo esc_html(khas_opt('address')); ?></span></li><li><?php echo khas_icon('phone'); ?><a href="tel:<?php echo esc_attr(khas_tel(khas_opt('phone'))); ?>"><?php echo esc_html(khas_opt('phone')); ?></a></li><?php if (khas_opt('email')): ?><li><?php echo khas_icon('mail'); ?><a href="mailto:<?php echo esc_attr(khas_opt('email')); ?>"><?php echo esc_html(khas_opt('email')); ?></a></li><?php endif; ?></ul></div>
<div class="footer-grid">
<div class="footer-about"><h3><?php echo esc_html(khas_opt('footer_map_title')); ?></h3><?php wp_nav_menu(array('theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'khas_nav_fallback')); ?></div>
<?php
/* ستون شبکه‌های اجتماعی: هر مورد فقط وقتی چاپ می‌شود که هم نشانی و هم متن
 * آن در تنظیمات مقدار داشته باشد؛ پیش‌تر نشانی خالی href="" می‌ساخت. */
$khas_footer_socials = array(
	array('instagram', khas_opt('footer_social_instagram_text')),
	array('whatsapp', khas_opt('footer_social_whatsapp_text')),
	array('telegram', khas_opt('footer_social_telegram_text')),
);
$khas_footer_social_html = '';
foreach ($khas_footer_socials as $khas_fs) {
	$khas_fs_url = khas_opt($khas_fs[0], '');
	if (!$khas_fs_url || $khas_fs[1] === '') continue;
	$khas_footer_social_html .= '<li><a href="' . esc_url($khas_fs_url) . '" target="_blank" rel="noopener noreferrer">' . esc_html($khas_fs[1]) . '</a></li>';
}
if ($khas_footer_social_html !== ''):
?>
<div><h3><?php echo esc_html(khas_opt('footer_links_title')); ?></h3><ul><?php echo $khas_footer_social_html; ?></ul></div>
<?php endif; ?>
<?php
/* ستون حساب کاربری: متن هر پیوند از تنظیمات خوانده می‌شود و موردی که متنش
 * خالی شده باشد نمایش داده نمی‌شود. */
if (class_exists('WooCommerce')):
	$khas_account_items = array(
		array(khas_opt('footer_account_dashboard_text'), wc_get_page_permalink('myaccount')),
		array(khas_opt('footer_account_orders_text'), wc_get_page_permalink('myaccount') . 'orders/'),
		array(khas_opt('footer_account_cart_text'), wc_get_cart_url()),
		array(khas_opt('footer_account_checkout_text'), wc_get_checkout_url()),
	);
	$khas_account_html = '';
	foreach ($khas_account_items as $khas_ai) {
		if ($khas_ai[0] === '' || !$khas_ai[1]) continue;
		$khas_account_html .= '<li><a href="' . esc_url($khas_ai[1]) . '">' . esc_html($khas_ai[0]) . '</a></li>';
	}
	if ($khas_account_html !== ''):
?>
<div><h3><?php echo esc_html(khas_opt('footer_account_title')); ?></h3><ul><?php echo $khas_account_html; ?></ul></div>
<?php endif; endif; ?>
<div class="footer-trust"><h3><?php echo esc_html(khas_opt('footer_trust_title')); ?></h3><?php if (is_active_sidebar('footer-trust')) { dynamic_sidebar('footer-trust'); } else { echo '<p class="footer-trust-empty">' . esc_html(khas_opt('footer_trust_empty')) . '</p>'; } ?></div>
</div>
<div class="copyright"><span><?php echo esc_html(str_replace(array('{year}', '{site}'), array(wp_date('Y'), get_bloginfo('name')), khas_opt('copyright_text'))); ?></span><span><?php echo esc_html(khas_opt('footer_designer_prefix')); ?> <?php echo esc_html(khas_opt('designer_name')); ?> | <a dir="ltr" href="tel:<?php echo esc_attr(khas_tel(khas_opt('designer_phone'))); ?>"><?php echo esc_html(khas_opt('designer_phone')); ?></a> | <a href="mailto:<?php echo esc_attr(khas_opt('designer_email')); ?>"><?php echo esc_html(khas_opt('designer_email')); ?></a></span></div>
</div></footer><?php wp_footer(); ?></body></html>
