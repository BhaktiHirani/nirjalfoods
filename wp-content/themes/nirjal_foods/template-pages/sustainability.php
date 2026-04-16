<?php
/**
* Template Name: Sustainability Page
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
                    <li class="breadcrumb-item active" aria-current="page">Sustainability</li>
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


                <?php elseif( get_row_layout() == 'about' ):  ?>
                    <?php if( have_rows('about') ): ?>
                        <?php while( have_rows('about') ): the_row(); ?>
                            <section class="section pt-0">
                                <div class="container">
                                    <div class="row">
                                        <div class="col-lg-9 mx-auto text-center">
                                            <div class="about-text">
                                                <img src="<?php echo get_sub_field("image"); ?>" class="mb-4" data-aos="fade-up" />
                                                <h4 class="about-sub-title" data-aos="fade-up">
                                                    <?php echo get_sub_field("title"); ?>
                                                </h4>
                                                <p class="sustainability-gray-text" data-aos="fade-up">
                                                    <?php echo get_sub_field("title2"); ?>
                                                </p>
                                                <p class="sustainability-blue-text" data-aos="fade-up">
                                                    <?php echo get_sub_field("title3"); ?>
                                                </p>
                                                <?php while( have_rows('content') ): the_row(); ?>
                                                    <p class="text-gray-dark" data-aos="fade-up">
                                                        <?php echo get_sub_field("content_details"); ?>
                                                    </p>
                                                <?php endwhile; ?>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </section>

                            <?php while( have_rows('our_impect') ): the_row(); ?>
                                <section class="section pt-0">
                                    <div class="container">
                                        <h3 class="section-title text-center aos-init aos-animate mb-2" data-aos="fade-up"><?php echo get_sub_field("title"); ?></h3>
                                        <h5 class="section-sub-title aos-init aos-animate mb-4" data-aos="fade-up"><?php echo get_sub_field("sub_title"); ?></h5>
                                        <div class="row sus-blue-bg mx-0" data-aos="fade-up">
                                            <div class="col-lg-6 p-0">
                                                <img src="<?php echo get_sub_field("image"); ?>" class="img-fluid border-radius-0" />
                                            </div>
                                            <div class="col-lg-6 p-0 position-relative">
                                                <div class="counts">
                                                    <div class="row">
                                                        <?php while( have_rows('counts1') ): the_row(); ?>
                                                            <div class="col-lg-6">
                                                                <div class="counters">
                                                                    <img src="<?php echo get_sub_field("image"); ?>" >
                                                                    <h4><span data-count="63311594"><?php echo get_sub_field("number"); ?></span></h4>
                                                                    <p><?php echo get_sub_field("content"); ?></p>
                                                                </div>
                                                            </div>
                                                        <?php endwhile; ?>
                                                        <?php while( have_rows('counts2') ): the_row(); ?>
                                                            <div class="col-lg-6">
                                                                <div class="counters">
                                                                    <img src="<?php echo get_sub_field("image"); ?>" >
                                                                    <h4><span data-count="251065"><?php echo get_sub_field("number"); ?></span></h4>
                                                                    <p><?php echo get_sub_field("content"); ?></p>
                                                                </div>
                                                            </div>
                                                        <?php endwhile; ?>
                                                        <?php while( have_rows('counts3') ): the_row(); ?>
                                                            <div class="col-lg-7 mx-auto">
                                                                <div class="counters">
                                                                    <img src="<?php echo get_sub_field("image"); ?>" >
                                                                    <h4><span data-count="1752"><?php echo get_sub_field("number"); ?></span></h4>
                                                                    <p><?php echo get_sub_field("content"); ?></p>
                                                                </div>
                                                            </div>
                                                        <?php endwhile; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            <?php endwhile; ?>

                            <?php while( have_rows('commit') ): the_row(); ?>
                                <section class="section pt-0">
                                    <div class="container">
                                        <h3 class="section-title text-center aos-init aos-animate mb-4" data-aos="fade-up"><?php echo get_sub_field("title"); ?></h3>
                                        <div class="row" data-aos="fade-up">
                                            <div class="col-lg-6 pe-lg-4 mb-3">
                                                <img src="<?php echo get_sub_field("image_left"); ?>" class="img-fluid border-radius-0" />
                                            </div>
                                            <div class="col-lg-6 ps-lg-4 mb-3 position-relative">
                                                <img src="<?php echo get_sub_field("image_right"); ?>" class="img-fluid border-radius-0" />
                                                <a class="popup-youtube" href="https://www.youtube.com/watch?v=ybIHN1Ps6s4">
                                                    <div class="play-btn">
                                                        <i class="fa fa-play"></i>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            <?php endwhile; ?>

                            <section class="section pt-0">
                                <div class="container position-relative">
                                    <div class="swiper about-slider" data-aos="fade-up">
                                        <div class="swiper-wrapper">
                                            <?php while( have_rows('slider') ): the_row(); ?>
                                                <div class="swiper-slide">
                                                    <div class="row">
                                                        <div class="col-lg-6 pe-0">
                                                            <img src="<?php echo get_sub_field("image_left"); ?>" class="about-slider-left" />
                                                        </div>
                                                        <div class="col-lg-6 ps-0">
                                                            <img src="<?php echo get_sub_field("image_right"); ?>" class="about-slider-right" />
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endwhile; ?>
                                        </div>
                                    </div>
                                    <div class="about-sw">
                                        <div class="swiper-pagination"></div>
                                    </div>
                                </div>
                            </section>

                            <?php while( have_rows('founder') ): the_row(); ?>
                                <section class="section">
                                    <div class="container">

                                        <div class="director-msg" data-aos="fade-up">
                                            <img src="<?php echo get_sub_field("background_image"); ?>" class="coma" />
                                            <h4><?php echo get_sub_field("content"); ?></h4>
                                            <p><?php echo get_sub_field("title"); ?></p>
                                        </div>

                                    </div>
                                </section>
                            <?php endwhile; ?>

                        <?php endwhile; ?>
                    <?php endif; ?>



                   
                <?php endif; ?>
            <?php endwhile; ?>
        <?php endif; ?>
    
    </div>
             
        


<?php get_footer(); ?>