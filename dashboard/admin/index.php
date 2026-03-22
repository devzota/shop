<?php
/**
 * Modern Admin Dashboard Overview
 * Redesigned với glassmorphism và modern components
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

/** Kiểm tra quyền admin **/
ShopDashboardAuth::require_admin();

/** Get dashboard statistics **/
global $wpdb;

/** Quick stats **/
$stats = $wpdb->get_row(
    "SELECT 
        COUNT(*) as total_orders,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
        SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
        SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as completed_orders,
        SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as total_revenue,
        SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as today_orders,
        SUM(CASE WHEN DATE(created_at) = CURDATE() AND payment_status = 'completed' THEN total ELSE 0 END) as today_revenue
     FROM {$wpdb->prefix}shop_orders"
);

/** Products stats **/
$products_count = wp_count_posts('product')->publish;
$low_stock_products = $wpdb->get_var(
    "SELECT COUNT(*) FROM {$wpdb->postmeta} pm 
     INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID 
     WHERE p.post_type = 'product' AND p.post_status = 'publish' 
     AND pm.meta_key = '_stock' AND CAST(pm.meta_value AS UNSIGNED) <= 5"
);

/** Customers stats **/
$customers_count = count_users()['total_users'];
$new_customers_today = $wpdb->get_var(
    "SELECT COUNT(*) FROM {$wpdb->users} WHERE DATE(user_registered) = CURDATE()"
);

/** Recent orders **/
$recent_orders = $wpdb->get_results(
    "SELECT o.*, u.display_name as customer_name 
     FROM {$wpdb->prefix}shop_orders o 
     LEFT JOIN {$wpdb->users} u ON o.customer_id = u.ID 
     ORDER BY o.created_at DESC 
     LIMIT 5"
);

/** Sales data for chart (last 7 days) **/
$sales_data = $wpdb->get_results(
    "SELECT DATE(created_at) as date, 
            COUNT(*) as orders, 
            SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as revenue
     FROM {$wpdb->prefix}shop_orders 
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
     GROUP BY DATE(created_at) 
     ORDER BY date DESC"
);

/** Prepare data for Chart.js **/
$chart_labels = array();
$orders_data = array();
$revenue_data = array();

/** Fill last 7 days with 0 if no data **/
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('M j', strtotime($date));
    
/** Find data for this date **/
    $found = false;
    foreach ($sales_data as $data) {
        if ($data->date === $date) {
            $orders_data[] = intval($data->orders);
            $revenue_data[] = floatval($data->revenue);
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $orders_data[] = 0;
        $revenue_data[] = 0;
    }
}
?>

