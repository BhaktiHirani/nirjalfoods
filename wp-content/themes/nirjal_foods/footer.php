<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package change-aweare
 */

?>

	<footer class="footer">
        <div class="container">
            <!-- <div class="row">
                <div class="col-lg-4">
                    <div class="footer-widgets">
                        <img src="<?php the_field('huge_stock_image', 'option'); ?>"  class="img-color"/>
                        <h4><?php the_field('huge_stock_title', 'option'); ?></h4>
                        <p class="mb-0"><?php the_field('huge_stock_content', 'option'); ?></p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-widgets">
                        <img src="<?php the_field('quality_branding_image', 'option'); ?>" class="img-color" />
                        <h4><?php the_field('quality_branding_title', 'option'); ?></h4>
                        <p class="mb-0"><?php the_field('quality_branding_content', 'option'); ?></p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-widgets mb-0">
                        <img src="<?php the_field('excellant_service_image', 'option'); ?>" class="img-color" />
                        <h4><?php the_field('excellant_service_title', 'option'); ?></h4>
                        <p class="mb-0"><?php the_field('excellant_service_content', 'option'); ?></p>
                    </div>
                </div>
            </div> -->

            <!-- <div class="saperator bg-gray my-5"></div> -->
                <div class="row">
                    <div class="col-lg-4">
                        <a href="<?php echo get_site_url(); ?>"><img src="<?php the_field('footer_logo', 'option'); ?>" class="mb-4 footer-logo img-fluid" /></a>
                        <p class="text-tertiary"><?php the_field('content', 'option'); ?></p>
                        <div class="row">
                            <ul class="footer-social">
                                <li><a href="<?php the_field('facebook_links', 'option'); ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="<?php the_field('instagram_links', 'option'); ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="<?php the_field('linkedin_links', 'option'); ?>" target="_blank"><i class="fa-brands fa-youtube"></i></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="row mb-4">
                            <div class="col-lg-6 col-md-6 col-12">
                                <h4 class="footer-title"><?php the_field('collection', 'option'); ?></h4>
                                <ul class="footer-menu">
                                    <?php
                                        $args = array(
                                            'taxonomy'   => 'product_cat',
                                            'hide_empty' => true,
                                            'orderby'    => 'menu_order',
                                            'order'      => 'ASC',
                                            'number'     => 6,
                                            'parent'     => 0,
                                        );
                                        $categories = get_terms($args);
                                        foreach ($categories as $category) {
                                            $category_link = esc_url(get_term_link($category, 'product_cat'));
                                            $category_name = $category->name;
                                    ?>
                                        <li><a href="<?php echo $category_link; ?>"><?php echo $category_name; ?></a></li>
                                    <?php } ?>
                                </ul>
                            </div>
                            <div class="col-lg-6 col-md-6 col-12 mt-md-0 mt-3">
                                <h4 class="footer-title"><?php the_field('information', 'option'); ?></h4>
                                <?php
                                    wp_nav_menu(
                                        array(
                                        'menu' => 'footer_information',
                                        'menu_class' => "footer-menu li a",
                                        'container' => false,
                                        )
                                    )
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="copyrights">
                        <div class="row">
                            <div class="col-lg-6 col-md-12 order2">
                                <p class=""><?php the_field('coptright1', 'option'); ?>
                                    <a href="https://webmantra.net/" target="_blank" class="ms-4 wm">
                                        <?php the_field('coptright2', 'option'); ?>
                                        <img class="ms-2" src="<?php the_field('copyright_image', 'option'); ?>" />
                                    </a>
                                </p>
                            </div>
                            <div class="col-lg-6 col-md-12 order1">
                                <p class="text-lg-end">
                                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('privacy-policy'))); ?>" class="mx-2"><?php the_field('privacy_policy', 'option'); ?></a> |
                                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('cookie-policy'))); ?>" class="mx-2"><?php the_field('cookie_policy', 'option'); ?></a>|
                                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('terms-condition'))); ?>" class="mx-2"><?php the_field('terms_&_conditions', 'option'); ?></a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>





	<script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery-3.7.1.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/bootstrap.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/aos.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/swiper-bundle.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/script.js"></script>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.js"></script>


    <script>
        $(document).ready(function(){
            var product_name = $('#cart_items').val();
            $('#product_name ').val(product_name);
        });
    </script>
	


    <!-- header submenu category -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainMenu = document.querySelector('#menu-item-8492');
            if (mainMenu && typeof menuData !== 'undefined') {
                const topSubMenu = document.createElement('ul');
                topSubMenu.classList.add('sub-menu'); 
                menuData.forEach(category => {
                    // Create Category Menu Item
                    const categoryMenuItem = document.createElement('li');
                    categoryMenuItem.classList.add('menu-item');
                    categoryMenuItem.id = `sub_menu_${category.id}`;
                    categoryMenuItem.innerHTML = `<a href="${category.category_link}">${category.category_name}</a>`;

                    // Create Submenu for Products
                    const productSubMenu = document.createElement('ul');
                    productSubMenu.classList.add('sub-menu2');
                    category.products.forEach(product => {
                        const productMenuItem = document.createElement('li');
                        productMenuItem.classList.add('menu-item2');
                        productMenuItem.innerHTML = `<a href="${product.link}">${product.name}</a>`;
                        productSubMenu.appendChild(productMenuItem);
                    });
                    categoryMenuItem.appendChild(productSubMenu); 
                    topSubMenu.appendChild(categoryMenuItem); 
                });
                mainMenu.appendChild(topSubMenu);
            }
        });
    </script>


<script>
    $(document).ready(function(){
        $("#testimonial-slider").owlCarousel({
            items:2,
            itemsDesktop:[1000,2],
            itemsDesktopSmall:[980,2],
            itemsTablet:[768,1],
            itemsMobile:[650,1],
            pagination:true,
            navigation:false,
            slideSpeed:1000,
            autoPlay:false
        });
    });
</script>





<?php wp_footer(); ?>

</body>
</html>
