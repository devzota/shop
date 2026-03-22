<?php
/**
 * Admin Reports & Analytics Page
 * Báo cáo và thống kê cho admin
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

 /* Kiểm tra quyền admin */
ShopDashboardAuth::require_admin();

 /* Get date range */
$date_from = $_GET['date_from'] ?? date('Y-m-01');  /* First day of current month */
$date_to = $_GET['date_to'] ?? date('Y-m-d');  /* Today */

global $wpdb;

 /* Sales statistics */
$sales_stats = $wpdb->get_row($wpdb->prepare(
    "SELECT 
        COUNT(*) as total_orders,
        SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as total_revenue,
        AVG(CASE WHEN payment_status = 'completed' THEN total ELSE NULL END) as avg_order_value,
        SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as completed_orders
     FROM {$wpdb->prefix}shop_orders 
     WHERE DATE(created_at) BETWEEN %s AND %s",
    $date_from, $date_to
));

 /* Daily sales data for chart */
$daily_sales = $wpdb->get_results($wpdb->prepare(
    "SELECT 
        DATE(created_at) as date,
        COUNT(*) as orders,
        SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as revenue
     FROM {$wpdb->prefix}shop_orders 
     WHERE DATE(created_at) BETWEEN %s AND %s
     GROUP BY DATE(created_at)
     ORDER BY date ASC",
    $date_from, $date_to
));

 /* Top selling products */
$top_products = $wpdb->get_results($wpdb->prepare(
    "SELECT 
        oi.product_id,
        oi.product_name,
        SUM(oi.quantity) as total_sold,
        SUM(oi.total) as total_revenue
     FROM {$wpdb->prefix}shop_order_items oi
     JOIN {$wpdb->prefix}shop_orders o ON oi.order_id = o.id
     WHERE DATE(o.created_at) BETWEEN %s AND %s
     AND o.payment_status = 'completed'
     GROUP BY oi.product_id, oi.product_name
     ORDER BY total_sold DESC
     LIMIT 10",
    $date_from, $date_to
));

 /* Customer statistics */
$customer_stats = $wpdb->get_row($wpdb->prepare(
    "SELECT 
        COUNT(DISTINCT customer_id) as unique_customers,
        COUNT(*) / COUNT(DISTINCT customer_id) as avg_orders_per_customer
     FROM {$wpdb->prefix}shop_orders 
     WHERE DATE(created_at) BETWEEN %s AND %s",
    $date_from, $date_to
));

 /* Payment method breakdown */
$payment_methods = $wpdb->get_results($wpdb->prepare(
    "SELECT 
        payment_method,
        COUNT(*) as order_count,
        SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as revenue
     FROM {$wpdb->prefix}shop_orders 
     WHERE DATE(created_at) BETWEEN %s AND %s
     GROUP BY payment_method",
    $date_from, $date_to
));
?>


    <div class="bg-white shadow-sm dark:bg-gray-800">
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
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Reports & Analytics</span>
                        </div>
                    </li>
                </ol>
            </nav>
            
            <!-- Page Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="flex items-center justify-center w-12 h-12 shadow-lg bg-gradient-to-br from-primary-600 to-primary-800 rounded-xl">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Reports & Analytics</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400"> ales performance and business insights</p>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex mt-4 space-x-3 sm:mt-0">
                    
                </div>
            </div>
        </div>
    </div>
    <div class="px-6 py-4 space-y-6">
    <!-- Key Metrics -->
    <div class="grid grid-cols-2 gap-6 md:grid-cols-2 lg:grid-cols-4">
        
        <!-- Total Revenue -->
        <div class="p-6 text-white shadow-sm bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Total Revenue</p>
                    <p class="text-xl font-bold md:text-3xl"><?php echo shop_format_price($sales_stats->total_revenue ?: 0); ?></p>
                </div>
                <div class="p-3 rounded-lg bg-white/20">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <!-- Total Orders -->
        <div class="p-6 text-white shadow-sm bg-gradient-to-r from-green-500 to-green-600 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-green-100">Total Orders</p>
                    <p class="text-xl font-bold md:text-3xl"><?php echo number_format($sales_stats->total_orders ?: 0); ?></p>
                </div>
                <div class="p-3 rounded-lg bg-white/20">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <!-- Average Order Value -->
        <div class="p-6 text-white shadow-sm bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-purple-100">Avg Order Value</p>
                    <p class="text-xl font-bold md:text-3xl"><?php echo shop_format_price($sales_stats->avg_order_value ?: 0); ?></p>
                </div>
                <div class="p-3 rounded-lg bg-white/20">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <!-- Unique Customers -->
        <div class="p-6 text-white shadow-sm bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-orange-100">Unique Customers</p>
                    <p class="text-xl font-bold md:text-3xl"><?php echo number_format($customer_stats->unique_customers ?: 0); ?></p>
                </div>
                <div class="p-3 rounded-lg bg-white/20">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                    </svg>
                </div>
            </div>
        </div>
        
    </div>
    <!-- Charts Container -->
