<?php
get_header();
?>
<div class="container py-4">
	<div class="row gy-4">
		<div class="col-md-8">
			<?php
			if (have_posts()) :
			?>
				<header class="page-header alignwide">
					<h1 class="page-title"><?php echo esc_html('Results for '); ?><span><?php echo esc_html(get_search_query()); ?></span></h1>
					<p class="search-result-count default-max-width lead fw-normal">
						<?php
						printf(
							esc_html(
								/* translators: %d: The number of search results. */
								_n(
									'We found %d result for your search.',
									'We found %d results for your search.',
									(int) $wp_query->found_posts,
									'byvex-woocommerce-starter'
								)
							),
							(int) $wp_query->found_posts
						);
						?>
					</p>
				</header><!-- .page-header -->
				
				<div class="loop-container">
					<?php
					while (have_posts()) :
						the_post();
						get_template_part('template-parts/content-excerpt');
					endwhile;
					?>
				</div>
			
				<div class="py-5 pagination_bfc_publication_blog">
					<?php
					bws_pagination();
					?>
				</div>

			<?php
			else :
				get_template_part('template-parts/content-none');
			endif;
			?>

		</div>
		<div class="col-md-4 position-relativec border-start">
			<div class="position-sticky top-0">
				<?php dynamic_sidebar('sidebar-1'); ?>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();
