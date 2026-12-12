<?php

/**
 * fastest theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package fastest_theme
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.1.14');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function fastest_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on fastest theme, use a find and replace
	 * to change 'fastest' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('fastest', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'fastest'),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'fastest_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'fastest_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function fastest_content_width()
{
	$GLOBALS['content_width'] = apply_filters('fastest_content_width', 640);
}
add_action('after_setup_theme', 'fastest_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function fastest_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'fastest'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'fastest'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'fastest_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function fastest_scripts()
{
	wp_enqueue_style('fastest-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('fastest-style', 'rtl', 'replace');

	wp_enqueue_script('fastest-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'fastest_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load WooCommerce compatibility file.
 */
if (class_exists('WooCommerce')) {
	require get_template_directory() . '/inc/woocommerce.php';
}
//unset all woo checkout field but only fisrt name, address 1 and phone need.
add_filter('woocommerce_checkout_fields', function ($fields) {

	// ===== Billing Fields =====
	// Keep only required ones
	$allowed = array(
		'billing_first_name',
		'billing_address_1',
		'billing_phone',
	);

	// foreach ($fields['billing'] as $key => $field) {
	// 	if (!in_array($key, $allowed)) {
	// 		unset($fields['billing'][$key]);
	// 	}
	// }

	// ===== Remove all shipping fields =====
	unset($fields['shipping']);

	// ===== Remove order notes =====
	unset($fields['order']['order_comments']);

	// ===== Make sure required =====
	$fields['billing']['billing_first_name']['required'] = true;
	$fields['billing']['billing_address_1']['required'] = true;
	$fields['billing']['billing_phone']['required'] = true;


	/* Name field */
	$fields['billing']['billing_first_name']['label'] = 'নাম';
	$fields['billing']['billing_first_name']['placeholder'] = 'আপনার নাম লিখুন';
	$fields['billing']['billing_first_name']['priority'] = 10;

	/* Phone field */
	$fields['billing']['billing_phone']['label'] = 'মোবাইল নাম্বার';
	$fields['billing']['billing_phone']['placeholder'] = '+880 01xxx-xxxxxx';
	$fields['billing']['billing_phone']['required'] = true;
	$fields['billing']['billing_phone']['priority'] = 20;

	/* Address field */
	$fields['billing']['billing_address_1']['label'] = 'ঠিকানা';
	$fields['billing']['billing_address_1']['placeholder'] = 'বাড়ি/হোল্ডিং নং, রোড নং, গ্রাম/মহল্লা, নিকটস্থ পরিচিত স্থান';
	$fields['billing']['billing_address_1']['description'] = 'জেলা ও থানা আবার লেখার প্রয়োজন নেই।';
	$fields['billing']['billing_address_1']['priority'] = 30;

	/* Force country to Bangladesh */
	$fields['billing']['billing_country']['default'] = 'BD';

	return $fields;
});

add_filter('gettext', 'bd_change_checkout_heading', 20, 3);
function bd_change_checkout_heading($translated, $text, $domain)
{
	if ($domain === 'woocommerce' && $text === 'Billing details') {
		return 'আপনার নাম, নাম্বার ও ঠিকানা দিন';
	}
	return $translated;
}

add_filter('woocommerce_order_button_text', function () {
	return '🛒 অর্ডার করুন';
});


add_action('wp_ajax_switch_checkout_product', 'switch_checkout_product');
add_action('wp_ajax_nopriv_switch_checkout_product', 'switch_checkout_product');

function switch_checkout_product()
{

	$product_id = absint($_POST['product_id'] ?? 0);

	if (!$product_id || !wc_get_product($product_id)) {
		wp_send_json_error();
	}

	WC()->cart->empty_cart();
	WC()->cart->add_to_cart($product_id, 1);

	wp_send_json_success();
}


function wc_product_image_by_id($product_id, $size = 'woocommerce_thumbnail', $class = '')
{

	$product = wc_get_product($product_id);
	if (!$product) {
		return;
	}

	$image_id = $product->get_image_id();

	if ($image_id) {
		echo wp_get_attachment_image(
			$image_id,
			$size,
			false,
			array(
				'class' => trim('wc-product-image ' . $class),
				'loading' => 'lazy',
				'decoding' => 'async',
				'alt' => esc_attr($product->get_name()),
			)
		);
	} else {
		echo wc_placeholder_img($size);
	}
}


