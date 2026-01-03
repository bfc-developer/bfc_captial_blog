<article id="post-<?php the_ID(); ?>" <?php post_class('card mb-4'); ?>>

	<div class="row shadow-sm h-100">
		<div class="col-md-6">
			<?php if (has_post_thumbnail()) : ?>
				<header class="entry-header">
					<a href="<?php the_permalink(); ?>" title="<?php esc_attr(the_title()); ?>">
						<?php the_post_thumbnail('full', array('class' => 'card-img-top h-auto')); ?>
					</a>
				</header>
			<?php endif; ?>
		</div>

		<div class="col-md-6">
			<div class="entry-content card-body2 p-2">
				<h3 class="card-title h5 mb-3 text-uppercase">
					<a href="<?php the_permalink(); ?>" class="text-decoration-none text-body" title="<?php esc_attr(the_title()); ?>">
						<?php the_title(); ?>
					</a>
				</h3>
				<p class="mb-1">
					<a href="<?php the_permalink(); ?>" class="text-decoration-none text-body" title="<?php esc_attr(the_title()); ?>">
						<?php echo get_the_excerpt(); ?>
					</a>
				</p>
				<p class="mb-0">
					<a href=" <?php the_permalink(); ?>">Read More..</a>
				</p>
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