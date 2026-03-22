<?php
/**
 * Admin Orders Management Page
 * Quản lý tất cả đơn hàng cho admin
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

/** Kiểm tra quyền admin **/
ShopDashboardAuth::require_admin();

/** Get filter parameters **/
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

/** Build query **/
global $wpdb;
$where_conditions = array('1=1');
$query_params = array();

if (!empty($status_filter)) {
    $where_conditions[] = 'status = %s';
    $query_params[] = $status_filter;
}

if (!empty($search)) {
    $where_conditions[] = '(order_number LIKE %s OR id IN (SELECT DISTINCT order_id FROM ' . $wpdb->prefix . 'shop_order_items WHERE product_name LIKE %s))';
    $query_params[] = '%' . $search . '%';
    $query_params[] = '%' . $search . '%';
}

if (!empty($date_from)) {
    $where_conditions[] = 'DATE(created_at) >= %s';
    $query_params[] = $date_from;
}

if (!empty($date_to)) {
    $where_conditions[] = 'DATE(created_at) <= %s';
    $query_params[] = $date_to;
}

$where_clause = implode(' AND ', $where_conditions);

/** Get orders with pagination **/
$page = $_GET['paged'] ?? 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

if (!empty($query_params)) {
    $total_orders = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders WHERE $where_clause",
        $query_params
    ));
    
    $final_params = array_merge($query_params, array($per_page, $offset));
    $orders = $wpdb->get_results($wpdb->prepare(
        "SELECT o.*, u.display_name as customer_name, u.user_email as customer_email 
         FROM {$wpdb->prefix}shop_orders o 
         LEFT JOIN {$wpdb->users} u ON o.customer_id = u.ID 
         WHERE $where_clause 
         ORDER BY o.created_at DESC 
         LIMIT %d OFFSET %d",
        $final_params
    ));
} else {
    $total_orders = $wpdb->get_var(
        "SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders WHERE $where_clause"
    );
    
    $orders = $wpdb->get_results(
        "SELECT o.*, u.display_name as customer_name, u.user_email as customer_email 
         FROM {$wpdb->prefix}shop_orders o 
         LEFT JOIN {$wpdb->users} u ON o.customer_id = u.ID 
         WHERE $where_clause 
         ORDER BY o.created_at DESC 
         LIMIT $per_page OFFSET $offset"
    );
}

$total_pages = ceil($total_orders / $per_page);

/** Get order statistics **/
$stats = $wpdb->get_row(
    "SELECT 
        COUNT(*) as total_orders,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
        SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
        SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as completed_orders,
        SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as total_revenue
     FROM {$wpdb->prefix}shop_orders"
);
?>
<div class="bg-white dark:bg-gray-800">
    <div class="px-6 py-6">
        <!-- Breadcrumb -->
        <?php
            $breadcrumb_items = array(
                array(
                    'title' => 'Dashboard',
                    'url' => home_url('/?shop_dashboard=1&module=admin'),
                ),
                array(
                    'title' => 'All Orders',
                )
            );
            echo dashboard_render_breadcrumb($breadcrumb_items);
            ?>

        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <div
                        class="flex items-center justify-center w-12 h-12 shadow-lg bg-gradient-to-br from-primary-600 to-primary-800 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        <?php echo dashboard_get_page_title('admin', 'orders');?></h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Theo dõi và quản lý tất cả đơn hàng</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex mt-4 space-x-3 sm:mt-0">

            </div>
        </div>
    </div>
