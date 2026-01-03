<?php
get_header();
?>
<div class="container py-4">
	<div class="row gy-4">
		<div class="col-md-8">
			<?php if (have_posts()) : ?>
				<div class="row gy-4">
					<?php
					while (have_posts()) :
						the_post();
					?>
						<div class="col-12">
							<?php
							get_template_part('template-parts/content-excerpt');
							?>
						</div>
					<?php endwhile;	?>
				</div>
				<div class="py-5 pagination_bfc_publication_blog">
					<?php
					bws_pagination();
					?>
				</div>
			<?php
			else :
				get_template_part('template-parts/content-none');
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
