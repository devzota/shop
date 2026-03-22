<?php
/**
 * Shop AJAX Handlers
 * Xử lý các AJAX requests cho frontend shop
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

class ShopAjax {
    
    public function __construct() {
         /* Cart actions */
        add_action('wp_ajax_add_to_cart', array($this, 'add_to_cart'));
        add_action('wp_ajax_nopriv_add_to_cart', array($this, 'add_to_cart'));

        add_action('wp_ajax_get_mini_cart', array($this, 'get_mini_cart'));
        add_action('wp_ajax_nopriv_get_mini_cart', array($this, 'get_mini_cart'));

        add_action('wp_ajax_remove_mini_cart_item', array($this, 'remove_mini_cart_item'));
        add_action('wp_ajax_nopriv_remove_mini_cart_item', array($this, 'remove_mini_cart_item'));
        
        add_action('wp_ajax_update_cart_quantity', array($this, 'update_cart_quantity'));
        add_action('wp_ajax_nopriv_update_cart_quantity', array($this, 'update_cart_quantity'));
        
        add_action('wp_ajax_remove_cart_item', array($this, 'remove_cart_item'));
        add_action('wp_ajax_nopriv_remove_cart_item', array($this, 'remove_cart_item'));
        
        add_action('wp_ajax_get_cart_count', array($this, 'get_cart_count'));
        add_action('wp_ajax_nopriv_get_cart_count', array($this, 'get_cart_count'));
        
         /* Checkout actions */
        add_action('wp_ajax_process_checkout', array($this, 'process_checkout'));
        add_action('wp_ajax_nopriv_process_checkout', array($this, 'process_checkout'));
        
         /* Wishlist actions */
        add_action('wp_ajax_add_to_wishlist', array($this, 'add_to_wishlist'));
        add_action('wp_ajax_remove_from_wishlist', array($this, 'remove_from_wishlist'));

        add_action('wp_ajax_shop_ajax_login', array($this, 'ajax_login'));
        add_action('wp_ajax_nopriv_shop_ajax_login', array($this, 'ajax_login'));

         /* Address actions */
        add_action('wp_ajax_get_wards_by_province', array($this, 'get_wards_by_province'));
        add_action('wp_ajax_nopriv_get_wards_by_province', array($this, 'get_wards_by_province'));
        
        add_action('wp_ajax_calculate_shipping_fee', array($this, 'calculate_shipping_fee'));
        add_action('wp_ajax_nopriv_calculate_shipping_fee', array($this, 'calculate_shipping_fee'));
        
        add_action('wp_ajax_validate_address', array($this, 'validate_address'));
        add_action('wp_ajax_nopriv_validate_address', array($this, 'validate_address'));

         /* Test functions */
        add_action('wp_ajax_test_sepay_connection', array($this, 'test_sepay_connection'));
        add_action('wp_ajax_send_test_email', array($this, 'send_test_email'));


        add_action('wp_ajax_quick_view_product', array($this, 'handle_quick_view_product'));
        add_action('wp_ajax_nopriv_quick_view_product', array($this, 'handle_quick_view_product'));

        add_action('wp_ajax_load_more_products', array($this, 'handle_load_more_products'));
        add_action('wp_ajax_nopriv_load_more_products', array($this, 'handle_load_more_products'));
        add_action('wp_ajax_sort_products', array($this, 'handle_sort_products'));
        add_action('wp_ajax_nopriv_sort_products', array($this, 'handle_sort_products'));

        add_action('wp_ajax_buy_now', array($this, 'buy_now'));
        add_action('wp_ajax_nopriv_buy_now', array($this, 'buy_now'));

        /** Brand filter actions */
        add_action('wp_ajax_ztteam_filter_by_brand', array($this, 'ztteam_filter_by_brand'));
        add_action('wp_ajax_nopriv_ztteam_filter_by_brand', array($this, 'ztteam_filter_by_brand'));

        add_action('wp_ajax_ztteam_search_load_more', array($this, 'ztteam_search_load_more'));
        add_action('wp_ajax_nopriv_ztteam_search_load_more', array($this, 'ztteam_search_load_more'));

        add_action('wp_ajax_ztteam_filter_products', array($this, 'handle_filter_products'));
        add_action('wp_ajax_nopriv_ztteam_filter_products', array($this, 'handle_filter_products'));
    }
    
    public function ztteam_search_load_more() {
        check_ajax_referer('shop_nonce', 'nonce');

        $ztteam_search   = sanitize_text_field($_POST['search'] ?? '');
        $ztteam_paged    = absint($_POST['paged'] ?? 1);
        $ztteam_sort_key = sanitize_text_field($_POST['sort'] ?? 'relevance');

        $ztteam_sort_map = array(
            'relevance'  => array('orderby' => 'relevance',      'order' => 'DESC'),
            'date-desc'  => array('orderby' => 'date',           'order' => 'DESC'),
            'price-asc'  => array('orderby' => 'meta_value_num', 'order' => 'ASC',  'meta_key' => '_price'),
            'price-desc' => array('orderby' => 'meta_value_num', 'order' => 'DESC', 'meta_key' => '_price'),
            'title-asc'  => array('orderby' => 'title',          'order' => 'ASC'),
        );

        $ztteam_sort_args = $ztteam_sort_map[$ztteam_sort_key] ?? $ztteam_sort_map['relevance'];

        $ztteam_query = new WP_Query(array_merge(array(
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 12,
            'paged'          => $ztteam_paged,
            's'              => $ztteam_search,
        ), $ztteam_sort_args));

        ob_start();
        if ($ztteam_query->have_posts()) {
            while ($ztteam_query->have_posts()) {
                $ztteam_query->the_post();
                get_template_part(
                    'shop/templates/parts/product-card',
                    null,
                    array('product_id' => get_the_ID())
                );
            }
        } else {
            echo '<div class="flex flex-col items-center justify-center py-16 text-gray-400 col-span-full">
                    <i class="mb-4 text-5xl fa-solid fa-box-open"></i>
                    <p class="text-base font-medium">Không tìm thấy sản phẩm nào</p>
                  </div>';
        }
        wp_reset_postdata();

        wp_send_json_success(array(
            'html'      => ob_get_clean(),
            'max_pages' => $ztteam_query->max_num_pages,
            'count'     => $ztteam_query->found_posts,
        ));
    }
    /**
     * AJAX handler for filter products
     */
    public function handle_filter_products() {
        header('Content-Type: application/json');

        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_send_json_error('Security check failed');
        }

        $ztteam_search    = sanitize_text_field($_POST['search']    ?? '');
        $ztteam_cat       = intval($_POST['cat']                    ?? 0);
        $ztteam_brand     = sanitize_text_field($_POST['brand']     ?? '');
        $ztteam_min_price = sanitize_text_field($_POST['min_price'] ?? '');
        $ztteam_max_price = sanitize_text_field($_POST['max_price'] ?? '');
        $ztteam_sort      = sanitize_text_field($_POST['sort']      ?? 'date-desc');
        $ztteam_view_mode = sanitize_text_field($_POST['view_mode'] ?? 'grid');
        $ztteam_taxonomy  = sanitize_text_field($_POST['taxonomy']  ?? '');
        $ztteam_term_id   = intval($_POST['term_id']                ?? 0);

        $args = array(
            'post_type'   => 'product',
            'post_status' => 'publish',
            'paged'       => 1,
        );

        /** Search */
        if (!empty($ztteam_search)) {
            $args['s'] = $ztteam_search;
        }

        /** Tax query */
        $ztteam_tax_query = array();

        if ($ztteam_cat > 0) {
            $ztteam_tax_query[] = array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $ztteam_cat,
            );
        } elseif (!empty($ztteam_taxonomy) && $ztteam_term_id > 0) {
            $ztteam_tax_query[] = array(
                'taxonomy' => $ztteam_taxonomy,
                'field'    => 'term_id',
                'terms'    => $ztteam_term_id,
            );
        }

        if (!empty($ztteam_brand)) {
            $ztteam_tax_query[] = array(
                'taxonomy' => 'ztteam_product_brand',
                'field'    => 'slug',
                'terms'    => $ztteam_brand,
            );
        }

        if (!empty($ztteam_tax_query)) {
            $ztteam_tax_query['relation'] = 'AND';
            $args['tax_query'] = $ztteam_tax_query;
        }

        /** Price range */
        if (!empty($ztteam_min_price) || !empty($ztteam_max_price)) {
            $ztteam_meta_query = array();

            if (!empty($ztteam_min_price) && !empty($ztteam_max_price) && $ztteam_max_price !== '0') {
                $ztteam_meta_query[] = array(
                    'key'     => '_price',
                    'value'   => array(intval($ztteam_min_price), intval($ztteam_max_price)),
                    'type'    => 'NUMERIC',
                    'compare' => 'BETWEEN',
                );
            } elseif (!empty($ztteam_min_price) && ($ztteam_max_price === '0' || empty($ztteam_max_price))) {
                $ztteam_meta_query[] = array(
                    'key'     => '_price',
                    'value'   => intval($ztteam_min_price),
                    'type'    => 'NUMERIC',
                    'compare' => '>=',
                );
            }

            if (!empty($ztteam_meta_query)) {
                $args['meta_query'] = $ztteam_meta_query;
            }
        }

        /** Sort */
        switch ($ztteam_sort) {
            case 'date-asc':
                $args['orderby'] = 'date';
                $args['order']   = 'ASC';
                break;
            case 'price-asc':
                $args['meta_key'] = '_price';
                $args['orderby']  = 'meta_value_num';
                $args['order']    = 'ASC';
                break;
            case 'price-desc':
                $args['meta_key'] = '_price';
                $args['orderby']  = 'meta_value_num';
                $args['order']    = 'DESC';
                break;
            case 'title-asc':
                $args['orderby'] = 'title';
                $args['order']   = 'ASC';
                break;
            case 'title-desc':
                $args['orderby'] = 'title';
                $args['order']   = 'DESC';
                break;
            case 'date-desc':
            default:
                $args['orderby'] = 'date';
                $args['order']   = 'DESC';
                break;
        }

        $products_query = new WP_Query($args);

        if ($products_query->have_posts()) {
            /** Xác định template theo view mode */
            $ztteam_template_map = array(
                'grid'    => 'shop/templates/parts/product-card',
                'list'    => 'shop/templates/parts/product-card-list',
                'compact' => 'shop/templates/parts/product-card-compact',
            );
            $ztteam_template = isset($ztteam_template_map[$ztteam_view_mode])
                ? $ztteam_template_map[$ztteam_view_mode]
                : $ztteam_template_map['grid'];

            ob_start();

            while ($products_query->have_posts()) {
                $products_query->the_post();
                get_template_part($ztteam_template, null, array('product_id' => get_the_ID()));
            }

            $html = ob_get_clean();
            wp_reset_postdata();

            wp_send_json_success(array(
                'html'        => $html,
                'count'       => $products_query->post_count,
                'found_posts' => $products_query->found_posts,
                'max_pages'   => $products_query->max_num_pages,
            ));
        } else {
            wp_reset_postdata();
            wp_send_json_error('No products found');
        }
    }

    /**
     * Buy now - Add to cart and redirect to checkout
     */
    public function buy_now() {
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']) ?: 1;
        $variations_json = isset($_POST['variations']) ? stripslashes($_POST['variations']) : '{}';
        $variations = json_decode($variations_json, true) ?: array();
        
        if (!$product_id || get_post_type($product_id) !== 'product') {
            wp_send_json_error(array('message' => 'Invalid product'));
        }
        
        if (shop_is_variable_product($product_id)) {
            $required_attributes = shop_get_product_attributes($product_id);
            foreach ($required_attributes as $attribute) {
                if (!isset($variations[$attribute])) {
                    wp_send_json_error(array('message' => 'Vui lòng chọn đầy đủ thuộc tính sản phẩm'));
                }
            }
        }
        
        $variation_price = shop_is_variable_product($product_id) && !empty($variations)
            ? shop_calculate_variation_price($product_id, $variations)
            : shop_get_product_price($product_id);
        
        $available_stock = shop_get_variation_stock($product_id, $variations);
        
        if ($available_stock <= 0) {
            wp_send_json_error(array('message' => 'Sản phẩm đã hết hàng'));
        }
        
        if ($quantity > $available_stock) {
            wp_send_json_error(array('message' => 'Không đủ số lượng trong kho'));
        }
        
        if (!session_id()) {
            session_start();
        }
        
        $_SESSION['shop_cart'] = array();
        
        $cart_item_id = $this->generate_cart_item_id($product_id, $variations);
        
        $variation_text = '';
        if (!empty($variations)) {
            $variation_parts = array();
            $labels = array(
                'color' => 'Màu',
                'size' => 'Kích thước', 
                'material' => 'Chất liệu',
                'storage' => 'Dung lượng',
                'ram' => 'RAM',
                'quantity' => 'Gói'
            );
            
            foreach ($variations as $attr => $data) {
                $label = isset($labels[$attr]) ? $labels[$attr] : ucfirst($attr);
                $variation_parts[] = $label . ': ' . $data['name'];
            }
            $variation_text = implode(', ', $variation_parts);
        }
        
        $_SESSION['shop_cart'][$cart_item_id] = array(
            'product_id' => $product_id,
            'quantity' => $quantity,
            'variations' => $variations,
            'variation_text' => $variation_text,
            'variation_price' => $variation_price,
            'added_time' => time(),
        );
        
        wp_send_json_success(array(
            'message' => 'Redirecting to checkout...',
            'redirect_url' => home_url('/checkout/'),
            'cart_count' => $quantity
        ));
    }
    /**
     * Add product to cart
     */
    /**
     * Add product to cart with variation support
     */
    public function add_to_cart() {
        /* Verify nonce */
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']) ?: 1;
        $variations_json = isset($_POST['variations']) ? stripslashes($_POST['variations']) : '{}';
        $variations = json_decode($variations_json, true) ?: array();
        
        /* Validate product */
        if (!$product_id || get_post_type($product_id) !== 'product') {
            wp_send_json_error(array('message' => 'Invalid product'));
        }
        
        /* Check if product is variable and variations are required */
        if (shop_is_variable_product($product_id)) {
            $required_attributes = shop_get_product_attributes($product_id);
            
            /* Validate all required variations are selected */
            foreach ($required_attributes as $attribute) {
                if (!isset($variations[$attribute])) {
                    wp_send_json_error(array('message' => 'Vui lòng chọn đầy đủ thuộc tính sản phẩm'));
                }
            }
        }
        
        /* Calculate variation price */
        $base_price = shop_get_product_price($product_id);
        $variation_price = $base_price;
        
        if (!empty($variations)) {
            $variation_price = shop_calculate_variation_price($product_id, $variations);
        }
        
        /* Check stock (with variation support) */
        $available_stock = shop_get_variation_stock($product_id, $variations);
        
        if ($available_stock <= 0) {
            wp_send_json_error(array('message' => 'Sản phẩm đã hết hàng'));
        }
        
        if ($quantity > $available_stock) {
            wp_send_json_error(array('message' => 'Không đủ số lượng trong kho. Chỉ còn ' . $available_stock . ' sản phẩm'));
        }
        
        /* Initialize cart */
        if (!isset($_SESSION['shop_cart'])) {
            $_SESSION['shop_cart'] = array();
        }
        
        /* Generate unique cart item ID based on product + variations */
        $cart_item_id = $this->generate_cart_item_id($product_id, $variations);
        
        /* Prepare variation display text */
        $variation_text = '';
        if (!empty($variations)) {
            $variation_parts = array();
            $labels = array(
                'color' => 'Màu',
                'size' => 'Kích thước',
                'material' => 'Chất liệu',
                'storage' => 'Dung lượng',
                'ram' => 'RAM',
                'quantity' => 'Gói'
            );
            
            foreach ($variations as $attr => $data) {
                $label = isset($labels[$attr]) ? $labels[$attr] : ucfirst($attr);
                $variation_parts[] = $label . ': ' . $data['name'];
            }
            $variation_text = implode(', ', $variation_parts);
        }
        
        /* Add or update cart item */
        if (isset($_SESSION['shop_cart'][$cart_item_id])) {
            /* Update quantity if item exists */
            $_SESSION['shop_cart'][$cart_item_id]['quantity'] += $quantity;
            
            /* Validate updated quantity against stock */
            if ($_SESSION['shop_cart'][$cart_item_id]['quantity'] > $available_stock) {
                $_SESSION['shop_cart'][$cart_item_id]['quantity'] = $available_stock;
                wp_send_json_error(array(
                    'message' => 'Đã thêm tối đa ' . $available_stock . ' sản phẩm vào giỏ'
                ));
            }
        } else {
            /* Add new cart item with variation data */
            $_SESSION['shop_cart'][$cart_item_id] = array(
                'product_id' => $product_id,
                'quantity' => $quantity,
                'variations' => $variations,
                'variation_text' => $variation_text,
                'variation_price' => $variation_price,
                'added_time' => time(),
            );
        }
        
        /* Calculate cart count */
        $cart_count = array_sum(array_column($_SESSION['shop_cart'], 'quantity'));
        
        wp_send_json_success(array(
            'message' => 'Đã thêm sản phẩm vào giỏ hàng',
            'cart_count' => $cart_count,
            'cart_item' => array(
                'id' => $cart_item_id,
                'product_id' => $product_id,
                'variations' => $variation_text,
                'price' => $variation_price
            )
        ));
    }

    /**
     * Generate unique cart item ID based on product and variations
     */
    private function generate_cart_item_id($product_id, $variations = array()) {
        if (empty($variations)) {
            return $product_id;
        }
        
        /* Sort variations by key for consistency */
        ksort($variations);
        
        /* Create unique hash from variations */
        $variation_key = '';
        foreach ($variations as $attr => $data) {
            $variation_key .= $attr . '_' . $data['index'] . '_';
        }
        
        return $product_id . '_' . md5($variation_key);
    }
    
    /**
     * Update cart item quantity
     */
    public function update_cart_quantity() {
        /* Verify nonce */
        if (!wp_verify_nonce($_POST['nonce'], 'shop_cart_nonce')) {
            wp_send_json_error(array('message' => 'Security check failed'));
        }
        
        $item_id = sanitize_text_field($_POST['item_id']);
        $quantity = intval($_POST['quantity']);
        
        if (!isset($_SESSION['shop_cart'][$item_id])) {
            wp_send_json_error(array('message' => 'Item not found in cart'));
        }
        
        /* Get product and variation info */
        $cart_item = $_SESSION['shop_cart'][$item_id];
        $product_id = $cart_item['product_id'];
        $variations = $cart_item['variations'] ?? array();
        
        /* Check stock with variations */
        $available_stock = shop_get_variation_stock($product_id, $variations);
        
        if ($quantity > $available_stock) {
            wp_send_json_error(array('message' => 'Không đủ hàng trong kho'));
        }
        
        /* Update quantity */
        $_SESSION['shop_cart'][$item_id]['quantity'] = $quantity;
        
        /* Get price (with variation if applicable) */
        $item_price = isset($cart_item['variation_price']) 
            ? $cart_item['variation_price'] 
            : shop_get_product_price($product_id);
        
        /* Calculate totals */
        $item_total = $item_price * $quantity;
        $cart_total = 0;
        
        foreach ($_SESSION['shop_cart'] as $item) {
            $price = isset($item['variation_price']) 
                ? $item['variation_price'] 
                : shop_get_product_price($item['product_id']);
            $cart_total += $price * $item['quantity'];
        }
        
        wp_send_json_success(array(
            'item_total' => shop_format_price($item_total),
            'cart_total' => $cart_total,
            'cart_count' => array_sum(array_column($_SESSION['shop_cart'], 'quantity'))
        ));
    }
    
    /**
     * Remove item from cart
     */
    public function remove_cart_item() {
        if (!wp_verify_nonce($_POST['nonce'], 'shop_cart_nonce')) {
            wp_die('Security check failed');
        }
        
        $item_id = sanitize_text_field($_POST['item_id']);
        
        if (!session_id()) {
            session_start();
        }
        
        if (!isset($_SESSION['shop_cart'][$item_id])) {
            wp_send_json_error(array('message' => 'Item not found in cart'));
        }
        
         /* Remove item */
        unset($_SESSION['shop_cart'][$item_id]);
        
         /* Calculate new total */
        $cart_total = 0;
        foreach ($_SESSION['shop_cart'] as $item) {
            $price = shop_get_product_price($item['product_id']);
            $cart_total += $price * $item['quantity'];
        }
        
        $cart_count = array_sum(array_column($_SESSION['shop_cart'], 'quantity'));
        
        wp_send_json_success(array(
            'cart_total' => $cart_total,
            'cart_count' => $cart_count,
        ));
    }
    
    /**
     * Get cart count
     */
    public function get_cart_count() {
        if (!session_id()) {
            session_start();
        }
        
        $cart_count = 0;
        if (isset($_SESSION['shop_cart'])) {
            $cart_count = array_sum(array_column($_SESSION['shop_cart'], 'quantity'));
        }
        
        wp_send_json_success(array('cart_count' => $cart_count));
    }
    
    /**
     * Process checkout
     */
    public function process_checkout() {
        if (!wp_verify_nonce($_POST['nonce'], 'shop_checkout_nonce')) {
            wp_die('Security check failed');
        }
        
        $is_logged_in = is_user_logged_in();
        $customer_id = $is_logged_in ? get_current_user_id() : 0;
        if (!session_id()) {
            session_start();
        }
        
         /* Check cart */
        if (empty($_SESSION['shop_cart'])) {
            wp_send_json_error(array('message' => 'Your cart is empty'));
        }
        
         /* Sanitize form data */
        $order_data = array(
            'first_name' => sanitize_text_field($_POST['first_name']),
            'last_name' => sanitize_text_field($_POST['last_name']),
            'email' => sanitize_email($_POST['email']),
            'phone' => sanitize_text_field($_POST['phone']),
            'address_1' => sanitize_text_field($_POST['address_1']),
            'address_2' => sanitize_text_field($_POST['address_2']),
            'province_id' => sanitize_text_field($_POST['province_id']),
            'ward_id' => sanitize_text_field($_POST['ward_id']),
            'payment_method' => sanitize_text_field($_POST['payment_method']),
            'order_notes' => sanitize_textarea_field($_POST['order_notes']),
        );

         /* Handle customer account */
        if (!$is_logged_in) {
            $customer_id = $this->handle_guest_customer($order_data);
            if (is_wp_error($customer_id)) {
                wp_send_json_error(array('message' => $customer_id->get_error_message()));
            }
        } else {
            $customer_id = get_current_user_id();
             /* Update user meta with new info */
            update_user_meta($customer_id, 'first_name', $order_data['first_name']);
            update_user_meta($customer_id, 'last_name', $order_data['last_name']);
            update_user_meta($customer_id, 'phone', $order_data['phone']);
        }

        $order_data['customer_id'] = $customer_id;
        
         /* Validate required fields */
        $required_fields = array('first_name', 'last_name', 'email', 'phone', 'address_1', 'province_id', 'ward_id');
        foreach ($required_fields as $field) {
            if (empty($order_data[$field])) {
                wp_send_json_error(array('message' => 'Please fill in all required fields'));
            }
        }
        
        /** Calculate totals */
        $cart_total = 0;
        foreach ($_SESSION['shop_cart'] as $item) {
            /** Use variation price if available */
            $price = isset($item['variation_price'])
                ? $item['variation_price']
                : shop_get_product_price($item['product_id']);
            $cart_total += $price * $item['quantity'];
        }

        /** Tính thuế từ settings */
        $tax_amount = 0;
        if (shop_get_setting('tax_enabled', 1)) {
            $tax_rate   = shop_get_setting('tax_rate', 10);
            $tax_amount = $cart_total * ($tax_rate / 100);
        }

        $shipping_fee = floatval($_POST['shipping_fee']) ?: 0;
        $cod_fee      = ($order_data['payment_method'] === 'cod') ? shop_get_setting('cod_fee', 50000) : 0;
        $final_total  = $cart_total + $tax_amount + $shipping_fee + $cod_fee;
        
         /* Generate order number */
        $order_number = shop_get_setting('order_prefix', 'DH-') . date('Ymd') . '-' . wp_rand(1000, 9999);
        
         /* Create order in database */
        global $wpdb;
        
        $shipping_address = json_encode(array(
            'first_name' => $order_data['first_name'],
            'last_name' => $order_data['last_name'],
            'address_1' => $order_data['address_1'],
            'address_2' => $order_data['address_2'],
            'city' => $order_data['province_id'],
            'state' => $order_data['ward_id'],
            'phone' => $order_data['phone'],
        ));
        
        $billing_address = $shipping_address;  /* Same as shipping for now */
        
        $order_id = $wpdb->insert(
            $wpdb->prefix . 'shop_orders',
            array(
                'customer_id' => $order_data['customer_id'],
                'order_number' => $order_number,
                'status' => 'pending',
                'total' => $final_total,
                'payment_method' => $order_data['payment_method'],
                'payment_status' => 'pending',
                'shipping_address' => $shipping_address,
                'billing_address' => $billing_address,
                'order_notes' => $order_data['order_notes'],
                'created_at' => current_time('mysql'),
            ),
            array('%d', '%s', '%s', '%f', '%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        if (!$order_id) {
            wp_send_json_error(array('message' => 'Failed to create order'));
        }
        
        $order_id = $wpdb->insert_id;
        
         /* Add order items */
        foreach ($_SESSION['shop_cart'] as $item) {
        $product = get_post($item['product_id']);
        
        /* Use variation price if available */
        $price = isset($item['variation_price']) 
            ? $item['variation_price'] 
            : shop_get_product_price($item['product_id']);
        $item_total = $price * $item['quantity'];
        
        /* Build product name with variations */
        $product_name = $product->post_title;
        if (!empty($item['variation_text'])) {
            $product_name .= ' - ' . $item['variation_text'];
        }
        
        /* Build product data including variations */
        $product_data = array(
            'sku' => !empty($item['variations']) 
                ? shop_generate_variation_sku($item['product_id'], $item['variations'])
                : shop_get_product_sku($item['product_id']),
        );
        
        /* Add variation details to product data */
        if (!empty($item['variations'])) {
            $product_data['variations'] = $item['variations'];
            $product_data['variation_text'] = $item['variation_text'];
        }
        
        $wpdb->insert(
            $wpdb->prefix . 'shop_order_items',
            array(
                'order_id' => $order_id,
                'product_id' => $item['product_id'],
                'product_name' => $product_name,
                'quantity' => $item['quantity'],
                'price' => $price,
                'total' => $item_total,
                'product_data' => json_encode($product_data),
            ),
            array('%d', '%d', '%s', '%d', '%f', '%f', '%s')
        );
            
             /* Update stock if managed */
           if (shop_is_managing_stock($item['product_id'])) {
            /* Get stock based on variations if applicable */
            $variations = isset($item['variations']) ? $item['variations'] : array();
            $current_stock = shop_get_variation_stock($item['product_id'], $variations);
            $new_stock = $current_stock - $item['quantity'];
            
            /* For now, update main product stock */
            /* TODO: Update variation-specific stock if needed */
            update_post_meta($item['product_id'], '_stock', max(0, $new_stock));
            
            /* Update stock status if out of stock */
            if ($new_stock <= 0) {
                update_post_meta($item['product_id'], '_stock_status', 'outofstock');
            }
        }
        }
        
        /** Process payment */
        $redirect_url = home_url('/order-success/') . '?order=' . $order_number;

        /** Gửi email xác nhận đơn hàng */
        shop_send_order_email($order_id, 'order_confirmation');

        unset($_SESSION['shop_cart']);

        if ($order_data['payment_method'] === 'sepay') {
            /** Create SePay payment */
            wp_send_json_success(array(
                'message'        => 'Order created successfully',
                'order_id'       => $order_id,
                'order_number'   => $order_number,
                'payment_method' => 'sepay',
                'amount'         => $final_total,
                'redirect_url'   => 'sepay_payment',
            ));
        } else {
            /** COD - order is placed successfully */
            $redirect_url = home_url('/order-success/') . '?order=' . $order_number;
            wp_send_json_success(array(
                'message'      => 'Order placed successfully',
                'order_id'     => $order_id,
                'order_number' => $order_number,
                'redirect_url' => $redirect_url,
            ));
        }
    }
    /**
     * Handle guest customer - create or update user
     */
    private function handle_guest_customer($order_data) {
        $email = $order_data['email'];
        
         /* Check if user already exists */
        $existing_user = get_user_by('email', $email);
        
        if ($existing_user) {
             /* User exists, update their info */
            $user_id = $existing_user->ID;
            
             /* Update user meta */
            update_user_meta($user_id, 'first_name', $order_data['first_name']);
            update_user_meta($user_id, 'last_name', $order_data['last_name']);
            update_user_meta($user_id, 'phone', $order_data['phone']);
            
             /* Update display name if empty */
            if (empty($existing_user->display_name) || $existing_user->display_name === $existing_user->user_login) {
                wp_update_user(array(
                    'ID' => $user_id,
                    'display_name' => $order_data['first_name'] . ' ' . $order_data['last_name'],
                    'first_name' => $order_data['first_name'],
                    'last_name' => $order_data['last_name'],
                ));
            }
            
            return $user_id;
        } else {
             /* Create new user */
            $username = $this->generate_username($order_data['first_name'], $order_data['last_name'], $email);
            $password = wp_generate_password(12, false);
            
            $user_data = array(
                'user_login' => $username,
                'user_email' => $email,
                'user_pass' => $password,
                'first_name' => $order_data['first_name'],
                'last_name' => $order_data['last_name'],
                'display_name' => $order_data['first_name'] . ' ' . $order_data['last_name'],
                'role' => 'shop_customer',
            );
            
            $user_id = wp_insert_user($user_data);
            
            if (is_wp_error($user_id)) {
                return $user_id;
            }
            
             /* Add phone number */
            update_user_meta($user_id, 'phone', $order_data['phone']);
            
             /* Send welcome email with login details */
            $this->send_welcome_email($user_id, $password, $order_data);
            
            return $user_id;
        }
    }

    /**
     * Generate unique username
     */
    private function generate_username($first_name, $last_name, $email) {
         /* Try first name + last name */
        $base_username = sanitize_user(strtolower($first_name . $last_name), true);
        
         /* If empty, use email prefix */
        if (empty($base_username)) {
            $email_parts = explode('@', $email);
            $base_username = sanitize_user($email_parts[0], true);
        }
        
         /* Ensure uniqueness */
        $username = $base_username;
        $counter = 1;
        
        while (username_exists($username)) {
            $username = $base_username . $counter;
            $counter++;
        }
        
        return $username;
    }

    /**
     * Send welcome email to new customer
     */
    private function send_welcome_email($user_id, $password, $order_data) {
        /** Kiểm tra email notification có được bật không */
        if (!shop_get_setting('order_email_enabled', 1)) {
            return;
        }

        $user      = get_user_by('ID', $user_id);
        $site_name = get_bloginfo('name');
        $login_url = home_url('/?shop_dashboard=1');

        /** Lấy template từ settings */
        $template = shop_get_setting('email_welcome', '');

        if (empty($template)) {
            return;
        }

        /** Replace variables */
        $variables = array(
            '{customer_name}'  => $order_data['first_name'],
            '{customer_email}' => $user->user_email,
            '{username}'       => $user->user_login,
            '{password}'       => $password,
            '{login_url}'      => $login_url,
            '{shop_name}'      => $site_name,
            '{shop_url}'       => home_url(),
        );

        $subject = sprintf('[%s] Chào mừng! Tài khoản của bạn đã được tạo', $site_name);
        $message = str_replace(array_keys($variables), array_values($variables), $template);
        $headers = array('Content-Type: text/plain; charset=UTF-8');

        wp_mail($user->user_email, $subject, $message, $headers);
    }

    /**
     * Add to wishlist
     */
    public function add_to_wishlist() {
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Vui lòng đăng nhập để thêm vào danh sách yêu thích'));
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $product_id = intval($_POST['product_id']);
        $user_id = get_current_user_id();
        
        if (!$product_id || get_post_type($product_id) !== 'product') {
            wp_send_json_error(array('message' => 'Invalid product'));
        }
        
         /* Get current wishlist */
        $wishlist = get_user_meta($user_id, 'shop_wishlist', true) ?: array();
        
         /* Add to wishlist if not already there */
        if (!in_array($product_id, $wishlist)) {
            $wishlist[] = $product_id;
            update_user_meta($user_id, 'shop_wishlist', $wishlist);
        }
        
        wp_send_json_success(array(
            'message' => 'Đã thêm vào danh sách yêu thích',
            'wishlist_count' => count($wishlist),
        ));
    }
    
    /**
     * Remove from wishlist
     */
    public function remove_from_wishlist() {
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Please login first'));
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $product_id = intval($_POST['product_id']);
        $user_id = get_current_user_id();
        
         /* Get current wishlist */
        $wishlist = get_user_meta($user_id, 'shop_wishlist', true) ?: array();
        
         /* Remove from wishlist */
        $wishlist = array_diff($wishlist, array($product_id));
        update_user_meta($user_id, 'shop_wishlist', array_values($wishlist));
        
        wp_send_json_success(array(
            'message' => 'Removed from wishlist',
            'wishlist_count' => count($wishlist),
        ));
    }
    /**
 * Get mini cart data with variation support
 */
public function get_mini_cart() {
    if (!session_id() && !headers_sent()) {
        session_start();
    }
    
    $cart_items = $_SESSION['shop_cart'] ?? array();
    $cart_data = array(
        'items' => array(),
        'count' => 0,
        'total' => 0,
        'total_formatted' => shop_format_price(0)
    );
    
    if (!empty($cart_items)) {
        $total = 0;
        $count = 0;
        
        foreach ($cart_items as $item_key => $item) {
            $product = get_post($item['product_id']);
            if (!$product) continue;
            
             /* Use variation price if available */
            $price = isset($item['variation_price']) 
                ? $item['variation_price'] 
                : shop_get_product_price($item['product_id']);
            
            $item_total = $price * $item['quantity'];
            $total += $item_total;
            $count += $item['quantity'];
            
             /* Build item data with variation info */
            $item_data = array(
                'key' => $item_key,
                'product_id' => $item['product_id'],
                'name' => $product->post_title,
                'quantity' => $item['quantity'],
                'price' => $price,
                'price_formatted' => shop_format_price($price),
                'total' => $item_total,
                'total_formatted' => shop_format_price($item_total),
                'image' => get_the_post_thumbnail_url($item['product_id'], 'thumbnail'),
                'url' => get_permalink($item['product_id'])
            );
            
             /* Add variation info if exists */
            if (!empty($item['variation_text'])) {
                $item_data['variation_text'] = $item['variation_text'];
                $item_data['has_variations'] = true;
            } else {
                $item_data['has_variations'] = false;
            }
            
             /* Add variation details for display */
            if (!empty($item['variations'])) {
                $item_data['variations'] = $item['variations'];
                
                 /* Generate SKU with variations */
                $item_data['sku'] = shop_generate_variation_sku($item['product_id'], $item['variations']);
            } else {
                $item_data['sku'] = shop_get_product_sku($item['product_id']);
            }
            
            $cart_data['items'][] = $item_data;
        }
        
        $cart_data['count'] = $count;
        $cart_data['total'] = $total;
        $cart_data['total_formatted'] = shop_format_price($total);
    }
    
    wp_send_json_success($cart_data);
}
/**
 * Remove item from mini cart
 */
public function remove_mini_cart_item() {
     /* Verify nonce */
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_send_json_error(array('message' => 'Security check failed'));
    }
    
    if (!session_id()) {
        session_start();
    }
    
    $item_id = sanitize_text_field($_POST['item_id']);
    
    if (!isset($_SESSION['shop_cart'][$item_id])) {
        wp_send_json_error(array('message' => 'Item not found'));
    }
    
     /* Remove item */
    unset($_SESSION['shop_cart'][$item_id]);
    
     /* Get updated mini cart data */
    $this->get_mini_cart_data_response();
}

