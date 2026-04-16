<?php
/**
 * change-aweare functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package change-aweare
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function change_aweare_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on change-aweare, use a find and replace
		* to change 'change-aweare' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'change-aweare', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'change-aweare' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'change_aweare_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'change_aweare_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function change_aweare_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'change_aweare_content_width', 640 );
}
add_action( 'after_setup_theme', 'change_aweare_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function change_aweare_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'change-aweare' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'change-aweare' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'change_aweare_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function change_aweare_scripts() {
	wp_enqueue_style( 'change-aweare-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'change-aweare-style', 'rtl', 'replace' );

	wp_enqueue_script( 'change-aweare-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'change_aweare_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}




/**
 * ACF Option Page
 */
if( function_exists('acf_add_options_page') ) {

    acf_add_options_page(array(
        'page_title'    => 'Theme General Settings',
        'menu_title'    => 'Theme Settings',
        'menu_slug'     => 'theme-general-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));

    acf_add_options_sub_page(array(
        'page_title'    => 'Theme Header Settings',
        'menu_title'    => 'Header',
        'parent_slug'   => 'theme-general-settings',
    ));

    acf_add_options_sub_page(array(
        'page_title'    => 'Theme Footer Settings',
        'menu_title'    => 'Footer',
        'parent_slug'   => 'theme-general-settings',
    ));

}


/**
 * Remove Edit link
 */

add_filter('woocommerce_product_edit_link', '__return_false');


/**
 * Add a Breadcrumb
 */

add_filter('woocommerce_get_breadcrumb', 'custom_breadcrumb', 20, 2);
function custom_breadcrumb($crumbs, $breadcrumb)
{
    if (!empty($crumbs)) {
        array_splice($crumbs, 1, 0, array(array(
            'Custom Link',
            'http://localhost/mysite/custom-link/'
        )));
    }

    return $crumbs;
}

/**
 * To change add to cart text on single product page
 */

add_filter( 'woocommerce_product_single_add_to_cart_text', 'woocommerce_template_single_add_to_cart_text' );
function woocommerce_template_single_add_to_cart_text() {
    return __( 'Add To Enquiry Cart +', 'woocommerce' );
}
// To change add to cart text on shop page
// add_filter( 'woocommerce_product_add_to_cart_text', 'woocommerce_template_product_add_to_cart_text' );
// function woocommerce_template_product_add_to_cart_text() {
//     return __( 'Add To Enquiry Cart +', 'woocommerce' );
// }


/**
 * recently viewd product 
 */

add_action( 'template_redirect', 'bbloomer_track_product_view', 9999 );
 
function bbloomer_track_product_view() {
   if ( ! is_singular( 'product' ) ) return;
   global $post;
   if ( empty( $_COOKIE['bbloomer_recently_viewed'] ) ) {
      $viewed_products = array();
   } else {
      $viewed_products = wp_parse_id_list( (array) explode( '|', wp_unslash( $_COOKIE['bbloomer_recently_viewed'] ) ) );
   }
   $keys = array_flip( $viewed_products );
   if ( isset( $keys[ $post->ID ] ) ) {
      unset( $viewed_products[ $keys[ $post->ID ] ] );
   }
   $viewed_products[] = $post->ID;
   if ( count( $viewed_products ) > 15 ) {
      array_shift( $viewed_products );
   }
   wc_setcookie( 'bbloomer_recently_viewed', implode( '|', $viewed_products ) );
}
 
add_shortcode( 'recently_viewed_products', 'bbloomer_recently_viewed_shortcode' );
 

function bbloomer_recently_viewed_shortcode() {
   $viewed_s = ! empty( $_COOKIE['bbloomer_recently_viewed'] ) ? (array) explode( '|', wp_unslash( $_COOKIE['bbloomer_recently_viewed'] ) ) : array();
	if($viewed_s != ''){
   $viewed_products = array_reverse( array_filter( array_map( 'absint', $viewed_s ) ) );
   if ( empty( $viewed_products ) ) return;
   $title = '<h3>Recently Viewed Products</h3>';

   $product_ids = implode( ",", $viewed_products );
   return $product_ids;
	}
	return null;
  // return $title . do_shortcode("[products ids='$product_ids']");
}




/**
 * Featured Product
 */
add_filter( 'woocommerce_products_admin_list_table_filters', 'bbloomer_featured_filter' );
 
function bbloomer_featured_filter( $filters ) {
   $filters['featured_choice'] = 'bbloomer_filter_by_featured';
   return $filters;
}
 
function bbloomer_filter_by_featured() {
   $current_featured_choice = isset( $_REQUEST['featured_choice'] ) ? wc_clean( wp_unslash( $_REQUEST['featured_choice'] ) ) : false;
   $output = '<input type="text" name="featured_choice_text" ">';
   $output = '<select name="featured_choice" id="dropdown_featured_choice"><option value="">Filter by featured status</option>';
   $output .= '<option value="onlyfeatured" ';
   $output .= selected( 'onlyfeatured', $current_featured_choice, false );
   $output .= '>Featured Only</option>';
   $output .= '<option value="notfeatured" ';
   $output .= selected( 'notfeatured', $current_featured_choice, false );
   $output .= '>Not Featured</option>';
   $output .= '</select>';
   echo $output;
}
 
add_filter( 'parse_query', 'bbloomer_featured_products_query' );
 
function bbloomer_featured_products_query( $query ) {
    global $typenow;
    if ( $typenow == 'product' ) {
        if ( ! empty( $_GET['featured_choice'] ) ) {
            if ( $_GET['featured_choice'] == 'onlyfeatured' ) {
                $query->query_vars['tax_query'][] = array(
                    'taxonomy' => 'product_visibility',
                    'field' => 'slug',
                    'terms' => 'featured',
                );
            } elseif ( $_GET['featured_choice'] == 'notfeatured' ) {
                $query->query_vars['tax_query'][] = array(
                    'taxonomy' => 'product_visibility',
                    'field' => 'slug',
                    'terms' => 'featured',
                    'operator' => 'NOT IN',
                );
            }
        }
    }
    return $query;
} 



/**
 * search filter
 */
add_action('wp_ajax_search_products', 'search_products');
add_action('wp_ajax_nopriv_search_products', 'search_products');

function search_products() {
    $search_term = isset($_POST['search_term']) ? sanitize_text_field($_POST['search_term']) : '';

    // Query products based on search term
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => 6, // Retrieve all products
        's' => $search_term,
    );

    $query = new WP_Query($args);

    $products = array();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();

            $product_id = get_the_ID();
            $product_title = get_the_title();
            $product_image = get_the_post_thumbnail_url($product_id, 'thumbnail');
            $permalink = get_the_permalink();

            // Add product data to array
            $products[] = array(
                'product_id' => $product_id,
                'product_title' => $product_title,
                'product_image' => $product_image,
                'permalink' => $permalink,
            );
        }

        wp_reset_postdata();
    }

    // Return JSON response
    wp_send_json($products);

    // Always exit to avoid further execution
    exit();
}