<div class="px-6 py-3 space-y-8">

    <!-- Welcome Header with Gradient -->
    <div
        class="relative overflow-hidden shadow-xl bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 rounded-2xl">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="relative px-8 py-12">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="mb-2 text-4xl font-bold text-white">
                        Welcome back, Admin! 👋
                    </h1>
                    <p class="text-lg text-blue-100">
                        Here's what's happening with your store today
                    </p>
                    <div class="flex items-center mt-4 text-blue-100">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <?php echo date('l, F j, Y'); ?>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="p-6 bg-white bg-opacity-20 backdrop-blur-sm rounded-xl">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-white"><?php echo $stats->today_orders; ?></div>
                            <div class="text-sm text-blue-100">Orders Today</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Decorative elements -->
        <div class="absolute top-0 right-0 w-24 h-24 -mt-4 -mr-4 bg-white rounded-full opacity-10"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 -mb-8 -ml-8 bg-white rounded-full opacity-5"></div>
    </div>

    <!-- Stats Grid with Glassmorphism -->
    <div class="grid grid-cols-2 gap-6 md:grid-cols-2 lg:grid-cols-4">

        <!-- Total Revenue -->
        <div
            class="relative overflow-hidden transition-all duration-300 bg-white border border-white shadow-lg bg-opacity-70 dark:bg-gray-800 dark:bg-opacity-70 backdrop-blur-sm rounded-2xl border-opacity-20 dark:border-gray-700 dark:border-opacity-30 hover:shadow-xl hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-green-400 to-green-600 opacity-10"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-sm font-medium text-gray-600 dark:text-gray-400">Total Revenue</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">
                            <?php echo shop_format_price($stats->total_revenue ?: 0); ?>
                        </p>
                        <p class="mt-1 text-sm text-green-600 dark:text-green-400">
                            <span
                                class="font-medium">+<?php echo shop_format_price($stats->today_revenue ?: 0); ?></span>
                            today
                        </p>
                    </div>
                    <div class="p-3 bg-green-100 rounded-full dark:bg-green-900">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z">
                            </path>
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div
            class="relative overflow-hidden transition-all duration-300 bg-white border border-white shadow-lg bg-opacity-70 dark:bg-gray-800 dark:bg-opacity-70 backdrop-blur-sm rounded-2xl border-opacity-20 dark:border-gray-700 dark:border-opacity-30 hover:shadow-xl hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-400 to-blue-600 opacity-10"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-sm font-medium text-gray-600 dark:text-gray-400">Total Orders</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">
                            <?php echo number_format($stats->total_orders); ?>
                        </p>
                        <p class="mt-1 text-sm text-blue-600 dark:text-blue-400">
                            <span class="font-medium">+<?php echo $stats->today_orders; ?></span> today
                        </p>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full dark:bg-blue-900">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div
            class="relative overflow-hidden transition-all duration-300 bg-white border border-white shadow-lg bg-opacity-70 dark:bg-gray-800 dark:bg-opacity-70 backdrop-blur-sm rounded-2xl border-opacity-20 dark:border-gray-700 dark:border-opacity-30 hover:shadow-xl hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-400 to-purple-600 opacity-10"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-sm font-medium text-gray-600 dark:text-gray-400">Total Products</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">
                            <?php echo number_format($products_count); ?>
                        </p>
                        <?php if ($low_stock_products > 0): ?>
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">
                            <span class="font-medium"><?php echo $low_stock_products; ?></span> low stock
                        </p>
                        <?php else: ?>
                        <p class="mt-1 text-sm text-green-600 dark:text-green-400">All in stock</p>
                        <?php endif; ?>
                    </div>
                    <div class="p-3 bg-purple-100 rounded-full dark:bg-purple-900">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div
            class="relative overflow-hidden transition-all duration-300 bg-white border border-white shadow-lg bg-opacity-70 dark:bg-gray-800 dark:bg-opacity-70 backdrop-blur-sm rounded-2xl border-opacity-20 dark:border-gray-700 dark:border-opacity-30 hover:shadow-xl hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-400 to-indigo-600 opacity-10"></div>
            <div class="relative p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-sm font-medium text-gray-600 dark:text-gray-400">Total Customers</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">
                            <?php echo number_format($customers_count); ?>
                        </p>
                        <p class="mt-1 text-sm text-indigo-600 dark:text-indigo-400">
                            <span class="font-medium">+<?php echo $new_customers_today; ?></span> today
                        </p>
                    </div>
                    <div class="p-3 bg-indigo-100 rounded-full dark:bg-indigo-900">
                        <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

        <!-- Left Column -->
        <div class="space-y-8 lg:col-span-2">

            <!-- Sales Chart -->
            <div
                class="bg-white bg-opacity-70 dark:bg-gray-800 dark:bg-opacity-70 backdrop-blur-sm rounded-2xl">
                <!-- Chart Header -->
                <div class="flex items-center justify-between p-6 mb-6 bg-gray-50 dark:bg-gray-800 rounded-t-2xl">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Orders & Revenue Trends
                        </h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Daily orders count and revenue for the last 7 days
                        </p>
                    </div>

                    <!-- Chart Legend -->
                    <div class="flex items-center space-x-4 text-sm">
                        <div class="flex items-center">
                            <div class="w-3 h-3 mr-2 bg-blue-500 rounded-full"></div>
                            <span class="text-gray-600 dark:text-gray-400">Orders</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 mr-2 bg-green-500 rounded-full"></div>
                            <span class="text-gray-600 dark:text-gray-400">Revenue</span>
                        </div>
                    </div>
                </div>

                <!-- Chart Container -->
                <div class="relative p-2 h-80">
                    <canvas id="salesChart" class="w-full h-full"></canvas>
                </div>
            </div>

            <!-- Order Status Distribution -->
            <div
                class="p-6 bg-white border border-white shadow-lg bg-opacity-70 dark:bg-gray-800 dark:bg-opacity-70 backdrop-blur-sm rounded-2xl border-opacity-20 dark:border-gray-700 dark:border-opacity-30">
                <h3 class="mb-6 text-lg font-semibold text-gray-900 dark:text-white">Order Status Distribution</h3>

                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    <div class="p-4 text-center bg-yellow-50 dark:bg-yellow-900 dark:bg-opacity-30 rounded-xl">
                        <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                            <?php echo $stats->pending_orders; ?></div>
                        <div class="text-sm text-yellow-600 dark:text-yellow-400">Pending</div>
                    </div>
                    <div class="p-4 text-center bg-blue-50 dark:bg-blue-900 dark:bg-opacity-30 rounded-xl">
                        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                            <?php echo $stats->processing_orders; ?></div>
                        <div class="text-sm text-blue-600 dark:text-blue-400">Processing</div>
                    </div>
                    <div class="p-4 text-center bg-green-50 dark:bg-green-900 dark:bg-opacity-30 rounded-xl">
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                            <?php echo $stats->completed_orders; ?></div>
                        <div class="text-sm text-green-600 dark:text-green-400">Completed</div>
                    </div>
                    <div class="p-4 text-center bg-gray-50 dark:bg-gray-700 dark:bg-opacity-50 rounded-xl">
                        <div class="text-2xl font-bold text-gray-600 dark:text-gray-400">
                            <?php echo $stats->total_orders - ($stats->pending_orders + $stats->processing_orders + $stats->completed_orders); ?>
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Others</div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column -->
        <div class="space-y-8">

            <!-- Quick Actions -->
            <div
                class="p-6 bg-white border border-white shadow-lg bg-opacity-70 dark:bg-gray-800 dark:bg-opacity-70 backdrop-blur-sm rounded-2xl border-opacity-20 dark:border-gray-700 dark:border-opacity-30">
                <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h3>

                <div class="space-y-3">
                    <a href="<?php echo admin_url('post-new.php?post_type=product'); ?>"
                        class="flex items-center p-3 text-white transition-all duration-200 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl hover:from-blue-600 hover:to-blue-700 group">
                        <svg class="w-5 h-5 mr-3 transition-transform group-hover:scale-110" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Add New Product
                    </a>

                    <a href="<?php echo home_url('/?shop_dashboard=1&module=admin&page=orders'); ?>"
                        class="flex items-center p-3 text-white transition-all duration-200 bg-gradient-to-r from-green-500 to-green-600 rounded-xl hover:from-green-600 hover:to-green-700 group">
                        <svg class="w-5 h-5 mr-3 transition-transform group-hover:scale-110" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Manage Orders
                    </a>

                    <a href="<?php echo home_url('/?shop_dashboard=1&module=admin&page=customers'); ?>"
                        class="flex items-center p-3 text-white transition-all duration-200 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl hover:from-purple-600 hover:to-purple-700 group">
                        <svg class="w-5 h-5 mr-3 transition-transform group-hover:scale-110" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z">
                            </path>
                        </svg>
                        View Customers
                    </a>

                    <a href="<?php echo home_url('/?shop_dashboard=1&module=admin&page=reports'); ?>"
                        class="flex items-center p-3 text-white transition-all duration-200 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl hover:from-indigo-600 hover:to-indigo-700 group">
                        <svg class="w-5 h-5 mr-3 transition-transform group-hover:scale-110" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path
                                d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z">
                            </path>
                        </svg>
                        View Reports
                    </a>
                </div>
            </div>

            <!-- Recent Orders -->
            <div
                class="p-6 bg-white border border-white shadow-lg bg-opacity-70 dark:bg-gray-800 dark:bg-opacity-70 backdrop-blur-sm rounded-2xl border-opacity-20 dark:border-gray-700 dark:border-opacity-30">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Orders</h3>
                    <a href="<?php echo home_url('/?shop_dashboard=1&module=admin&page=orders'); ?>"
                        class="px-2 py-0.5 text-sm rounded-full bg-primary-300 text-primary-800">
                        View all
                    </a>
                </div>

                <?php if (!empty($recent_orders)): ?>
                <div class="space-y-3">
                    <?php foreach ($recent_orders as $order): ?>
                    <div
                        class="flex items-center justify-between p-3 transition-colors bg-gray-50 dark:bg-gray-700 dark:bg-opacity-50 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-600">
                        <div class="flex-1">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo esc_html($order->order_number); ?>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <?php echo esc_html($order->customer_name ?: 'Guest'); ?>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo shop_format_price($order->total); ?>
                            </div>
                            <?php echo dashboard_render_status_badge($order->status, 'order'); ?>

                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="py-8 text-center">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                        </path>
                    </svg>
                    <p class="text-gray-500 dark:text-gray-400">No orders yet</p>
                </div>
                <?php endif; ?>
            </div>

        </div>

    </div>

