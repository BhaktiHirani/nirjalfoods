<?php

/**

* Template Name: Home Page

*/

?>



<?php get_header(); ?>

<style>
    /* .home-banner img{filter: brightness(0.5);} */
    </style>



    <div class="main_filter" id="filter">

        <div class="overlay"></div>

            <div class="content">

                <div class="text-end">

                    <button type="button" class="hide_filter"><i class="fa fa-times"></i></button>

                </div>

                <h4 class="filter_title">What are you looking for?</h4>

                <form id="product-search-form">

                    <div class="form-group row">

                        <div class="col-lg-6 my-5 mx-auto search-div">

                            <input type="text" class="form-control" id="product-search-input" placeholder="Search for a product">

                            <button type="submit" class="search-btn"><i class="fa fa-search"></i></button>

                        </div>

                    </div>

                </form>

                <div class="container">

                    <div class="row" id="search-results">

           

                        <?php

                            $args = array(

                                'post_type'      => 'product', 

                                'posts_per_page' => 6,

                            );



                            $products = new WP_Query($args);



                                if ($products->have_posts()) :

                                    while ($products->have_posts()) : $products->the_post(); ?>

                                    <div class="col-lg-2 product">

                                        <?php

                                        global $product;

                                        ?>

                                        <a href="<?php the_permalink(); ?>">

                                            <div class="search-img-div">

                                                <?php the_post_thumbnail(); // Display the product thumbnail ?>

                                            </div>

                                            <h5 class="product-title">

                                                <?php the_title(); // Display the product title ?>

                                            </h5>

                                        </a>

                                        </div>

                                        <?php

                                    endwhile;

                                    wp_reset_postdata();

                                else :

                                    echo '<p>No products found.</p>';

                                endif;

                                ?>

                                    

                                </div>

                            </div>

                        </div>

                    </div>

                



    <script>

        // AJAX for real-time searching

        document.addEventListener('DOMContentLoaded', function() {

            const searchForm = document.getElementById('product-search-form');

            const searchInput = document.getElementById('product-search-input');

            const searchResults = document.getElementById('search-results');



            searchForm.addEventListener('submit', function(event) {

                event.preventDefault();

                const searchTerm = searchInput.value.trim();



                if (searchTerm !== '') {

                    fetchProducts(searchTerm);

                }

            });



            function fetchProducts(searchTerm) {

                fetch('<?php echo admin_url('admin-ajax.php'); ?>', {

                    method: 'POST',

                    headers: {

                        'Content-Type': 'application/x-www-form-urlencoded',

                    },

                    body: 'action=search_products&search_term=' + encodeURIComponent(searchTerm),

                })

                .then(response => response.json())

                .then(data => {

                    

                    displayProducts(data);

                })

                .catch(error => {

                    console.error('Error fetching products:', error);

                });

            }



            function displayProducts(products) {

                searchResults.innerHTML = ''; // Clear previous search results



                products.forEach(product => {

                    console.log(product);

                    const productHTML = `

                        <div class="col-lg-2 product">

                            <a href="${product.permalink}">

                                <div class="search-img-div">

                                    <img src="${product.product_image}" />

                                </div>

                                <h5 class="product-title">

                                    ${product.product_title}

                                </h5>

                            </a>

                        </div>`;

                    searchResults.insertAdjacentHTML('beforeend', productHTML);

                });

            }

        });

    </script>







    <div class="main">



        <?php if( have_rows('sections') ): ?>

            <?php  while ( have_rows('sections') ) : the_row(); ?>

                <?php if( get_row_layout() == 'home_banner' ): ?>



                    <?php if( have_rows('home_banner') ): ?>

                        <?php while( have_rows('home_banner') ): the_row(); ?>

                            <section class="home-banner">

                                <div class="container mt-4 mt-lg-5">

                                    <div class="row" data-aos="fade-up">

                                        <div class="col-lg-8">



                                            <div class="swiper home-banner-slider mb-4">

                                                <div class="swiper-wrapper">

                                                    <?php while( have_rows('slider') ): the_row(); ?>

                                                        <div class="swiper-slide position-relative">

                                                            <img src="<?php echo get_sub_field("banner_image"); ?>" class="img-fluid main-banner" />

                                                            <img src="<?php echo get_sub_field("banner_image"); ?>" class="img-fluid mobile-banner" />

                                                            <div class="slider-text">

                                                                <p><?php echo get_sub_field("sub_title"); ?></p>

                                                                <h1><?php echo get_sub_field("title"); ?></h1>



                                                                <?php 

                                                                    $link = get_sub_field('button');

                                                                    if( $link ): 

                                                                        $link_url = $link['url'];

                                                                        $link_title = $link['title'];

                                                                ?>

                                                                    <a href="<?php echo esc_url( $link_url ); ?>" class="btn btn-light">

                                                                        <?php echo esc_html( $link_title ); ?>

                                                                        <i class="ms-2 fa fa-arrow-right"></i>

                                                                    </a>

                                                                <?php endif; ?>

                                                            </div>

                                                        </div>

                                                    <?php endwhile; ?>

                                                </div>

                                                <div class="swiper-pagination"></div>

                                            </div>

                                        </div>



                                        <div class="col-lg-4">

                                            <div class="row gy-3">

                                                <?php while( have_rows('slide_banner') ): the_row(); ?>

                                                    <div class="col-lg-12 col-md-6 col-12 position-relative border-radius">
                                                        <style>
                                                            video:-webkit-full-page-media{margin: 0 !important;min-width: -webkit-fill-available !important;}
                                                        </style>

                                                        <video autoplay muted loop playsinline>
                                                            <source src="<?php echo get_sub_field('youtube'); ?>" type="video/mp4">
                                                        </video>

                                                    </div>

                                                <?php endwhile; ?>



                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </section>

                        <?php endwhile; ?>

                    <?php endif; ?>



               

                    <?php

                        $args = array(

                            'taxonomy'   => 'product_cat',

                            'hide_empty' => true,

                            'number'     => 6,
                            'parent'     => 0,

                        );



                        $product_categories = get_terms($args);



                        if (!empty($product_categories)) :

                    ?>

                        <section class="section" id="product-category">

                            <div class="container">

                                <div class="row cat-section">

                                    <div class="col-lg-9 mx-auto">

                                        

                                        <!-- <h2 class="cat-section-title section-title" data-aos="fade-up">
                                            Verified Sustainability. Transparent Impact.<br />Visible Change.
                                        </h2> -->





                                        <div class="row justify-content-center gy-5" data-aos="fade-up">

                                            <?php foreach ($product_categories as $category) : ?>

                                                <div class="col-lg-2 col-md-3 col-6 mb-5">

                                                    <a href="<?php echo esc_url(get_term_link($category)); $category_name = $category->name; ?>" class="round-cat">

                                                        <div class="cat-animation"></div>

                                                        <?php

                                                        // Get the ACF image field for the category

                                                        $image_url = get_sub_field('image', 'product_cat_' . $category->term_id);

                                                        ?>

                                                        <?php $thumbnail_id =  get_woocommerce_term_meta($category->term_id, 'thumbnail_id', true ); 

                                                            $image = wp_get_attachment_url( $thumbnail_id );

                                                        ?>

                                                        <img src="<?php echo($image); ?>" class="img-fluid" alt="<?php echo esc_attr($category->name); ?>" />

                                                        <?php // Debug: Output the image URL ?>

                                                        <h5><?php echo $category_name; ?></h5>

                                                    </a>

                                                </div>

                                            <?php endforeach; ?>

                                        </div>





                                    </div>

                                </div>

                            </div>

                        </section>

                    <?php endif; ?>





                <?php //elseif( get_row_layout() == 'mission_statement' ):  ?>

                    <?php //if( have_rows('mission_statement') ): ?>

                        <?php //while( have_rows('mission_statement') ): the_row(); ?>

                            <!-- <section class="section pt-0">

                                <div class="mission-bg"></div>

                                <div class="container">

                                    <div class="row mission-statement">

                                        <div class="mission-title">

                                            <img src="<?php //echo get_sub_field("mission_quote_img"); ?>" class="img-color" />

                                            <h3> <?php //echo get_sub_field("title"); ?> </h3>

                                        </div>

                            

                                        <div class="mission-text">

                                            <img src="<?php //echo get_sub_field("sustainbility_image"); ?>" />

                                            <h4>

                                                <?php //echo get_sub_field("sustainbility_title"); ?>

                                            </h4>

                                            <p>

                                                <?php //echo get_sub_field("content"); ?>

                                            </p>

                                            <?php 

                                                //$link = get_sub_field('button');

                                                //if( $link ): 

                                                   // $link_url = $link['url'];

                                                  //  $link_title = $link['title'];

                                            ?>

                                                <a href="<?php //echo esc_url( $link_url ); ?>" class="btn btn-mission"><?php //echo esc_html( $link_title ); ?></a>                    

                                            <?php //endif; ?>

                                        </div>

                                    </div>

                                </div>

                            </section> -->

                        <?php //endwhile; ?>

                    <?php //endif; ?>




                <?php elseif( get_row_layout() == 'testimonial' ):  ?>

                    <?php if( have_rows('testimonial') ): ?>

                        <?php while( have_rows('testimonial') ): the_row(); ?>

                            <section class="section">

                                <div class="container" data-aos="fade-up">

                                    <div class="row">

                                        <div class="col-lg-9 mx-auto position-relative">

                                            <h3 class="section-title" data-aos="fade-up"><?php echo get_sub_field("title"); ?></h3>

                                            

                                            <!-- <div class="swiper home-great-company position-relative" data-aos="fade-up">

                                                

                                                <div class="swiper-wrapper ">

                                                    <?php while( have_rows('slider_image') ): the_row(); ?>

                                                        <div class="swiper-slide">

                                                            <img src="<?php echo get_sub_field("image"); ?>" class="img-fluid" >

                                                        </div>

                                                    <?php endwhile; ?>

                                                </div>

                                                <div class="swiper-pagination"></div>

                                            </div> -->



                                            <div id="testimonial-slider" class="owl-carousel">


                                                <?php while( have_rows('testimonial_details') ): the_row(); ?>
                                                    <div class="testimonial">
                                                        <div class="testimonial-content">
                                                            <div class="testimonial-icon">
                                                                <i class="fa fa-quote-left"></i>
                                                            </div>
                                                            <p class="description">
                                                                <?php echo get_sub_field("content"); ?>
                                                            </p>
                                                        </div>
                                                        <h5 class="title"><?php echo get_sub_field("person_name"); ?></h5>
                                                        <span class="post"><?php echo get_sub_field("role"); ?></span>
                                                    </div>
                                                <?php endwhile; ?>
                                            </div>





                                        </div>

                                    </div>

                                </div>

                            </section>

                        <?php endwhile; ?>

                    <?php endif; ?>





                <?php endif; ?>

            <?php endwhile; ?>

        <?php endif; ?>





    </div>













<?php //get_sidebar(); ?>



<?php get_footer(); ?>