/**
 * search filter by name character
 */
add_action('woocommerce_before_shop_loop', 'custom_product_filter');

function custom_product_filter() {
    ?>
    <form class="woocommerce-ordering" method="get">
        <select name="orderby" class="orderby" aria-label="<?php esc_attr_e('Shop order'); ?>">
            <option value="menu_order" <?php selected('menu_order', $_GET['orderby']); ?>>Default sorting</option>
            <option value="title" <?php selected('title', $_GET['orderby']); ?>>Sort by name</option>
            <!-- Add more sorting options if needed -->
        </select>
        <button type="submit" class="button">Apply</button>
    </form>
    <?php
}

add_action('woocommerce_product_query', 'custom_shop_order');

function custom_shop_order($query) {
    if (isset($_GET['orderby']) && 'title' === $_GET['orderby']) {
        $query->set('orderby', 'title');
        $query->set('order', 'ASC'); // Change to 'DESC' for descending order
    }
}


/**
 *  Sorting in Z to A and A to Z
 */
add_action('wp_ajax_sort_products', 'sort_products_callback');
add_action('wp_ajax_nopriv_sort_products', 'sort_products_callback');
function sort_products_callback() {
    check_ajax_referer('ajax-nonce', 'security');

    $orderby = isset($_POST['orderby']) ? sanitize_text_field($_POST['orderby']) : 'name_asc';

    $args = array(
        'post_type' => 'product',
        'posts_per_page' => -1,
        'orderby' => 'title',
        'order' => (strpos($orderby, 'asc') !== false) ? 'ASC' : 'DESC',
    );

    $products_query = new WP_Query($args);

    ob_start(); // Start output buffering
    if ($products_query->have_posts()) {
        while ($products_query->have_posts()) {
            $products_query->the_post();
            wc_get_template_part('content', 'product');
        }
    } else {
        echo 'No products found.';
    }
    $output = ob_get_clean(); // Get buffered output

    echo $output; // Output sorted products

    wp_reset_postdata();

    wp_die();
}