/**
 * Helper to return mini cart data
 */
private function get_mini_cart_data_response() {
    $cart_items = $_SESSION['shop_cart'] ?? array();
    $cart_count = 0;
    $cart_total = 0;
    
    foreach ($cart_items as $item) {
        $cart_count += $item['quantity'];
        $price = isset($item['variation_price']) 
            ? $item['variation_price'] 
            : shop_get_product_price($item['product_id']);
        $cart_total += $price * $item['quantity'];
    }
    
    wp_send_json_success(array(
        'cart_count' => $cart_count,
        'cart_total' => $cart_total,
        'cart_total_formatted' => shop_format_price($cart_total),
        'is_empty' => empty($cart_items)
    ));
}
/**
 * AJAX Login handler
 */
public function ajax_login() {
    if (!wp_verify_nonce($_POST['login_nonce'], 'shop_login_ajax')) {
        wp_send_json_error(array('message' => 'Security check failed'));
    }
    
    $username = sanitize_text_field($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    if (empty($username) || empty($password)) {
        wp_send_json_error(array('message' => 'Please fill in all fields'));
    }
    
    $user = wp_authenticate($username, $password);
    
    if (is_wp_error($user)) {
        wp_send_json_error(array('message' => $user->get_error_message()));
    }
    

    wp_set_current_user($user->ID);
    wp_set_auth_cookie($user->ID, $remember);
    
    if (current_user_can('manage_options')) {
        $redirect_url = home_url('/?shop_dashboard=1&module=admin');
    } else {
        $redirect_url = home_url('/?shop_dashboard=1&module=customer');
    }
    
    wp_send_json_success(array(
        'message' => 'Login successful',
        'redirect_url' => $redirect_url,
        'user_role' => current_user_can('manage_options') ? 'admin' : 'customer'
    ));
}
/**
 * Get wards by province
 */
public function get_wards_by_province() {
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
    $province_code = sanitize_text_field($_POST['province_id']);
    
    if (empty($province_code)) {
        wp_send_json_error(array('message' => 'Province code is required'));
    }
    
    $wards = shop_get_wards_by_province($province_code);
    
    wp_send_json_success(array(
        'wards' => $wards,
        'count' => count($wards)
    ));
}

/**
 * Calculate shipping fee
 */
public function calculate_shipping_fee() {
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }

    $province_code = sanitize_text_field($_POST['province_id']);
    $ward_code     = sanitize_text_field($_POST['ward_id']);
    $cart_total    = floatval($_POST['cart_total'] ?? 0);

    if (empty($province_code)) {
        wp_send_json_error(array('message' => 'Province code is required'));
    }

    $shipping_fee = shop_calculate_shipping_fee($province_code, $ward_code, $cart_total);
    $province     = shop_get_province_by_code($province_code);

    wp_send_json_success(array(
        'shipping_fee'     => $shipping_fee,
        'formatted_fee'    => shop_format_price($shipping_fee),
        'province_name'    => $province['name'] ?? '',
        'is_free_shipping' => ($shipping_fee === 0),
        'free_threshold'   => shop_get_setting('free_shipping_threshold', 0),
    ));
}