</div>
<div class="p-4 space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 gap-6 sm:grid-cols-2 lg:grid-cols-4">

        <!-- Pending Orders -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg dark:bg-yellow-900">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Pending</p>
                    <p data-stat="pending_orders" class="text-2xl font-bold text-gray-900 dark:text-white">
                       <?php echo number_format($stats->pending_orders ?? 0); ?>
                </div>
            </div>
        </div>

        <!-- Processing Orders -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg dark:bg-blue-900">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Processing</p>
                    <p data-stat="processing_orders" class="text-2xl font-bold text-gray-900 dark:text-white">
                        <?php echo number_format($stats->processing_orders ?? 0); ?></p>
                </div>
            </div>
        </div>

        <!-- Completed Orders -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg dark:bg-green-900">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Completed</p>
                    <p data-stat="completed_orders" class="text-2xl font-bold text-gray-900 dark:text-white">
                        <?php echo number_format($stats->completed_orders ?? 0); ?></p>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg dark:bg-purple-900">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z">
                        </path>
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z"
                            clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Revenue</p>
                    <p data-stat="total_revenue" class="text-2xl font-bold text-gray-900 dark:text-white">
                        <?php echo shop_format_price($stats->total_revenue); ?></p>
                </div>
            </div>
        </div>

    </div>

    <!-- Filters -->
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
        <form method="GET" id="filter-form" class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <input type="hidden" name="shop_dashboard" value="1">
            <input type="hidden" name="module" value="admin">
            <input type="hidden" name="page" value="orders">

            <!-- Search -->
            <div>
                <label for="search"
                    class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Search</label>
                <input type="text" id="search" name="search" value="<?php echo esc_attr($search); ?>"
                    placeholder="Order number or product..."
                    class="block w-full px-3 py-2 text-sm text-gray-900 placeholder-gray-500 bg-gray-100 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400">
            </div>

            <!-- Status Filter -->
            <div>
                <label for="status"
                    class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                <select id="status" name="status" onchange="applyFilters()"
                    class="block w-full px-3 py-2 text-sm text-gray-900 bg-gray-100 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
                    <option value="">All Status</option>
                    <option value="pending" <?php selected($status_filter, 'pending'); ?>>Pending</option>
                    <option value="processing" <?php selected($status_filter, 'processing'); ?>>Processing</option>
                    <option value="shipped" <?php selected($status_filter, 'shipped'); ?>>Shipped</option>
                    <option value="delivered" <?php selected($status_filter, 'delivered'); ?>>Delivered</option>
                    <option value="cancelled" <?php selected($status_filter, 'cancelled'); ?>>Cancelled</option>
                </select>
            </div>

            <!-- Date From -->
            <div>
                <label for="date_from" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">From
                    Date</label>
                <input type="date" id="date_from" name="date_from" value="<?php echo esc_attr($date_from); ?>"
                    onchange="applyFilters()"
                    class="block w-full px-3 py-2 text-sm text-gray-900 bg-gray-100 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
            </div>

            <!-- Date To -->
            <div>
                <label for="date_to" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">To
                    Date</label>
                <input type="date" id="date_to" name="date_to" value="<?php echo esc_attr($date_to); ?>"
                    onchange="applyFilters()"
                    class="block w-full px-3 py-2 text-sm text-gray-900 bg-gray-100 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-white">
            </div>

        </form>
    </div>

    <!-- Orders Table -->
    <?php if (!empty($orders)): ?>
    <div id="orders-container">
        <!-- Desktop Table -->
        <div class="hidden overflow-hidden bg-white lg:block dark:bg-gray-800 rounded-xl">
            <!-- Bulk Actions Toolbar -->
            <div class="p-4 bg-white dark:bg-gray-900 rounded-t-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <select id="bulk-action"
                            class="px-3 py-2 text-sm text-gray-700 bg-gray-100 rounded-md dark:bg-gray-700 dark:text-white focus:outline-none">
                            <option value="">Choose Action</option>
                            <option value="delete">Delete Selected</option>
                            <option value="status-processing">Mark as Processing</option>
                            <option value="status-shipped">Mark as Shipped</option>
                            <option value="status-delivered">Mark as Delivered</option>
                            <option value="status-cancelled">Mark as Cancelled</option>
                        </select>
                        <button onclick="executeBulkAction()"
                            class="px-4 py-2 text-sm font-medium text-white rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            Apply
                        </button>
                    </div>
                    <div class="text-sm text-gray-500 dark:text-white">
                        <span id="selected-count">0</span> orders selected
                    </div>
                </div>
            </div>
            <!-- Table Header -->
            <div class="px-6 py-4 bg-gray-100 dark:bg-gray-700">
                <div class="grid grid-cols-12 gap-4 text-sm font-medium text-gray-900 dark:text-white">
                    <div class="flex items-center col-span-1 w-fit">
                        <input type="checkbox" id="select-all"
                            class="w-4 h-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500"
                            onchange="toggleSelectAll(this)">
                    </div>
                    <div class="col-span-2">Order</div>
                    <div class="col-span-2">Customer</div>
                    <div class="col-span-2">Status</div>
                    <div class="col-span-2">Payment</div>
                    <div class="col-span-1">Total</div>
                </div>
            </div>

            <!-- Orders -->
            <div class="divide-y divide-gray-50/10 dark:divide-gray-800">
                <?php foreach ($orders as $order): ?>
                <div class="px-6 py-4 transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <div class="grid items-center grid-cols-12 gap-4">
                        <!-- Checkbox -->
                        <div class="col-span-1">
                            <input type="checkbox" name="selected_orders[]" value="<?php echo $order->id; ?>"
                                class="w-4 h-4 border-gray-300 rounded order-checkbox text-primary-600 focus:ring-primary-500">
                        </div>
                        <!-- Order Number -->
                        <div class="col-span-2">
                            <div class="font-medium text-gray-900 dark:text-white">
                                <?php echo esc_html($order->order_number); ?>
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                ID: #<?php echo $order->id; ?>
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                <?php echo date('M j, Y', strtotime($order->created_at)); ?>
                            </div>
                        </div>

                        <!-- Customer -->
                        <div class="col-span-2">
                            <div class="font-medium text-gray-900 dark:text-white">
                                <?php echo esc_html($order->customer_name ?: 'Guest'); ?>
                            </div>
                            <div class="text-sm text-gray-500 truncate dark:text-gray-400">
                                <?php echo esc_html($order->customer_email); ?>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-span-2">
                            <?php
                        $status_class = dashboard_get_order_status_class($order->status);
                        ?>
                            <select onchange="updateOrderStatus(<?php echo $order->id; ?>, this.value)"
                                class="text-xs font-medium px-2 py-1 rounded-full border-0 focus:ring-2 focus:ring-primary-500 <?php echo $status_class; ?>">
                                <option value="pending" <?php selected($order->status, 'pending'); ?>>Pending</option>
                                <option value="processing" <?php selected($order->status, 'processing'); ?>>Processing
                                </option>
                                <option value="shipped" <?php selected($order->status, 'shipped'); ?>>Shipped</option>
                                <option value="delivered" <?php selected($order->status, 'delivered'); ?>>Delivered
                                </option>
                                <option value="cancelled" <?php selected($order->status, 'cancelled'); ?>>Cancelled
                                </option>
                            </select>
                        </div>

                        <!-- Payment -->
                        <div class="col-span-2">
                            <span class="text-xs text-gray-900 dark:text-white">
                                <?php echo $order->payment_method === 'sepay' ? 'SePay' : 'COD'; ?>
                            </span>
                            <?php echo dashboard_render_status_badge($order->payment_status, 'payment');?>
                        </div>


                        <!-- Total -->
                        <div class="col-span-1">
                            <?php
                        $items_count = $wpdb->get_var($wpdb->prepare(
                            "SELECT COUNT(*) FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d",
                            $order->id
                        ));
                        ?>
                            <span class="text-sm text-gray-900 dark:text-white"><?php echo $items_count; ?> items</span>
                            <div class="font-medium text-gray-900 dark:text-white">
                                <?php echo shop_format_price($order->total); ?>
                            </div>
                        </div>
                        <!-- Actions -->
                        <div class="col-span-2">
                            <div class="flex justify-end space-x-2">
                                <button onclick="viewOrderDetails(<?php echo $order->id; ?>)"
                                    class="relative flex items-center justify-center w-8 h-8 text-blue-800 transition-all duration-200 ease-in-out bg-blue-100 rounded-lg group hover:text-blue-100 hover:bg-blue-700 dark:text-blue-100 dark:bg-blue-800"
                                    title="View Order">
                                    <i class="text-sm fas fa-eye"></i>
                                    <!-- Tooltip -->
                                    <span
                                        class="absolute px-2 py-1 mb-2 text-xs text-white transition-opacity duration-200 transform -translate-x-1/2 bg-gray-800 rounded opacity-0 bottom-full left-1/2 group-hover:opacity-100 whitespace-nowrap">
                                        View Order
                                    </span>
                                </button>

                                <button onclick="printOrder(<?php echo $order->id; ?>)"
                                    class="relative flex items-center justify-center w-8 h-8 text-yellow-800 transition-all duration-200 ease-in-out bg-yellow-100 rounded-lg group hover:text-yellow-100 hover:bg-yellow-700 dark:text-yellow-100 dark:bg-yellow-800"
                                    title="Print Order">
                                    <i class="text-sm fas fa-print"></i>
                                    <!-- Tooltip -->
                                    <span
                                        class="absolute px-2 py-1 mb-2 text-xs text-white transition-opacity duration-200 transform -translate-x-1/2 bg-gray-800 rounded opacity-0 bottom-full left-1/2 group-hover:opacity-100 whitespace-nowrap">
                                        Print Order
                                    </span>
                                </button>

                                <button onclick="deleteOrder(<?php echo $order->id; ?>)"
                                    class="relative flex items-center justify-center w-8 h-8 text-red-800 transition-all duration-200 ease-in-out bg-red-100 rounded-lg group hover:text-red-100 hover:bg-red-700 dark:text-red-100 dark:bg-red-800"
                                    title="Delete Order">
                                    <i class="text-sm fas fa-trash"></i>
                                    <!-- Tooltip -->
                                    <span
                                        class="absolute px-2 py-1 mb-2 text-xs text-white transition-opacity duration-200 transform -translate-x-1/2 bg-gray-800 rounded opacity-0 bottom-full left-1/2 group-hover:opacity-100 whitespace-nowrap">
                                        Delete Order
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>

        <!-- Mobile Cards -->
        <div class="space-y-4 lg:hidden">
            <?php foreach ($orders as $order): ?>
            <div class="p-4 bg-white shadow-sm dark:bg-gray-800 rounded-xl">

                <!-- Order Header -->
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="font-medium text-gray-900 dark:text-white">
                            <?php echo esc_html($order->order_number); ?>
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            <?php echo date('M j, Y g:i A', strtotime($order->created_at)); ?>
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="font-medium text-gray-900 dark:text-white">
                            <?php echo shop_format_price($order->total); ?>
                        </div>
                        <?php
                    $items_count = $wpdb->get_var($wpdb->prepare(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d",
                        $order->id
                    ));
                    ?>
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            <?php echo $items_count; ?> items
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="mb-3">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                        <?php echo esc_html($order->customer_name ?: 'Guest'); ?>
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        <?php echo esc_html($order->customer_email); ?>
                    </p>
                </div>

                <!-- Status and Payment -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex space-x-2">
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
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $status_class; ?>">
                            <?php echo ucfirst($order->status); ?>
                        </span>

                        <?php
                    $payment_colors = array(
                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                        'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                        'failed' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                    );
                    $payment_class = $payment_colors[$order->payment_status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
                    ?>
                        <span
                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium <?php echo $payment_class; ?>">
                            <?php echo $order->payment_method === 'sepay' ? 'SePay' : 'COD'; ?>
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex flex-wrap gap-2">
                    <button onclick="viewOrderDetails(<?php echo $order->id; ?>)"
                        class="flex-1 px-3 py-2 text-sm font-medium rounded-md text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900 hover:bg-primary-100 dark:hover:bg-primary-800">
                        View Details
                    </button>

                    <!-- Status Update -->
                    <select onchange="updateOrderStatus(<?php echo $order->id; ?>, this.value)"
                        data-original-value="<?php echo $order->status; ?>"
                        class="px-3 py-2 text-sm text-gray-900 bg-white border border-gray-300 rounded-md dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500">
                        <option value="pending" <?php selected($order->status, 'pending'); ?>>Pending</option>
                        <option value="processing" <?php selected($order->status, 'processing'); ?>>Processing</option>
                        <option value="shipped" <?php selected($order->status, 'shipped'); ?>>Shipped</option>
                        <option value="delivered" <?php selected($order->status, 'delivered'); ?>>Delivered</option>
                        <option value="cancelled" <?php selected($order->status, 'cancelled'); ?>>Cancelled</option>
                    </select>

                    <button onclick="printOrder(<?php echo $order->id; ?>)"
                        class="px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-md dark:text-gray-400 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600">
                        Print
                    </button>
                </div>

            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="px-6 py-4 my-4 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex flex-col items-center justify-between sm:flex-row">
                <div class="mb-4 text-sm text-gray-700 dark:text-gray-300 sm:mb-0">
                    Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $per_page, $total_orders); ?>
                    of <?php echo number_format($total_orders); ?> orders
                </div>
                <div class="flex flex-wrap justify-center gap-2">
                    <?php if ($page > 1): ?>
                    <a href="<?php echo add_query_arg('paged', $page - 1); ?>"
                        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Previous
                    </a>
                    <?php endif; ?>

                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                    <a href="<?php echo add_query_arg('paged', $i); ?>"
                        class="px-3 py-2 text-sm font-medium <?php echo $i == $page ? 'text-white bg-primary-600 border-primary-600' : 'text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700'; ?> rounded-md">
                        <?php echo $i; ?>
                    </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                    <a href="<?php echo add_query_arg('paged', $page + 1); ?>"
                        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Next
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php else: ?>

    <!-- Empty State -->
    <div
        class="p-12 text-center bg-white border border-gray-200 shadow-sm dark:bg-gray-800 rounded-xl dark:border-gray-700">
        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
            </path>
        </svg>
        <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No orders found</h3>
        <p class="mb-6 text-gray-500 dark:text-gray-400">
            <?php if (!empty($search) || !empty($status_filter) || !empty($date_from) || !empty($date_to)): ?>
            No orders match your current filters. Try adjusting your search criteria.
            <?php else: ?>
            No orders have been placed yet. Orders will appear here once customers start purchasing.
            <?php endif; ?>
        </p>
        <a href="<?php echo home_url('/?shop_dashboard=1&module=admin&page=orders'); ?>"
            class="inline-flex items-center px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:focus:ring-offset-gray-800">
            Clear Filters
        </a>
    </div>

    <?php endif; ?>

</div>
<!-- Order Detail Modal -->
<div id="order-detail-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">

        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 dark:bg-gray-900 dark:bg-opacity-75"
            onclick="closeOrderModal()"></div>

        <!-- Modal content -->
        <div
            class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl dark:bg-gray-800 sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">

            <!-- Modal Header -->
            <div class="px-6 py-4 bg-gray-100 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white" id="modal-order-title">
                        Order Details
                    </h3>
                    <button onclick="closeOrderModal()"
                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="px-6 py-4 overflow-y-auto bg-white dark:bg-gray-800 max-h-96" id="modal-order-content">
                <div class="py-8 text-center">
                    <svg class="w-8 h-8 mx-auto animate-spin text-primary-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <p class="mt-2 text-gray-500 dark:text-gray-400">Loading order details...</p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex justify-end px-6 py-4 space-x-3 bg-gray-50 dark:bg-gray-700">
                <button onclick="printOrderModal()"
                    class="px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="inline w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z"
                            clip-rule="evenodd"></path>
                    </svg>
                    Print Order
                </button>
            </div>

        </div>
    </div>
</div>
<script>
if (typeof shop_ajax === 'undefined') {
    window.shop_ajax = {
        ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
        nonce: '<?php echo wp_create_nonce('shop_nonce'); ?>'
    };
}
let currentOrderId = null;

/** View order details **/
function viewOrderDetails(orderId) {
    currentOrderId = orderId;

    /** Show modal **/
    document.getElementById('order-detail-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';

    /** Load order details via AJAX **/
    fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'get_order_details',
                order_id: orderId,
                nonce: shop_ajax.nonce
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('modal-order-title').textContent = 'Order #' + data.data.order_number;
                document.getElementById('modal-order-content').innerHTML = data.data.html;
            } else {
                document.getElementById('modal-order-content').innerHTML =
                    '<div class="py-8 text-center"><p class="text-red-600 dark:text-red-400">Error loading order details</p></div>';
            }
        })
        .catch(error => {
            document.getElementById('modal-order-content').innerHTML =
                '<div class="py-8 text-center"><p class="text-red-600 dark:text-red-400">Error loading order details</p></div>';
        });
}