/**
 * enquiry
 */
function place_inquiry() {
    // Extract form data from the AJAX request
    $form_data = $_POST[ 'formData' ];
    if( isset( $_POST[ 'formData' ] ) ) {
        parse_str( $_POST[ 'formData' ], $formData );
    }
    // print_r($formData); exit;
    // Create an order
    $order_id = '';
    
    if( isset( $formData['email'] ) &&  $formData['email'] != '') {
        $order = wc_create_order();
        // Set the customer billing information
        $order->set_billing_first_name($formData['firstname']);
        $order->set_billing_last_name($formData['lastname']);
        $order->set_billing_email($formData['email']);
        $order->set_billing_phone($formData['contact']);
        $order->set_billing_city($formData['city']);
        // You can set more billing details as needed

        // Add each item from the cart to the order
        foreach ($_POST['cartItems'] as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $order->add_product(wc_get_product($product_id), $quantity);
        }
        
        // Calculate totals and save the order
        $order->calculate_totals();
        $order_id = $order->get_id();
    }
    
    if ($order_id) {
        // Order placed successfully
        // Remove items from the cart
        // WC()->cart->empty_cart();
        echo json_encode(array('success' => true));
    } else {
        // Failed to place order
        echo json_encode(array('success' => false));
    }
    wp_die();
}


add_action('wp_ajax_place_inquiry', 'place_inquiry');
add_action('wp_ajax_nopriv_place_inquiry', 'place_inquiry'); // For non-logged-in users



/**
 * custom textarea field add in admin panel
 */
// Step 1: Register a custom theme options page
function custom_theme_settings_page() {
    add_theme_page(
        __('Theme Settings', 'text-domain'),
        __('Theme Settings', 'text-domain'),
        'manage_options',
        'custom_theme_settings',
        'custom_theme_settings_page_content'
    );
}
add_action('admin_menu', 'custom_theme_settings_page');

// Step 2: Register and initialize the settings
function custom_theme_settings_init() {
    register_setting(
        'custom_theme_settings_group',
        'custom_textarea_field'
    );

     // Register second text area setting
     register_setting(
        'custom_theme_settings_group',
        'custom_textarea_field2',
        'custom_product_tag_id'
    );

    add_settings_section(
        'custom_theme_settings_section',
        __('', 'text-domain'),
        'custom_theme_settings_section_callback',
        'custom_theme_settings'
    );

    // featured product
    add_settings_field(
        'custom_textarea_field1',
        __('Featured Product Name', 'text-domain'),
        'custom_textarea_field_callback',
        'custom_theme_settings',
        'custom_theme_settings_section'
    );

    // Second text area field
    add_settings_field(
        'custom_textarea_field2',
        __('New Product Name', 'text-domain'),
        'custom_textarea_field_callback2',
        'custom_theme_settings',
        'custom_theme_settings_section'
    );

}
add_action('admin_init', 'custom_theme_settings_init');