/**
 * Validate address
 */
public function validate_address() {
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
    $address_data = array(
        'province_id' => sanitize_text_field($_POST['province_id']),
        'ward_id' => sanitize_text_field($_POST['ward_id']),
        'address_1' => sanitize_text_field($_POST['address_1']),
        'address_2' => sanitize_text_field($_POST['address_2']),
    );
    
    $errors = shop_validate_vietnam_address($address_data);
    
    if (!empty($errors)) {
        wp_send_json_error(array(
            'message' => 'Validation failed',
            'errors' => $errors
        ));
    }
    
    $full_address = shop_format_full_address($address_data);
    
    wp_send_json_success(array(
        'message' => 'Address is valid',
        'full_address' => $full_address
    ));
}
/**
 * Test SePay connection
 */
public function test_sepay_connection() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Access denied'));
    }
    
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
    $api_key = sanitize_text_field($_POST['api_key']);
    $secret_key = sanitize_text_field($_POST['secret_key']);
    
    if (empty($api_key) || empty($secret_key)) {
        wp_send_json_error(array('message' => 'API Key and Secret Key are required'));
    }
    
     /* Test SePay API call */
    $test_url = 'https://my.sepay.vn/userapi/transactions/list';
    $response = wp_remote_get($test_url, array(
        'headers' => array(
            'Authorization' => 'Bearer ' . $api_key,
        ),
        'timeout' => 10,
    ));
    
    if (is_wp_error($response)) {
        wp_send_json_error(array('message' => 'Connection failed: ' . $response->get_error_message()));
    }
    
    $status_code = wp_remote_retrieve_response_code($response);
    if ($status_code === 200) {
        wp_send_json_success(array('message' => 'SePay connection successful'));
    } else {
        wp_send_json_error(array('message' => 'Invalid credentials or API error'));
    }
}

