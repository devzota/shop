<?php
/**
 * Product Performance Analytics Page
 * Phân tích hiệu suất sản phẩm cho admin
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

 /* Kiểm tra quyền admin */
ShopDashboardAuth::require_admin();

 /* Get filter parameters */
$period = $_GET['period'] ?? '30';
$category_filter = $_GET['category'] ?? '';
$sort_by = $_GET['sort_by'] ?? 'revenue';
$sort_order = $_GET['sort_order'] ?? 'desc';

 /* Calculate date range */
$end_date = current_time('Y-m-d');
$start_date = date('Y-m-d', strtotime("-{$period} days"));

 /* Get product performance data */
global $wpdb;

$category_join = '';
$category_where = '';
if (!empty($category_filter)) {
    $category_join = "
        LEFT JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
        LEFT JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
        LEFT JOIN {$wpdb->terms} t ON tt.term_id = t.term_id
    ";
    $category_where = $wpdb->prepare("AND t.slug = %s", $category_filter);
}

$order_by = '';
switch ($sort_by) {
    case 'revenue':
        $order_by = 'total_revenue';
        break;
    case 'quantity':
        $order_by = 'total_quantity';
        break;
    case 'orders':
        $order_by = 'total_orders';
        break;
    case 'avg_price':
        $order_by = 'avg_order_value';
        break;
    default:
        $order_by = 'total_revenue';
}

