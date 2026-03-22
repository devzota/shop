<?php
/**
 * Customer Dashboard Homepage
 * Trang chủ dashboard cho customer
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

/** Kiểm tra authentication **/
ShopDashboardAuth::require_login();

$user_info = ShopDashboardAuth::get_current_user_info();
$customer_id = $user_info['id'];

/** Get customer statistics **/
global $wpdb;

/** Recent orders **/
$recent_orders = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}shop_orders 
     WHERE customer_id = %d 
     ORDER BY created_at DESC 
     LIMIT 5",
    $customer_id
));

/** Order statistics **/
$order_stats = $wpdb->get_row($wpdb->prepare(
    "SELECT 
        COUNT(*) as total_orders,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
        SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
        SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders,
        SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as total_spent
     FROM {$wpdb->prefix}shop_orders 
     WHERE customer_id = %d",
    $customer_id
));

/** Wishlist count **/
$wishlist = get_user_meta($customer_id, 'shop_wishlist', true) ?: array();


$wishlist_ids = get_user_meta($user_info['id'], 'shop_wishlist', true) ?: array();
$wishlist_count = 0;

if (!empty($wishlist_ids)) {
    $wishlist_products = get_posts(array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'post__in' => $wishlist_ids,
        'posts_per_page' => -1,
        'fields' => 'ids'
    ));
    $wishlist_count = count($wishlist_products);
}


/** Get recent wishlist items **/
$recent_wishlist_items = array();
if (!empty($wishlist)) {
    $recent_wishlist_items = get_posts(array(
        'post_type' => 'product',
        'post__in' => array_slice($wishlist, 0, 4),
        'post_status' => 'publish'
    ));
}

/** User registration date **/
$user_data = get_userdata($customer_id);
$member_since = date('F Y', strtotime($user_data->user_registered));
?>

<div class="space-y-6">
    
    <!-- Welcome Section -->
    <div class="p-6 text-white shadow-sm bg-gradient-to-r from-primary-500 to-primary-600 dark:from-primary-600 dark:to-primary-700 rounded-xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="mb-2 text-2xl font-bold">
                    Chào mừng trở lại, <?php echo esc_html($user_info['display_name']); ?>! 👋
                </h1>
                <p class="text-lg text-primary-100">
                    Đây là những gì đang diễn ra với tài khoản của bạn hôm nay.
                </p>
                <p class="mt-2 text-sm text-primary-200">
                    Thành viên từ <?php echo $member_since; ?>
                </p>
            </div>
            <div class="hidden md:block">
                <div class="flex items-center justify-center w-20 h-20 rounded-full bg-white/20">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
        
        <!-- Total Orders -->
        <div class="p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl ">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg dark:bg-blue-900">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Tổng Đơn Hàng</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo number_format($order_stats->total_orders ?? 0); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Pending Orders -->
        <div class="p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl ">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg dark:bg-yellow-900">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Chờ Xử Lý</p>
                    <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400"><?php echo number_format($order_stats->pending_orders ?? 0); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Total Spent -->
        <div class="p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl ">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg dark:bg-green-900">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Tổng Chi Tiêu</p>
                    <p class="text-2xl font-bold text-green-600 dark:text-green-400"><?php echo shop_format_price($order_stats->total_spent ?? 0); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Wishlist -->
        <div class="p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl ">
            <div class="flex items-center">
                <div class="p-2 bg-red-100 rounded-lg dark:bg-red-900">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Yêu Thích</p>
                    <p class="text-2xl font-bold text-red-600 dark:text-red-400"><?php echo number_format($wishlist_count); ?></p>
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        
        <!-- Recent Orders -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow-sm dark:bg-gray-800 rounded-xl ">
                <div class="px-6 py-4 bg-gray-100 dark:bg-gray-700 rounded-t-xl">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Đơn Hàng Gần Đây</h3>
                        <a href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=orders'); ?>" 
                           class="text-sm font-medium text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-300">
                            Xem Tất Cả
                        </a>
                    </div>
                </div>
                
                <?php if (!empty($recent_orders)): ?>
                <div class="">
                    <?php foreach ($recent_orders as $order): ?>
                    <div class="px-6 py-4 transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-white">
                                        <?php echo esc_html($order->order_number); ?>
                                    </h4>
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        <?php echo shop_format_price($order->total); ?>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between mt-1">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        <?php echo date('d/m/Y', strtotime($order->created_at)); ?>
                                    </p>
                                    <?php
                                    $status_colors = array(
                                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                        'processing' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                        'shipped' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
                                        'delivered' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'completed' => 'bg-green-200 text-green-800 dark:bg-green-900 dark:text-green-200',
                                        'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                    );
                                    $status_class = $status_colors[$order->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $status_class; ?>">
                                        <?php echo ucfirst($order->status); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="px-6 py-8 text-center">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l-1 12H6L5 9z"></path>
                    </svg>
                    <h3 class="mb-2 text-sm font-medium text-gray-900 dark:text-white">Chưa có đơn hàng nào</h3>
                    <p class="mb-4 text-sm text-gray-500 dark:text-gray-400">
                        Bắt đầu mua sắm để xem đơn hàng của bạn tại đây.
                    </p>
                    <a href="<?php echo home_url('/shop/'); ?>" 
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 dark:bg-primary-500 dark:hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        Bắt Đầu Mua Sắm
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Quick Actions & Wishlist -->
        <div class="space-y-6">
            
            <!-- Quick Actions -->
            <div class="p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl ">
                <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Thao Tác Nhanh</h3>
                <div class="space-y-3">
                    <a href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=profile'); ?>" 
                       class="flex items-center p-3 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <svg class="w-5 h-5 mr-3 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Chỉnh Sửa Hồ Sơ</span>
                    </a>
                    
                    <a href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=addresses'); ?>" 
                       class="flex items-center p-3 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <svg class="w-5 h-5 mr-3 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Quản Lý Địa Chỉ</span>
                    </a>
                    
                    <a href="<?php echo home_url('/shop/'); ?>" 
                       class="flex items-center p-3 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <svg class="w-5 h-5 mr-3 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Tiếp Tục Mua Sắm</span>
                    </a>
                </div>
            </div>
            
            <!-- Recent Wishlist Items -->
            <div class="p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl ">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Sản Phẩm Yêu Thích</h3>
                    <a href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=wishlist'); ?>" 
                       class="text-sm font-medium text-primary-600 dark:text-primary-400 hover:text-primary-800 dark:hover:text-primary-300">
                        Xem Tất Cả
                    </a>
                </div>
                
                <?php if (!empty($recent_wishlist_items)): ?>
                <div class="space-y-3">
                    <?php foreach ($recent_wishlist_items as $product): ?>
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 w-12 h-12 overflow-hidden bg-gray-200 rounded-lg dark:bg-gray-600">
                            <?php if (has_post_thumbnail($product->ID)): ?>
                                <img src="<?php echo get_the_post_thumbnail_url($product->ID, 'thumbnail'); ?>" 
                                     alt="<?php echo esc_attr($product->post_title); ?>"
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
                            <h4 class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                <?php echo esc_html($product->post_title); ?>
                            </h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                <?php echo shop_format_price(shop_get_product_price($product->ID)); ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="py-4 text-center">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-400 dark:text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Chưa có sản phẩm yêu thích</p>
                </div>
                <?php endif; ?>
            </div>
            
        </div>
        
    </div>
    
</div>