/**
 * Send test email
 */
public function send_test_email() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Access denied'));
    }
    
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
    $test_email = sanitize_email($_POST['test_email']);
    
    if (empty($test_email) || !is_email($test_email)) {
        wp_send_json_error(array('message' => 'Invalid email address'));
    }
    
    $subject = 'Test Email from ' . get_bloginfo('name');
    $message = "This is a test email from your shop system.\n\nSent at: " . current_time('mysql') . "\n\nIf you received this email, your email configuration is working correctly.";
    
    $result = wp_mail($test_email, $subject, $message);
    
    if ($result) {
        wp_send_json_success(array('message' => 'Test email sent successfully'));
    } else {
        wp_send_json_error(array('message' => 'Failed to send test email'));
    }
}


/**
 * AJAX handler for load more products
 */

public function handle_load_more_products() {
    header('Content-Type: application/json');

    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_send_json_error('Security check failed');
    }

    $page          = intval($_POST['page']     ?? 1);
    $taxonomy      = sanitize_text_field($_POST['taxonomy']  ?? '');
    $term_id       = intval($_POST['term_id']  ?? 0);
    $ztteam_view_mode = sanitize_text_field($_POST['view_mode'] ?? 'grid');

    $args = array(
        'post_type'   => 'product',
        'post_status' => 'publish',
        'paged'       => $page,
    );

    $ztteam_tax_query = array();

    /** Thêm taxonomy query nếu đang ở danh mục */
    if (!empty($taxonomy) && $term_id > 0) {
        $ztteam_tax_query[] = array(
            'taxonomy' => $taxonomy,
            'field'    => 'term_id',
            'terms'    => $term_id,
        );
    }

    if (!empty($ztteam_tax_query)) {
        $ztteam_tax_query['relation'] = 'AND';
        $args['tax_query']            = $ztteam_tax_query;
    }

    $products_query = new WP_Query($args);

    if ($products_query->have_posts()) {
        /** Xác định template theo view mode */
        $ztteam_template_map = array(
            'grid'    => 'shop/templates/parts/product-card',
            'list'    => 'shop/templates/parts/product-card-list',
            'compact' => 'shop/templates/parts/product-card-compact',
        );
        $ztteam_template = isset($ztteam_template_map[$ztteam_view_mode])
            ? $ztteam_template_map[$ztteam_view_mode]
            : $ztteam_template_map['grid'];

        ob_start();

        while ($products_query->have_posts()) {
            $products_query->the_post();
            get_template_part($ztteam_template, null, array('product_id' => get_the_ID()));
        }

        $html = ob_get_clean();
        wp_reset_postdata();

        wp_send_json_success(array(
            'html'         => $html,
            'count'        => $products_query->post_count,
            'found_posts'  => $products_query->found_posts,
            'max_pages'    => $products_query->max_num_pages,
            'current_page' => $page,
        ));
    } else {
        wp_reset_postdata();
        wp_send_json_error('No more products found');
    }
}