/** Close modal **/
function closeOrderModal() {
    document.getElementById('order-detail-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentOrderId = null;
}

/** Print order **/
function printOrderModal() {
    if (currentOrderId) {
        /** Open print window **/
        const printWindow = window.open(
            `<?php echo home_url('/?print_order='); ?>${currentOrderId}`,
            'print-order',
            'width=800,height=600,scrollbars=yes'
        );
        printWindow.focus();
    }
}

/** Close modal on Escape key **/
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('order-detail-modal').classList.contains('hidden')) {
        closeOrderModal();
    }
});

/** Update order status với dark mode support **/
function updateOrderStatus(orderId, newStatus) {
    if (!confirm('Are you sure you want to change the order status?')) {
        return;
    }

    const selectElement = event.target;
    const originalValue = selectElement.getAttribute('data-original-value') || selectElement.value;

    /** Show loading state **/
    selectElement.disabled = true;
    selectElement.style.opacity = '0.5';

    fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'update_order_status',
                order_id: orderId,
                status: newStatus,
                nonce: shop_ajax.nonce
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Order status updated successfully', 'success');

                /** Update select styling based on new status **/
                updateSelectStyling(selectElement, newStatus);
                selectElement.setAttribute('data-original-value', newStatus);

                /** Reload page after short delay **/
                setTimeout(() => location.reload(), 1500);
            } else {
                showToast(data.data.message || 'Error updating order status', 'error');
                /** Revert select value **/
                selectElement.value = originalValue;
            }
        })
        .catch(error => {
            showToast('Error updating order status', 'error');
            selectElement.value = originalValue;
        })
        .finally(() => {
            selectElement.disabled = false;
            selectElement.style.opacity = '1';
        });
}