// Step 3: Callback function to display theme settings page content
function custom_theme_settings_page_content() {
    ?>
    <div class="wrap">
        <h2><?php _e('Theme Settings', 'text-domain'); ?></h2>
        <form method="post" action="options.php">
            <?php
                settings_fields('custom_theme_settings_group');
                do_settings_sections('custom_theme_settings');
                // submit_button(__('Save Changes', 'text-domain'));
            ?>
        </form>
    </div>
    <?php
}

// Step 4: Callback function for settings section
function custom_theme_settings_section_callback() {
    echo '<p>' . __('', 'text-domain') . '</p>';
}

// Step 5: Callback function to display textarea field
function custom_textarea_field_callback() {
    $value = get_option('custom_textarea_field');
    echo '<textarea id="custom_textarea_field" name="custom_textarea_field" rows="5" style="width:100%;">' . esc_textarea($value) . '</textarea>';
    echo '<div>Please Enter Name Coma(,) Separated</div>';
    echo '<button type="submit" class="button button-primary" name="submit_textarea1">' . __('Save Changes', 'text-domain') . '</button>';
}

function custom_textarea_field_callback2() {
    $value = get_option('custom_textarea_field2');
    echo '<textarea id="custom_textarea_field2" name="custom_textarea_field2" rows="5" style="width:100%;">' . esc_textarea($value) . '</textarea>';
    echo '<div>Please Enter Name Coma(,) Separated</div>';
    echo '<button type="submit" class="button button-primary" name="submit_textarea2">' . __('Save Changes', 'text-domain') . '</button>';
}


/**
 * Add custom field to WooCommerce product category
 */
// id  add 
function add_custom_field_to_woocommerce_category() {
    ?>
    <div class="form-field">
        <label for="jasani_category_id"><?php _e('Jasani Category ID', 'textdomain'); ?></label>
        <input type="text" name="jasani_category_id" id="jasani_category_id" value="">
    </div>
    <?php
}
add_action('product_cat_add_form_fields', 'add_custom_field_to_woocommerce_category', 10, 0);

// Save custom field value when adding or editing WooCommerce product category
function save_custom_field_for_woocommerce_category($term_id) {
    if (isset($_POST['jasani_category_id'])) {
        $custom_field_value = sanitize_text_field($_POST['jasani_category_id']);
        add_term_meta($term_id, 'jasani_category_id', $custom_field_value, true);
    }
}
add_action('created_product_cat', 'save_custom_field_for_woocommerce_category', 10, 1);
add_action('edited_product_cat', 'save_custom_field_for_woocommerce_category', 10, 1);

// Add custom field to WooCommerce product category edit form
function add_custom_field_to_woocommerce_category_edit($term) {
    $custom_field_value = get_term_meta($term->term_id, 'jasani_category_id', true);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="jasani_category_id"><?php _e('Jasani Category ID', 'textdomain'); ?></label>
        </th>
        <td>
            <input type="text" name="jasani_category_id" id="jasani_category_id" value="<?php echo esc_attr($custom_field_value); ?>">
        </td>
    </tr>
    <?php
}
add_action('product_cat_edit_form_fields', 'add_custom_field_to_woocommerce_category_edit', 10, 1);


// Add custom field data to WooCommerce category REST API response
function add_custom_field_to_woocommerce_category_api_response($response, $term, $request) {
    $custom_field_value = get_term_meta($term->term_id, 'jasani_category_id', true);
    if (!is_wp_error($response)) {
        $response->data['jasani_category_id'] = $custom_field_value;
    }
    return $response;
}
add_filter('woocommerce_rest_prepare_product_cat', 'add_custom_field_to_woocommerce_category_api_response', 10, 3);



/**
 * variation swaping
 */

// Define custom API endpoint URL
define( 'CUSTOM_API_ENDPOINT', 'custom-api/v1/data' );

// Callback function to handle API requests
function custom_api_callback() {
    
    $values  = get_option( 'custom_textarea_field' );
    // Process API request here
    $data = array(
        'data' => $values,
        // Add your data here
    );

    // Return response
    wp_send_json_success( $data );
}