/**
 * AJAX handler for sort products
 */
public function handle_sort_products() {
    header('Content-Type: application/json');

    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_send_json_error('Security check failed');
    }

    $sort          = sanitize_text_field($_POST['sort']      ?? 'date-desc');
    $taxonomy      = sanitize_text_field($_POST['taxonomy']  ?? '');
    $term_id       = intval($_POST['term_id']                ?? 0);
    $ztteam_view_mode = sanitize_text_field($_POST['view_mode'] ?? 'grid');

    $args = array(
        'post_type'   => 'product',
        'post_status' => 'publish',
        'paged'       => 1,
    );

    $ztteam_tax_query = array();

    /** Thêm taxonomy query nếu đang ở danh mục */
    if (!empty($taxonomy) && $term_id > 0) {
        $ztteam_tax_query[] = array(
            'taxonomy' => $taxonomy,
            'field'    => 'term_id',
            'terms'    => $term_id,
        );
    }

    if (!empty($ztteam_tax_query)) {
        $ztteam_tax_query['relation'] = 'AND';
        $args['tax_query']            = $ztteam_tax_query;
    }

    /** Apply sorting */
    switch ($sort) {
        case 'date-asc':
            $args['orderby'] = 'date';
            $args['order']   = 'ASC';
            break;
        case 'price-asc':
            $args['meta_key'] = '_price';
            $args['orderby']  = 'meta_value_num';
            $args['order']    = 'ASC';
            break;
        case 'price-desc':
            $args['meta_key'] = '_price';
            $args['orderby']  = 'meta_value_num';
            $args['order']    = 'DESC';
            break;
        case 'title-asc':
            $args['orderby'] = 'title';
            $args['order']   = 'ASC';
            break;
        case 'title-desc':
            $args['orderby'] = 'title';
            $args['order']   = 'DESC';
            break;
        case 'date-desc':
        default:
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
            break;
    }

    $products_query = new WP_Query($args);

    if ($products_query->have_posts()) {
        /** Xác định template theo view mode */
        $ztteam_template_map = array(
            'grid'    => 'shop/templates/parts/product-card',
            'list'    => 'shop/templates/parts/product-card-list',
            'compact' => 'shop/templates/parts/product-card-compact',
        );
        $ztteam_template = isset($ztteam_template_map[$ztteam_view_mode])
            ? $ztteam_template_map[$ztteam_view_mode]
            : $ztteam_template_map['grid'];

        ob_start();

        while ($products_query->have_posts()) {
            $products_query->the_post();
            get_template_part($ztteam_template, null, array('product_id' => get_the_ID()));
        }

        $html = ob_get_clean();
        wp_reset_postdata();

        wp_send_json_success(array(
            'html'        => $html,
            'count'       => $products_query->post_count,
            'found_posts' => $products_query->found_posts,
            'max_pages'   => $products_query->max_num_pages,
        ));
    } else {
        wp_reset_postdata();
        wp_send_json_error('No products found');
    }
}

