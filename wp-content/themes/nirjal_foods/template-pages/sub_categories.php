<?php

/**

* Template Name: Sub Categories Page

*/

?>



<?php get_header(); ?>
<style>
    .marquee{height: 50px;width: 100%;overflow: hidden;position: relative;}
    .marquee div{padding-bottom: 3px;height: 40px;position: absolute;overflow: hidden;animation: marquee 20s linear infinite;display: flex;align-items: center;}
    .marquee span{line-height: 1;text-align: center;margin: 0 3vw;}
    .marquee span a{white-space: nowrap;}
    .marquee-header{background-color: #d2a200;}
    .marquee-header .marquee a, .marquee-header .marquee i{color: #FFFFFF;}
    @media (max-width: 1199px){
        .marquee{height: 40px;width: 100%;}
        .marquee span a{font-size: 12px;}
    }
    @media (max-width: 767px){
        .marquee{height: 34px;width: 100%;}
        .marquee span{margin: 0 6vw;}
    }
  

  @keyframes marquee{
    0%{transform: translateX(100%);}
    100%{transform: translateX(-100%);}
  }

    .active{color: #8f0402;}
    .category-filter a:hover{color: #8f0402;}
    .product_title.entry-title, .price, .quantity, .product_meta{display: none !important;}
    .home-featured-product-name{display: flex;flex-direction: column;justify-content: space-between;}
   
    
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


<?php
    // Get the current category slug from the URL
    $current_url = $_SERVER['REQUEST_URI'];
    $category_slug = '';
    $tag_slug = '';
    $cat = isset($_GET['cat']) ? $_GET['cat'] : ''; 
    $subcat = isset($_GET['subcat']) ? $_GET['subcat'] : '';
    $paged = max( 1, (int) filter_input( INPUT_GET, 'pagina'  ) );
    if(!empty($subcat)){
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 12,
            'paged'          => $paged, 
            'orderby'        => array(
                'meta_value_num' => 'ASC', // Custom ID wise sorting
                'menu_order' => 'ASC',
                'title'      => 'ASC',
            ),
            'meta_query'     => array(
                array(
                    'key'     => '_custom_product_id', // Custom ID field
                    'compare' => 'EXISTS', // Ensure only products with this meta key are included
                ),
            ),
            'paginate'        => true,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'slug',
                    'terms' => $subcat,
                ),
            ),
        );
        $products_query = new WP_Query($args);
    }else{
           
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 12,
            'paged'          => $paged, 
            'orderby'        => array(
                'meta_value_num' => 'ASC', // Custom ID wise sorting
                'menu_order' => 'ASC',
                'title'      => 'ASC',
            ),
            'meta_query'     => array(
                array(
                    'key'     => '_custom_product_id', // Custom ID field
                    'compare' => 'EXISTS', // Ensure only products with this meta key are included
                ),
            ),
            'paginate'        => true,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'slug',
                    'terms' => $cat,
                ),
            ),
        );
            $products_query = new WP_Query($args);
    }
    $products = new WP_Query($args);
    
    ?>
	 
	<main id="primary" class="site-main subcategoty">


		<section class="section pt-md-0">
            <div class="product-head" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/img/about-banner.jpg);">
                <div class="container">
                    <h1>
                        <?php   
                            function display_single_category_shop_link() {
                                global $wp_query;
                                $args = array(
                                    'taxonomy'   => 'product_cat',
                                    'hide_empty' => true,
                                    'slug' => $cat
                                );           
                                $catObj = get_term_by('slug', $_GET['cat'], 'product_cat');
                                echo $catObj->name;
                            }
                            display_single_category_shop_link();
                        ?>
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a title="Home" href="<?php echo get_site_url(); ?>">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php display_single_category_shop_link(); ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </section>

        <?php if( have_rows('product_advantages', 'option') ): ?>
            <section class="marquee-header bg-yellow overflow-hidden">
                <div class="container">
                    <div class="row">
                        <div class="col-12 d-flex">
                            <div class="marquee d-flex align-items-center justify-content-center">
                                <div id="marquee-content">
                                    <?php while( have_rows('product_advantages', 'option') ): the_row(); ?>
                                        <span class="d-flex">
                                            <i class="fa-regular fa-snowflake me-2"></i>
                                            <a class="text-uppercase font-size-14 d-inline-block lh-sm font-weight-semibold font-poppins text-decoration-none">
                                                <?php the_sub_field('title'); ?>
                                            </a>
                                        </span>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <section class="section list-section pt-0">
            <div class="container mt-lg-5">
                <div class="row filter-pro">
                
                       <style>
                            .product-category-description b{font-size: 1.25rem;color: var(--secondary);}
                            .product-category-description b ol{padding-left: 0 !important;}
                            .product-category-description ol strong{color: var(--secondary) !important;}
                            .product-category-description p{font-size: 1rem;color: #212529;margin-bottom: 0 !important;}
                            .product-category-description p strong, .product-category-description ol li{font-size: 1rem;color: var(--secondary)}
                            .product-category-description ol li::marker{font-size: 1rem;color: #d2a200;}
                            .product-category-description ol{margin-top: 20px;}
                        </style>

                        <div class="product-category-description">
                            <?php
                                $term_id = 0;
                                if (is_tax('product_cat')) {
                                    $term_id = get_queried_object_id();
                                } elseif (isset($_GET['subcat']) && !empty($_GET['subcat'])) {
                                    $cat_slug = sanitize_title($_GET['subcat']);
                                    $term = get_term_by('slug', $cat_slug, 'product_cat');
                                    if ($term && !is_wp_error($term)) {
                                        $term_id = $term->term_id;
                                    }
                                }
                                if (!empty($term_id)) {
                                    $long_description = get_term_meta($term_id, 'long_description', true);
                                    if (!empty($long_description)) {
                                        echo '<div class="long-description">' . wpautop($long_description) . '</div>';
                                    }
                                }
                            ?>
                        </div>

                   <div class="col-lg-2 mt-lg-5 mobile-none">
    <div class="filter">
        <h4 class="filter-title">Collection</h4>

        <?php
        // Get selected values from URL
        $cat    = isset($_GET['cat']) ? sanitize_text_field($_GET['cat']) : '';
        $subcat = isset($_GET['subcat']) ? sanitize_text_field($_GET['subcat']) : '';

        // Get only parent categories
        $categories = get_terms(array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'parent'     => 0
        ));

        if (!empty($categories) && !is_wp_error($categories)) {

            echo '<div class="category-filter">';

            // ALL LINK
            $all_active = ($cat == '') ? 'active' : '';
            echo '<div class="mb-3">
                    <a href="' . home_url('subcategories') . '" class="' . $all_active . '">All</a>
                  </div>';

            foreach ($categories as $category) {

                $parent_active = ($cat == $category->slug) ? 'active' : '';

                // Parent category
                echo '<div class="mb-3">
                        <a href="' . home_url('subcategories') . '?cat=' . $category->slug . '" class="' . $parent_active . '">
                            ' . esc_html($category->name) . '
                        </a>
                      </div>';

            }

            echo '</div>';
        } else {
            echo '<p>No categories found</p>';
        }
        ?>

    </div>
</div>
                    <div class="col-lg-10 mx-auto">
                        <div class="row" id="product-list-container">

                            <div class="col-lg-4  col-4 py-3">
                                <button class="prosuct-style">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/thumb-btn.png" class="grid-toggle" id="gridbtn">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/thumb-btn-hover.png" class="grid-toggle img-color" id="gridbtn-hover" >
                                </button>
                                <button class="prosuct-style">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/list-btn.png" class="list-toggle " id="listbtn">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/list-btn-hover.png" class="list-toggle img-color" id="listbtn-hover">
                                </button>
                            </div>


                            <div class="col-lg-8 col-8 py-3">
                                <div class="sort">
                                    <p>Sort by:</p>
                                    <select id="sort_by" class="form-control w-25">
                                        <option value="name_asc">Name: A to Z</option>
                                        <option value="name_desc">Name: Z to A</option>
                                    </select>
                                </div>
                            </div>

                            
                            <div class="col-lg-12 ">
                                <div class="filter-mobile">
                                    <div class="accordion mb-4" id="accordionExample">

                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingOne">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                                    Filter
                                                </button>
                                            </h2>
                                            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <div class="filter">
                                                        <h4 class="filter-title">Collection</h4>

                                                        <?php
                                                        $args = array(
                                                            'taxonomy'   => 'product_cat',
                                                            'hide_empty' => true,
                                                        );
                                                        $categories = get_categories($args);
                                                        if (!empty($categories) && !is_wp_error($categories)) {
                                                            echo '<div class="category-filter">';
                                                            $active_class = ($subcat== '') ? 'active' : ''; // Check if the category is active
                                                            echo '<div class="mb-3"><a href="' . home_url('subcategories') . '?cat=' . $cat . '" class="' . $active_class . '">All</a></div>';
                                                            foreach ($categories as $category) {
                                                                if( $cat == $category->slug){
                                                                    $subcategories = get_categories(array(
                                                                        'taxonomy'   => 'product_cat',
                                                                        'hide_empty' => true,
                                                                        'parent'     => $category->term_id, // Set the parent category
                                                                    ));
                                                                    foreach ($subcategories as $subcategory) {
                                                                        $subcategory_link = home_url('subcategories') . '?cat=' . $subcategory->slug;
                                                                        $active_class = ($subcategory->slug == $subcat) ? 'active' : ''; 
                                                                        echo '<div class="mb-3"><a href="' .  home_url('subcategories') . '?cat=' . $cat . '&subcat=' . $subcategory->slug . '" data-category="' . $subcategory->slug . '" class="' . $active_class . '">' . $subcategory->name . '</a></div>';
                                                                    }
                                                                    // echo '<div class="mb-3"><a href="' .  home_url('subcategories') . '?cat=' . $category->slug     . '" data-category="' . $category->slug . '" class="' . $active_class . '">' . $category->name . '</a></div>';
                                                                }
                                                            }
                                                            echo '</div>';
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>



                           <div class="row" id="list-section">
								
								<?php
                                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

                                $args = array(
                                    'post_type'      => 'product',
                                    'posts_per_page' => 8,
                                    'paged'          => $paged,
                                );

                                $products = new WP_Query($args);
                                ?>

                        <?php if ($products->have_posts()) : ?>

                            <div class="row">
                                <?php while ($products->have_posts()) : $products->the_post(); 
                                    global $product;

                                    $categories = get_the_terms(get_the_ID(), 'product_cat');
                                    $category_classes = '';

                                    if ($categories && !is_wp_error($categories)) {
                                        foreach ($categories as $category) {
                                            $category_classes .= esc_attr($category->slug) . ' ';
                                        }
                                    }
                                ?>

                                <div class="col-lg-3 col-md-6 product-item <?php echo $category_classes; ?>">
                                    <div class="mb-5">
                                        <a href="<?php the_permalink(); ?>">
                                            <div class="home-featured-product">

                                                <div class="product-tag">
                                                    <?php
                                                    $product_tags = get_the_terms($product->get_id(), 'product_tag');
                                                    if ($product_tags && !is_wp_error($product_tags)) {
                                                        foreach ($product_tags as $tag) {
                                                            if (strtolower($tag->description) === 'new') {
                                                                echo esc_html($tag->name);
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </div>

                                                <div class="featured-product-img">
                                                    <?php echo $product->get_image(); ?>
                                                </div>

                                                <div class="home-featured-product-name">
                                                    <p class="product-code"><?php echo esc_html($product->get_sku()); ?></p>
                                                    <p class="product-name"><?php the_title(); ?></p>

                                                    <?php if ($product->get_short_description()) : ?>
                                                        <span class="single_add_to_cart_button button alt">Read More</span>
                                                    <?php else : ?>
                                                        <h5>Coming Soon....</h5>
                                                    <?php endif; ?>
                                                </div>

                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <?php endwhile; ?>
                            </div>

                            <!-- Pagination -->
                            <div class="col-12 text-center">
                                <?php
                                echo paginate_links(array(
                                    'total'     => $products->max_num_pages,
                                    'current'   => $paged,
                                    'prev_text' => __('« Previous', 'textdomain'),
                                    'next_text' => __('Next »', 'textdomain'),
                                ));
                                ?>
                            </div>

                        <?php else : ?>
                            <p>No products found</p>
                        <?php endif; ?>

                        <?php wp_reset_postdata(); ?>

								<?php wp_reset_postdata(); ?>
							</div>

							<?php $products->rewind_posts(); ?> <!-- VERY IMPORTANT -->

							<div class="row" id="grid-section">
								<?php if ($products->have_posts()) : ?>

									<?php while ($products->have_posts()) : $products->the_post();
										global $product;

										$categories = get_the_terms(get_the_ID(), 'product_cat');
										$category_classes = '';

										if ($categories && !is_wp_error($categories)) {
											foreach ($categories as $category) {
												$category_classes .= esc_attr($category->slug) . ' ';
											}
										}
									?>

									<div class="col-lg-6 mb-4 <?php echo $category_classes; ?>">
										<a href="<?php the_permalink(); ?>">
											<div class="home-list-product d-flex">

												<div class="product-list-tag">
													<?php
													$product_tags = get_the_terms($product->get_id(), 'product_tag');
													if ($product_tags && !is_wp_error($product_tags)) {
														foreach ($product_tags as $tag) {
															if (strtolower($tag->description) === 'new') {
																echo esc_html($tag->name);
															}
														}
													}
													?>
												</div>

												<div class="list-product-img-div">
													<?php echo $product->get_image(); ?>
												</div>

												<div class="home-list-product-name">
													<p class="list-product-code"><?php echo esc_html($product->get_sku()); ?></p>
													<p class="list-product-name"><?php the_title(); ?></p>

													<?php if ($product->get_short_description()) : ?>
														<span class="single_add_to_cart_button button alt">Read More</span>
													<?php else : ?>
														<h5>Coming Soon....</h5>
													<?php endif; ?>
												</div>

											</div>
										</a>
									</div>

									<?php endwhile; 

									// Pagination
                            echo '<div class="col-12">';
                            echo paginate_links(array(
                                //'base'          => esc_url( wc_get_endpoint_url('/') ) . '%_%',
                                'format'        => '?pagina=%#%&type=list',
                                'total'     => $products_query->max_num_pages,
                                'current'       => $paged,
                                'prev_text' => __('« Previous', 'textdomain'),
                                'next_text' => __('Next »', 'textdomain'),
                            ));
                            echo '</div>'; ?>

								<?php endif; ?>
							</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
      
        
        <!-- Grid View and list view -->
        <script>
            $(document).ready(function() {
                $('#gridbtn').hide();
                $('#listbtn-hover').hide();

                // By default, show grid view and hide list view
                <?php if($type == "list") {?>
                    $('#grid-section').show();
                    $('#list-section').hide();
                    
                <?php } else { ?>
                   
                    $('#list-section').show();
                    $('#grid-section').hide();
                    
                <?php } ?>

            
                

                // Toggle between grid and list views
                $('.list-toggle').click(function() {
                    $('#grid-section').show();
                    $('#list-section').hide();

                    $('#gridbtn-hover').hide();
                    $('#listbtn').hide();
                    $('#listbtn-hover').show();
                    $('#gridbtn').show();
                });
                $('.grid-toggle').click(function() {
                    $('#grid-section').hide();
                    $('#list-section').show();

                    $('#gridbtn-hover').show();
                    $('#listbtn').show();
                    $('#listbtn-hover').hide();
                    $('#gridbtn').hide();
                });

                $('#tagDropdown').change(function() {
                    var selectedTag = $(this).val(); // Get the value of the selected option
                    if (selectedTag) {
                        // Redirect to the page associated with the selected tag
                        window.location.href = '<?php echo home_url(); ?>/product-tag/' + selectedTag;
                    }
                });
            });
        </script>

        <!-- Sorting in Z to A and A to Z -->
        <script>

            jQuery(document).ready(function($) {
                $('#sort_by').change(function() {
                    var selectedOption = $(this).val();
                    sortProducts(selectedOption);
                });

                function sortProducts(orderBy) {
                    var productsList = $('#list-section');
                    var productsGrid = $('#grid-section');

                    var sortedProducts = (orderBy === 'name_asc') ?
                        productsList.find('.product-item').sort(function(a, b) {
                            return $(a).find('.product-name').text().localeCompare($(b).find('.product-name').text());
                        }) :
                        productsList.find('.product-item').sort(function(a, b) {
                            return $(b).find('.product-name').text().localeCompare($(a).find('.product-name').text());
                        });

                    productsList.html(sortedProducts);

                    sortedProducts = (orderBy === 'name_asc') ?
                        productsGrid.find('.col-lg-6').sort(function(a, b) {
                            return $(a).find('.list-product-name').text().localeCompare($(b).find('.list-product-name').text());
                        }) :
                        productsGrid.find('.col-lg-6').sort(function(a, b) {
                            return $(b).find('.list-product-name').text().localeCompare($(a).find('.list-product-name').text());
                        });

                    productsGrid.html(sortedProducts);
                }
            });

        </script>



	</main><!-- #main -->

<?php
// get_sidebar();
get_footer();
