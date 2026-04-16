<?php

/**

* Template Name: Vission Mission Page

*/

?>



<?php get_header(); ?>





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



        <div class="container" data-aos="fade-up">



            <nav aria-label="breadcrumb">

                <ol class="breadcrumb mb-0">

                    <li class="breadcrumb-item"><a title="Home" href="<?php echo get_site_url(); ?>">Home</a></li>

                    <li class="breadcrumb-item active" aria-current="page">Our Vission & Mission</li>

                </ol>

            </nav>



        </div>



        <?php if( have_rows('sections') ): ?>

            <?php  while ( have_rows('sections') ) : the_row(); ?>

                <?php if( get_row_layout() == 'banner' ): ?>

                    <section class="section pt-0" data-aos="fade-up">

                        <div class="container">





                            <?php if( have_rows('about_banner_desktop') ): ?>

                                <?php while( have_rows('about_banner_desktop') ): the_row(); ?>

                                    <div class="about-banner mobile-none" style="background-image: url(<?php echo get_sub_field("background_image"); ?>);">

                                        <div class="about-banner-text">

                                            <h1><?php echo get_sub_field("title"); ?></h1>

                                            <h2><?php echo get_sub_field("content"); ?> </h2>

                                        </div>

                                    </div>

                                <?php endwhile; ?>

                            <?php endif; ?>



                            <?php if( have_rows('about_banner_mobile') ): ?>

                                <?php while( have_rows('about_banner_mobile') ): the_row(); ?>

                                    <div class="about-banner-mobile" style="background-image: url(<?php echo get_sub_field("background_image"); ?>);">

                                        <div class="about-banner-text-mobile">

                                            <h1><?php echo get_sub_field("title"); ?></h1>

                                            <h2><?php echo get_sub_field("content"); ?> </h2>

                                        </div>

                                    </div>

                                

                                    <img src="<?php echo get_sub_field("banner2"); ?>" class="img-fluid mx-auto about-img-mobile" />

                                <?php endwhile; ?>

                            <?php endif; ?>



                        </div>

                    </section>

        

                <?php elseif( get_row_layout() == 'vission_mission' ):  ?>

                        <section class="section" id="vission-mission">

                            <div class="container position-relative">

                                <div class="row">

                                    <div class="col-lg-9 mx-auto">

                                        <?php while( have_rows('vission') ): the_row(); ?>

                                            <div class="row mb-5" data-aos="fade-up">

                                                <div class="col-lg-7 position-relative order2">

                                                    <div class="abt-text">

                                                        <h4><?php echo get_sub_field("title"); ?></h4>

                                                        <p>

                                                            <?php echo get_sub_field("content"); ?>

                                                        </p>

                                                    </div>

                                                </div>

                                                <div class="col-lg-5 order1 position-relative abt-popup">

                                                    <a href="<?php echo get_sub_field("image"); ?>" class="image-popup-vertical-fit">

                                                        <div class="position-relative">

                                                            <img src="<?php echo get_sub_field("image"); ?>" class="abt-img">                

                                                            

                                                        </div>

                                                    </a>

                                                </div>

                                            </div>

                                        <?php endwhile; ?>

                                        <?php while( have_rows('mission') ): the_row(); ?>
                                                <div class="row mb-5" data-aos="fade-up">

                                                    <div class="col-lg-5 order1 position-relative abt-popup">

                                                        <a href="<?php echo get_sub_field("image"); ?>" class="image-popup-vertical-fit">

                                                            <div class="position-relative">

                                                                <img src="<?php echo get_sub_field("image"); ?>" class="abt-img">                

                                                                

                                                            </div>

                                                        </a>

                                                    </div>

                                                    <div class="col-lg-7 order2 position-relative">

                                                        <div class="abt-text">

                                                            <h4><?php echo get_sub_field("title"); ?></h4>

                                                            <p>

                                                                <?php echo get_sub_field("content"); ?>

                                                            </p>

                                                        </div>

                                                    </div>

                                                </div>

                                        <?php endwhile; ?>

                                    </div>

                                </div>

                            </div>

                        </section>

                    

                            






                <?php endif; ?>

            <?php endwhile; ?>

        <?php endif; ?>

    

    </div>

             

        





<?php get_footer(); ?>