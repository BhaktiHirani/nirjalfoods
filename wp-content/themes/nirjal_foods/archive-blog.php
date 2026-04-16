<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package change-aweare
 */

get_header();
?>

	<!-- <main id="primary" class="site-main"> -->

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
                    <li class="breadcrumb-item active" aria-current="page">Blogs</li>
                </ol>
            </nav>
        </div>


        
        <section class="section pt-0">
            <div class="container">
                <div class="main-blog" data-aos="fade-up">
                    <div class="row">
                        <div class="col-lg-5 pe-lg-0">
                            <a href="blog-detail.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog1.jpg" class="w-100" />
                            </a>
                        </div>
                        <div class="col-lg-7 ps-lg-0">
                            <div class="main-blog-detail">
                                <h1>Blog</h1>
                                <h4><a href="blog-detail.html">Sustainability focus: Recycled leather</a></h4>
                                <h5>
                                    <i class="fa-regular fa-calendar me-2"></i>
                                    <?php echo get_the_date(); ?> by Weavabel
                                     <!-- 26 February 2024  -->
                                </h5>
                                <p>
                                    As fashion consumers become more eco-aware, we've seen a significant shift towards sustainable materials to help reduce the impact on the environment.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

   


        <?php	
	       $paged = (get_query_var('paged')) ? absint(get_query_var('paged')) : 1;

            $args = array(
				'post_type' => 'blog',
				// 'posts_per_page' => 9,
				'paged' => $paged // Handling pagination
			);
			$query = new WP_Query($args);
		?>


        <section class="section pt-0">
            <div class="container">
                <div class="row">

                    <?php if ( have_posts() ) : ?>

                        <?php
                        /* Start the Loop */
                        while ( have_posts() ) :
                            the_post();
                        ?>
            

                            <div class="col-lg-3 col-md-6">
                                <a href="<?php the_permalink(); ?>">
                                    <div class="blogs" data-aos="fade-up">
                                        <img src="<?php echo get_the_post_thumbnail_url() ;?>" />
                                        <h5><?php echo get_the_title(); ?></h5>
                                        <p>
                                            <i class="fa-regular fa-calendar me-2"></i><?php echo get_the_date(); ?> by Naomi
                                        </p>
                                    </div>
                                </a>
                            </div>


                        <?php

                        endwhile;

                            the_posts_navigation();

                    else :

                        get_template_part( 'template-parts/content', 'none' );

                    endif;
                    ?>


                </div>
            </div>
        </section>


    </div>
	<!-- </main> --> <!-- #main -->

<?php
// get_sidebar();
get_footer();