// Hook into WordPress to register the custom API endpoint
function register_custom_api_endpoint() {
    register_rest_route( 'custom-api/v1', '/data', array(
        'methods'  => 'GET',
        'callback' => 'custom_api_callback',
    ) );
}
add_action( 'rest_api_init', 'register_custom_api_endpoint' );

add_action( 'woocommerce_variation_options', 'add_additional_variation_image_ids', 10, 3 );
function add_additional_variation_image_ids( $loop, $variation_data, $variation ) {
    $variation_id     = $variation->ID;
    $variation_object = wc_get_product($variation_id);

    $attachment_ids   = $variation_object->get_meta( 'additional_img_ids' ); // Get Attachments Ids
    $attachment_ids   = empty($attachment_ids) ? array( 0 => '' ) : $attachment_ids;
    $count            = count($attachment_ids);
    $placeholder      = esc_url( wc_placeholder_img_src() );

    $upload_img_txt   = esc_html__( 'Upload an image', 'woocommerce' );
    $remove_img_txt   = esc_html__( 'Remove this image', 'woocommerce' );
    $add_txt          = esc_html__( 'Add', 'woocommerce' );
    $remove_txt       = esc_html__( 'Remove', 'woocommerce' );

    echo '<div class="custom-uploads">
    <h4>' . __( 'Additional images:', 'woocommerce' ) . '</h4>';

    // Loop through each existing attachment image ID
    foreach( $attachment_ids as $index => $image_id ) {
        // Add an Image field
        printf('<div class="image-box"><p class="form-row form-row-wide upload_image">
            <a href="#" class="upload_image_button tips %s" data-tip="%s" rel="%s"><img src="%s" />
            <input type="hidden" name="additional_img_ids-%s-%s" class="upload_image_id" value="%s" /></a>
            <p></div>', 
            $image_id ? 'remove' : '', $image_id ? $remove_img_txt : $upload_img_txt, $variation_id,
            $image_id ? esc_url( wp_get_attachment_thumb_url( $image_id ) ) : $placeholder, $loop, $index, $image_id
        );
    }
    // Add the buttons
    printf('<div class="buttons-box"><p>
        <button type="button" class="add-slot" data-loop="%d">%s</button>
        <button type="button" class="remove-slot" data-loop="%d"%s>%s</button>
        <input type="hidden" name="slot-index-%d" value="%s" /><input type="hidden" name="ph-img-%s" value="%s" /></a><p></div>', 
        $loop, $add_txt, $loop, $count == 1 ? ' style="display:none;"' : '', $remove_txt, $loop, $count, $loop, $placeholder
    );
    echo '</div>';
}

add_action( 'woocommerce_admin_process_variation_object', 'save_additional_variation_image_ids', 10, 2 );
function save_additional_variation_image_ids( $variation, $i ) 
{
    if ( isset($_POST["slot-index-{$i}"]) && $_POST["slot-index-{$i}"] > 1 ) {
        $attachment_ids = array(); // Initialize

        // Loop through each posted attachment Id for the current variation
        for( $k = 0; $k < $_POST["slot-index-{$i}"]; $k++ ) {
            if ( isset($_POST["additional_img_ids-{$i}-{$k}"]) && ! empty($_POST["additional_img_ids-{$i}-{$k}"]) ) {
                $attachment_ids[$k] =esc_attr($_POST["additional_img_ids-{$i}-{$k}"]); // Set it in the array
            }
        }
        if( ! empty($attachment_ids) ) {
            $variation->update_meta_data( 'additional_img_ids', $attachment_ids ); // save
        }
    }
}

