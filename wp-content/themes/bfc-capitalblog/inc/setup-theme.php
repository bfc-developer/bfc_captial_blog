<?php

if (!defined('ABSPATH')) {
	exit;
}


function bfc_publication_starter_widger_render()
{ ?>
	<h3><strong><?php esc_html_e('Theme Overwrite Warning', 'bfc-publication-starter'); ?></strong></h3>
	<p>
		<?php esc_html_e('Please do not directly make changes to code of this theme. You can customise with a plugin or by creating a child theme, otherwise your changes will be overwritten when theme updates.', 'bfc-publication-starter'); ?><br />
		<?php esc_html_e('Contact for tech support:', 'bfc-publication-starter'); ?> <a href="<?php esc_attr_e('mailto:info@bfcsofttech.com', 'bfc-publication-starter'); ?>"><?php esc_html_e('info@bfcsofttech.com', 'bfc-publication-starter'); ?></a>
	</p>
<?php }
add_action('wp_dashboard_setup', 'bfc_publication_starter_dashboard_notice');
function bfc_publication_starter_dashboard_notice()
{
	wp_add_dashboard_widget('bfc_publication_starter_widget', 'Bfcsofttech Theme', 'bfc_publication_starter_widger_render');
}

if (!function_exists('bfc_publication_starter_setup')) {
	function bfc_publication_starter_setup()
	{
		add_theme_support('automatic-feed-links');
		add_theme_support('custom-background', array(
			'default-color' => 'ffffff',
		));
		add_theme_support('custom-header', array(
			'height' => '40',
			'flex-height' => true,
			'width' => '140',
			'flex-width' => true,
			'uploads' => true,
			'header-text' => true,
		));
		add_theme_support(
			'custom-logo',
			// array(
			// 	'height' => 100,
			// 	'weight' => 100,
			// 	'flex-height' => true,
			// 	'flex-weight' => true,
			// )
		);
		add_theme_support('customize-selective-refresh-widgets');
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
				'navigation-widgets'
			)
		);
		add_theme_support('post-thumbnails');
		add_theme_support('title-tag');

		register_nav_menus(array(
			'primary' => __('Primary', 'bfc-publication-starter'),
		));

		// Set the content width in pixels, based on the theme's design and stylesheet
		// Priority 0 to make it available to lower priority callbacks.
		if (!isset($content_width)) {
			$content_width = 900;
		}
		function bfc_publication_starter_content_width()
		{
			$GLOBALS['content-width'] = apply_filters('bfc_publication_starter_content_width', 1400);
		}
		add_action('after_setup_theme', 'bfc_publication_starter_content_width', 0);

		/**
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on bfc-publication-starter, use a find and replace
		 * to change 'byvexwoocommercestarter' to the name of your theme in all the template files.
		 */
		load_theme_textdomain('bfc-publication-starter', get_template_directory() . '/languages');
	}
}
add_action('after_setup_theme', 'bfc_publication_starter_setup');



function bfc_publication_starter_enqueue_scripts()
{
	$tpl_dir = get_template_directory();
	$tpl_dir_uri = get_template_directory_uri();

	// Bootstrap Style
	$path = '/css/bootstrap.min.css';
	if (file_exists($tpl_dir . '' . $path)) {
		wp_register_style('bws-bootstrap-style', $tpl_dir_uri . '' . $path, array(), filemtime($tpl_dir . '' . $path));
	}

	// Bootstrap Bundle Script with PopperJS
	$path = '/js/bootstrap.bundle.min.js';
	if (file_exists($tpl_dir . '' . $path)) {
		wp_register_script('bws-bootstrap-script', $tpl_dir_uri . '' . $path, array(), filemtime($tpl_dir . '' . $path), true);
	}

	// Main Style
	$path = '/css/main.css';
	if (file_exists($tpl_dir . '' . $path)) {
		wp_register_style('bws-main-style', $tpl_dir_uri . '' . $path, array('bws-bootstrap-style'), filemtime($tpl_dir . '' . $path));
	}

	// Main Script
	$path = '/js/main.js';
	if (file_exists($tpl_dir . '' . $path)) {
		wp_register_script('bws-main-script', $tpl_dir_uri . '' . $path, array('bws-bootstrap-script'), filemtime($tpl_dir . '' . $path), true);
	}

	wp_enqueue_style('bws-bootstrap-style');
	wp_enqueue_script('bws-bootstrap-script');
	wp_enqueue_style('bws-main-style');
	wp_enqueue_script('bws-main-script');
}
add_action('wp_enqueue_scripts', 'bfc_publication_starter_enqueue_scripts');



function bfc_publication_starter_preload($hints, $relation_type)
{
	if ('preconnect' === $relation_type) {
		// Google fonts CDN
		$hints[] = [
			'href'        => 'https://fonts.googleapis.com',
		];
		$hints[] = [
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		];
	}
	return $hints;
}
add_filter('wp_resource_hints', 'bfc_publication_starter_preload', 10, 2);


// Add a pingback url auto-discovery header for single posts, pages, or attachments

function bfc_publication_starter_pingback_header()
{
	if (is_singular() && pings_open()) {
		echo '<link rel="pingback" href="', esc_url(get_bloginfo('pingback_url')), '" />';
	}
}
add_action('wp_head', 'bfc_publication_starter_pingback_header');



function bfc_publication_starter_widgets_init()
{
	register_sidebar(
		array(
			'name' => __('sidebar Widgets', 'bfc-publication-starter'),
			'id' => 'sidebar-1',
			'description' => __('Add widgets here', 'bfc-publication-starter'),
			'before_widget' => '<section id="%1$s" class="widget %2$s bfc_publication_sidebar">',
			'after_widget' => '</section>',
			'before_title' => '<h3 class="h4 widget-title mb-0 pb-2">',
			'after_title' => '</h3>',
		)
	);
}
add_action('widgets_init', 'bfc_publication_starter_widgets_init');