function wc_product_price_html_by_id($product_id)
{
	$product = wc_get_product($product_id);
	if (!$product)
		return '';

	$regular = $product->get_regular_price();
	$sale = $product->get_sale_price();
	$current = $product->get_price();

	// Format prices with WooCommerce
	$regular_formatted = $regular ? wc_price($regular) : '';
	$sale_formatted = $sale ? wc_price($sale) : '';
	$current_formatted = $current ? wc_price($current) : '';

	// Build HTML
	if ($sale && $sale != $regular) {
		$html = '<span class="price"><del class="regular-price">' . $regular_formatted . '</del> <ins class="sale-price">' . $sale_formatted . '</ins></span>';
	} else {
		$html = '<span class="price">' . $current_formatted . '</span>';
	}

	return $html;
}



/**
 * Ultra-light WooCommerce mode:
 * - Completely disables all WooCommerce emails
 * - Prevents PHPMailer from ever loading
 * - Blocks wp_mail() at the earliest possible point
 * - Zero background email queue
 * - Minimal CPU & memory usage
 */

// 1️⃣ Stop wp_mail BEFORE PHPMailer is initialized
add_filter('pre_wp_mail', '__return_true', 0);

// 2️⃣ Disable ALL WooCommerce email triggers at source
add_filter('woocommerce_email_enabled_new_order', '__return_false', 0);
add_filter('woocommerce_email_enabled_customer_processing_order', '__return_false', 0);
add_filter('woocommerce_email_enabled_customer_completed_order', '__return_false', 0);
add_filter('woocommerce_email_enabled_customer_invoice', '__return_false', 0);
add_filter('woocommerce_email_enabled_customer_note', '__return_false', 0);
add_filter('woocommerce_email_enabled_cancelled_order', '__return_false', 0);
add_filter('woocommerce_email_enabled_failed_order', '__return_false', 0);

// 3️⃣ Prevent WooCommerce background email queue entirely
add_filter('woocommerce_defer_transactional_emails', '__return_false', 0);

// 4️⃣ Extra safety: remove email actions if already registered
add_action('init', function () {
	if (class_exists('WC_Emails')) {
		remove_action('woocommerce_order_status_pending_to_processing', array(WC()->mailer(), 'send_transactional_email'));
		remove_action('woocommerce_order_status_pending_to_completed', array(WC()->mailer(), 'send_transactional_email'));
		remove_action('woocommerce_order_status_failed_to_processing', array(WC()->mailer(), 'send_transactional_email'));
		remove_action('woocommerce_order_status_failed_to_completed', array(WC()->mailer(), 'send_transactional_email'));
	}
}, 0);
//cartflow custom checkout shortcode
add_shortcode('cartflow-custom', function ($atts) {

	if (!class_exists('WooCommerce'))
		return '';

	$atts = shortcode_atts([
		'default-product' => '',
		'ids' => '',
	], $atts);

	$default_id = absint($atts['default-product']);
	$product_ids = array_filter(array_map('absint', explode(',', $atts['ids'])));

	if (!$default_id || empty($product_ids))
		return '';


	?>
	<div class="order-form" data-default="<?php echo esc_attr($default_id); ?>">

		<h2 class="form-title">আপনার পছন্দের প্যাকেজটি সিলেক্ট করুন</h2>
		<p class="big-pack-note"
			style="display:flex;align-items:center;justify-content:center;gap:8px;margin:0 10px 14px;padding:10px 14px;color:#7a2413;background:#fff5e5;border:1px solid #f2c46d;border-left:4px solid #D4AF37;border-radius:8px;box-shadow:0 6px 18px rgba(196,30,58,0.08);font-weight:400;font-size:10px;line-height:1.5;text-align:center;"
			role="alert">
			<span aria-hidden="true">🔥</span>
			<span>বেশি সাশ্রয় ও দীর্ঘমেয়াদী ব্যবহারের জন্য বড় প্যাকেজ বেছে নিন</span>
		</p>

		<div class="checkout-wrapper">
			<div class="checkout-product-selector">

				<?php foreach ($product_ids as $pid):
					$product = wc_get_product($pid);
					if (!$product)
						continue;
					$slogan = $product->get_meta('_product_slogan');
					?>
					<label>
						<input type="radio" name="checkout_product" value="<?php echo esc_attr($pid); ?>" <?php checked($pid, $default_id); ?>>
						<div>
							<?php echo $product->get_image('thumbnail'); ?>
						</div>
						<span>
							<p><?php echo esc_html($product->get_name()); ?></p>
							<p class="product-slogan"><?php echo fastest_slogan_kses($slogan); ?></p>
						</span>
						<span style="text-align:right;">
							<?php
							$price = $product->get_sale_price() ? $product->get_sale_price() : $product->get_regular_price();
							echo wc_price($price);
							?>
						</span>
					</label>
				<?php endforeach; ?>

			</div>
			<?php //include get_template_directory() . '/delivery-notice.php'; 
				?>
			<?php echo do_shortcode('[woocommerce_checkout]'); ?>
		</div>
	</div>
	<?php
});