/** Update select styling based on status **/
function updateSelectStyling(selectElement, status) {
    /** Remove all status classes **/
    selectElement.className = selectElement.className.replace(/bg-\w+-100 text-\w+-800/g, '');

    /** Add new status classes **/
    const statusClasses = {
        'pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        'processing': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        'shipped': 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
        'delivered': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        'cancelled': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    };

    if (statusClasses[status]) {
        selectElement.className += ' ' + statusClasses[status];
    }
}

/** Cancel order **/
function cancelOrder(orderId) {
    if (!confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
        return;
    }

    updateOrderStatus(orderId, 'cancelled');
}

/** Apply filters via AJAX **/
function applyFilters() {
    const form = document.getElementById('filter-form');
    const formData = new FormData(form);
    /** Add AJAX action **/
    formData.append('action', 'filter_orders');
    formData.append('nonce', shop_ajax.nonce);

    /** Show loading state **/
    const tableContainer = document.querySelector(
        '.bg-white.rounded-xl.shadow-sm.border.border-gray-200.overflow-hidden');
    if (tableContainer) {
        tableContainer.style.opacity = '0.5';
        tableContainer.style.pointerEvents = 'none';
    }

    /** Make AJAX request **/
    fetch(shop_ajax.ajax_url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {

                /** Update table content **/
                const ordersContainer = document.querySelector('#orders-container');
                if (ordersContainer) {
                    ordersContainer.innerHTML = data.data.html;
                }

                /** Update stats **/
                if (data.data.stats) {
                    updateStatsCards(data.data.stats);
                }

                showToast('Filters applied', 'success');
            } else {
                showToast('Error applying filters', 'error');
            }
        })
        .catch(error => {
            showToast('Error applying filters', 'error');
            console.error('Filter error:', error);
        })
        .finally(() => {
            /** Remove loading state **/
            if (tableContainer) {
                tableContainer.style.opacity = '1';
                tableContainer.style.pointerEvents = 'auto';
            }
        });
}
/** THÊM sau function applyFilters() **/
document.addEventListener('DOMContentLoaded', function() {
    /** Search input event listener **/
    const searchInput = document.getElementById('search');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                applyFilters();
            }, 500);  /* Delay 500ms để tránh gọi liên tục */
        });
    }

    /** Form submit event **/
    const filterForm = document.getElementById('filter-form');
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            applyFilters();
        });
    }

});