/**
 * WooCommerce Support Start
 */

// Setup functions
function bfc_publication_starter_woocommerce_support()
{
	add_theme_support('woocommerce');
	add_theme_support('wc-product-gallery-zoom');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'bfc_publication_starter_woocommerce_support');


// Disbable Extra WooCoomerce Sidebar
function bfc_publication_starter_disable_woo_commerce_sidebar()
{
	remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
}
add_action('init', 'bfc_publication_starter_disable_woo_commerce_sidebar');


// Unhook the WooCommerce wrappers;
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);


// Own functions to display the wrappers your theme requires
function bfc_publication_starter_wc_wrapper_start()
{
	echo '<section class="container py-4">';
}
add_action('woocommerce_before_main_content', 'bfc_publication_starter_wc_wrapper_start', 10);
function bfc_publication_starter_wc_wrapper_end()
{
	echo '</section>';
}
add_action('woocommerce_after_main_content', 'bfc_publication_starter_wc_wrapper_end', 10);

/**
 * WooCommerce Support End
 */



// Admin Login form section  

function add_custom_logo()
{
?>
	<style type="text/css">
		.login-action-login {
			background-color: #ffff !important;
		}

		#login h1 a,
		.login h1 a {
			background-image: url('<?php echo get_template_directory_uri(); ?>/img/bfc-logo.png');
			height: 65px;
			width: 320px;
			background-size: contain;
			background-position: center center;
			background-repeat: no-repeat;
			padding-bottom: 30px;
		}

		.wp-core-ui .button-primary {
			background: #ffff !important;
			color: #000 !important;
		}

		.wp-core-ui .button-primary:hover {
			background: #000 !important;
			color: #fff !important;
			transition: 0.8s;
		}

		#loginform,
		#registerform {
			background: #F44556 !important;
			color: #ffff !important;
			border-radius: 10px;
		}

		#backtoblog {
			padding: 10px !important;
			width: fit-content;
			margin: 0 auto !important;
			margin-top: 14px !important;
			margin-bottom: 25px !important;
			background: #F44556;
			border-radius: 25px;
		}

		#backtoblog a {
			color: #ffff !important;
		}
	</style>
<?php
}
add_action('login_enqueue_scripts', 'add_custom_logo', 99);


function my_login_logo_url()
{
	return home_url();
}
add_filter('login_headerurl', 'my_login_logo_url');


add_action('wp_enqueue_scripts', 'theme_defaul_genericons');
function theme_defaul_genericons()
{
	wp_enqueue_style('theme-genericons-bfc', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css');
}



function bfccapital_social_share_buttons()
{
	$services = array(
		'whatsapp' => array(
			'url'  => 'https://wa.me/?text=%1$s',
			'text' => esc_attr(__('Share on whatsapp.', 'bfccapital')),
			'icon' => '<snap class="bg-success rounded text-light p-md-1 p-2 mx-1"><i class="bi bi-whatsapp"></i></snap>'
		),
		'facebook' => array(
			'url'  => 'https://www.facebook.com/sharer.php?u=%1$s',
			'text' => esc_attr(__('Share on Facebook.', 'bfccapital')),
			'icon' => '<snap class="bg-primary rounded text-light p-md-1 p-2 mx-1"><i class="bi bi-facebook"></i></snap>'
		),
		'twitter' => array(
			'url'  => 'http://twitter.com/?status=%1$s%%20-%%20%2$s',
			'text' => esc_attr(__('Tweet this post!', 'bfccapital')),
			'icon' => '<snap class="bg-info rounded text-light p-md-1 p-2 mx-1"><i class="bi bi-twitter-x"></i></snap>'
		),
		'googleplus' => array(
			'url'  => 'https://plus.google.com/share?url=%1$s',
			'text' => esc_attr(__('Google+1.', 'bfccapital')),
			'icon' => '<snap class="bg-danger rounded text-light p-md-1 p-2 mx-1"><i class="bi bi-google"></i></snap>'
		),
		'linkedin' => array(
			'url'  => 'https://www.linkedin.com/shareArticle?mini=true&url=%1$s&amp;title=%2$s&amp;summary=%3$s&amp;source=%4$s',
			'text' => esc_attr(__('linkedin.', 'bfccapital')),
			'icon' => '<snap class="bg-info rounded text-light p-md-1 p-2 mx-1"><i class="bi bi-linkedin"></i></snap>'
		),
		'gmail' => array(
			'url'  => 'https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to&amp;su=%1$s&amp;t=%2$s',
			'text' => esc_attr(__('Share with Gmail', 'bfccapital')),
			'icon' => '<snap class="bg-secondary rounded text-light p-md-1 p-2 mx-1"><i class="bi bi-envelope-at-fill"></i></snap>'
		)
	);

	$title    = the_title_attribute(array('echo' => FALSE));
	$url      = urlencode(get_permalink());
	$summary  = the_excerpt();
	$source   = '';

	print '<h4 class="mb-2">' . __('Share this post with others', 'bfccapital') . '</h4>';

	echo '<div class="socialgenericons service">';

	foreach ($services as $name  => $service) {
		$href = sprintf($service['url'], $url, urlencode($title), urlencode($summary), urlencode($source));
		$genericon = $service['icon'];

		printf(
			'<a href="%1$s" title="%2$s" alt="%2$s" target="_blank">%3$s</a>',
			$href,
			$service['text'],
			$genericon
		);
	}

	echo '</div>';
}


