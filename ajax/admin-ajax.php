<?php
/**
 * Admin AJAX Handlers
 * Xử lý các AJAX requests cho admin dashboard
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

class AdminAjax {
    
    public function __construct() {
         /* Order management */
        add_action('wp_ajax_update_order_status', array($this, 'update_order_status'));
        add_action('wp_ajax_get_order_details', array($this, 'get_order_details'));
        add_action('wp_ajax_filter_orders', array($this, 'filter_orders'));
        add_action('wp_ajax_delete_order', array($this, 'delete_order'));
        
        add_action('wp_ajax_delete_bulk_orders', array($this, 'delete_bulk_orders'));
        add_action('wp_ajax_update_bulk_order_status', array($this, 'update_bulk_order_status'));
         /* Customer management   */
        add_action('wp_ajax_update_customer_status', array($this, 'update_customer_status'));
        /** Featured product actions */
        add_action('wp_ajax_ztteam_toggle_featured', array($this, 'ztteam_toggle_featured'));

    }
    /**
 * Get order details for modal
 */
public function get_order_details() {
     /* Check admin permission */
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Access denied'));
    }
    
     /* Verify nonce */
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
    $order_id = intval($_POST['order_id']);
    
    if (!$order_id) {
        wp_send_json_error(array('message' => 'Invalid order ID'));
    }
    
    global $wpdb;
    
     /* Get order details */
    $order = $wpdb->get_row($wpdb->prepare(
        "SELECT o.*, u.display_name as customer_name, u.user_email as customer_email 
         FROM {$wpdb->prefix}shop_orders o 
         LEFT JOIN {$wpdb->users} u ON o.customer_id = u.ID 
         WHERE o.id = %d",
        $order_id
    ));
    
    if (!$order) {
        wp_send_json_error(array('message' => 'Order not found'));
    }
    
     /* Get order items */
    $order_items = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d",
        $order_id
    ));
    
     /* Parse addresses */
    $shipping_address = json_decode($order->shipping_address, true);
    $billing_address = json_decode($order->billing_address, true);
    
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
                        <dt class="text-gray-600 dark:text-gray-400">Payment:</dt>
                        <dd class="font-medium text-gray-900 dark:text-white">
                            <?php echo $order->payment_method === 'sepay' ? 'SePay - Online Banking' : 'Cash on Delivery'; ?>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Payment Status:</dt>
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
                </dl>
            </div>
            
            <!-- Customer Information -->
            <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700">
                <h4 class="flex items-center mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                    Customer Information
                </h4>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Name:</dt>
                        <dd class="font-medium text-gray-900 dark:text-white"><?php echo esc_html($order->customer_name ?: 'Guest'); ?></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Email:</dt>
                        <dd class="font-medium text-gray-900 dark:text-white"><?php echo esc_html($order->customer_email); ?></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600 dark:text-gray-400">Customer ID:</dt>
                        <dd class="font-medium text-gray-900 dark:text-white">#<?php echo $order->customer_id; ?></dd>
                    </div>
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
                Shipping Address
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
                    <?php echo esc_html($shipping_address['city'] . ', ' . $shipping_address['state'] . ' ' . $shipping_address['postcode']); ?>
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
                Order Items (<?php echo count($order_items); ?>)
            </h4>
            <div class="space-y-3">
                <?php foreach ($order_items as $item): ?>
                <div class="flex items-center py-3 space-x-4 border-b border-gray-200 dark:border-gray-600 last:border-b-0">
                    <div class="flex-shrink-0 w-12 h-12 overflow-hidden bg-gray-200 rounded-lg dark:bg-gray-600">
                        <?php if (has_post_thumbnail($item->product_id)): ?>
                            <img src="<?php echo get_the_post_thumbnail_url($item->product_id, 'thumbnail'); ?>" 
                                 alt="<?php echo esc_attr($item->product_name); ?>"
                                 class="object-cover w-full h-full">
                        <?php else: ?>
                            <div class="flex items-center justify-center w-full h-full text-gray-400 dark:text-gray-500">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h5 class="text-sm font-medium text-gray-900 truncate dark:text-white">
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
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                Qty: <?php echo $item->quantity; ?>
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                <?php echo shop_format_price($item->price); ?> each
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">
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
                    <dd class="text-base font-bold text-primary-600 dark:text-primary-400"><?php echo shop_format_price($total); ?></dd>
                </div>

            </dl>
        </div>
        
        <!-- Order Notes -->
        <?php if (!empty($order->order_notes)): ?>
        <div class="p-4 rounded-lg bg-gray-50 dark:bg-gray-700">
            <h4 class="flex items-center mb-3 text-sm font-semibold text-gray-900 dark:text-white">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                </svg>
                Order Notes
            </h4>
            <p class="p-3 text-sm text-gray-600 bg-white rounded dark:text-gray-400 dark:bg-gray-800">
                <?php echo nl2br(esc_html($order->order_notes)); ?>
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

