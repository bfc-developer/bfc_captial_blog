<?php

/**
 * @package Byvex WooCommerce Starter
 */

get_header();
?>

<div class="container-md py-4">
	<div class="row gy-4">
		<div class="col-md-8">
			<?php if (have_posts()) :
				while (have_posts()) :
					the_post();

					get_template_part('template-parts/content');

					// the_post_navigation();

					if (comments_open() || get_comments_number()) :
						comments_template();
					endif;
				endwhile;
			endif; ?>
		</div>
		<div class="col-md-4 position-relative border-start">
			<div class="position-sticky bfc_capotal_sidbar_sticky">
				<?php dynamic_sidebar('sidebar-1'); ?>
			</div>
		</div>
	</div>

	<div class="row pt-5">
		<div class="owl-carousel bfc_publication_related_post owl-theme">
			<?php if (have_posts()) : ?>
				<?php
				$wpnews = array(
					'post_type' => 'post',
					'post_status' => 'publish',
					'posts_per_page' => 8,
					'orderby' => 'rand',
					'order' => 'ASC'
				);
				$newsquery = new WP_Query($wpnews);
				while ($newsquery->have_posts()) {
					$newsquery->the_post();
				?>
					<div class="item">
						<div class="row p-3">
							<article id="post-<?php the_ID(); ?>" <?php post_class('card mb-4 px-0'); ?>>
								<div class="shadow-sm h-100">
									<div class="col-12 px-0">
										<?php if (has_post_thumbnail()) : ?>
											<header class="entry-header">
												<a href="<?php the_permalink(); ?>" title="<?php esc_attr(the_title()); ?>">
													<?php the_post_thumbnail('full', array('class' => 'card-img-top single_bfc_blog_refrance h-auto')); ?>
												</a>
											</header>
										<?php endif; ?>
									</div>
									<div class="col-12 px-0">
										<div class="entry-content card-body2 p-2">
											<h3 class="card-title h5 text-uppercase bfc_single_refrance_title_posts">
												<a href="<?php the_permalink(); ?>" class="text-decoration-none text-body" title="<?php esc_attr(the_title()); ?>">
													<?php the_title(); ?>
												</a>
											</h3>
										</div>
										<footer class="entry-footer card-footer d-flex justify-content-between py-2 px-2">
											
											<small class="d-inline-block text-truncate">
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar3" viewBox="0 0 16 16">
													<path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857V3.857z" />
													<path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2" />
												</svg> &nbsp;
												<?php the_date('j M, Y'); ?>
											</small>
											
										</footer>
									</div>
								</div>
							</article>
						</div>
					</div>
				<?php } ?>
			<?php endif; wp_reset_postdata();?>
		</div>
	</div>
</div>

<?php
get_footer();
