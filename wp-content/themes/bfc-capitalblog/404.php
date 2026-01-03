<?php

/**
 * @package byvex-woocommerce-starter
 */

get_header();
$tpl_dir_uri = get_template_directory_uri();
?>

<section class="error_404_blog_bfc">
	<div class="not-found error-404">
		<div class="error-page">
			<div class="col-md-12 error_header_404 text-center">
				<img class="error_404_image" src="<?php echo $tpl_dir_uri ; ?>/img/page_404.png" alt="<?php the_title() ?>">
				<p class="py-md-2 text-center">Oops! Page Not Found.</p>
				<a class="button_error_page text-center" href="https://bfccapital.com">
					<i class="icon-home"></i>
					Go Back To Home Page
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
