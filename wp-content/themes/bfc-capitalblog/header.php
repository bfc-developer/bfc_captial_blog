<?php

/**
 * @package byvex-woocommerce-starter
 */
$tpl_dir_uri = get_template_directory_uri();
?>
<!doctype html>
<html <?php language_attributes(); ?> class="h-100">
<head>
	<meta charset="<?php bloginfo('charset'); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="google-adsense-account" content="ca-pub-5199420647975066">
	<link rel="stylesheet" href="<?php echo $tpl_dir_uri ?>/css/style_header.css">
    <link rel="stylesheet" href="<?php echo $tpl_dir_uri; ?>/css/styless_bfc.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"  />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.green.min.css"/>
	<?php wp_head(); ?>
</head>
<body <?php body_class('h-100'); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site h-100 d-flex flex-column">
		<a class="skip-link text-decoration-none d-block text-center visually-hidden-focusable" href="#content"><?php esc_html_e('Skip to content', 'byvex-woocommerce-starter'); ?></a>

		<?php get_template_part('template-parts/site-header'); ?>

		<div id="content" class="site-content">
			<div id="primary" class="content-area">
				<main id="main" class="site-main" role="main">
