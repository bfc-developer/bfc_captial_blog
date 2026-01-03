<?php
get_header();
?>
<div class="container py-4">
	<div class="row gy-4">
		<div class="col-md-8">
			<?php if (have_posts()) :
				while (have_posts()) : the_post();
					get_template_part('template-parts/content-page');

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
</div>
<?php
get_footer();