add_action( 'admin_footer', 'additional_variation_image_js' );
function additional_variation_image_js() {
    global $pagenow, $typenow;

if( in_array( $pagenow, array('post.php', 'post-new.php') ) && $typenow === 'product' ) :
?>
<script>
    jQuery(function($) {
        $('body').on('click', '.add-slot', function(){
            const parent      = $(this).closest('.custom-uploads'),
                loop          = $(this).data('loop');
            
            var lastImageBox  = $(parent).find('.image-box:last'),
                hiddenInput   = $('[name=slot-index-'+loop+']'),
                index         = parseInt(hiddenInput.val()),
                inputNameUpd  = 'additional_img_ids-'+loop+'-'+index,
                inputPropsUpd = {'name': inputNameUpd, 'value': null}
                placeholder   = $('[name=ph-img-'+loop+']').val(),
                clonedImgBox  = lastImageBox.clone().insertBefore('.buttons-box'); // Insert a clone

            clonedImgBox.find('.upload_image_id').prop(inputPropsUpd);
            clonedImgBox.find('img').prop('src', placeholder);
            clonedImgBox.find('a').removeClass('remove');
            hiddenInput.val(index+1);

            if ( index == 1 ) {
                $(this).parent().find('.remove-slot').show();
            }
        }).on('click', '.remove-slot', function(){
            const parent     = $(this).closest('.custom-uploads'),
                loop         = $(this).data('loop');
                
            var lastImageBox = $(parent).find('.image-box:last'),
                hiddenInput  = $('[name=slot-index-'+loop+']'),
                index        = parseInt(hiddenInput.val());

            lastImageBox.remove();
            hiddenInput.val(index-1);
            
            if ( index == 2 ) {
                $(this).hide();
            }
        });
    });
</script>
<?php
endif;
}
add_action( 'admin_head', 'additional_variation_image_css', 9999 );
function additional_variation_image_css() {
    global $pagenow, $typenow;

    if( in_array( $pagenow, array('post.php', 'post-new.php') ) && $typenow === 'product' ) :
    ?>
    <style>
        .custom-uploads .image-box,
        .custom-uploads .buttons-box {
            float:left;
            width:76px;
        }

        .custom-uploads .upload_image,
        .buttons-box p {
            margin-top:0;
            width:auto;
            float:none;
        }
        .custom-uploads a {
            margin-right:12px;
        }
        .add-slot {
            margin:6px 0;
        }
    </style>
    <?php
    endif;
}

/*get media in wc api*/

add_action('rest_api_init', function () {
    register_rest_route('custom-wc/v1', '/media', array(
        'methods' => 'POST',
        'callback' => 'upload_media'
    ));
});

function upload_media($request) {
   
    $params = $request->get_body();

    $request_data = json_decode($params, true);
    $data = json_decode($params);
   // return json_encode();

     $file_data = file_get_contents($data->body->file);

    if ($file_data === false) {
        // Error handling if file cannot be fetched
        return new WP_Error('file_fetch_error', 'Unable to fetch file from URL.', array('status' => 400));
    }

    // Generate a unique filename
    $filename = wp_unique_filename(wp_upload_dir()['path'], basename($data->body->file));

    $upload_dir = wp_upload_dir();
    $upload_path = $upload_dir['path'] . '/' . $filename;
    $saved_file = file_put_contents($upload_path, $file_data);

    // Save the file to the uploads directory
    $saved_file = file_put_contents(wp_upload_dir()['path'] . '/' . $filename, $file_data);

    if ($saved_file === false) {
        // Error handling if file cannot be saved
        return new WP_Error('file_save_error', 'Unable to save file to uploads directory.', array('status' => 500));
    }
    // Prepare attachment data
    $attachment = array(
        'guid'           => $upload_dir['url'] . '/' . $filename,
        'post_mime_type' => mime_content_type($upload_path),
        'post_title'     => preg_replace('/\.[^.]+$/', '', $filename),
        'post_content'   => '',
        'post_status'    => 'inherit'
    );

    // Insert attachment into the media library
    $attachment_id = wp_insert_attachment($attachment, $upload_path);

    // Generate metadata for the attachment
    //$attach_data = wp_generate_attachment_metadata($attachment_id, $upload_path);

    // Update metadata for the attachment
    wp_update_attachment_metadata($attachment_id, $attachment);

    // File saved successfully, return the filename
    $data_return['id'] = $attachment_id;
    return json_encode($data_return);
}


