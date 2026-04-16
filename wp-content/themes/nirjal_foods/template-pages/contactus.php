<?php

/**

* Template Name: Contact US Page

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

                    <li class="breadcrumb-item active" aria-current="page">Contact</li>

                </ol>

            </nav>



        </div>



        <?php if( have_rows('sections') ): ?>

            <?php  while ( have_rows('sections') ) : the_row(); ?>



                <?php if( get_row_layout() == 'contact' ): ?>

                    <section class="section pt-0">

                        <div class="container">



                            <div class="row">



                                <?php if( have_rows('contact') ): ?>

                                    <?php while( have_rows('contact') ): the_row(); ?>

                                        <div class="col-lg-4">

                                            <h1 class="contact-title mt-3 mt-lg-0" data-aos="fade-up"><?php echo get_sub_field("title"); ?></h1>



                                            <h4 class="contact-company" data-aos="fade-up"><?php echo get_sub_field("sib_title"); ?></h4>

                                            <?php echo get_sub_field("content"); ?>
                                            
                                            <div class="saperator mb-4 bg-gray-dark" data-aos="fade-up"></div>

                                            <h5 class="contact-phone d-flex" data-aos="fade-up">
                                                <p class="contact-p me-3"><i class="fa-solid fa-phone contact-icon"></i></p>
                                                <div>
                                                    <?php while( have_rows('contact_info') ): the_row(); ?>
                                                        <a href="tel:<?php echo get_sub_field("mobile_number"); ?>">
                                                            <p class="mb-0"><?php echo get_sub_field("mobile_number"); ?></p>
                                                        </a>
                                                    <?php endwhile; ?>
                                                </div>
                                            </h5>
                                            <h5 class="contact-phone mb-0 d-flex" data-aos="fade-up">
                                                <p class="contact-p me-3"><i class="fa-solid fa-envelope contact-icon"></i></p>
                                                <div>
                                                    <a href="mailto:<?php echo get_sub_field("email"); ?>"><p class="mb-0"><?php echo get_sub_field("email"); ?></p></a>
                                                </div>
                                            </h5>
                                            <!-- <h5 class="d-flex" data-aos="fade-up">
                                                <div>
                                                    <a href="#"><p class="mb-0 contact-p me-3"><i class="fa-brands fa-instagram contact-icon"></i></p></a>
                                                </div>
                                                <div>
                                                    <a href="#"><p class="mb-0 contact-p me-3"><i class="fa-brands fa-facebook-f contact-icon"></i></p></a>
                                                </div>
                                                <div>
                                                    <a href="#"><p class="mb-0 contact-p"><i class="fa-brands fa-youtube contact-icon"></i></p></a>
                                                </div>
                                            </h5> -->

                                            

                                            <div class="saperator mb-4 bg-gray-dark" data-aos="fade-up"></div>

                                            <p class="contact-address" data-aos="fade-up"><?php echo get_sub_field("map_title"); ?></p>

                                            <?php echo get_sub_field("map"); ?>

                                        </div>

                                    <?php endwhile; ?>

                                <?php endif; ?>

                                

                                        

                                <div class="col-lg-1"></div>

                                <div class="col-lg-7 product-enq-list p-4">

                                    <?php if( have_rows('form') ): ?>

                                        <?php while( have_rows('form') ): the_row(); ?>

                                            <h2 class="enquiry-title text-center mt-5 mt-lg-0" data-aos="fade-up"><?php echo get_sub_field("title"); ?></h2>

                                            <p class="text-dark" data-aos="fade-up">

                                                <?php echo get_sub_field("content"); ?>

                                            </p>

                                        <?php endwhile; ?>

                                    <?php endif; ?>



                                    <!-- form -->

                                    <?php echo do_shortcode('[contact-form-7 id="04ac021" title="Contact"]'); ?>

                                    

                                </div>





                            </div>



                        </div>

                    </section>



                <?php endif; ?>

            <?php endwhile; ?>

        <?php endif; ?>

        

    </div>





<?php get_footer(); ?>