/**
 * Filter orders via AJAX
 */
/**
 * Filter orders via AJAX
 */
public function filter_orders() {
     /* Check admin permission */
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Access denied'));
    }
    
     /* Verify nonce */
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
     /* Get filter parameters */
    $status_filter = sanitize_text_field($_POST['status'] ?? '');
    $search = sanitize_text_field($_POST['search'] ?? '');
    $date_from = sanitize_text_field($_POST['date_from'] ?? '');
    $date_to = sanitize_text_field($_POST['date_to'] ?? '');

    global $wpdb;
    $where_conditions = array('1=1');
    $query_params = array();

     /* Add filters */
    if (!empty($status_filter)) {
        $where_conditions[] = 'o.status = %s';
        $query_params[] = $status_filter;
    }

    if (!empty($search)) {
        $where_conditions[] = '(LOWER(o.order_number) LIKE %s)';
        $query_params[] = '%' . strtolower($search) . '%';
    }

    if (!empty($date_from)) {
        $where_conditions[] = 'DATE(o.created_at) >= %s';
        $query_params[] = $date_from;
    }

    if (!empty($date_to)) {
        $where_conditions[] = 'DATE(o.created_at) <= %s';
        $query_params[] = $date_to;
    }

    $where_clause = implode(' AND ', $where_conditions);

     /* Get paginated orders */
    $per_page = 20;
    $page = intval($_POST['paged'] ?? 1);
    $offset = ($page - 1) * $per_page;

    $final_params = array_merge($query_params, array($per_page, $offset));

    if (!empty($final_params)) {
        $orders = $wpdb->get_results($wpdb->prepare(
            "SELECT o.*, u.display_name as customer_name, u.user_email as customer_email 
            FROM {$wpdb->prefix}shop_orders AS o 
            LEFT JOIN {$wpdb->users} u ON o.customer_id = u.ID 
            WHERE $where_clause 
            ORDER BY o.created_at DESC 
            LIMIT %d OFFSET %d",
            $final_params
        ));
    } else {
        $orders = $wpdb->get_results(
            "SELECT o.*, u.display_name as customer_name, u.user_email as customer_email 
            FROM {$wpdb->prefix}shop_orders AS o 
            LEFT JOIN {$wpdb->users} u ON o.customer_id = u.ID 
            WHERE $where_clause 
            ORDER BY o.created_at DESC 
            LIMIT $per_page OFFSET $offset"
        );
    }

     /* Get filtered statistics */
    if (!empty($query_params)) {
        $stats = $wpdb->get_row($wpdb->prepare(
            "SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN o.status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                SUM(CASE WHEN o.status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
                SUM(CASE WHEN o.status = 'delivered' THEN 1 ELSE 0 END) as completed_orders,
                SUM(CASE WHEN o.payment_status = 'completed' THEN o.total ELSE 0 END) as total_revenue
            FROM {$wpdb->prefix}shop_orders AS o
            WHERE $where_clause",
            $query_params
        ));
    } else {
        $stats = $wpdb->get_row(
            "SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN o.status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                SUM(CASE WHEN o.status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
                SUM(CASE WHEN o.status = 'delivered' THEN 1 ELSE 0 END) as completed_orders,
                SUM(CASE WHEN o.payment_status = 'completed' THEN o.total ELSE 0 END) as total_revenue
            FROM {$wpdb->prefix}shop_orders AS o
            WHERE $where_clause"
        );
    }
    
     /* Generate HTML for orders table */
    ob_start();
    if (!empty($orders)):
    ?>
    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm dark:bg-gray-800 rounded-xl dark:border-gray-700">
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
            <div class="grid grid-cols-12 gap-4 text-sm font-medium text-gray-900 dark:text-white">
                <div class="col-span-2">Order</div>
                <div class="col-span-2">Customer</div>
                <div class="col-span-1">Date</div>
                <div class="col-span-2">Status</div>
                <div class="col-span-2">Payment</div>
                <div class="col-span-1">Items</div>
                <div class="col-span-2">Total</div>
            </div>
        </div>
        
        <!-- Orders -->
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            <?php foreach ($orders as $order): ?>
            <div class="px-6 py-4 transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                <div class="grid items-center grid-cols-12 gap-4">
                    
                    <!-- Order Number -->
                    <div class="col-span-2">
                        <div class="font-medium text-gray-900 dark:text-white">
                            <?php echo esc_html($order->order_number); ?>
                        </div>
                        <button onclick="viewOrderDetails(<?php echo $order->id; ?>)" 
                                class="px-2 py-0.5 text-xs font-medium text-blue-200 bg-blue-900 border-0 rounded-full focus:ring-2 focus:ring-primary-500">
                            ID: #<?php echo $order->id; ?> View
                        </button>
                    </div>
                    
                    <!-- Customer -->
                    <div class="col-span-2">
                        <div class="font-medium text-gray-900 dark:text-white">
                            <?php echo esc_html($order->customer_name ?: 'Guest'); ?>
                        </div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            <?php echo esc_html($order->customer_email); ?>
                        </div>
                    </div>
                    
                    <!-- Date -->
                    <div class="col-span-1">
                        <div class="text-sm text-gray-900 dark:text-white">
                            <?php echo date('M j', strtotime($order->created_at)); ?>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            <?php echo date('Y', strtotime($order->created_at)); ?>
                        </div>
                    </div>
                    
                    <!-- Status -->
                    <div class="col-span-2">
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
                        <select onchange="updateOrderStatus(<?php echo $order->id; ?>, this.value)" 
                                class="text-xs px-2 py-1 font-medium rounded-full border-0 focus:ring-2 focus:ring-primary-500 <?php echo $status_class; ?>">
                            <option value="pending" <?php selected($order->status, 'pending'); ?>>Pending</option>
                            <option value="processing" <?php selected($order->status, 'processing'); ?>>Processing</option>
                            <option value="shipped" <?php selected($order->status, 'shipped'); ?>>Shipped</option>
                            <option value="delivered" <?php selected($order->status, 'delivered'); ?>>Delivered</option>
                            <option value="cancelled" <?php selected($order->status, 'cancelled'); ?>>Cancelled</option>
                        </select>
                    </div>
                    
                    <!-- Payment -->
                    <div class="col-span-2">
                        <span class="text-xs text-gray-900 dark:text-white">
                            <?php echo $order->payment_method === 'sepay' ? 'SePay' : 'COD'; ?>
                        </span>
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
                    </div>
                    
                    <!-- Items Count -->
                    <div class="col-span-1">
                        <?php
                        $items_count = $wpdb->get_var($wpdb->prepare(
                            "SELECT COUNT(*) FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d",
                            $order->id
                        ));
                        ?>
                        <span class="text-sm text-gray-900 dark:text-white"><?php echo $items_count; ?> items</span>
                    </div>
                    
                    <!-- Total -->
                    <div class="col-span-2">
                        <div class="font-medium text-gray-900 dark:text-white">
                            <?php echo shop_format_price($order->total); ?>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php else: ?>
    <div class="p-12 text-center bg-white border border-gray-200 shadow-sm dark:bg-gray-800 rounded-xl dark:border-gray-700">
        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No orders found</h3>
        <p class="text-gray-500 dark:text-gray-400">No orders match your current filters.</p>
    </div>
    <?php endif;
    
    $html = ob_get_clean();
    ob_clean();
     /* Send JSON response */
    wp_send_json_success(array(
        'html' => $html,
        'stats' => array(
            'total_orders' => number_format($stats->total_orders),
            'pending_orders' => number_format($stats->pending_orders),
            'processing_orders' => number_format($stats->processing_orders),
            'completed_orders' => number_format($stats->completed_orders),
            'total_revenue_formatted' => shop_format_price($stats->total_revenue),
        )
    ));
    exit;
}
    /**
     * Update order status
     */
    public function update_order_status() {
         /* Check admin permission */
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Access denied'));
        }
        
         /* Verify nonce */
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $order_id = intval($_POST['order_id']);
        $new_status = sanitize_text_field($_POST['status']);
        
         /* Validate status */
        $allowed_statuses = array('pending', 'processing', 'shipped', 'delivered', 'completed', 'cancelled');
        if (!in_array($new_status, $allowed_statuses)) {
            wp_send_json_error(array('message' => 'Invalid status'));
        }
        
         /* Update order status */
        global $wpdb;
        $result = $wpdb->update(
            $wpdb->prefix . 'shop_orders',
            array(
                'status' => $new_status,
                'updated_at' => current_time('mysql')
            ),
            array('id' => $order_id),
            array('%s', '%s'),
            array('%d')
        );
        
        if ($result === false) {
            wp_send_json_error(array('message' => 'Failed to update order status'));
        }
        
        /** Log the status change */
        $this->log_order_status_change($order_id, $new_status);

        /** Gửi email thông báo đổi trạng thái */
        shop_send_order_email($order_id, 'status_change');

        wp_send_json_success(array(
            'message'    => 'Order status updated successfully',
            'new_status' => $new_status
        ));
    }
    
    /**
     * Delete order
     */
    public function delete_order() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Access denied'));
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $order_id = intval($_POST['order_id']);
        
        global $wpdb;
        
         /* Delete order items first */
        $wpdb->delete(
            $wpdb->prefix . 'shop_order_items',
            array('order_id' => $order_id),
            array('%d')
        );
        
         /* Delete order */
        $result = $wpdb->delete(
            $wpdb->prefix . 'shop_orders',
            array('id' => $order_id),
            array('%d')
        );
        
        if ($result === false) {
            wp_send_json_error(array('message' => 'Failed to delete order'));
        }
        
        wp_send_json_success(array('message' => 'Order deleted successfully'));
    }
    /**
 * Delete multiple orders
 */
