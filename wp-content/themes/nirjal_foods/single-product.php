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
                                                <?php //the_post_thumbnail(); 
                                                echo woocommerce_get_product_thumbnail();
                                                 ?>
                                              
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

<style>

	.loading {

    position: fixed;

    z-index: 9999999999;

    height: 2em;

    width: 2em;

    overflow: show;

    margin: auto;

    top: 0;

    left: 0;

    bottom: 0;

    right: 0;

  }

  /* Transparent Overlay */

.loading:before {

    content: '';

    display: block;

    position: fixed;

    top: 0;

    left: 0;

    width: 100%;

    height: 100%;

      background: radial-gradient(rgba(20, 20, 20,.8), rgba(0, 0, 0, .8));

  

    background: -webkit-radial-gradient(rgba(20, 20, 20,.8), rgba(0, 0, 0,.8));

  }

  

  /* :not(:required) hides these rules from IE9 and below */

  .loading:not(:required) {

    /* hide "loading..." text */

    font: 0/0 a;

    color: transparent;

    text-shadow: none;

    background-color: transparent;

    border: 0;

  }

  

  .loading:not(:required):after {

    content: '';

    display: block;

    font-size: 10px;

    width: 1em;

    height: 1em;

    margin-top: -0.5em;

    -webkit-animation: spinner 150ms infinite linear;

    -moz-animation: spinner 150ms infinite linear;

    -ms-animation: spinner 150ms infinite linear;

    -o-animation: spinner 150ms infinite linear;

    animation: spinner 150ms infinite linear;

    border-radius: 0.5em;

    -webkit-box-shadow: rgba(255,255,255, 0.75) 1.5em 0 0 0, rgba(255,255,255, 0.75) 1.1em 1.1em 0 0, rgba(255,255,255, 0.75) 0 1.5em 0 0, rgba(255,255,255, 0.75) -1.1em 1.1em 0 0, rgba(255,255,255, 0.75) -1.5em 0 0 0, rgba(255,255,255, 0.75) -1.1em -1.1em 0 0, rgba(255,255,255, 0.75) 0 -1.5em 0 0, rgba(255,255,255, 0.75) 1.1em -1.1em 0 0;

  box-shadow: rgba(255,255,255, 0.75) 1.5em 0 0 0, rgba(255,255,255, 0.75) 1.1em 1.1em 0 0, rgba(255,255,255, 0.75) 0 1.5em 0 0, rgba(255,255,255, 0.75) -1.1em 1.1em 0 0, rgba(255,255,255, 0.75) -1.5em 0 0 0, rgba(255,255,255, 0.75) -1.1em -1.1em 0 0, rgba(255,255,255, 0.75) 0 -1.5em 0 0, rgba(255,255,255, 0.75) 1.1em -1.1em 0 0;

  }

  

  /* Animation */

  

  @-webkit-keyframes spinner {

    0% {

      -webkit-transform: rotate(0deg);

      -moz-transform: rotate(0deg);

      -ms-transform: rotate(0deg);

      -o-transform: rotate(0deg);

      transform: rotate(0deg);

    }

    100% {

      -webkit-transform: rotate(360deg);

      -moz-transform: rotate(360deg);

      -ms-transform: rotate(360deg);

      -o-transform: rotate(360deg);

      transform: rotate(360deg);

    }

  }

  @-moz-keyframes spinner {

    0% {

      -webkit-transform: rotate(0deg);

      -moz-transform: rotate(0deg);

      -ms-transform: rotate(0deg);

      -o-transform: rotate(0deg);

      transform: rotate(0deg);

    }

    100% {

      -webkit-transform: rotate(360deg);

      -moz-transform: rotate(360deg);

      -ms-transform: rotate(360deg);

      -o-transform: rotate(360deg);

      transform: rotate(360deg);

    }

  }

  @-o-keyframes spinner {

    0% {

      -webkit-transform: rotate(0deg);

      -moz-transform: rotate(0deg);

      -ms-transform: rotate(0deg);

      -o-transform: rotate(0deg);

      transform: rotate(0deg);

    }

    100% {

      -webkit-transform: rotate(360deg);

      -moz-transform: rotate(360deg);

      -ms-transform: rotate(360deg);

      -o-transform: rotate(360deg);

      transform: rotate(360deg);

    }

  }

  @keyframes spinner {

    0% {

      -webkit-transform: rotate(0deg);

      -moz-transform: rotate(0deg);

      -ms-transform: rotate(0deg);

      -o-transform: rotate(0deg);

      transform: rotate(0deg);

    }

    100% {

      -webkit-transform: rotate(360deg);

      -moz-transform: rotate(360deg);

      -ms-transform: rotate(360deg);

      -o-transform: rotate(360deg);

      transform: rotate(360deg);

    }

  }

