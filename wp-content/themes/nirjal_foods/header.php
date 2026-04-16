<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package change-aweare
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">


	<!-- <link rel="icon" type="images/jpg" href="<?php //echo get_template_directory_uri(); ?>/assets/img/favicon.ico">
    <link rel="shortcut icon" type="images/x-icon" href="<?php //echo get_template_directory_uri(); ?>/assets/img/favicon.ico"> -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.theme.min.css">



    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/bootstrap.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/aos.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/magnific-popup.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/fontawesome/css/all.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/responsive.css">

    <title>Nirjal Foods</title>



	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>




    <header id="fix-header">

        <div class="container">
            <div class="main-header">
                <div class="logo d-flex align-items-center">
                    <a href="<?php echo get_site_url(); ?>"><img src="<?php the_field('header_logo', 'option'); ?>" /></a>
                </div>
                <ul class="main-menu">
					<?php
						wp_nav_menu(
							array(
								'menu' => 'header-menu',
								'menu_class' => "navbar-nav ms-auto flex-row",
								'container' => "false",
							)
						)
					?>
                </ul>
                <ul class="header-contact-cart">
                    <li class="mobile-none">
						<div>
							<a class="d-block" href="tel:<?php the_field('number', 'option'); ?>">
								<img src="<?php the_field('contact_icon', 'option'); ?>" class="img-color" />
							</a>
							<span class="text-tellow">
								<?php the_field('contact_title', 'option'); ?><br />
							</span>
							<a class="d-block" href="tel:<?php the_field('number', 'option'); ?>" class="link">
								<?php the_field('number', 'option'); ?>
							</a>
						</div>
					</li>
                    <li class="">
                        <div class="position-relative">
                            <a href="<?php echo esc_url( "/wp/enquiry" ); ?>">
                                <img src="<?php the_field('cart_icon', 'option'); ?>" class="img-color" />
                            </a>
                            <div class="inquiry-count">
								<?php 
                                    global $woocommerce;
                                    echo sprintf(_n('%d Products', '%d items', $woocommerce->cart->cart_contents_count, 'woothemes'),
                                    $woocommerce->cart->cart_contents_count);
                                ?>
                            </div>
                            <span class="text-tellow">
								<?php the_field('cart_title', 'option'); ?><br />
							</span>
                            <a href="<?php echo esc_url( "/wp/enquiry" ); ?>" class="link">
								<?php 
                                    global $woocommerce;
                                    echo sprintf(_n('%d Products', '%d items', $woocommerce->cart->cart_contents_count, 'woothemes'),
                                    $woocommerce->cart->cart_contents_count);
                                ?>
                                
							</a>
                        </div>
                    </li>
                    <li class="mobile-menu">
                        <div>
                            <a href="#" class="show_filter"><i class="fa fa-search header-icon"></i></a>
                        </div>
                    </li>
                    <li class="mobile-menu show_sidebar">
                        <div>
                            <a href="#"><i class="fa fa-bars header-icon"></i></a>
                        </div>
                    </li>
                </ul>

            </div>
        </div>

        <div class="header-categories">
            <div class="container">
                <div class="categories">                
                <ul class="nav">
                    <?php
                        $args = array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => true, // Include empty categories
                            'orderby'    => 'menu_order', // Order by menu order
                            'order'      => 'ASC', // Sort in ascending order (assuming you've set the sequence using drag and drop)
                            'number'     => 4, // Limit to 5 categories
                            'parent'     => 0,
                        );
                        $categories = get_terms($args);

                        // Get the current category if available
                        $current_category = is_tax('product_cat') ? get_queried_object() : null;

                        // Loop through the categories and display category links
                        foreach ($categories as $category) {
                            $category_link = esc_url(get_term_link($category, 'product_cat'));
                            $category_name = $category->name;
                            $active_class = ($current_category && $current_category->term_id == $category->term_id) ? 'active' : ''; // Add 'active' class if it's the current category
                            ?>
                            <li class="<?php echo $active_class; ?> mr-cat">
                                <a href="<?php echo $category_link; ?>" class="text-capitalize">
                                    <?php echo $category_name; ?>
                                </a>
                            </li>
                    <?php } ?>
                    <li class="dropdown">
                        <a href="<?php echo esc_url( "/shop" ); ?>" class="dropbtn">
                            <img src="<?php the_field('header-cat-more-dropdown-icon', 'option'); ?>" />
                            <?php the_field('header-cat-more-dropdown-icon_title', 'option'); ?>
                        </a>
                        <div id="myDropdown" class="dropdown-content">
                            <?php
                            // Get the IDs of the last 5 categories
                            $category_ids = wp_list_pluck($categories, 'term_id');
                            // Get additional categories dynamically
                            $additional_categories_args = array(
                                'taxonomy'   => 'product_cat',
                                'exclude'    => $category_ids, // Exclude the last 5 categories
                                'hide_empty' => true, // Include empty categories
                                'orderby'    => 'menu_order', // Order by menu order
                                'order'      => 'ASC', // Sort in ascending order (assuming you've set the sequence using drag and drop)
                                'number'     => 4, // Limit to 5 categories
                                'parent'     => 0,
                            );
                            $additional_categories = get_terms($additional_categories_args);
                            // Loop through additional categories and display category links
                            foreach ($additional_categories as $additional_category) {
                                $additional_category_link = esc_url(get_term_link($additional_category, 'product_cat'));
                                $additional_category_name = $additional_category->name;
                                ?>
                                <a href="<?php echo $additional_category_link; ?>">
                                    <?php echo $additional_category_name; ?>
                                </a>
                            <?php } ?>
                        </div>
                    </li>
                </ul>


                    <ul class="search">
                        <!-- <li>
                            <a href="<?php echo esc_url( get_site_url() ); ?>#new-ariveal-product" >
                                <img src="<?php the_field('new_arrivel_image', 'option'); ?>" />
                                <?php the_field('new_arrivel_title', 'option'); ?>
                            </a>
                        </li> -->
                        <li class="dropdown">
                            <a href="" class="show_filter">
                                <i class="fa fa-search"></i>
                            </a>

                        </li>
                    </ul>

                </div>
            </div>
        </div>

        <div class="sidebar_menu" id="target">

            <div class="overlay"></div>
            <button type="button" class="cloase_btns hide_sidebar p-2"><i class="fa fa-times"></i></button>
            <div class="content">

                <div class="head">
                    <div class="logo">
                        <img src="<?php the_field('header_logo', 'option'); ?>" />
                    </div>
                </div>

                <div class="category">
                    <div class="row">




                    <?php
                        // Get the last 5 product categories by position
                        $args = array(
                            'taxonomy'   => 'product_cat',
                            'hide_empty' => true, // Include empty categories
                            'orderby'    => 'menu_order', // Order by menu order
                            'order'      => 'ASC', // Sort in ascending order (assuming you've set the sequence using drag and drop)
                            'posts_per_page'     => -1, // Limit to 5 categories
                            'parent'     => 0,
                        );
                        $categories = get_terms($args);

                        // Loop through the categories and display category links
                        foreach ($categories as $category) {
                            $category_link = esc_url(get_term_link($category, 'product_cat'));
                            $category_name = $category->name;
                            ?>
                        <div class="w-50">
                            <a href="<?php echo $category_link; ?> ">
                                <?php echo $category_name; ?>
                            </a>
                        </div>
                        <?php } ?>


                        <!-- <div class="w-50 mx-auto px-3">
                            <a href="<?php echo esc_url( get_site_url() ); ?>#new-ariveal-product" class="btn btn-primary-sidebar p-0 w-100">
                                <img src="<?php the_field('new_arrivel_image', 'option'); ?>" class="me-2" />
                                <?php the_field('new_arrivel_title', 'option'); ?>
                            </a>
                        </div> -->

                    </div>
                </div>

                <div class="accordion mCustomScrollbar px-0" id="category">
                    <div class="sidebar_menu_list">

                        <?php
                            wp_nav_menu(
                                array(
                                    'menu' => 'header_menu2',
                                    'menu_class' => "sidebar_menu_list accordion-item accordion-header a",
                                    'container' => "false",
                                )
                            )
                        ?>

                    </div>

                    <p class="side-bar-call">
                        <a href="tel:123 456 7890"><i class="fa fa-phone-volume me-3"></i><?php the_field('responsitive_call', 'option'); ?></a><br />
                        <a href="mailto:info@changeaware.com"><i
                                class="fa fa-envelope me-3"></i><?php the_field('responsitive_mail', 'option'); ?></a><br />
                    </p>
                </div>

                <div class="foot">
                    <div class="sidebar_social">
                        <ul>
                        <li>
                                <a href="<?php the_field('facebook_links', 'option'); ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                            </li>
                            <li>
                                <a href="<?php the_field('instagram_links', 'option'); ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                            </li>
                            <li>
                                <a href="<?php the_field('linkedin_links', 'option'); ?>" target="_blank"><i class="fa-brands fa-youtube"></i></i></a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>

    </header>




   

   
    



	