/** Update stats cards **/
function updateStatsCards(stats) {
    /** Update stats values if elements exist **/
    const statsMapping = {
        'total_orders': stats.total_orders,
        'pending_orders': stats.pending_orders,
        'processing_orders': stats.processing_orders,
        'completed_orders': stats.completed_orders,
        'total_revenue': stats.total_revenue_formatted
    };

    Object.keys(statsMapping).forEach(key => {
        const element = document.querySelector(`[data-stat="${key}"]`);
        if (element) {
            element.textContent = statsMapping[key];
        }
    });
}

 /* Toggle select all checkboxes */
function toggleSelectAll(selectAllCheckbox) {
    const checkboxes = document.querySelectorAll('.order-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
    updateSelectedCount();
}

 /* Update selected count */
function updateSelectedCount() {
    const selectedCheckboxes = document.querySelectorAll('.order-checkbox:checked');
    document.getElementById('selected-count').textContent = selectedCheckboxes.length;
}

 /* Add event listeners to checkboxes */
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.order-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
});

 /* Execute bulk action */
function executeBulkAction() {
    const action = document.getElementById('bulk-action').value;
    const selectedCheckboxes = document.querySelectorAll('.order-checkbox:checked');

    if (!action) {
        showToast('Please select an action', 'error');
        return;
    }

    if (selectedCheckboxes.length === 0) {
        showToast('Please select orders to perform action', 'error');
        return;
    }

    const orderIds = Array.from(selectedCheckboxes).map(cb => cb.value);

    if (action === 'delete') {
        if (!confirm(
                `Are you sure you want to delete ${orderIds.length} selected orders? This action cannot be undone.`)) {
            return;
        }
        deleteBulkOrders(orderIds);
    } else if (action.startsWith('status-')) {
        const newStatus = action.replace('status-', '');
        if (!confirm(`Are you sure you want to change status of ${orderIds.length} orders to "${newStatus}"?`)) {
            return;
        }
        updateBulkOrderStatus(orderIds, newStatus);
    }
}

 /* Delete single order */
