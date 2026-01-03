<section class=" footer-section ">
    <footer>
        <div class="container">
            <div class="row py-5 footer justify-content-between">
                <div class="col-lg-3">
                    <div class="">

                        <a class="navbar-brand fw-bold m-0 p-0 text-truncate" href="<?php echo esc_url(home_url('/')); ?>" title="<?php bloginfo('name'); ?> - <?php bloginfo('description'); ?>">
                            <?php if (get_header_image()) : ?>
                                <img class="img-fluid foot-logo" src="<?php header_image(); ?>" height="<?php echo esc_attr(get_custom_header()->height); ?>" alt="<?php bloginfo('name'); ?> - <?php bloginfo('description'); ?>">
                            <?php endif; ?>
                            <?php if (!get_header_image()) : ?>
                                <?php bloginfo('name'); ?>
                            <?php endif; ?>
                        </a>
                    </div>
                    <p class="text-justify text-rale">The largest distributor of mutual funds in the region, BFC Capital is on track to become one of the biggest in the nation. The company currently manages an AUM of over Rs. <span>9.5 billion +</span> and has a retail clientele of over 16,000 investors from 80 locations across India and the world.</p>
                    <div class="social">
                        <a target="_blank" href="https://www.facebook.com/bfccapital/" class="social-icon">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a target="_blank" href="https://twitter.com/BFCCapital?t=uEm_AvwxJ-ZYgOHCBOQUJg&s=09" class="social-icon">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a target="_blank" href="https://www.instagram.com/bfccapitalpvtltd/?igshid=Yzg5MTU1MDY%3D" class="social-icon">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a target="_blank" href="https://www.linkedin.com/company/bfccapitalpvtltd" class="social-icon">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a target="_blank" href="https://www.youtube.com/@bfccapitalpvtltd" class="social-icon">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                <ul class="col-lg-3 foot-link">
                    <li>
                        <div class="h5"> QUICK LINKS</div>
                    </li>
                    <li> <a href="https://bfccapital.com/mutual-funds/best-mutual-funds-to-invest-in-2025"> Best Mutual Funds to Invest in 2025</a></li>
                    <li> <a href="https://bfccapital.com/mutual-funds/best-elss-funds">Best ELSS Funds</a></li>
                    <li> <a href="https://bfccapital.com/mutual-funds/best-sip-plans-to-invest"> Best SIP Plans to Invest</a></li>
                    <li> <a href="https://bfccapital.com/mutual-funds/tax-saving-mutual-fund"> Best Tax Saving Mutual Funds</a></li>
                    <li> <a href="https://bfccapital.com/mutual-funds/best-mutual-fund-for-lumpsum-investment">Best Mutual Fund for Lumpsum Investment</a></li>
                </ul>
                <ul class="col-lg-3 foot-link ">
                    <li>
                        <div class="h5">COMPANY INFO</div>
                    </li>
                    <li><a href="#"><i class="fas fa-map-marker-alt me-2 text-red-c"></i> BFC Capital Pvt Ltd,<br />
                            CP-61, Viraj Khand, Gomti Nagar,
                            <br />Lucknow, Uttar Pradesh 226010.
                        </a>
						</li>
					<li>
						<a> <b>Hours:</b> Mon - Sat :- 09:30 am - 6:30 pm <br> (Second & Fourth Saturday Closed) </a>
					</li>
					<li>
						<a href="#">
						<i class="fas fa-phone-alt me-2 text-red-c"></i>
						+915223514141
						</a>
					</li>
                    <li>
						<a href="#" class="text-lowercase">
							<i class="fas fa-envelope me-2 text-red-c"></i> customersupport@bfccapital.com
						</a>
					</li>

                </ul>
                <ul class="col-lg-3 foot-link ">

                    <li>
                        <div class="h5 text-uppercase">Latest Post</div>
                    </li>
                    <?php if (have_posts()) {
                        $hydropic_pro = array(
                            'post_type' => 'post',
                            'post_status' => 'publish',
                            'posts_per_page' => 2,
                            'orderby' => 'date',
                            'order' => 'ASC'
                        );
                        $hydroquery = new WP_Query($hydropic_pro);
                        while ($hydroquery->have_posts()) {
                            $hydroquery->the_post();
                    ?>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <span title="<?php esc_attr(the_title()); ?>">
                                        <?php the_post_thumbnail('full', array('class' => 'card-img-top h-auto')); ?>
                                    </span>
                                </div>
                                <div class="col-6">
                                    <a href="<?php the_permalink(); ?>" class="text-decoration-none text-body" title="<?php esc_attr(the_title()); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </div>
                            </div>
                    <?php }
                    } ?>
                </ul>
            </div>
        </div>
        <section class="container">
            <div class="row copyright">
                <div class="col-12 text-center">
                    <p class="text-dark text-center">&copy;<?php echo date('Y'); ?> Copyright: BFC Capital. All Rights Reserved</p>
                </div>
            </div>
        </section>

    </footer>
</section>