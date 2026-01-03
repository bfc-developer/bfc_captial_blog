<?php
get_header();
?>
<div class="container py-4">

	<div class="row gy-4">
		<div class="col-md-8">
			<?php
			$description = get_the_archive_description();
			if (have_posts()) : ?>
				<header class="page-header alignwide">
					<?php
					the_archive_title('<h1 class="page-title">', '</h1>');
					if ($description) : ?>
						<div class="archive-description lead fw-normal"><?php echo wp_kses_post(wpautop($description)); ?></div>
					<?php endif; ?>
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
		<div class="col-md-4 position-relative border-start">
			<div class="position-sticky bfc_capotal_sidbar_sticky">
				<?php dynamic_sidebar('sidebar-1'); ?>
			</div>
		</div>
	</div>
</div>
<?php get_footer();
