<?php

/**
 * @package Santosh Kumar Ranawat Starter
 */

get_header();

?>


<style>
    @import url('https://fonts.googleapis.com/css2?family=Didact+Gothic&family=Lora:ital,wght@0,400..700;1,400..700&family=Rowdies:wght@300;400;700&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap');

    main {
        background: rgb(224 249 255 / 63%);
    }

    body,
    p,
    span,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-family: "Lora", serif;
    }

    h1,
    h2,
    h3,
    h4 {
        color: rgb(12 120 203);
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
        background-color: rgb(17 35 157 / 59%) !important;
        background-repeat: no-repeat;
        height: 350px;
        background-size: cover;
        background-position: center;
    }

    hr {
        color: rgb(49, 0, 247);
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
        margin: 10px 0px;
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

    .events_single_heading h2 {
        font-size: 27px;
        color: rgb(12 120 203);
    }

    .events_single_paragraph p {
        font-size: 17px;
    }

    .events_single_paragraph span {
        font-size: 17px;
    }


    .container-md {
        max-width: 1250px;
    }

</style>


<div class="container-md py-5">
    <div class="row gy-4">
        
        <div class="col-md-8 ps-md-4">
            <?php if (have_posts()) :
                while (have_posts()) :
                    the_post();
            ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
 <div class="pb-2">
                            <h3 class=""><?php the_title() ?></h3>
                        </div>
                        <div class="entry-content events_single_paragraph">
                            <?php the_content(); ?>
                        </div>

                        <footer class="entry-footer default-max-width">
                            <?php wp_link_pages(); ?>
                        </footer>
                    </article>
            <?php

                endwhile;
            endif; ?>
        </div>
		
		 <div class="col-md-4 d-md-block d-none position-relative border-start">
            <h3 class="px-3">More Events</h3>
            <div class="position-sticky bfc_capotal_sidbar_sticky">
                <ul class="" style="list-style-type:square;">
                    <?php if (have_posts()) : ?>
                        <?php
                        $wpnews = array(
                            'post_type' => 'events',
                            'post_status' => 'publish',
                            'posts_per_page' => 8,
                            'orderby' => 'rand',
                            'order' => 'ASC'
                        );
                        $newsquery = new WP_Query($wpnews);
                        while ($newsquery->have_posts()) {
                            $newsquery->the_post();
                        ?>

                            <li class="">
                                <?php if (get_the_title()) : ?>
                                    <div class="events_post_title">
                                        <a href="<?php the_permalink(); ?>" class="text-decoration-none" title="<?php echo esc_attr(get_the_title()); ?>">
                                            <h4><?php the_title(); ?></h4>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </li>

                        <?php } ?>
                    <?php endif;
                    wp_reset_postdata(); ?>
                </ul>
            </div>
        </div>

    </div>
    <hr />
    <!-- More Events -->
    <div class="row py-2">
        <h3>More Events</h3>
        <div class="owl-carousel bfc_publication_related_post owl-theme">
            <?php if (have_posts()) : ?>
                <?php
                $wpnews = array(
                    'post_type' => 'events',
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
                <?php } ?>
            <?php endif;
            wp_reset_postdata(); ?>
        </div>
    </div>
</div>

<!-- popup-gallery -->
<script>
    jQuery(document).ready(function($) {
        $(".popup-gallery").magnificPopup({
            delegate: "a",
            type: "image",
            tLoading: "Loading image #%curr%...",
            mainClass: "mfp-img-mobile",
            gallery: {
                enabled: true,
                navigateByImgClick: true,
                preload: [0, 1] // Preload previous and next images
            },
            image: {
                tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
                titleSrc: function(item) {
                    return item.el.attr("title") || "";
                }
            }
        });
    });
</script>

<!-- popup scripts link  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

<?php
get_footer();
