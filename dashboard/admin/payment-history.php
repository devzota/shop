<?php
/**
 * Admin Payment History Management Page
 * Quản lý lịch sử thanh toán cho admin
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

 /* Kiểm tra quyền admin */
ShopDashboardAuth::require_admin();

 /* Get filter parameters */
$payment_method_filter = $_GET['payment_method'] ?? '';
$payment_status_filter = $_GET['payment_status'] ?? '';
$search = $_GET['search'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

 /* Build query */
global $wpdb;
$where_conditions = array('1=1');
$query_params = array();

if (!empty($payment_method_filter)) {
    $where_conditions[] = 'payment_method = %s';
    $query_params[] = $payment_method_filter;
}

if (!empty($payment_status_filter)) {
    $where_conditions[] = 'payment_status = %s';
    $query_params[] = $payment_status_filter;
}

if (!empty($search)) {
    $where_conditions[] = '(order_number LIKE %s OR id IN (SELECT DISTINCT customer_id FROM ' . $wpdb->users . ' WHERE display_name LIKE %s OR user_email LIKE %s))';
    $query_params[] = '%' . $search . '%';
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

 /* Get orders with pagination */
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

 /* Get payment statistics */
$stats = $wpdb->get_row(
    "SELECT 
        SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as total_revenue,
        SUM(CASE WHEN payment_status = 'completed' AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE()) THEN total ELSE 0 END) as monthly_revenue,
        SUM(CASE WHEN payment_method = 'sepay' AND payment_status = 'completed' THEN total ELSE 0 END) as sepay_revenue,
        SUM(CASE WHEN payment_method = 'cod' AND payment_status = 'completed' THEN total ELSE 0 END) as cod_revenue,
        COUNT(CASE WHEN payment_status = 'failed' THEN 1 END) as failed_payments,
        COUNT(*) as total_transactions
     FROM {$wpdb->prefix}shop_orders"
);

 /* Initialize SePay integration to get transaction IDs */
$sepay_available = class_exists('SepayIntegration');
if ($sepay_available) {
    $sepay = new SepayIntegration();
}
?>

<div class="bg-white dark:bg-gray-800">
    <div class="px-6 py-6">
        <!-- Breadcrumb -->
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary dark:text-gray-400 dark:hover:text-white">
                        <i class="mr-2 fas fa-home"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="mx-2 text-gray-400 fas fa-chevron-right"></i>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Payment History</span>
                    </div>
                </li>
            </ol>
        </nav>
        
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-center w-12 h-12 shadow-lg bg-gradient-to-br from-green-600 to-green-800 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"></path>
                        </svg>
                    </div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Payment History</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Quản lý và theo dõi lịch sử thanh toán</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="p-4 space-y-6">  
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        
        <!-- Total Revenue -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg dark:bg-green-900">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Tổng doanh thu</p>
                    <p data-stat="total_revenue" class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo shop_format_price($stats->total_revenue ?? 0); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Monthly Revenue -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg dark:bg-blue-900">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Doanh thu tháng này</p>
                    <p data-stat="monthly_revenue" class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo shop_format_price($stats->monthly_revenue ?? 0); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Total Transactions -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg dark:bg-purple-900">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Tổng giao dịch</p>
                    <p data-stat="total_transactions" class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo number_format($stats->total_transactions ?? 0); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Failed Payments -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg dark:bg-red-900">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Thanh toán thất bại</p>
                    <p data-stat="failed_payments" class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo number_format($stats->failed_payments ?? 0); ?></p>
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- Filters -->
    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
        <form method="GET" id="filter-form" class="grid grid-cols-1 gap-4 md:grid-cols-5">
            <input type="hidden" name="shop_dashboard" value="1">
            <input type="hidden" name="module" value="admin">
            <input type="hidden" name="page" value="payment-history">
            
            <!-- Search -->
            <div>
                <label for="search" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Tìm kiếm</label>
                <input type="text" id="search" name="search" value="<?php echo esc_attr($search); ?>"
                    placeholder="Số đơn hàng, tên khách hàng..."
                    class="block w-full px-3 py-2 text-sm text-gray-900 placeholder-gray-500 bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white dark:placeholder-gray-400">
            </div>
            
            <!-- Payment Method Filter -->
            <div>
                <label for="payment_method" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Phương thức</label>
                <select id="payment_method" name="payment_method" onchange="applyFilters()"
                        class="block w-full px-3 py-2 text-sm text-gray-900 placeholder-gray-500 bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                    <option value="">Tất cả</option>
                    <option value="sepay" <?php selected($payment_method_filter, 'sepay'); ?>>SePay</option>
                    <option value="cod" <?php selected($payment_method_filter, 'cod'); ?>>COD</option>
                </select>
            </div>
            
            <!-- Payment Status Filter -->
            <div>
                <label for="payment_status" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Trạng thái</label>
                <select id="payment_status" name="payment_status" onchange="applyFilters()"
                        class="block w-full px-3 py-2 text-sm text-gray-900 placeholder-gray-500 bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                    <option value="">Tất cả</option>
                    <option value="pending" <?php selected($payment_status_filter, 'pending'); ?>>Chờ xử lý</option>
                    <option value="completed" <?php selected($payment_status_filter, 'completed'); ?>>Hoàn thành</option>
                    <option value="failed" <?php selected($payment_status_filter, 'failed'); ?>>Thất bại</option>
                </select>
            </div>
            
            <!-- Date From -->
            <div>
                <label for="date_from" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Từ ngày</label>
                <input type="date" id="date_from" name="date_from" value="<?php echo esc_attr($date_from); ?>" onchange="applyFilters()"
                    class="block w-full px-3 py-2 text-sm text-gray-900 placeholder-gray-500 bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
            </div>
            
            <!-- Date To -->
            <div>
                <label for="date_to" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Đến ngày</label>
                <input type="date" id="date_to" name="date_to" value="<?php echo esc_attr($date_to); ?>" onchange="applyFilters()"
                    class="block w-full px-3 py-2 text-sm text-gray-900 placeholder-gray-500 bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
            </div>

        </form>
    </div>
    
    <!-- Payment History Table -->
    <?php if (!empty($orders)): ?>
    <div id="orders-container">
        <!-- Desktop Table -->
        <div class="hidden overflow-hidden bg-white lg:block dark:bg-gray-800 rounded-xl">
            
            <!-- Table Header -->
            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700">
                <div class="grid grid-cols-12 gap-4 text-sm font-medium text-gray-900 dark:text-white">
                    <div class="col-span-2">Đơn hàng</div>
                    <div class="col-span-2">Khách hàng</div>
                    <div class="col-span-1">Ngày</div>
                    <div class="col-span-2">Phương thức</div>
                    <div class="col-span-2">Trạng thái</div>
                    <div class="col-span-2">Số tiền</div>
                    <div class="col-span-1">Chi tiết</div>
                </div>
            </div>
            
            <!-- Payment History -->
            <div class="divide-y divide-gray-50/10 dark:divide-gray-800">
                <?php foreach ($orders as $order): ?>
                <div class="px-6 py-4 transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <div class="grid items-center grid-cols-12 gap-4">
                        
                        <!-- Order Number -->
                        <div class="col-span-2">
                            <div class="font-medium text-gray-900 dark:text-white">
                                <?php echo esc_html($order->order_number); ?>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                ID: #<?php echo $order->id; ?>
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
                        
                        <!-- Date -->
                        <div class="col-span-1">
                            <div class="text-sm text-gray-900 dark:text-white">
                                <?php echo date('M j', strtotime($order->created_at)); ?>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <?php echo date('Y', strtotime($order->created_at)); ?>
                            </div>
                        </div>
                        
                        <!-- Payment Method -->
                        <div class="col-span-2">
                            <div class="flex items-center space-x-2">
                                <?php if ($order->payment_method === 'sepay'): ?>
                                    <div class="p-1 bg-blue-100 rounded dark:bg-blue-900">
                                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"></path>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">SePay</span>
                                <?php else: ?>
                                    <div class="p-1 bg-green-100 rounded dark:bg-green-900">
                                        <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">COD</span>
                                <?php endif; ?>
                            </div>
                            <?php if ($order->payment_method === 'sepay' && $sepay_available): ?>
                                <?php $transaction_id = $sepay->get_sepay_transaction_id($order->id); ?>
                                <?php if ($transaction_id): ?>
                                    <div class="font-mono text-xs text-blue-600 dark:text-blue-400">
                                        TX: <?php echo esc_html($transaction_id); ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Payment Status -->
                        <div class="col-span-2">
                            <?php
                            $payment_colors = array(
                                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                'failed' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                            );
                            $payment_class = $payment_colors[$order->payment_status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
                            ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $payment_class; ?>">
                                <?php 
                                $payment_labels = array(
                                    'pending' => 'Chờ xử lý',
                                    'completed' => 'Hoàn thành', 
                                    'failed' => 'Thất bại'
                                );
                                echo $payment_labels[$order->payment_status] ?? ucfirst($order->payment_status);
                                ?>
                            </span>
                        </div>
                        
                        <!-- Amount -->
                        <div class="col-span-2">
                            <div class="font-medium text-gray-900 dark:text-white">
                                <?php echo shop_format_price($order->total); ?>
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="col-span-1">
                            <button onclick="viewOrderDetails(<?php echo $order->id; ?>)" 
                                    class="px-2 py-1 text-xs font-medium text-blue-600 bg-blue-100 rounded hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-200 dark:hover:bg-blue-800">
                                Xem
                            </button>
                        </div>
                        
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
        </div>
        
        <!-- Mobile Cards -->
        <div class="space-y-4 lg:hidden">
            <?php foreach ($orders as $order): ?>
            <div class="p-4 bg-white dark:bg-gray-800 rounded-xl">
                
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
                
                <!-- Payment Method & Status -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <?php if ($order->payment_method === 'sepay'): ?>
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded dark:bg-blue-900 dark:text-blue-200">
                                SePay
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded dark:bg-green-900 dark:text-green-200">
                                COD
                            </span>
                        <?php endif; ?>
                        
                        <?php
                        $payment_colors = array(
                            'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                            'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                            'failed' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                        );
                        $payment_class = $payment_colors[$order->payment_status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
                        ?>
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded <?php echo $payment_class; ?>">
                            <?php 
                            $payment_labels = array(
                                'pending' => 'Chờ xử lý',
                                'completed' => 'Hoàn thành', 
                                'failed' => 'Thất bại'
                            );
                            echo $payment_labels[$order->payment_status] ?? ucfirst($order->payment_status);
                            ?>
                        </span>
                    </div>
                </div>
                
                <!-- Transaction ID -->
                <?php if ($order->payment_method === 'sepay' && $sepay_available): ?>
                    <?php $transaction_id = $sepay->get_sepay_transaction_id($order->id); ?>
                    <?php if ($transaction_id): ?>
                        <div class="mb-3">
                            <p class="text-xs text-gray-500 dark:text-gray-400">Transaction ID:</p>
                            <p class="font-mono text-sm text-blue-600 dark:text-blue-400"><?php echo esc_html($transaction_id); ?></p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                
                <!-- Actions -->
                <div class="flex gap-2">
                    <button onclick="viewOrderDetails(<?php echo $order->id; ?>)" 
                            class="flex-1 px-3 py-2 text-sm font-medium text-blue-600 bg-blue-100 rounded hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-200 dark:hover:bg-blue-800">
                        Xem chi tiết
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
                    Hiển thị <?php echo $offset + 1; ?> đến <?php echo min($offset + $per_page, $total_orders); ?> 
                    trong tổng số <?php echo number_format($total_orders); ?> giao dịch
                </div>
                <div class="flex flex-wrap justify-center gap-2">
                    <?php if ($page > 1): ?>
                    <a href="<?php echo add_query_arg('paged', $page - 1); ?>" 
                       class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Trước
                    </a>
                    <?php endif; ?>
                    
                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                    <a href="<?php echo add_query_arg('paged', $i); ?>" 
                       class="px-3 py-2 text-sm font-medium <?php echo $i == $page ? 'text-white bg-primary-600' : 'text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800  hover:bg-gray-50 dark:hover:bg-gray-700'; ?>  rounded-md">
                        <?php echo $i; ?>
                    </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                    <a href="<?php echo add_query_arg('paged', $page + 1); ?>" 
                       class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Sau
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
    </div>
    
    <?php else: ?>
    
    <!-- Empty State -->
    <div class="p-12 text-center bg-white dark:bg-gray-800 rounded-xl">
        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">Không tìm thấy giao dịch</h3>
        <p class="mb-6 text-gray-500 dark:text-gray-400">
            <?php if (!empty($search) || !empty($payment_method_filter) || !empty($payment_status_filter) || !empty($date_from) || !empty($date_to)): ?>
                Không có giao dịch nào phù hợp với bộ lọc hiện tại. Thử điều chỉnh tiêu chí tìm kiếm.
            <?php else: ?>
                Chưa có giao dịch thanh toán nào. Giao dịch sẽ xuất hiện ở đây khi khách hàng bắt đầu mua hàng.
            <?php endif; ?>
        </p>
        <a href="<?php echo home_url('/?shop_dashboard=1&module=admin&page=payment-history'); ?>" 
           class="inline-flex items-center px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:focus:ring-offset-gray-800">
            Xóa bộ lọc
        </a>
    </div>
    
    <?php endif; ?>
    
</div>

<!-- Order Detail Modal - Sử dụng lại modal từ orders page -->
<div id="order-detail-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        
        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 dark:bg-gray-900 dark:bg-opacity-75" onclick="closeOrderModal()"></div>
        
        <!-- Modal content -->
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl dark:bg-gray-800 sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-white dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white" id="modal-order-title">
                        Chi tiết đơn hàng
                    </h3>
                    <button onclick="closeOrderModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Modal Body -->
            <div class="px-6 py-4 overflow-y-auto bg-white dark:bg-gray-800 max-h-96" id="modal-order-content">
                <div class="py-8 text-center">
                    <svg class="w-8 h-8 mx-auto animate-spin text-primary-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="mt-2 text-gray-500 dark:text-gray-400">Đang tải chi tiết đơn hàng...</p>
                </div>
            </div>
            
            <!-- Modal Footer -->
            <div class="flex justify-end px-6 py-4 space-x-3 bg-gray-50 dark:bg-gray-700">
                <button onclick="closeOrderModal()" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white rounded-md dark:text-gray-300 dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    Đóng
                </button>
            </div>
            
        </div>
    </div>
</div>

<script>
 /* Sử dụng lại JavaScript từ orders page */
if (typeof shop_ajax === 'undefined') {
    window.shop_ajax = {
        ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
        nonce: '<?php echo wp_create_nonce('shop_nonce'); ?>'
    };
}

let currentOrderId = null;

 /* View order details */
function viewOrderDetails(orderId) {
    currentOrderId = orderId;
    
     /* Show modal */
    document.getElementById('order-detail-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
     /* Load order details via AJAX */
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
            document.getElementById('modal-order-title').textContent = 'Đơn hàng #' + data.data.order_number;
            document.getElementById('modal-order-content').innerHTML = data.data.html;
        } else {
            document.getElementById('modal-order-content').innerHTML = 
                '<div class="py-8 text-center"><p class="text-red-600 dark:text-red-400">Lỗi khi tải chi tiết đơn hàng</p></div>';
        }
    })
    .catch(error => {
        document.getElementById('modal-order-content').innerHTML = 
            '<div class="py-8 text-center"><p class="text-red-600 dark:text-red-400">Lỗi khi tải chi tiết đơn hàng</p></div>';
    });
}

 /* Close modal */
function closeOrderModal() {
    document.getElementById('order-detail-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    currentOrderId = null;
}

 /* Apply filters */
function applyFilters() {
     /* Simple form submit for now */
    document.getElementById('filter-form').submit();
}

 /* Search input event listener */
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                applyFilters();
            }, 500);
        });
    }
});

 /* Close modal on Escape key */
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('order-detail-modal').classList.contains('hidden')) {
        closeOrderModal();
    }
});
</script>