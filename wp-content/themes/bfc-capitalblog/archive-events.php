<?php
get_header();
?>
<style>
	@import url('https://fonts.googleapis.com/css2?family=Didact+Gothic&family=Lora:ital,wght@0,400..700;1,400..700&family=Rowdies:wght@300;400;700&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap');

	main {
		background: rgb(224 249 255 / 63%);
	}

	.events_banner_text {
		position: absolute;
		bottom: 10%;
		width: 100%;
	}

	.events_banner_text h1 {
		color: #fff !important;
		font-family: "Lora", serif;
	}

	.events_banner {
		background-blend-mode: color-burn;
		background-image: url(https://img.freepik.com/premium-photo/diverse-multiethnic-people-with-different-jobs_73899-11080.jpg?w=826) !important;
		background-color: rgb(48 11 11 / 47%) !important;
		background-repeat: no-repeat;
		height: 400px;
		background-size: cover;
		background-position: center;
	}

	.events_cards {
		overflow: hidden;
	}

	.events_post_date h5 {
		font-size: 16px;
		padding: 7px 0px;
		font-weight: 500;
		font-family: "Lora", serif;
	}

	.events_post_title a h4 {
		font-family: "Lora", serif;
		font-size: 19px;
		font-weight: 600;
		line-height: 25px;
		word-wrap: break-word;
		overflow-wrap: break-word;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
	}

	.events_post_images {
		overflow: hidden;
	}

	.events_post_images a img {
		height: 200px;
		width: 100%;
		object-fit: cover;
	}

	.event_title_header {
		height: 175px;
		font-family: "Lora", serif;
	}

	.hover_images_area {
		box-shadow: rgba(32, 138, 218, 0.3) 0px 1px 2px 0px, rgba(27, 152, 248, 0.15) 0px 1px 3px 1px;
	}

	.hover_images_area:hover {
		background-color: rgb(102, 139, 251);
		transition: 0.5s;
	}

	.hover_images_area:hover img {
		transform: scale(1.1);
		transition: 0.5s;
	}

	.events_details_btn a {
		transition: 0.5s;
		font-family: "Lora", serif;
	}

	.events_details_btn a:hover {
		background-color: rgb(123, 156, 253);
		color: #000;
		transition: 0.5s;
	}

	.border_btn {
		font-size: 15px;
		background-color: rgb(12 120 203);
		color: #fff;
		font-family: "Lora", serif;
	}

	.hover_images_area:hover .border_btn {
		border: 1px solid #fff;
		color: #fff !important;
	}

	.hover_images_area:hover .events_post_title a h4 {
		color: #fff !important;
	}

	h1::before {
		content: "";
		position: absolute;
		bottom: 0;
		left: 50%;
		transform: translateX(-50%);
		width: 230px;
		height: 1px;
		background-color: #f70037;
	}

	h1::after {
		content: "";
		position: absolute;
		bottom: -1px;
		left: 50%;
		transform: translateX(-50%);
		width: 75px;
		height: 3px;
		background-color: #f70037;
	}
</style>

<section>
	<div class="container-fluid px-0">
		<div class="events_banner position-relative">
			<header class="page-header alignwide events_banner_text">
				<h1 class="page-title">BFC Capital Events</h1>
			</header>
		</div>
	</div>
</section>


<div class="container py-4">
	<div class="row pt-5">

		<?php
		$description = get_the_archive_description();
		if (have_posts()) : ?>

			<?php
			while (have_posts()) :
				the_post();
			?>
				<div class="col-6 col-md-4 col-lg-3 p-2">
					<div class="events_cards hover_images_area">
						<?php if (has_post_thumbnail()) : ?>
							<div class="events_post_images">
								<a href="<?php the_permalink(); ?>" title="<?php esc_attr(the_title()); ?>">
									<img src="<?php the_post_thumbnail_url(); ?>" alt="">
								</a>
							</div>
						<?php endif; ?>
						<div class="px-3 pb-3 event_title_header">
							<div class="events_post_date">
								<h5><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-calendar3" viewBox="0 0 16 16">
										<path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857V3.857z" />
										<path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2" />
									</svg> &nbsp;<?php echo get_the_date(); ?></h5>
							</div>
							<?php if (get_the_title()) : ?>
								<div class="events_post_title">
									<a href="<?php the_permalink(); ?>" class="text-decoration-none text-body" title="<?php echo esc_attr(get_the_title()); ?>">
										<h4><?php the_title(); ?></h4>
									</a>
								</div>
							<?php endif; ?>
							<div class="events_details_btn pt-4 pb-2">
								<a class="border_btn p-2" href="<?php the_permalink(); ?>">View More..</a>
							</div>
						</div>
					</div>
				</div>
			<?php
			endwhile;
			?>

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

</div>

<?php get_footer();