/**
 * Handle quick view product
 */
public function handle_quick_view_product() {
     /* Verify nonce */
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
    $product_id = intval($_POST['product_id']);
    
     /* Validate product */
    if (!$product_id || get_post_type($product_id) !== 'product') {
        wp_send_json_error(array('message' => 'Invalid product'));
    }
    
     /* Get product data */
    $product = get_post($product_id);
    $price = shop_get_product_price($product_id);
    $regular_price = shop_get_regular_price($product_id);
    $sale_price = shop_get_sale_price($product_id);
    $is_on_sale = shop_is_on_sale($product_id);
    $in_stock = shop_is_in_stock($product_id);
    $sku = shop_get_product_sku($product_id);
    $gallery_ids = shop_get_product_gallery($product_id);
    
     /* Build HTML response */
    ob_start();
    ?>
    <div class="quick-view-content">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            
            <!-- Product Images -->
            <div class="space-y-4">
                <!-- Main Image -->
                <div class="overflow-hidden bg-gray-100 rounded-lg aspect-square">
                    <?php if ( has_post_thumbnail( $product_id ) ) : ?>
                        <img src="<?php echo get_the_post_thumbnail_url( $product_id, 'large' ); ?>"
                             alt="<?php echo esc_attr( $product->post_title ); ?>"
                             class="object-cover w-full h-full"
                             id="quick-view-main-image" />
                    <?php else : ?>
                        <div class="flex items-center justify-center w-full h-full text-gray-400">
                            <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ( ! empty( $gallery_ids ) ) : ?>
                    <div class="flex gap-2 overflow-x-auto pb-2 snap-x snap-mandatory">
                        <?php foreach ( $gallery_ids as $ztteam_index => $ztteam_image_url ) : ?>
                            <button type="button"
                                    onclick="ztteamQuickViewChangeImage('<?php echo esc_url( $ztteam_image_url ); ?>', this)"
                                    class="ztteam-qv-thumb flex-shrink-0 snap-start w-20 h-20 rounded-md overflow-hidden border-2 border-transparent hover:border-primary focus:outline-none transition-all duration-200">
                                <img src="<?php echo esc_url( $ztteam_image_url ); ?>"
                                     alt="Ảnh sản phẩm <?php echo $ztteam_index + 1; ?>"
                                     class="object-cover w-full h-full"
                                     loading="lazy" />
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>



            <!-- Product Info -->
            <div class="space-y-4">
                <!-- Title -->
                <h2 class="text-2xl font-bold text-transparent font-lexend bg-gradient-to-r from-green-500 to-green-800 bg-clip-text">
                    <?php echo esc_html($product->post_title); ?>
                </h2>
                
                <!-- SKU -->
                <?php if ($sku): ?>
                <p class="text-sm text-gray-500">
                    SKU: <?php echo esc_html($sku); ?>
                </p>
                <?php endif; ?>
                
                <!-- Price -->
                <div class="space-y-1">
                    <?php if ($is_on_sale): ?>
                    <div class="flex items-center gap-3">
                        <span class="text-3xl font-bold text-red-600">
                            <?php echo shop_format_price($sale_price); ?>
                        </span>
                        <span class="text-xl text-gray-400 line-through">
                            <?php echo shop_format_price($regular_price); ?>
                        </span>
                        <span class="px-2 py-1 text-sm font-medium text-red-800 bg-red-100 rounded">
                            -<?php echo round((($regular_price - $sale_price) / $regular_price) * 100); ?>%
                        </span>
                    </div>
                    <?php else: ?>
                    <span class="text-3xl font-bold text-gray-900">
                        <?php echo shop_format_price($price); ?>
                    </span>
                    <?php endif; ?>
                </div>
                
                <!-- Stock Status -->
                <div>
                    <?php if ($in_stock): ?>
                    <span class="inline-flex items-center text-green-600">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        In Stock
                    </span>
                    <?php else: ?>
                    <span class="inline-flex items-center text-red-600">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        Out of Stock
                    </span>
                    <?php endif; ?>
                </div>
                
                <!-- Short Description -->
                <div class="text-gray-700 max-w-none">
                    <?php echo apply_filters('the_excerpt', $product->post_excerpt); ?>
                </div>
                
                <!-- Add to Cart -->
                <div class="pt-4 space-y-4">
                    <div class="flex items-center gap-4">
                        
                        <!-- Add to Cart Button -->
                        <?php if ($in_stock): ?>
                        <button onclick="addToCart(<?php echo $product_id; ?>)" 
                                class="flex-1 px-6 py-3 font-medium text-white transition-colors bg-red-600 rounded-full hover:bg-red-700">
                            Add to Cart
                        </button>
                        <?php else: ?>
                        <button disabled 
                                class="flex-1 px-6 py-3 font-medium text-gray-500 bg-gray-300 rounded-lg cursor-not-allowed">
                            Out of Stock
                        </button>
                        <?php endif; ?>
                        <!-- View Full Details -->
                        <a href="<?php echo get_permalink($product_id); ?>" 
                        class="block px-6 py-3 font-medium text-center text-white bg-green-600 rounded-full hover:bg-green-700">
                            View Full Details →
                        </a>
                    </div>
                    
                    
                </div>
                
            </div>
            
        </div>
    </div>
    <?php
    $html = ob_get_clean();
    
    wp_send_json_success(array(
        'html' => $html,
        'product_title' => $product->post_title
    ));
}
/**
 * Xử lý AJAX filter sản phẩm theo thương hiệu + danh mục + sort
 */