</style>

<div class="container mobile-none" data-aos="fade-up">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a title="Home" href="<?php echo get_site_url(); ?>">Home</a></li>
                    <li class="breadcrumb-item"><a title="product" href=""><?php echo wc_get_product_category_list($product->get_id()) ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo get_the_title(); ?></li>
                </ol>
            </nav>
        </div>

<?php



defined( 'ABSPATH' ) || exit;



global $product;



do_action( 'woocommerce_before_single_product' );



if ( post_password_required() ) {

	echo get_the_password_form(); // WPCS: XSS ok.

	return;

}

?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( '', $product ); ?>>



<div class="loading" id="loading" style="display: none;">Loading&#8230;</div>

	<section class="section pt-4" id="gallery">

		<div class="container">

			<div class="row">

				<h4 class="product-detail-code d-block d-lg-none" data-aos="fade-up"><?php echo $product->get_sku(); ?></h4>

				<h1 class="product-detail-name d-block d-lg-none" data-aos="fade-up">

					<?php echo get_the_title(); ?>

				</h1>



					<?php

					/**

					 * Hook: woocommerce_before_single_product_summary.

					 *

					 * @hooked woocommerce_show_product_sale_flash - 10

					 * @hooked woocommerce_show_product_images - 20

					 */

					// do_action( 'woocommerce_before_single_product_summary' );

					?>



					<div class="col-lg-7">

                        <div class="row" data-aos="fade-up">



                            <div id="image-gallery">

                                <div class="row justify-content-center" id="images">

                                    <div class="col-lg-6 col-md-6 col-12 mb-3 image">

                                        <div class="img-wrapper">

                                            <a href="img/product-detail-1.jpg">

                                                <div class="product-detail-img-div">

													<?php echo $product->get_image(); ?>

                                                </div>

                                            </a>

                                            <div class="img-overlay">

                                                <i class="fa fa-plus-circle" aria-hidden="true"></i>

                                            </div>

                                        </div>

                                    </div>

                                    <?php

										// $attachment_ids = $product->get_gallery_image_ids();	

										// if ( $attachment_ids ) {

										// 	foreach ( $attachment_ids as $attachment_id ) {

										// 		$image_url = wp_get_attachment_image_url( $attachment_id, 'full' );

									?>

                                    <!-- <div class="col-lg-6 col-md-6 col-12 mb-3 image">

                                        <div class="img-wrapper">

                                            <a href="  ">

                                                <div class="product-detail-img-div">

													<?php echo '<img src="' . esc_url( $image_url ) . '" alt="" />'; ?>

                                                </div>

                                            </a>

                                            <div class="img-overlay">

                                                <i class="fa fa-plus-circle" aria-hidden="true"></i>

                                            </div>

                                        </div>

                                    </div> -->

									<?php //}} ?>





                                </div>

								<div class="row" id="append_images"></div>

                            </div>

							<?php

							/**

							 * Hook: woocommerce_before_single_product_summary.

							 *

							 * @hooked woocommerce_show_product_sale_flash - 10

							 * @hooked woocommerce_show_product_images - 20

							 */

							//do_action( 'woocommerce_before_single_product_summary' );

							?>

                        </div>

                    </div>



					<div class=" col-lg-5">

						<?php

						/**

						 * Hook: woocommerce_single_product_summary.

						 *

						 * @hooked woocommerce_template_single_title - 5

						 * @hooked woocommerce_template_single_rating - 10

						 * @hooked woocommerce_template_single_price - 10

						 * @hooked woocommerce_template_single_excerpt - 20

						 * @hooked woocommerce_template_single_add_to_cart - 30

						 * @hooked woocommerce_template_single_meta - 40

						 * @hooked woocommerce_template_single_sharing - 50

						 * @hooked WC_Structured_Data::generate_product_data() - 60

						 */

						// do_action( 'woocommerce_template_single_title', 5 );

						// do_action( 'woocommerce_single_product_summary' );

						?>



					

                        <div id="sticky">

                            <h4 class="product-detail-code d-none d-lg-block" data-aos="fade-up"><?php echo $product->get_sku(); ?></h4>

                            <h1 class="product-detail-name d-none d-lg-block" data-aos="fade-up"><?php echo get_the_title(); ?></h1>



                            <div class="col-lg-10 mb-4" data-aos="fade-up">

							

								



                            	<div class="saperator bg-gray-dark my-4 " data-aos="fade-up"></div>

									<p class="product-detail-text" data-aos="fade-up">

										<?php 

											 echo wc_get_product( $post->ID )->get_short_description();

										?>

                                        <?php if( have_rows('sections') ): ?>

                                            <?php  while ( have_rows('sections') ) : the_row(); ?>

                                                <?php if( get_row_layout() == 'product_description' ): ?>

                                                    <?php if( have_rows('product_description') ): ?>

                                                        <?php while( have_rows('product_description') ): the_row(); ?>

                                                            <p class="product_description"><Strong><?php echo get_sub_field("title"); ?></Strong>

                                                            <?php echo get_sub_field("content"); ?></p>

                                                        <?php endwhile; ?>

                                                        <?php endif; ?>

                                                <?php endif; ?>

                                            <?php endwhile; ?>

                                        <?php endif; ?>

									</p>
                                    
                            		<div class="saperator bg-gray-dark my-4" data-aos="fade-up"></div>

                        		</div>
                                <?php //do_action( 'woocommerce_single_product_summary' ); ?>
							</div>



						</div>



													

					</div>



				<?php do_action( 'woocommerce_after_single_product' ); ?>



			</div>

		</div>

	</section>



	<?php

	/**

	 * Hook: woocommerce_after_single_product_summary.

	 *

	 * @hooked woocommerce_output_product_data_tabs - 10

	 * @hooked woocommerce_upsell_display - 15

	 * @hooked woocommerce_output_related_products - 20

	 */

	// do_action( 'woocommerce_after_single_product_summary' );



	?>



	<!-- <section class="section">

		<div class="container">

			<div class="row" data-aos="fade-up">

				<div class="col-lg-6 mx-auto">

					<?php 

						echo wc_get_product( $post->ID )->get_description();

					?>

				</div>

			</div>

		</div>

	</section> -->