public function delete_bulk_orders() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Access denied'));
    }
    
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
    $order_ids = json_decode(stripslashes($_POST['order_ids']), true);
    
    if (!is_array($order_ids) || empty($order_ids)) {
        wp_send_json_error(array('message' => 'No orders selected'));
    }
    
    global $wpdb;
    $deleted_count = 0;
    
    foreach ($order_ids as $order_id) {
        $order_id = intval($order_id);
        
         /* Delete order items first */
        $wpdb->delete(
            $wpdb->prefix . 'shop_order_items',
            array('order_id' => $order_id),
            array('%d')
        );
        
         /* Delete order */
        $result = $wpdb->delete(
            $wpdb->prefix . 'shop_orders',
            array('id' => $order_id),
            array('%d')
        );
        
        if ($result !== false) {
            $deleted_count++;
        }
    }
    
    wp_send_json_success(array(
        'message' => "$deleted_count orders deleted successfully",
        'deleted_count' => $deleted_count
    ));
}

/**
 * Update multiple orders status
 */
public function update_bulk_order_status() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(array('message' => 'Access denied'));
    }
    
    if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
        wp_die('Security check failed');
    }
    
    $order_ids = json_decode(stripslashes($_POST['order_ids']), true);
    $new_status = sanitize_text_field($_POST['status']);
    
    if (!is_array($order_ids) || empty($order_ids)) {
        wp_send_json_error(array('message' => 'No orders selected'));
    }
    
     /* Validate status */
    $allowed_statuses = array('pending', 'processing', 'shipped', 'delivered', 'cancelled');
    if (!in_array($new_status, $allowed_statuses)) {
        wp_send_json_error(array('message' => 'Invalid status'));
    }
    
    global $wpdb;
    $updated_count = 0;
    
    foreach ($order_ids as $order_id) {
        $order_id = intval($order_id);

        $result = $wpdb->update(
            $wpdb->prefix . 'shop_orders',
            array(
                'status'     => $new_status,
                'updated_at' => current_time('mysql')
            ),
            array('id' => $order_id),
            array('%s', '%s'),
            array('%d')
        );

        if ($result !== false) {
            $updated_count++;
            $this->log_order_status_change($order_id, $new_status);

            /** Gửi email thông báo đổi trạng thái */
            shop_send_order_email($order_id, 'status_change');
        }
    }
    
    wp_send_json_success(array(
        'message' => "$updated_count orders updated successfully",
        'updated_count' => $updated_count
    ));
}
    /**
     * Update customer status
     */
    public function update_customer_status() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Access denied'));
        }
        
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $user_id = intval($_POST['user_id']);
        $action = sanitize_text_field($_POST['customer_action']);
        
        $user = get_user_by('ID', $user_id);
        if (!$user) {
            wp_send_json_error(array('message' => 'User not found'));
        }
        
        switch ($action) {
            case 'activate':
                 /* Remove user from blocked list or activate account */
                delete_user_meta($user_id, 'account_blocked');
                $message = 'Customer account activated';
                break;
                
            case 'block':
                 /* Block user account */
                update_user_meta($user_id, 'account_blocked', true);
                $message = 'Customer account blocked';
                break;
                
            case 'delete':
                 /* Delete user (careful with this) */
                if (!wp_delete_user($user_id)) {
                    wp_send_json_error(array('message' => 'Failed to delete customer'));
                }
                $message = 'Customer deleted successfully';
                break;
                
            default:
                wp_send_json_error(array('message' => 'Invalid action'));
        }
        
        wp_send_json_success(array('message' => $message));
    }
    
    /**
     * Log order status change
     */
    private function log_order_status_change($order_id, $new_status) {
        $log_entry = sprintf(
            '[%s] Order #%d status changed to %s by admin %s',
            current_time('mysql'),
            $order_id,
            $new_status,
            wp_get_current_user()->display_name
        );
        
         /* Log to file */
        $log_file = get_template_directory() . '/shop/logs/orders.log';
        if (file_exists(dirname($log_file))) {
            error_log($log_entry . PHP_EOL, 3, $log_file);
        }
    }
    /**
     * Xử lý AJAX toggle nổi bật sản phẩm
     */
    public function ztteam_toggle_featured() {
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Access denied'));
        }

        $ztteam_product_id = intval($_POST['product_id']);

        if (!wp_verify_nonce($_POST['nonce'], 'ztteam_toggle_featured_' . $ztteam_product_id)) {
            wp_die('Security check failed');
        }

        if (!get_post($ztteam_product_id)) {
            wp_send_json_error(array('message' => 'Product not found'));
        }

        $ztteam_is_featured = shop_is_featured($ztteam_product_id);

        if ($ztteam_is_featured) {
            update_post_meta($ztteam_product_id, '_featured', 'no');
            $ztteam_new_state = false;
        } else {
            update_post_meta($ztteam_product_id, '_featured', 'yes');
            $ztteam_new_state = true;
        }

        wp_send_json_success(array(
            'is_featured' => $ztteam_new_state,
            'icon_class'  => $ztteam_new_state ? 'dashicons-star-filled' : 'dashicons-star-empty',
            'title'       => $ztteam_new_state ? 'Bỏ nổi bật' : 'Đánh dấu nổi bật',
        ));
    }

}

 /* Initialize admin AJAX handlers */
new AdminAjax();