public function ztteam_filter_by_brand() {
    check_ajax_referer('shop_nonce', 'nonce');

    $ztteam_brand_slug    = isset($_POST['brand'])         ? sanitize_text_field($_POST['brand'])         : '';
    $ztteam_paged         = isset($_POST['paged'])         ? absint($_POST['paged'])                      : 1;
    $ztteam_term_id       = isset($_POST['term_id'])       ? absint($_POST['term_id'])                    : 0;
    $ztteam_term_taxonomy = isset($_POST['term_taxonomy']) ? sanitize_text_field($_POST['term_taxonomy'])  : '';
    $ztteam_sort          = isset($_POST['sort'])          ? sanitize_text_field($_POST['sort'])           : 'date-desc';

    /** Map sort value sang WP_Query args */
    $ztteam_sort_map = array(
        'date-desc'  => array('orderby' => 'date',       'order' => 'DESC'),
        'date-asc'   => array('orderby' => 'date',       'order' => 'ASC'),
        'price-asc'  => array('orderby' => 'meta_value_num', 'order' => 'ASC',  'meta_key' => 'price'),
        'price-desc' => array('orderby' => 'meta_value_num', 'order' => 'DESC', 'meta_key' => 'price'),
        'title-asc'  => array('orderby' => 'title',      'order' => 'ASC'),
        'title-desc' => array('orderby' => 'title',      'order' => 'DESC'),
    );

    $ztteam_sort_args = $ztteam_sort_map[$ztteam_sort] ?? $ztteam_sort_map['date-desc'];

    $ztteam_args = array_merge(array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'paged'          => $ztteam_paged,
    ), $ztteam_sort_args);

    $ztteam_tax_query = array();

    /** Filter theo danh mục hiện tại */
    if (!empty($ztteam_term_id) && !empty($ztteam_term_taxonomy)) {
        $ztteam_tax_query[] = array(
            'taxonomy' => $ztteam_term_taxonomy,
            'field'    => 'term_id',
            'terms'    => $ztteam_term_id,
        );
    }

    /** Filter theo thương hiệu */
    if (!empty($ztteam_brand_slug) && $ztteam_brand_slug !== 'all') {
        $ztteam_tax_query[] = array(
            'taxonomy' => 'ztteam_product_brand',
            'field'    => 'slug',
            'terms'    => $ztteam_brand_slug,
        );
    }

    if (!empty($ztteam_tax_query)) {
        $ztteam_tax_query['relation'] = 'AND';
        $ztteam_args['tax_query']     = $ztteam_tax_query;
    }

    $ztteam_query = new WP_Query($ztteam_args);

    ob_start();

    if ($ztteam_query->have_posts()) {
        while ($ztteam_query->have_posts()) {
            $ztteam_query->the_post();
            get_template_part(
                'shop/templates/parts/product-card',
                null,
                array('product_id' => get_the_ID())
            );
        }
    } else {
        ?>
        <div class="flex flex-col items-center justify-center py-16 text-gray-400 col-span-full">
            <i class="mb-4 text-5xl fa-solid fa-box-open"></i>
            <p class="text-base font-medium">Không tìm thấy sản phẩm nào</p>
        </div>
        <?php
    }

    wp_reset_postdata();

    $ztteam_html = ob_get_clean();

    wp_send_json_success(array(
        'html'         => $ztteam_html,
        'count'        => $ztteam_query->post_count,
        'found_posts'  => $ztteam_query->found_posts,
        'max_pages'    => $ztteam_query->max_num_pages,
        'current_page' => $ztteam_paged,
    ));
}


}


new ShopAjax();