add_action('rest_api_init', function () {
    register_rest_route('custom-wc/v1', '/upload-variant-image', array(
        'methods' => 'POST',
        'callback' => 'upload_variant_image'
    ));
});

function upload_variant_image($request) {
   
    $params = $request->get_body();

    $data = json_decode($params);

    $variantId = $data->id;

    $variantImage = $data->images;

    $variation = wc_get_product( $variantId );
   
    // If there are attachment IDs, update the variation meta data
    if ( ! empty( $variantImage ) ) {
        $variation->update_meta_data( 'additional_img_ids', $variantImage );
        $variation->save(); // Save the variation data
    }
    
    return json_encode($variation);
}


function variation_image() {
    // Retrieve variation attributes from the AJAX request
    $color = isset($_POST['color']) ? sanitize_text_field($_POST['color']) : '';
    $size = isset($_POST['size']) ? sanitize_text_field($_POST['size']) : '';
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    // Initialize the array to store image URLs
    $image_urls = array();

    // Adjust attributes array based on whether size is provided or not
    if (!empty($color)) {
        $attributes = array('attribute_color' => $color);
    }
    if (!empty($size)) {
        $attributes['attribute_size'] = $size;
    }

    // Get the variation ID based on the attributes
    $variation_id = find_matching_variation_id($product_id, $attributes);
    $variation_object = wc_get_product($variation_id);
    
    // Get additional image IDs from meta data
    $attachment_ids = $variation_object->get_meta('additional_img_ids');
    // Get the main image ID
    $main_image_id = get_post_thumbnail_id($variation_id);
        
    // Add main image URL to the array
    $main_image_url = wp_get_attachment_thumb_url($main_image_id);
    if ($main_image_url) {
        $image_urls[] = $main_image_url;
    }
    // Loop through each image ID and add its URL to the array
    foreach ($attachment_ids as $index => $image_id) {
        $image_urls[] = wp_get_attachment_thumb_url($image_id);
    }

    // Return the image URLs as JSON response
    wp_send_json_success($image_urls);
}

add_action('wp_ajax_variation_image', 'variation_image');
add_action('wp_ajax_nopriv_variation_image', 'variation_image');

// Helper function to find matching variation ID based on attributes
function find_matching_variation_id($product_id, $attributes) {
    // Get product object
    $product = wc_get_product($product_id);

    // Get available variations
    $variations = $product->get_available_variations();

    // Loop through variations to find matching one
    foreach ($variations as $variation) {
        $match = true;

        // Loop through attributes to compare
        foreach ($attributes as $key => $value) {
            if ($variation['attributes'][$key] !== $value) {
                $match = false;
                break;
            }
        }

        // If all attributes match, return the variation ID
        if ($match) {
            return $variation['variation_id'];
        }
    }

    // No matching variation found
    return false;
}

// Callback function to handle API requests
function newproduct_api_callback() {
    
    $values  = get_option( 'custom_textarea_field2' );
    // Process API request here
    $data = array(
        'data' => $values,
        // Add your data here
    );

    // Return response
    wp_send_json_success( $data );
}

// Hook into WordPress to register the custom API endpoint
function register_newproduct_api_endpoint() {
    register_rest_route( 'custom-api/v1', '/new-products', array(
        'methods'  => 'GET',
        'callback' => 'newproduct_api_callback',
    ) );
}
add_action( 'rest_api_init', 'register_newproduct_api_endpoint' );



// After product inquiry cart empty
add_action('template_redirect', function () {
    if (is_page('thank-you')) { 
        WC()->cart->empty_cart();
    }
});