</div>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

/** Get computed styles for dark mode detection **/
    const bodyStyle = getComputedStyle(document.body);
    const isDarkMode = document.documentElement.classList.contains('dark');

/** Chart colors using Tailwind color values **/
    const colors = {
        text: isDarkMode ? '#f3f4f6' : '#374151',
        grid: isDarkMode ? '#374151' : '#e5e7eb',
        background: isDarkMode ? '#1f2937' : '#ffffff',
        orders: {
            background: isDarkMode ? 'rgba(59, 130, 246, 0.2)' : 'rgba(59, 130, 246, 0.1)', 
            border: '#3b82f6', 
            point: '#3b82f6'
        },
        revenue: {
            background: isDarkMode ? 'rgba(34, 197, 94, 0.2)' : 'rgba(34, 197, 94, 0.1)',
            border: '#22c55e',
            point: '#22c55e'
        }
    };

/** Chart data **/
    const chartData = {
        labels: <?php echo json_encode($chart_labels); ?>,
        datasets: [{
                label: 'Orders',
                data: <?php echo json_encode($orders_data); ?>,
                borderColor: colors.orders.border,
                backgroundColor: colors.orders.background,
                pointBackgroundColor: colors.orders.point,
                pointBorderColor: colors.orders.border,
                pointHoverBackgroundColor: colors.orders.border,
                pointHoverBorderColor: isDarkMode ? '#1f2937' : '#ffffff',
                tension: 0.4,
                fill: true,
                yAxisID: 'y'
            },
            {
                label: 'Revenue (₫)',
                data: <?php echo json_encode($revenue_data); ?>,
                borderColor: colors.revenue.border,
                backgroundColor: colors.revenue.background,
                pointBackgroundColor: colors.revenue.point,
                pointBorderColor: colors.revenue.border,
                pointHoverBackgroundColor: colors.revenue.border,
                pointHoverBorderColor: isDarkMode ? '#1f2937' : '#ffffff',
                tension: 0.4,
                fill: true,
                yAxisID: 'y1'
            }
        ]
    };

