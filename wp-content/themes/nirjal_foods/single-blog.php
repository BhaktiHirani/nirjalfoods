<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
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


		<?php if( have_rows('blog') ): ?>
            <?php  while ( have_rows('blog') ) : the_row(); ?>

                <?php if( get_row_layout() == 'blog_details' ): ?>
					<?php if( have_rows('blog_details') ): ?>
                        <?php while( have_rows('blog_details') ): the_row(); ?>
							<section class="section pt-0">
								<div class="container position-relative">
									<div class="blog-detail-bg"></div>
									<div class="row">
										<div class="col-lg-7 mx-auto blog-detail">
											<div class="text-center" data-aos="fade-up">
												<h1><?php echo get_sub_field("title"); ?></h1>
												<p class="blog-detail-date"><i class="fa-regular fa-calendar me-2"></i><!-- 26 February 2024  -->
												<?php echo get_the_date(); ?><?php echo get_sub_field("blog_date"); ?>
												</p>
												<img src="<?php echo get_the_post_thumbnail_url(); ?>" class="blog-main-img" />
											</div>
											<h5 data-aos="fade-up"><?php echo get_sub_field("content1"); ?></h5>
											<p data-aos="fade-up"><?php echo get_sub_field("content2"); ?></p>
											<ul data-aos="fade-up">
												<?php while( have_rows('ul_li') ): the_row(); ?>
													<li><?php echo get_sub_field("content"); ?></li>
												<?php endwhile; ?>
											</ul>
											<h5 data-aos="fade-up"><?php echo get_sub_field("recycled_leather_title"); ?></h5>
											<?php while( have_rows('recycled_leather_content') ): the_row(); ?>
												<p data-aos="fade-up"><?php echo get_sub_field("content"); ?></p>
											<?php endwhile; ?>
											<?php while( have_rows('recycled_leather_content_image') ): the_row(); ?>
												<div class="text-center" data-aos="fade-up">
													<img src="<?php echo get_sub_field("image"); ?>" class=" w-50 mb-4" />
												</div>
											<?php endwhile; ?>
											<h5 data-aos="fade-up"><?php echo get_sub_field("where_dose_title"); ?></h5>
											<p data-aos="fade-up"><?php echo get_sub_field("where_dose_content	"); ?></p>

											<div class="blog-share" data-aos="fade-up">
												<ul>
													<li class="me-2">Share</li>
													<li>
														<a href="">
															<i class="fa-brands fa-facebook-f"></i>
														</a>
													</li>
													<li>
														<a href=""><i class="fa-brands fa-x-twitter"></i></a>
													</li>
													<li>
														<a href=""><i class="fa-brands fa-pinterest"></i></a>
													</li>
													<li>
														<a href=""><i class="fa fa-envelope"></i></a>
													</li>
												</ul>
											</div>

											<div class="text-center" data-aos="fade-up">
												<?php 
													$link = get_sub_field('back_btn');
													if( $link ): 
														$link_url = $link['url'];
														$link_title = $link['title'];
												?>
													<a href="<?php echo esc_url( $link_url ); ?>" class="btn btn-primary text-uppercase">
														<i class="fa fa-arrow-left me-2"></i> <?php echo esc_html( $link_title ); ?>
													</a>
												<?php endif; ?>
											</div>
											<div class="saperator bg-gray-dark my-5" data-aos="fade-up"></div>
										</div>
									</div>



									<?php	
										$paged = (get_query_var('paged')) ? absint(get_query_var('paged')) : 1;

										$args = array(
											'post_type' => 'blog',
											'posts_per_page' => 2,
											'paged' => $paged // Handling pagination
										);
										$query = new WP_Query($args);
									?>

									<div class="row">
										<div class="col-lg-7 mx-auto">
											<div class="row" data-aos="fade-up">


												<?php if ( $query->have_posts() ) : ?>

													<?php
													/* Start the Loop */
													while ( $query->have_posts() ) :
														$query->the_post();
													?>

														<div class="col-lg-6 col-md-6">
															<a href="#">
																<div class="blogs" data-aos="fade-up">
																	<img src="<?php echo get_the_post_thumbnail_url() ;?>" />
																	<h5 class=""><?php echo get_the_title(); ?></h5>
																	<p>
																		<i class="fa-regular fa-calendar me-2"></i><?php echo get_the_date(); ?>
																		<!-- 01 February 2024 -->
																	</p>
																</div>
															</a>
														</div>

													<?php

														endwhile;

															// the_posts_navigation();
															wp_reset_postdata();

														else :

														get_template_part( 'template-parts/content', 'none' );

														endif;
													?>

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











		<?php
		while ( have_posts() ) :
			the_post();

		?>
			




		<?php
			endwhile; // End of the loop.
		?>


	</div>


	<!-- </main> --><!-- #main -->

<?php
// get_sidebar();
get_footer();