$products = $wpdb->get_results($wpdb->prepare("
    SELECT 
        p.ID as product_id,
        p.post_title as product_name,
        COALESCE(SUM(oi.quantity), 0) as total_quantity,
        COALESCE(SUM(oi.total), 0) as total_revenue,
        COALESCE(COUNT(DISTINCT o.id), 0) as total_orders,
        COALESCE(AVG(oi.total), 0) as avg_order_value,
        COALESCE(MAX(o.created_at), '') as last_sold
    FROM {$wpdb->posts} p
    LEFT JOIN {$wpdb->prefix}shop_order_items oi ON p.ID = oi.product_id
    LEFT JOIN {$wpdb->prefix}shop_orders o ON oi.order_id = o.id 
        AND o.created_at BETWEEN %s AND %s 
        AND o.status NOT IN ('cancelled')
    {$category_join}
    WHERE p.post_type = 'product' 
        AND p.post_status = 'publish'
        {$category_where}
    GROUP BY p.ID, p.post_title
    ORDER BY {$order_by} {$sort_order}
    LIMIT 50
", $start_date . ' 00:00:00', $end_date . ' 23:59:59'));

 /* Get categories for filter */
$categories = get_terms(array(
    'taxonomy' => 'product_cat',
    'hide_empty' => true,
));

 /* Calculate totals */
$total_revenue = array_sum(array_column($products, 'total_revenue'));
$total_quantity = array_sum(array_column($products, 'total_quantity'));
$total_orders = array_sum(array_column($products, 'total_orders'));

 /* Get top performers */
$top_revenue = array_slice($products, 0, 5);
$best_sellers = $wpdb->get_results($wpdb->prepare("
    SELECT 
        p.ID as product_id,
        p.post_title as product_name,
        SUM(oi.quantity) as total_quantity
    FROM {$wpdb->posts} p
    LEFT JOIN {$wpdb->prefix}shop_order_items oi ON p.ID = oi.product_id
    LEFT JOIN {$wpdb->prefix}shop_orders o ON oi.order_id = o.id
    WHERE p.post_type = 'product' 
        AND p.post_status = 'publish'
        AND o.created_at BETWEEN %s AND %s
        AND o.status NOT IN ('cancelled')
    GROUP BY p.ID, p.post_title
    ORDER BY total_quantity DESC
    LIMIT 5
", $start_date . ' 00:00:00', $end_date . ' 23:59:59'));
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
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Product Performance</span>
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
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Product Performance</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Analyze product sales and performance metrics</p>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex mt-4 space-x-3 sm:mt-0">
                    
                </div>
            </div>
        </div>
    </div>
  <div class="px-4 py-4 space-y-6">  
    <!-- Summary Stats -->
    <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
        
        <!-- Total Revenue -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg dark:bg-green-900">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Revenue</p>
                    <p class="text-xl font-bold text-gray-900 md:text-2xl dark:text-white"><?php echo shop_format_price($total_revenue); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Total Quantity Sold -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl ">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg dark:bg-blue-900">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Units Sold</p>
                    <p class="text-xl font-bold text-gray-900 md:text-2xl dark:text-white"><?php echo number_format($total_quantity); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Total Orders -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl ">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg dark:bg-purple-900">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Orders</p>
                    <p class="text-xl font-bold text-gray-900 md:text-2xl dark:text-white"><?php echo number_format($total_orders); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Average Order Value -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl ">
            <div class="flex items-center">
                <div class="p-2 bg-orange-100 rounded-lg dark:bg-orange-900">
                    <svg class="w-6 h-6 text-orange-600 dark:text-orange-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Avg Order Value</p>
                    <p class="text-xl font-bold text-gray-900 md:text-2xl dark:text-white">
                        <?php echo $total_orders > 0 ? shop_format_price($total_revenue / $total_orders) : shop_format_price(0); ?>
                    </p>
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- Top Performers -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        
        <!-- Top Revenue Products -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <h3 class="flex items-center mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                </svg>
                Top Revenue Products
            </h3>
            <div class="space-y-3">
                <?php foreach ($top_revenue as $index => $product): ?>
                <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 dark:bg-gray-700">
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center justify-center w-8 h-8 text-sm font-bold text-green-600 bg-green-100 rounded-full dark:bg-green-900 dark:text-green-300">
                            <?php echo $index + 1; ?>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo esc_html($product->product_name); ?>
                            </h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                <?php echo $product->total_quantity; ?> units sold
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-semibold text-gray-900 dark:text-white">
                            <?php echo shop_format_price($product->total_revenue); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Best Selling Products -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <h3 class="flex items-center mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                <svg class="w-5 h-5 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                </svg>
                Best Selling Products
            </h3>
            <div class="space-y-3">
                <?php foreach ($best_sellers as $index => $product): ?>
                <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 dark:bg-gray-700">
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center justify-center w-8 h-8 text-sm font-bold text-blue-600 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-300">
                            <?php echo $index + 1; ?>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-900 dark:text-white">
                                <?php echo esc_html($product->product_name); ?>
                            </h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Product ID: #<?php echo $product->product_id; ?>
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-semibold text-gray-900 dark:text-white">
                            <?php echo number_format($product->total_quantity); ?>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">units</div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
    </div>
    
    <!-- Product Performance Table -->
    <?php if (!empty($products)): ?>
    <div class="overflow-hidden bg-white dark:bg-gray-800 rounded-xl">
        
        <!-- Table Header -->
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700">
            <div class="grid grid-cols-12 gap-4 text-sm font-medium text-gray-900 dark:text-white">
                <div class="col-span-4">Product</div>
                <div class="col-span-2">Revenue</div>
                <div class="col-span-2">Quantity Sold</div>
                <div class="col-span-2">Orders</div>
                <div class="col-span-2">Avg Order Value</div>
            </div>
        </div>
        
        <!-- Products -->
        <div class="divide-y divide-gray-100/10 dark:divide-gray-800">
            <?php foreach ($products as $product): ?>
            <div class="px-6 py-4 transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                <div class="grid items-center grid-cols-12 gap-4">
                    
                    <!-- Product Info -->
                    <div class="col-span-4">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0 w-12 h-12 overflow-hidden bg-gray-100 rounded-lg dark:bg-gray-600">
                                <?php if (has_post_thumbnail($product->product_id)): ?>
                                    <img src="<?php echo get_the_post_thumbnail_url($product->product_id, 'thumbnail'); ?>" 
                                         alt="<?php echo esc_attr($product->product_name); ?>"
                                         class="object-cover w-full h-full">
                                <?php else: ?>
                                    <div class="flex items-center justify-center w-full h-full text-gray-400 dark:text-gray-500">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900 dark:text-white">
                                    <?php echo esc_html($product->product_name); ?>
                                </h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    ID: #<?php echo $product->product_id; ?>
                                </p>
                                <?php if (!empty($product->last_sold)): ?>
                                <p class="text-xs text-gray-400 dark:text-gray-500">
                                    Last sold: <?php echo date('M j', strtotime($product->last_sold)); ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Revenue -->
                    <div class="col-span-2">
                        <div class="font-semibold text-gray-900 dark:text-white">
                            <?php echo shop_format_price($product->total_revenue); ?>
                        </div>
                        <?php if ($total_revenue > 0): ?>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            <?php echo number_format(($product->total_revenue / $total_revenue) * 100, 1); ?>% of total
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Quantity -->
                    <div class="col-span-2">
                        <div class="font-semibold text-gray-900 dark:text-white">
                            <?php echo number_format($product->total_quantity); ?>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">units</div>
                    </div>
                    
                    <!-- Orders -->
                    <div class="col-span-2">
                        <div class="font-semibold text-gray-900 dark:text-white">
                            <?php echo number_format($product->total_orders); ?>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">orders</div>
                    </div>
                    
                    <!-- Avg Order Value -->
                    <div class="col-span-2">
                        <div class="font-semibold text-gray-900 dark:text-white">
                            <?php echo shop_format_price($product->avg_order_value); ?>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">per order</div>
                    </div>
                    
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
    </div>
    
    <?php else: ?>
    
    <!-- Empty State -->
    <div class="p-12 text-center bg-white dark:bg-gray-800 rounded-xl">
        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-8l-4 4m0 0l-4-4m4 4V3"></path>
        </svg>
        <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No product data found</h3>
        <p class="mb-6 text-gray-500 dark:text-gray-400">
            No products have been sold in the selected time period.
        </p>
    </div>
    
    <?php endif; ?>
    
</div>