function enqueue_dynamic_menu_script() {
    wp_enqueue_script('dynamic-menu-script', get_template_directory_uri() . '/js/dynamic-menu.js', array('jquery'), null, true);

    // Fetch Categories and Products and Pass to JavaScript
    $categories = get_terms(array(
        'taxonomy' => 'product_cat', // WooCommerce category taxonomy
        'hide_empty' => true,
        'orderby'    => 'menu_order', // Order by menu order
        'order'      => 'ASC', // Sort in ascending order (assuming you've set the sequence using drag and drop)
        'posts_per_page'     => -1,// Limit to 5 categories
        'parent'     => 0,
        
    ));

    $menu_data = array();

    foreach ($categories as $category) {
        $products = get_posts(array(
            'post_type' => 'product',
            'posts_per_page' => -1,
            'tax_query' => array(
                array(
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $category->term_id,
                ),
            ),
        ));

        $menu_data[] = array(
            'id' =>   $category->term_id,
            'category_name' => $category->name,
            'category_link' => get_term_link($category),
            'products' => array_map(function ($product) {
                return array(
                    'name' => $product->post_title,
                    'link' => get_permalink($product),
                );
            }, $products),
        );
    }

    wp_localize_script('dynamic-menu-script', 'menuData', $menu_data);
}
add_action('wp_enqueue_scripts', 'enqueue_dynamic_menu_script');



// CUSTOM PRODUCT ID FIELD ADD IN ADMIN PANEL

// Add Custom ID Field in WooCommerce Product Edit Page
function add_custom_id_field_to_products() {
    add_meta_box(
        'custom_product_id', // Meta box ID
        'Custom Product ID', // Title
        'display_custom_id_field', // Callback function
        'product', // Post type
        'normal', // Context
        'high' // Priority
    );
}
add_action('add_meta_boxes', 'add_custom_id_field_to_products');

function display_custom_id_field($post) {
    $custom_id = get_post_meta($post->ID, '_custom_product_id', true);
    ?>
    <label for="custom_product_id">Product ID:</label>
    <input type="text" id="custom_product_id" name="custom_product_id" value="<?php echo esc_attr($custom_id); ?>" style="width:100%;" />
    <?php
}
// Save Custom Product ID
function save_custom_id_field($post_id) {
    if (isset($_POST['custom_product_id'])) {
        update_post_meta($post_id, '_custom_product_id', sanitize_text_field($_POST['custom_product_id']));
    }
}
add_action('save_post_product', 'save_custom_id_field');



// Add Custom ID Column in WooCommerce Product List
function add_custom_id_column($columns) {
    $columns['custom_product_id'] = 'Custom Product ID';
    return $columns;
}
add_filter('manage_edit-product_columns', 'add_custom_id_column');

// Display Custom ID Value in WooCommerce Product List
function display_custom_id_column($column, $post_id) {
    if ($column == 'custom_product_id') {
        $custom_id = get_post_meta($post_id, '_custom_product_id', true);
        echo !empty($custom_id) ? esc_html($custom_id) : '-';
    }
}
add_action('manage_product_posts_custom_column', 'display_custom_id_column', 10, 2);














// Add Long Description field in Product Category
function add_product_category_long_description_field($term) {
    $long_description = get_term_meta($term->term_id, 'long_description', true);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top"><label for="long_description"><?php _e('Long Description', 'woocommerce'); ?></label></th>
        <td>
            <?php 
            wp_editor($long_description, 'long_description', array(
                'textarea_name' => 'long_description',
                'media_buttons' => true,
                'textarea_rows' => 5,
                'quicktags' => true
            ));
            ?>
        </td>
    </tr>
    <?php
}
add_action('product_cat_edit_form_fields', 'add_product_category_long_description_field', 10, 2);

// Save Long Description field
function save_product_category_long_description_field($term_id) {
    if (isset($_POST['long_description'])) {
        update_term_meta($term_id, 'long_description', $_POST['long_description']);
    }
}
add_action('edited_product_cat', 'save_product_category_long_description_field', 10, 2);
$term_id = get_queried_object_id();
$long_description = get_term_meta($term_id, 'long_description', true);

if (!empty($long_description)) {
    echo '<div class="long-description">' . wpautop($long_description) . '</div>';
}