<div class="space-y-6">
    
    <!-- Revenue & Orders Chart -->
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl">
        <div class="flex items-center justify-between p-6 mb-6 bg-gray-50 dark:bg-gray-800 rounded-t-2xl">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Daily Revenue & Orders
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Daily orders count and revenue for the last all days
                </p>
            </div>
        </div>
        <div class="p-4 h-80">
            <canvas id="dailySalesChart"></canvas>
        </div>
    </div>
    
    <!-- Charts Grid -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        
        <!-- Top Products Chart -->
        <div class="bg-white dark:bg-gray-900 rounded-t-2xl">
            <div class="flex items-center justify-between px-4 py-2 mb-6 bg-gray-50 dark:bg-gray-800 rounded-t-2xl">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Top Selling Products
                    </h2>
                </div>
            </div>

            <div class="p-4 h-80">
                <canvas id="topProductsChart"></canvas>
            </div>
        </div>
        
        <!-- Payment Methods Chart -->
        <div class="bg-white dark:bg-gray-900 rounded-t-2xl">
            <div class="flex items-center justify-between px-4 py-2 mb-6 bg-gray-50 dark:bg-gray-800 rounded-t-2xl">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Payment Methods
                    </h2>
                </div>
            </div>
           <div class="p-4 h-80">
                <canvas id="paymentMethodsChart"></canvas>
            </div>
        </div>
        <!-- Order Status Chart -->
    <div class="bg-white dark:bg-gray-900 rounded-t-2xl">
        <div class="flex items-center justify-between px-4 py-2 mb-6 bg-gray-50 dark:bg-gray-800 rounded-t-2xl">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Order Status Distribution
                    </h2>
                </div>
            </div>
        <div class="p-4 h-80">
            <canvas id="orderStatusChart"></canvas>
        </div>
    </div>
    </div>
    
    
    
