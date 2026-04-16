<?php
/**
 * Template Name: Enquiry Cart Page
 */

global $woocommerce;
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
                <li class="breadcrumb-item active" aria-current="page">Enquiry Cart</li>
            </ol>
        </nav>
    </div>

    <section class="section pt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 pe-lg-5 mb-5 order2">
                    <!-- Inquiry Form -->
                    <!-- <form id="place-order-form" method="post">
                        <div class="form-group">
                            <label for="name">Name:</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <button type="submit" class="btn btn-primary" name="place_order" value="place_order">Place Order</button>
                    </form> -->
                    <?php echo do_shortcode('[contact-form-7 id="8198e9b" title="Enquiry Cart"]');?>
                    <?php
						$items = $woocommerce->cart->get_cart();
						$product_names = [];

						foreach ( $items as $item ) {
							$product = $item['data']; // Access product data
							$product_names[] = $product->get_name(); // Get the product name
						}

						echo '<input type="hidden" id="cart_items" value="' . implode(', ', $product_names) . '">';
					?>
                </div>

                <div class="col-lg-4 order1">
                    <div class="product-enq-list" data-aos="fade-up">
                        <h3 class="product-enq-list-title">
                            Product Enquiry
                        </h3>
                        <?php foreach ($woocommerce->cart->get_cart() as $item_key => $item) {
                            $_product = $item['data'];
                            $variation = $item['variation'];
                        ?>
                            <div class="product-enq-list-div">
                                <div class="product-enq-list-img">
                                    <?php
                                    $product_image_id = $_product->get_image_id();
                                    if ($product_image_id) {
                                        echo wp_get_attachment_image($product_image_id, 'thumbnail', false, array('class' => 'img-fluid'));
                                    }
                                    ?>
                                </div>
                                <p>
                                    <?php echo $_product->get_title(); ?>
                                    <br>
                                    <span class="mt-4">
                                        <?php
                                        $i = 0;
                                        foreach ($variation as $key => $value) {
                                            if ($i != 0) {
                                                echo '|'; // Concatenate pipe character only when $i is not 0
                                            }
                                            echo $value;
                                            $i++;
                                        }
                                        ?>
                                    </span>
                                </p>
                                <!-- Link to remove item from cart -->
                                <a href="<?php echo esc_url(wc_get_cart_remove_url($item_key)); ?>" class="enq-del" title="Remove">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/inq-list-del.png" class="img-fluid img-color" />
                                </a>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>
<script>
jQuery(document).ready(function($) {
    $('form').submit(function(event) {
        event.preventDefault();
        // Check if form fields are not empty
        if (formValidation($(this))) {
            const formData = $(this).serialize();
            const cartItems = <?php echo json_encode($items); ?>;
            placeOrder(formData, cartItems);
            console.log(formData);
        } else {
            // Show an alert or message indicating required fields
            alert('Please fill in all required fields.');
        }
    });

    function formValidation(form) {
        let valid = true;
        // Check each input field for empty values
        form.find('input[type="text"], input[type="email"], input[type="tel"], select').each(function() {
            if ($(this).prop('required') && $(this).val() === '') {
                valid = false;
            }
        });
        return valid;
    }

    function placeOrder(formData, cartItems) {
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            method: 'POST',
            data: {
                action: 'place_inquiry',
                formData: formData,
                cartItems: cartItems
            },
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    window.location.href = '<?php echo site_url('/thank-you'); ?>';
                } else {
                    alert('Failed!, Please fill in all required fields.');
                }
            },
            error: function(error) {
                console.error('Error placing order:', error);
            }
        });
    }
});

</script>