add_action('wp', function () {
	if (is_admin() || wp_doing_ajax() || !function_exists('WC')) {
		return;
	}

	global $post;

	// Check if page has our shortcode
	if (!is_a($post, 'WP_Post') || !has_shortcode($post->post_content, 'cartflow-custom')) {
		return;
	}

	// Parse default-product attribute from shortcode
	preg_match('/\[cartflow-custom[^\]]*default-product=["\']?(\d+)["\']?[^\]]*\]/', $post->post_content, $matches);

	if (empty($matches[1])) {
		return;
	}

	$default_product_id = absint($matches[1]);

	// Validate product
	if (!wc_get_product($default_product_id)) {
		return;
	}

	if (!WC()->cart->is_empty()) {
		return;
	}

	// Prevent duplicate add
	foreach (WC()->cart->get_cart() as $item) {
		if ($item['product_id'] == $default_product_id) {
			return;
		}
	}

	WC()->cart->add_to_cart($default_product_id, 1);
});

/**
 * Never cache pages that contain [cartflow-custom] (cart/checkout are per-visitor).
 * Same effect as LiteSpeed's "Disable Cache" toggle, but automatic.
 */
function fastest_has_cartflow_shortcode($post)
{
	return $post instanceof WP_Post && has_shortcode($post->post_content, 'cartflow-custom');
}

// 1) Runtime: tell LiteSpeed (and other cache plugins) not to cache this response.
add_action('wp', function () {
	if (is_admin() || !is_singular() || !fastest_has_cartflow_shortcode(get_queried_object())) {
		return;
	}

	do_action('litespeed_control_set_nocache', 'cartflow-custom shortcode page');

	if (!defined('DONOTCACHEPAGE')) {
		define('DONOTCACHEPAGE', true);
	}
	nocache_headers();
}, 1);

// 2) On save: switch on LiteSpeed's "Disable Cache" toggle (meta litespeed_no_cache)
//    and purge any copy already cached. Priority 99 so it runs after LiteSpeed's own
//    metabox save, which would otherwise reset the toggle to off.
add_action('save_post', function ($post_id, $post) {
	if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
		return;
	}

	if (fastest_has_cartflow_shortcode($post)) {
		update_post_meta($post_id, 'litespeed_no_cache', 1);
		update_post_meta($post_id, '_fastest_auto_no_cache', 1);
		do_action('litespeed_purge_post', $post_id);
	} elseif (get_post_meta($post_id, '_fastest_auto_no_cache', true)) {
		// Shortcode removed: undo only what we turned on automatically.
		delete_post_meta($post_id, 'litespeed_no_cache');
		delete_post_meta($post_id, '_fastest_auto_no_cache');
	}
}, 99, 2);

add_filter('woocommerce_is_checkout', function ($is_checkout) {
	return true;
});

/**
 * Because woocommerce_is_checkout is forced to true above, WooCommerce adds the
 * "woocommerce-checkout" body class to EVERY page (cart, etc.). Use this class instead
 * to style only real checkout pages: the WooCommerce checkout page (incl. thank-you)
 * and any page containing [woocommerce_checkout] or [cartflow-custom].
 */
function fastest_is_checkout_page()
{
	if (!function_exists('wc_get_page_id')) {
		return false;
	}

	$post = get_queried_object();

	return is_page(wc_get_page_id('checkout'))
		|| ($post instanceof WP_Post && (
			has_shortcode($post->post_content, 'woocommerce_checkout')
			|| has_shortcode($post->post_content, 'cartflow-custom')
		));
}

add_filter('body_class', function ($classes) {
	if (fastest_is_checkout_page()) {
		$classes[] = 'fastest-checkout';
	}

	return $classes;
});

/**
 * Thank-you page: offer summary box (Customizer on/off) + order video.
 * Settings/hook: inc/thankyou-page.php, markup: template-parts/thankyou/.
 */
require get_template_directory() . '/inc/thankyou-page.php';

add_action('woocommerce_product_options_general_product_data', 'add_product_slogan_field');