/** Chart configuration **/
    const config = {
        type: 'line',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: isDarkMode ? '#111827' : '#ffffff', 
                    titleColor: colors.text,
                    bodyColor: colors.text,
                    borderColor: isDarkMode ? '#374151' : '#d1d5db',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: true,
                    titleFont: {
                        size: 14,
                        weight: '600'
                    },
                    bodyFont: {
                        size: 13
                    },
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            if (context.datasetIndex === 0) {
                                return 'Orders: ' + context.parsed.y;
                            } else {
                                return 'Revenue: ' + new Intl.NumberFormat('vi-VN', {
                                    style: 'currency',
                                    currency: 'VND'
                                }).format(context.parsed.y);
                            }
                        }
                    }
                }
            },
            scales: {
                x: {
                    display: true,
                    grid: {
                        color: colors.grid,
                        drawBorder: false,
                        lineWidth: 1
                    },
                    ticks: {
                        color: colors.text,
                        font: {
                            size: 12,
                            weight: '500'
                        },
                        padding: 8
                    }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    grid: {
                        color: colors.grid,
                        drawBorder: false,
                        lineWidth: 1
                    },
                    ticks: {
                        color: colors.text,
                        font: {
                            size: 12,
                            weight: '500'
                        },
                        padding: 8,
                        callback: function(value) {
                            return Math.round(value);
                        }
                    },
                    title: {
                        display: true,
                        text: 'Orders',
                        color: '#3b82f6',
                        font: {
                            size: 14,
                            weight: '600'
                        },
                        padding: 16
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                        color: colors.grid,
                        drawBorder: false,
                        lineWidth: 1
                    },
                    ticks: {
                        color: colors.text,
                        font: {
                            size: 12,
                            weight: '500'
                        },
                        padding: 8,
                        callback: function(value) {
                            if (value >= 1000000) {
                                return (value / 1000000).toFixed(1) + 'M ₫';
                            } else if (value >= 1000) {
                                return (value / 1000).toFixed(0) + 'K ₫';
                            }
                            return value + ' ₫';
                        }
                    },
                    title: {
                        display: true,
                        text: 'Revenue (₫)',
                        color: '#22c55e',
                        font: {
                            size: 14,
                            weight: '600'
                        },
                        padding: 16
                    }
                }
            },
            elements: {
                point: {
                    radius: 5,
                    hoverRadius: 8,
                    borderWidth: 2,
                    hoverBorderWidth: 3
                },
                line: {
                    borderWidth: 3
                }
            },
            animation: {
                duration: 1200,
                easing: 'easeInOutQuart'
            }
        }
    };