<?php 

$related_posts = wc_get_related_products(get_the_ID(), 4); 

if($related_posts != null)

{ ?>

	<section class="section pt-0">

		<div class="container">

			<div class="row">

				<div class="col-lg-12 position-relative">

					<h3 class="product-section-title" data-aos="fade-up">You may also like</h3>

					<!-- Navigation buttons for the slider -->

					<div class="feature-button-next" data-aos="fade-up">

						<i class="fa fa-arrow-right"></i>

					</div>

					<div class="feature-button-prev" data-aos="fade-up">

						<i class="fa fa-arrow-left"></i>

					</div>

					<!-- WooCommerce related products slider -->

					<div class="swiper home-feature-product-slider" data-aos="fade-up">

						<div class="swiper-wrapper">

							<?php

							// Get related products

							

							// Loop through related products

							foreach ($related_posts as $related_post) : ?>

							<div class="swiper-slide">

                                    <a href="<?php echo esc_url(get_permalink($related_post)); ?>">

                                        <div class="home-featured-product">

                                            <div class="featured-product-img-div">

                                                <?php 
                                                    $product = wc_get_product($related_post);

                                                    if ($product && $product->get_image_id()) {
                                                        echo wp_get_attachment_image(
                                                            $product->get_image_id(),
                                                            'medium',
                                                            false,
                                                            array('class' => 'featured-product-img')
                                                        );
                                                    } else {
                                                        echo '<img src="' . esc_url(wc_placeholder_img_src()) . '" class="featured-product-img" alt="Product Image">';
                                                    }
                                                ?>

                                            </div>

                                            <div class="home-featured-product-name">

                                                <p class="product-code">
                                                    <?php echo esc_html($product ? $product->get_sku() : ''); ?>
                                                </p>

                                                <p class="product-name">
                                                    <?php echo esc_html(get_the_title($related_post)); ?>
                                                </p>

                                            </div>

                                        </div>

                                    </a>

                                </div>

							<?php endforeach; ?>

						</div>

					</div>

				</div>

			</div>

		</div>

	</section>

<?php } ?>

