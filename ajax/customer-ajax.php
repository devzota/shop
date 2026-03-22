<?php
/**
 * Customer AJAX Handlers
 * Xử lý các AJAX requests cho customer dashboard
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

class CustomerAjax {
    
    public function __construct() {
         /* Address management */
        add_action('wp_ajax_add_customer_address', array($this, 'add_customer_address'));
        add_action('wp_ajax_update_customer_address', array($this, 'update_customer_address'));
        add_action('wp_ajax_delete_customer_address', array($this, 'delete_customer_address'));
        add_action('wp_ajax_set_default_address', array($this, 'set_default_address'));

        add_action('wp_ajax_get_customer_address', array($this, 'get_customer_address'));

         /* Profile management */
        add_action('wp_ajax_update_customer_profile', array($this, 'update_customer_profile'));
        
         /* Wishlist management */
        add_action('wp_ajax_add_to_wishlist', array($this, 'add_to_wishlist'));
        add_action('wp_ajax_remove_from_wishlist', array($this, 'remove_from_wishlist'));
        add_action('wp_ajax_get_wishlist_count', array($this, 'get_wishlist_count'));

        add_action('wp_ajax_get_customer_order_details', array($this, 'get_customer_order_details'));

    }
    
    /**
     * Add new customer address
     */
    public function add_customer_address() {
         /* Check if user is logged in */
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Please login first'));
        }
        
         /* Verify nonce */
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $user_id = get_current_user_id();
        
         /* Sanitize form data */
        $address_data = array(
            'customer_id' => $user_id,
            'type' => sanitize_text_field($_POST['type']),
            'first_name' => sanitize_text_field($_POST['first_name']),
            'last_name' => sanitize_text_field($_POST['last_name']),
            'company' => sanitize_text_field($_POST['company']),
            'address_1' => sanitize_text_field($_POST['address_1']),
            'address_2' => sanitize_text_field($_POST['address_2']),
            'city' => sanitize_text_field($_POST['city']),
            'state' => sanitize_text_field($_POST['state']),
            'postcode' => sanitize_text_field($_POST['postcode']),
            'country' => sanitize_text_field($_POST['country']) ?: 'VN',
            'phone' => sanitize_text_field($_POST['phone']),
            'is_default' => isset($_POST['is_default']) ? 1 : 0,
        );
        
         /* Validate required fields */
        $required_fields = array('type', 'first_name', 'last_name', 'address_1', 'city', 'state', 'postcode', 'phone');
        foreach ($required_fields as $field) {
            if (empty($address_data[$field])) {
                wp_send_json_error(array('message' => 'Please fill in all required fields'));
            }
        }
        
        global $wpdb;
        
         /* If this is set as default, remove default from other addresses of same type */
        if ($address_data['is_default']) {
            $wpdb->update(
                $wpdb->prefix . 'shop_customer_addresses',
                array('is_default' => 0),
                array(
                    'customer_id' => $user_id,
                    'type' => $address_data['type']
                ),
                array('%d'),
                array('%d', '%s')
            );
        }
        
         /* Insert new address */
        $result = $wpdb->insert(
            $wpdb->prefix . 'shop_customer_addresses',
            $address_data,
            array('%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d')
        );
        
        if ($result === false) {
            wp_send_json_error(array('message' => 'Failed to add address'));
        }
        
        $address_id = $wpdb->insert_id;
        
        wp_send_json_success(array(
            'message' => 'Address added successfully',
            'address_id' => $address_id,
            'reload' => true
        ));
    }
    /**
     * Get single customer address
     */
    public function get_customer_address() {
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Please login first'));
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $address_id = intval($_POST['address_id']);
        $customer_id = get_current_user_id();
        
        global $wpdb;
        $address = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}shop_customer_addresses 
            WHERE id = %d AND customer_id = %d",
            $address_id, $customer_id
        ));
        
        if (!$address) {
            wp_send_json_error(array('message' => 'Address not found'));
        }
        
        wp_send_json_success($address);
    }
    /**
     * Update customer address
     */
    public function update_customer_address() {
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Please login first'));
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $user_id = get_current_user_id();
        $address_id = intval($_POST['address_id']);
        
         /* Verify address belongs to current user */
        global $wpdb;
        $existing_address = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}shop_customer_addresses WHERE id = %d AND customer_id = %d",
            $address_id, $user_id
        ));
        
        if (!$existing_address) {
            wp_send_json_error(array('message' => 'Address not found'));
        }
        
         /* Sanitize form data */
        $address_data = array(
            'type' => sanitize_text_field($_POST['type']),
            'first_name' => sanitize_text_field($_POST['first_name']),
            'last_name' => sanitize_text_field($_POST['last_name']),
            'company' => sanitize_text_field($_POST['company']),
            'address_1' => sanitize_text_field($_POST['address_1']),
            'address_2' => sanitize_text_field($_POST['address_2']),
            'city' => sanitize_text_field($_POST['city']),
            'state' => sanitize_text_field($_POST['state']),
            'postcode' => sanitize_text_field($_POST['postcode']),
            'country' => sanitize_text_field($_POST['country']) ?: 'VN',
            'phone' => sanitize_text_field($_POST['phone']),
            'is_default' => isset($_POST['is_default']) ? 1 : 0,
        );
        
         /* Validate required fields */
        $required_fields = array('type', 'first_name', 'last_name', 'address_1', 'city', 'state', 'postcode', 'phone');
        foreach ($required_fields as $field) {
            if (empty($address_data[$field])) {
                wp_send_json_error(array('message' => 'Please fill in all required fields'));
            }
        }
        
         /* If this is set as default, remove default from other addresses of same type */
        if ($address_data['is_default']) {
            $wpdb->update(
                $wpdb->prefix . 'shop_customer_addresses',
                array('is_default' => 0),
                array(
                    'customer_id' => $user_id,
                    'type' => $address_data['type']
                ),
                array('%d'),
                array('%d', '%s')
            );
        }
        
         /* Update address */
        $result = $wpdb->update(
            $wpdb->prefix . 'shop_customer_addresses',
            $address_data,
            array('id' => $address_id),
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d'),
            array('%d')
        );
        
        if ($result === false) {
            wp_send_json_error(array('message' => 'Failed to update address'));
        }
        
        wp_send_json_success(array(
            'message' => 'Address updated successfully',
            'reload' => true
        ));
    }
    
    /**
     * Delete customer address
     */
    public function delete_customer_address() {
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Please login first'));
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $user_id = get_current_user_id();
        $address_id = intval($_POST['address_id']);
        
        global $wpdb;
        
         /* Verify address belongs to current user */
        $existing_address = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}shop_customer_addresses WHERE id = %d AND customer_id = %d",
            $address_id, $user_id
        ));
        
        if (!$existing_address) {
            wp_send_json_error(array('message' => 'Address not found'));
        }
        
         /* Delete address */
        $result = $wpdb->delete(
            $wpdb->prefix . 'shop_customer_addresses',
            array(
                'id' => $address_id,
                'customer_id' => $user_id
            ),
            array('%d', '%d')
        );
        
        if ($result === false) {
            wp_send_json_error(array('message' => 'Failed to delete address'));
        }
        
        wp_send_json_success(array(
            'message' => 'Address deleted successfully',
            'reload' => true
        ));
    }
    
    /**
     * Set default address
     */
    public function set_default_address() {
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Please login first'));
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $user_id = get_current_user_id();
        $address_id = intval($_POST['address_id']);
        
        global $wpdb;
        
         /* Verify address belongs to current user */
        $address = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}shop_customer_addresses WHERE id = %d AND customer_id = %d",
            $address_id, $user_id
        ));
        
        if (!$address) {
            wp_send_json_error(array('message' => 'Address not found'));
        }
        
         /* Remove default from other addresses of same type */
        $wpdb->update(
            $wpdb->prefix . 'shop_customer_addresses',
            array('is_default' => 0),
            array(
                'customer_id' => $user_id,
                'type' => $address->type
            ),
            array('%d'),
            array('%d', '%s')
        );
        
         /* Set this address as default */
        $result = $wpdb->update(
            $wpdb->prefix . 'shop_customer_addresses',
            array('is_default' => 1),
            array('id' => $address_id),
            array('%d'),
            array('%d')
        );
        
        if ($result === false) {
            wp_send_json_error(array('message' => 'Failed to set default address'));
        }
        
        wp_send_json_success(array(
            'message' => 'Default address updated successfully',
            'reload' => true
        ));
    }
    
    /**
     * Update customer profile
     */
    public function update_customer_profile() {
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Please login first'));
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $user_id = get_current_user_id();
        
         /* Sanitize form data */
        $profile_data = array(
            'ID' => $user_id,
            'first_name' => sanitize_text_field($_POST['first_name']),
            'last_name' => sanitize_text_field($_POST['last_name']),
            'display_name' => sanitize_text_field($_POST['display_name']),
            'user_email' => sanitize_email($_POST['user_email']),
        );
        
         /* Validate email */
        if (!is_email($profile_data['user_email'])) {
            wp_send_json_error(array('message' => 'Please enter a valid email address'));
        }
        
         /* Check if email is already used by another user */
        $existing_user = get_user_by('email', $profile_data['user_email']);
        if ($existing_user && $existing_user->ID !== $user_id) {
            wp_send_json_error(array('message' => 'This email is already registered to another account'));
        }
        
         /* Update user */
        $result = wp_update_user($profile_data);
        
        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }
        
         /* Update additional meta fields */
        $meta_fields = array(
            'phone' => sanitize_text_field($_POST['phone']),
            'date_of_birth' => sanitize_text_field($_POST['date_of_birth']),
            'gender' => sanitize_text_field($_POST['gender']),
        );
        
        foreach ($meta_fields as $key => $value) {
            if (!empty($value)) {
                update_user_meta($user_id, $key, $value);
            }
        }
        
        wp_send_json_success(array(
            'message' => 'Profile updated successfully'
        ));
    }
    
    /**
     * Add to wishlist
     */
    public function add_to_wishlist() {
        if (!is_user_logged_in()) {
            wp_send_json_error(array('message' => 'Please login to add to wishlist'));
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
            'message' => 'Added to wishlist',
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
     * Get wishlist count
     */
    public function get_wishlist_count() {
        if (!is_user_logged_in()) {
            wp_send_json_success(array('wishlist_count' => 0));
        }
        
        $user_id = get_current_user_id();
        $wishlist = get_user_meta($user_id, 'shop_wishlist', true) ?: array();
        
        wp_send_json_success(array('wishlist_count' => count($wishlist)));
    }
    /**
 * Get customer order details
 */
public function get_customer_order_details() {
     /* Check if user is logged in */
    if (!is_user_logged_in()) {
        wp_send_json_error(array('message' => 'Please login first'));
    }
    
     /* Verify nonce */
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
    $order_id = intval($_POST['order_id']);
    $customer_id = get_current_user_id();
    
    if (!$order_id) {
        wp_send_json_error(array('message' => 'Invalid order ID'));
    }
    
    global $wpdb;
    
     /* Get order details - ensure customer owns this order */
    $order = $wpdb->get_row($wpdb->prepare(
        "SELECT o.*, u.display_name as customer_name, u.user_email as customer_email 
         FROM {$wpdb->prefix}shop_orders o 
         LEFT JOIN {$wpdb->users} u ON o.customer_id = u.ID 
         WHERE o.id = %d AND o.customer_id = %d",
        $order_id, $customer_id
    ));
    
    if (!$order) {
        wp_send_json_error(array('message' => 'Order not found or access denied'));
    }
    
     /* Get order items */
    $order_items = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d",
        $order_id
    ));
    
     /* Parse addresses */
    $shipping_address = json_decode($order->shipping_address, true);
    $billing_address = json_decode($order->billing_address, true);
    
     /* Get SePay transaction ID if exists */
    $sepay_transaction_id = '';
    if ($order->payment_method === 'sepay' && class_exists('SepayIntegration')) {
        $sepay = new SepayIntegration();
        $sepay_transaction_id = $sepay->get_sepay_transaction_id($order->id);
    }
    
     /* Generate HTML */
    ob_start();
    ?>
    <div class="space-y-6">
        
        <!-- Order Information -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            
            <!-- Order Details -->
            <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700">
                <h4 class="flex items-center mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                    Order Information
                </h4>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Order Number:</dt>
                        <dd class="font-medium text-gray-900 dark:text-white"><?php echo esc_html($order->order_number); ?></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Date:</dt>
                        <dd class="font-medium text-gray-900 dark:text-white"><?php echo date('M j, Y g:i A', strtotime($order->created_at)); ?></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Status:</dt>
                        <dd>
                            <?php
                            $status_colors = array(
                                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                'processing' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                'shipped' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
                                'delivered' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                            );
                            $status_class = $status_colors[$order->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
                            ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $status_class; ?>">
                                <?php echo ucfirst($order->status); ?>
                            </span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Total:</dt>
                        <dd class="text-lg font-bold text-primary-600 dark:text-primary-400"><?php echo shop_format_price($order->total); ?></dd>
                    </div>
                </dl>
            </div>
            
            <!-- Payment Information -->
            <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700">
                <h4 class="flex items-center mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"></path>
                    </svg>
                    Payment Information
                </h4>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Method:</dt>
                        <dd class="font-medium text-gray-900 dark:text-white">
                            <?php echo $order->payment_method === 'sepay' ? 'SePay (Bank Transfer)' : 'Cash on Delivery'; ?>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Status:</dt>
                        <dd>
                            <?php
                            $payment_colors = array(
                                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                'failed' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                            );
                            $payment_class = $payment_colors[$order->payment_status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
                            ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium <?php echo $payment_class; ?>">
                                <?php echo ucfirst($order->payment_status); ?>
                            </span>
                        </dd>
                    </div>
                    <?php if ($sepay_transaction_id): ?>
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Transaction ID:</dt>
                        <dd class="font-mono text-sm font-medium text-blue-600 dark:text-blue-400">
                            <?php echo esc_html($sepay_transaction_id); ?>
                        </dd>
                    </div>
                    <?php endif; ?>
                </dl>
            </div>
            
        </div>
        
        <!-- Shipping Address -->
        <?php if ($shipping_address): ?>
        <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700">
            <h4 class="flex items-center mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                </svg>
                Delivery Address
            </h4>
            <div class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                <p class="font-medium text-gray-900 dark:text-white">
                    <?php echo esc_html($shipping_address['first_name'] . ' ' . $shipping_address['last_name']); ?>
                </p>
                <p><?php echo esc_html($shipping_address['address_1']); ?></p>
                <?php if (!empty($shipping_address['address_2'])): ?>
                    <p><?php echo esc_html($shipping_address['address_2']); ?></p>
                <?php endif; ?>
                <p>
                    <?php echo get_ward_full_path($shipping_address['state']);?>
                </p>
                <p class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                    </svg>
                    <?php echo esc_html($shipping_address['phone']); ?>
                </p>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Order Items -->
        <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700">
            <h4 class="flex items-center mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                </svg>
                Your Items (<?php echo count($order_items); ?>)
            </h4>
            <div class="space-y-3">
                <?php foreach ($order_items as $item): ?>
                <div class="flex items-center py-3 space-x-4 border-b border-gray-200 dark:border-gray-600 last:border-b-0">
                    <div class="flex-shrink-0 w-16 h-16 overflow-hidden bg-gray-200 rounded-lg dark:bg-gray-600">
                        <?php if (has_post_thumbnail($item->product_id)): ?>
                            <img src="<?php echo get_the_post_thumbnail_url($item->product_id, 'thumbnail'); ?>" 
                                 alt="<?php echo esc_attr($item->product_name); ?>"
                                 class="object-cover w-full h-full">
                        <?php else: ?>
                            <div class="flex items-center justify-center w-full h-full text-gray-400 dark:text-gray-500">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h5 class="text-sm font-medium text-gray-900 dark:text-white">
                            <?php echo esc_html($item->product_name); ?>
                        </h5>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            <?php 
                            $product_data = json_decode($item->product_data, true);
                            if ($product_data && isset($product_data['sku'])) {
                                echo 'SKU: ' . esc_html($product_data['sku']);
                            }
                            ?>
                        </p>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-sm font-medium text-gray-900 dark:text-white">
                                Quantity: <?php echo $item->quantity; ?>
                            </span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                <?php echo shop_format_price($item->price); ?> each
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-gray-900 dark:text-white">
                            <?php echo shop_format_price($item->total); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700">
            <h4 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">Order Summary</h4>
            <dl class="space-y-2 text-sm">
                <?php
                $subtotal      = array_sum(array_column($order_items, 'total'));
                $tax_rate      = shop_get_setting('tax_enabled', 1) ? shop_get_setting('tax_rate', 10) : 0;
                $tax           = $subtotal * ($tax_rate / 100);
                $cod_fee       = ($order->payment_method === 'cod' && shop_get_setting('cod_enabled', 1))
                                    ? shop_get_setting('cod_fee', 50000)
                                    : 0;
                $shipping_fee  = $order->total - $subtotal - $tax - $cod_fee;
                $total         = $order->total;
                ?>
                <div class="flex justify-between">
                    <dt class="text-gray-600 dark:text-gray-400">Subtotal:</dt>
                    <dd class="font-medium text-gray-900 dark:text-white"><?php echo shop_format_price($subtotal); ?></dd>
                </div>
                <?php if ($tax > 0) : ?>
                <div class="flex justify-between">
                    <dt class="text-gray-600 dark:text-gray-400">Thuế (<?php echo $tax_rate; ?>%):</dt>
                    <dd class="font-medium text-gray-900 dark:text-white"><?php echo shop_format_price($tax); ?></dd>
                </div>
                <?php endif; ?>
                <?php if ($cod_fee > 0) : ?>
                <div class="flex justify-between">
                    <dt class="text-gray-600 dark:text-gray-400">Phí COD:</dt>
                    <dd class="font-medium text-gray-900 dark:text-white"><?php echo shop_format_price($cod_fee); ?></dd>
                </div>
                <?php endif; ?>
                <div class="flex justify-between">
                    <dt class="text-gray-600 dark:text-gray-400">Phí vận chuyển:</dt>
                    <dd class="font-medium text-gray-900 dark:text-white">
                        <?php echo $shipping_fee > 0 ? shop_format_price($shipping_fee) : 'Miễn phí'; ?>
                    </dd>
                </div>
                <div class="flex justify-between pt-2 border-t border-gray-200 dark:border-gray-600">
                    <dt class="text-base font-semibold text-gray-900 dark:text-white">Tổng cộng:</dt>
                    <dd class="text-lg font-bold text-primary-600 dark:text-primary-400"><?php echo shop_format_price($total); ?></dd>
                </div>

            </dl>
        </div>
        
        <!-- Customer Order Notes (only show customer's notes, not system notes) -->
        <?php 
        $customer_notes = '';
        if (!empty($order->order_notes)) {
            $notes_lines = explode("\n", $order->order_notes);
            $customer_note_lines = array();
            foreach ($notes_lines as $line) {
                 /* Skip system-generated notes */
                if (!preg_match('/^(QR Content:|SePay Transaction:|Payment Date:|Amount Paid:)/', $line)) {
                    $customer_note_lines[] = $line;
                }
            }
            $customer_notes = implode("\n", array_filter($customer_note_lines));
        }
        ?>
        <?php if (!empty(trim($customer_notes))): ?>
        <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700">
            <h4 class="flex items-center mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                </svg>
                Your Notes
            </h4>
            <p class="p-3 text-sm text-gray-600 bg-white rounded dark:text-gray-400 dark:bg-gray-800">
                <?php echo nl2br(esc_html(trim($customer_notes))); ?>
            </p>
        </div>
        <?php endif; ?>
        
    </div>
    <?php
    $html = ob_get_clean();
    
    wp_send_json_success(array(
        'order_number' => $order->order_number,
        'html' => $html
    ));
}
}

 /* Initialize customer AJAX handlers */
new CustomerAjax();