</div>
    <!-- Charts Row -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        
        <!-- Daily Sales Chart -->
         <!-- Top Products -->
    <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 rounded-xl">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700">
            <h3 class="flex items-center text-lg font-semibold text-gray-900 dark:text-white">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                </svg>
                Top Selling Products
            </h3>
        </div>
        
        <?php if (!empty($top_products)): ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-50/10 dark:divide-gray-800">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">
                            Product
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">
                            Units Sold
                        </th>
                        <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">
                            Revenue
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                    <?php foreach ($top_products as $index => $product): ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-full bg-primary-100 dark:bg-primary-900">
                                    <span class="text-sm font-medium text-primary-600 dark:text-primary-400">
                                        <?php echo $index + 1; ?>
                                    </span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        <?php echo esc_html($product->product_name); ?>
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        ID: #<?php echo $product->product_id; ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo number_format($product->total_sold); ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo shop_format_price($product->total_revenue); ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="py-12 text-center">
            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No product sales data</h3>
            <p class="text-gray-500 dark:text-gray-400">
                Product sales data will appear here once orders are completed.
            </p>
        </div>
        <?php endif; ?>
    </div>
        
        <!-- Payment Methods -->
        <div class="bg-white shadow-sm dark:bg-gray-800 rounded-xl">
            
             <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 rounded-t-xl">
                <h3 class="flex font-semibold text-gray-900 items-centertext-lg dark:text-white">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                    <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"></path>
                </svg>
                Payment Methods
            </h3>
        </div>
            <div class="p-6 space-y-4 ">
                <?php if (!empty($payment_methods)): ?>
                    <?php foreach ($payment_methods as $method): ?>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full mr-3 <?php echo $method->payment_method === 'sepay' ? 'bg-blue-500' : 'bg-green-500'; ?>"></div>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo $method->payment_method === 'sepay' ? 'SePay' : 'Cash on Delivery'; ?>
                            </span>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo shop_format_price($method->revenue); ?>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                <?php echo $method->order_count; ?> orders
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="py-8 text-center text-gray-500 dark:text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                        <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"></path>
                    </svg>
                    <p>No payment data available</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
    </div>
    
   
    
</div>
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



<script>
 /* Chart.js configuration with dark mode support */
Chart.defaults.color = document.documentElement.classList.contains('dark') ? '#e5e7eb' : '#374151';
Chart.defaults.borderColor = document.documentElement.classList.contains('dark') ? '#374151' : '#e5e7eb';

 /* 1. Daily Sales Chart (Line Chart) */
