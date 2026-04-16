<?php

/**

* Template Name: Thank You Page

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

                    <li class="breadcrumb-item active" aria-current="page">Thank You</li>

                </ol>

            </nav>

        </div>



        <?php if( have_rows('sections') ): ?>

            <?php  while ( have_rows('sections') ) : the_row(); ?>



                <?php if( get_row_layout() == 'thank_you' ): ?>

                    <?php if( have_rows('thank_you_details') ): ?>

                        <?php while( have_rows('thank_you_details') ): the_row(); ?>

                            <section class="section pt-0">

                                <div class="container text-center">

                                    <div class="row">

                                        <div class="col-lg-6 mx-auto">

                                            <h1 class="thankyou-h1" data-aos="fade-up"><?php echo get_sub_field("title"); ?></h1>

                                            <p class="text-gray-dark" data-aos="fade-up"><?php echo get_sub_field("content1"); ?></p>

                                            <p class="text-gray-dark" data-aos="fade-up"><?php echo get_sub_field("content2"); ?></p>
                                            
                                            <?php while( have_rows('email_info') ): the_row(); ?>

                                            <h4 class="thankyou-h4" data-aos="fade-up">
                                                <a href="mailto:<?php echo get_sub_field("email"); ?>"><?php echo get_sub_field("email"); ?></a>
                                            </h4>

                                            <?php endwhile; ?>


                                            <p class="text-gray-dark" data-aos="fade-up"><?php echo get_sub_field("regards"); ?></p>

                                            

                                            <?php 

                                                $link = get_sub_field('back_to_homepage');

                                                if( $link ): 

                                                    $link_url = $link['url'];

                                                    $link_title = $link['title'];

                                            ?>

                                            <a href="<?php echo esc_url( $link_url ); ?>" class="btn btn-primary" data-aos="fade-up">

                                                <?php echo esc_html( $link_title ); ?>

                                            </a>

                                            <?php endif; ?>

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





<?php get_footer(); ?>