function add_product_slogan_field()
{

	woocommerce_wp_textarea_input(
		array(
			'id' => '_product_slogan',
			'label' => __('Product Slogan', 'woocommerce'),
			'placeholder' => '<span class="corner"><small>সাশ্রয়</small><b>৳৫৫০</b></span><span class="pill"><small>এতে সাশ্রয় হবে</small><b>৳৫৫০</b></span>',
			'rows' => 3,
			'desc_tip' => true,
			'description' => __('Plain text, or HTML: <small> = small label, <b> = big amount. Wrap in <span class="corner"> (image ribbon) and <span class="pill"> (beside title) to give each its own text.', 'woocommerce')
		)
	);
}
add_action('woocommerce_process_product_meta', 'save_product_slogan_field');

/**
 * Tags allowed in the Product Slogan field.
 *
 * @return array
 */
function fastest_slogan_allowed_html()
{
	$attrs = array('class' => true);

	return array(
		'span' => $attrs,
		'small' => $attrs,
		'b' => $attrs,
		'strong' => $attrs,
		'br' => array(),
	);
}

/**
 * Sanitize slogan HTML for output.
 *
 * @param string $slogan Raw slogan.
 * @return string
 */
function fastest_slogan_kses($slogan)
{
	return wp_kses((string) $slogan, fastest_slogan_allowed_html());
}

function save_product_slogan_field($post_id)
{

	$slogan = isset($_POST['_product_slogan']) ? trim(fastest_slogan_kses(wp_unslash($_POST['_product_slogan']))) : '';

	update_post_meta($post_id, '_product_slogan', $slogan);
}
//hide order number from thank you page but keep it in admin order list and email
add_filter('woocommerce_order_number', function ($order_number, $order) {

	// Only affect Thank You (order received) page
	if (is_order_received_page()) {
		return '';
	}

	return $order_number;
}, 10, 2);
include get_template_directory() . '/google-template-functions.php';
require_once get_template_directory() . '/inc/facebook-review-image-selector.php';

/**
 * Bangladesh districts: save the district NAME (e.g. "Rangamati") instead of the
 * state code (e.g. "BD-56"), so orders and courier/Ecom integrations get the real name.
 *
 * The location-dropdown plugin registers districts as BD-XX => Name. We re-key them
 * as Name => Name (priority 20, after the plugin), so checkout validation, order meta
 * and the admin order edit screen all use the name directly.
 */
function fastest_bd_district_code_map()
{
	static $map = null;
	if (null === $map) {
		$plugin_states = function_exists('tbld_register_bd_district_states') ? tbld_register_bd_district_states(array()) : array();
		$map = $plugin_states['BD'] ?? array();
	}
	return $map;
}

add_filter('woocommerce_states', 'fastest_bd_states_use_names', 20);
function fastest_bd_states_use_names($states)
{
	if (!empty($states['BD'])) {
		$names = array_values($states['BD']);
		$states['BD'] = array_combine($names, $names);
	}
	return $states;
}

/* Safety net: if a BD-XX code still arrives (cached checkout page etc.), convert it before saving. */
add_action('woocommerce_checkout_create_order', 'fastest_bd_state_code_to_name', 10, 1);
function fastest_bd_state_code_to_name($order)
{
	$map = fastest_bd_district_code_map();
	$billing = $order->get_billing_state('edit');
	if (isset($map[$billing])) {
		$order->set_billing_state($map[$billing]);
	}
	$shipping = $order->get_shipping_state('edit');
	if (isset($map[$shipping])) {
		$order->set_shipping_state($map[$shipping]);
	}
}

/* Old orders already saved with a BD-XX code: display the district name. */
add_filter('woocommerce_formatted_address_replacements', 'fastest_fix_bd_state_display', 10, 2);
function fastest_fix_bd_state_display($replacements, $args)
{
	$map = fastest_bd_district_code_map();
	if (!empty($args['state']) && isset($map[$args['state']])) {
		$replacements['{state}'] = $map[$args['state']];
	}
	return $replacements;
}

add_filter('woocommerce_order_formatted_billing_address', 'fastest_fix_bd_order_state', 10, 2);
add_filter('woocommerce_order_formatted_shipping_address', 'fastest_fix_bd_order_state', 10, 2);
function fastest_fix_bd_order_state($address, $order)
{
	$map = fastest_bd_district_code_map();
	if (!empty($address['state']) && isset($map[$address['state']])) {
		$address['state'] = $map[$address['state']];
	}
	return $address;
}