const dailySalesCtx = document.getElementById('dailySalesChart').getContext('2d');
const dailySalesChart = new Chart(dailySalesCtx, {
    type: 'line',
    data: {
        labels: [
            <?php 
            $dates = [];
            $revenues = [];
            $orders = [];
            
             /* Fill missing dates */
            $start = new DateTime($date_from);
            $end = new DateTime($date_to);
            $period = new DatePeriod($start, new DateInterval('P1D'), $end->modify('+1 day'));
            
            $sales_data = [];
            foreach ($daily_sales as $sale) {
                $sales_data[$sale->date] = $sale;
            }
            
            foreach ($period as $date) {
                $date_str = $date->format('Y-m-d');
                $dates[] = '"' . $date->format('M j') . '"';
                
                if (isset($sales_data[$date_str])) {
                    $revenues[] = floatval($sales_data[$date_str]->revenue);
                    $orders[] = intval($sales_data[$date_str]->orders);
                } else {
                    $revenues[] = 0;
                    $orders[] = 0;
                }
            }
            echo implode(',', $dates);
            ?>
        ],
        datasets: [{
            label: 'Revenue (₫)',
            data: [<?php echo implode(',', $revenues); ?>],
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            fill: true,
            tension: 0.4,
            yAxisID: 'y'
        }, {
            label: 'Orders',
            data: [<?php echo implode(',', $orders); ?>],
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            fill: true,
            tension: 0.4,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                ticks: {
                    callback: function(value) {
                        return new Intl.NumberFormat('vi-VN', {
                            style: 'currency',
                            currency: 'VND',
                            minimumFractionDigits: 0
                        }).format(value);
                    }
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                grid: {
                    drawOnChartArea: false,
                },
                ticks: {
                    callback: function(value) {
                        return value + ' orders';
                    }
                }
            }
        },
        interaction: {
            mode: 'index',
            intersect: false,
        }
    }
});

 /* 2. Top Products Chart (Bar Chart) */
const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
const topProductsChart = new Chart(topProductsCtx, {
    type: 'bar',
    data: {
        labels: [
            <?php 
            $product_names = [];
            $product_quantities = [];
            foreach ($top_products as $product) {
                $product_names[] = '"' . esc_js($product->product_name) . '"';
                $product_quantities[] = intval($product->total_sold);
            }
            echo implode(',', $product_names);
            ?>
        ],
        datasets: [{
            label: 'Quantity Sold',
            data: [<?php echo implode(',', $product_quantities); ?>],
            backgroundColor: [
                '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
                '#06b6d4', '#84cc16', '#f97316', '#ec4899', '#6b7280'
            ],
            borderColor: [
                '#2563eb', '#059669', '#d97706', '#dc2626', '#7c3aed',
                '#0891b2', '#65a30d', '#ea580c', '#db2777', '#4b5563'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

 /* 3. Payment Methods Chart (Doughnut Chart) */
const paymentMethodsCtx = document.getElementById('paymentMethodsChart').getContext('2d');
const paymentMethodsChart = new Chart(paymentMethodsCtx, {
    type: 'doughnut',
    data: {
        labels: [
            <?php 
            $payment_labels = [];
            $payment_counts = [];
            $payment_colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'];
            
            foreach ($payment_methods as $index => $method) {
                $label = $method->payment_method === 'sepay' ? 'SePay' : 'Cash on Delivery';
                $payment_labels[] = '"' . $label . '"';
                $payment_counts[] = intval($method->order_count);
            }
            echo implode(',', $payment_labels);
            ?>
        ],
        datasets: [{
            data: [<?php echo implode(',', $payment_counts); ?>],
            backgroundColor: <?php echo json_encode(array_slice($payment_colors, 0, count($payment_methods))); ?>,
            borderColor: '#ffffff',
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            }
        }
    }
});

 /* 4. Order Status Chart (Polar Area Chart) */
const orderStatusCtx = document.getElementById('orderStatusChart').getContext('2d');

 /* Get order status data */
<?php
$status_data = $wpdb->get_results($wpdb->prepare(
    "SELECT 
        status,
        COUNT(*) as count
     FROM {$wpdb->prefix}shop_orders 
     WHERE DATE(created_at) BETWEEN %s AND %s
     GROUP BY status",
    $date_from, $date_to
));

$status_labels = [];
$status_counts = [];
$status_colors = [
    'pending' => '#f59e0b',
    'processing' => '#3b82f6', 
    'shipped' => '#8b5cf6',
    'delivered' => '#10b981',
    'cancelled' => '#ef4444'
];

foreach ($status_data as $status) {
    $status_labels[] = '"' . ucfirst($status->status) . '"';
    $status_counts[] = intval($status->count);
}
?>

const orderStatusChart = new Chart(orderStatusCtx, {
    type: 'polarArea',
    data: {
        labels: [<?php echo implode(',', $status_labels); ?>],
        datasets: [{
            data: [<?php echo implode(',', $status_counts); ?>],
            backgroundColor: [
                <?php 
                $colors = [];
                foreach ($status_data as $status) {
                    $colors[] = '"' . ($status_colors[$status->status] ?? '#6b7280') . '"';
                }
                echo implode(',', $colors);
                ?>
            ],
            borderColor: '#ffffff',
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            }
        },
        scales: {
            r: {
                beginAtZero: true,
                ticks: {
                    display: false
                },
            }
        }
    }
});
 /* Dark mode toggle support với Tailwind classes */
function updateChartsTheme() {
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#e5e7eb' : '#374151';
    const gridColor = isDark ? '#374151' : '#e5e7eb';
    
    [dailySalesChart, topProductsChart, paymentMethodsChart, orderStatusChart].forEach(chart => {
        if (chart) {
            chart.options.plugins.legend.labels.color = textColor;
            if (chart.options.scales) {
                Object.keys(chart.options.scales).forEach(scaleKey => {
                    chart.options.scales[scaleKey].ticks.color = textColor;
                    if (chart.options.scales[scaleKey].grid) {
                        chart.options.scales[scaleKey].grid.color = gridColor;
                    }
                });
            }
            chart.update();
        }
    });
}

 /* Khởi tạo theme ban đầu */
updateChartsTheme();

 /* Theo dõi thay đổi dark mode class */
const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
            updateChartsTheme();
        }
    });
});

 /* Bắt đầu theo dõi thay đổi class trên html element */
observer.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class']
});
</script>