<?php 

$recently_viewed_products = do_shortcode('[recently_viewed_products per_page="10"]');

if($recently_viewed_products != '')

{ ?>



	<section class="section pt-0">

    <div class="container">

        <div class="row">

            <div class="col-lg-10 mx-auto position-relative">

                <h3 class="product-section-title" data-aos="fade-up">Recently Viewed Products</h3>

                <div class="row justify-content-center" data-aos="fade-up">

                    <!-- <div class="col"> -->


                       <?php 

                        if ($recently_viewed_products != '') {

                            $viewProduct = explode(",", $recently_viewed_products);

                            foreach ($viewProduct as $product_id) {

                                $product = wc_get_product($product_id);

                                if (!$product) continue;

                                $product_permalink = esc_url(get_permalink($product_id));

                                if ($product->get_image_id()) {
                                    $product_image = wp_get_attachment_image(
                                        $product->get_image_id(),
                                        'thumbnail'
                                    );
                                } else {
                                    $product_image = '<img src="' . esc_url(wc_placeholder_img_src()) . '" alt="Product Image">';
                                }
                        ?>

                            <div class="col">

                                <a href="<?php echo esc_url($product_permalink); ?>">

                                    <div class="recent">

                                        <?php  echo $product_image; ?>

                                    </div>

                                </a>

                            </div>

                    <?php

                        }

                    } else {

                        echo '<p>No recently viewed products found.</p>';

                    }

                    ?>

                    <!-- </div> -->

                </div>

            </div>

        </div>

    </div>

</section>

<?php } ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

$(document).ready(function(){

  $("#color, #size").change(function(){

    // Get selected color and size

    var color = $("#color").val();

    var size = $("#size").val();

	var data = {};



    if($("#color").length > 0 && $("#size").length == 0){

        if(color) {

			$('#loading').show();

			var data = {

            action: 'variation_image',

            color: color,

            product_id: <?php  echo $post->ID ?>

        }

		} else {

			// Show the #images div if color or size is empty

			$('#append_images').empty();

			$('#images').show();

			$('#loading').hide();

    	}

    }



    if($("#size").length > 0 && $("#color").length == 0){

		if(size) {

			$('#loading').show();

        	var data = {

            action: 'variation_image',

            size: size,

            product_id: <?php  echo $post->ID ?>

        }

		} else {

			// Show the #images div if color or size is empty

			$('#append_images').empty();

			$('#images').show();

			$('#loading').hide();

    	}

    }



	if($("#color").length > 0 && $("#size").length > 0){

		if(color && size) {

			$('#loading').show();

			var data = {

            action: 'variation_image',

            color: color,

            size: size,

            product_id: <?php  echo $post->ID ?>

        }

		} else {

			// Show the #images div if color or size is empty

			$('#append_images').empty();

			$('#images').show();

			$('#loading').hide();

    	}

    }

    // Send AJAX request to fetch variation image

	if(Object.keys(data).length > 0) {

    $.ajax({

        url: '<?php echo admin_url('admin-ajax.php'); ?>',

        method: 'POST',

        data: data,

        dataType: 'json',

        success: function(response) {

            console.log(response);

            // Empty the product-detail-img-div

            $('#images').hide();

			$('#append_images').empty();

            

            // Iterate through the image URLs and append HTML to #images div

            $.each(response.data, function(index, imageUrl) {

                var html = '';

                html += '<div class="col-lg-6 col-md-6 col-12 mb-3 image">';

                html += '<div class="img-wrapper">';

                html += '<a href="img/product-detail-1.jpg">';

                html += '<div class="product-detail-img-div">';

                html += '<img src="' + imageUrl + '" alt="" />';

                html += '</div></a>';

                html += '<div class="img-overlay">';

                html += '<i class="fa fa-plus-circle" aria-hidden="true"></i>';

                html += '</div></div></div>';

                $('#append_images').append(html);

            });

			$('#loading').hide();

        },

        error: function(error) {

            console.log('Error fetching variation image:', error);

        }

    });

} else {

        // Show the #images div if color or size is empty

		$('#append_images').empty();

        $('#images').show();

		$('#loading').hide();

		

    }

  });

});

</script>


 

	</main><!-- #main -->

<?php
// get_sidebar();
get_footer();