function deleteOrder(orderId) {
    if (!confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
        return;
    }

    fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'delete_order',
                order_id: orderId,
                nonce: shop_ajax.nonce
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Order deleted successfully', 'success');
                 /* Remove row from table */
                const row = document.querySelector(`input[value="${orderId}"]`).closest('.px-6');
                row.remove();
                updateSelectedCount();
            } else {
                showToast(data.data.message || 'Error deleting order', 'error');
            }
        })
        .catch(error => {
            showToast('Error deleting order', 'error');
        });
}

 /* Delete multiple orders */
function deleteBulkOrders(orderIds) {
    fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'delete_bulk_orders',
                order_ids: JSON.stringify(orderIds),
                nonce: shop_ajax.nonce
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(`${orderIds.length} orders deleted successfully`, 'success');
                 /* Reload page to reflect changes */
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.data.message || 'Error deleting orders', 'error');
            }
        })
        .catch(error => {
            showToast('Error deleting orders', 'error');
        });
}

 /* Update multiple orders status */
function updateBulkOrderStatus(orderIds, newStatus) {
    fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'update_bulk_order_status',
                order_ids: JSON.stringify(orderIds),
                status: newStatus,
                nonce: shop_ajax.nonce
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(`${orderIds.length} orders updated successfully`, 'success');
                 /* Reload page to reflect changes */
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(data.data.message || 'Error updating orders', 'error');
            }
        })
        .catch(error => {
            showToast('Error updating orders', 'error');
        });
}
</script>