/** Function to update chart colors **/
    function updateChartColors(chart, isDark) {
        const newColors = {
            text: isDark ? '#f3f4f6' : '#374151',
            grid: isDark ? '#374151' : '#e5e7eb',
            orders: {
                background: isDark ? 'rgba(59, 130, 246, 0.2)' : 'rgba(59, 130, 246, 0.1)',
            },
            revenue: {
                background: isDark ? 'rgba(34, 197, 94, 0.2)' : 'rgba(34, 197, 94, 0.1)',
            }
        };

/** Update dataset colors **/
        chart.data.datasets[0].backgroundColor = newColors.orders.background;
        chart.data.datasets[0].pointHoverBorderColor = isDark ? '#1f2937' : '#ffffff';

        chart.data.datasets[1].backgroundColor = newColors.revenue.background;
        chart.data.datasets[1].pointHoverBorderColor = isDark ? '#1f2937' : '#ffffff';

/** Update scales colors **/
        chart.options.scales.x.grid.color = newColors.grid;
        chart.options.scales.x.ticks.color = newColors.text;
        chart.options.scales.y.grid.color = newColors.grid;
        chart.options.scales.y.ticks.color = newColors.text;
        chart.options.scales.y1.grid.color = newColors.grid;
        chart.options.scales.y1.ticks.color = newColors.text;

/** Update tooltip colors **/
        chart.options.plugins.tooltip.backgroundColor = isDark ? '#111827' : '#ffffff';
        chart.options.plugins.tooltip.titleColor = newColors.text;
        chart.options.plugins.tooltip.bodyColor = newColors.text;
        chart.options.plugins.tooltip.borderColor = isDark ? '#374151' : '#d1d5db';

/** Update with animation **/
        chart.update('active');
    }

/** Create chart **/
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, config);

/** Store initial dark mode state **/
    let currentDarkMode = document.documentElement.classList.contains('dark');

/** Optimized MutationObserver **/
    let updateTimeout;
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                const newIsDarkMode = document.documentElement.classList.contains('dark');

                if (newIsDarkMode !== currentDarkMode) {
                    currentDarkMode = newIsDarkMode;

                    clearTimeout(updateTimeout);
                    updateTimeout = setTimeout(() => {
                        updateChartColors(salesChart, newIsDarkMode);
                    }, 50);
                }
            }
        });
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class']
    });
});
</script>