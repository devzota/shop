<?php
/**
 * Modern Customer Dashboard Navigation với Flowbite + Tailwind
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

/** Chỉ hiển thị cho customer **/
if (!ShopDashboardAuth::is_customer()) {
    return;
}
global $wpdb;
$current_page = $_GET['page'] ?? 'index';
$base_url = home_url('/?shop_dashboard=1&module=customer');
$user_info = ShopDashboardAuth::get_current_user_info();

/**
 * Helper function để check active menu
 */
function is_customer_nav_active($page, $current_page) {
    return $page === $current_page ? 'border-primary-500 text-primary-600 bg-primary-50 dark:border-primary-400 dark:text-primary-400 dark:bg-primary-900/20' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-primary-300 dark:text-gray-400 dark:hover:text-gray-300';
}
?>
<!-- Navigation Tabs -->
<div class="pt-16 bg-white shadow-sm dark:bg-gray-950">
    <div class="max-w-6xl px-0 mx-auto sm:px-6 lg:px-8">
        
        <!-- Desktop Navigation -->
        <nav class="grid grid-cols-2 gap-2 md:grid-cols-3 lg:grid-cols-6" aria-label="Tabs">
            
            <!-- Dashboard Home -->
            <a href="<?php echo $base_url; ?>" 
               class="<?php echo is_customer_nav_active('index', $current_page); ?> whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm flex items-center transition-all duration-200">
                <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-lg bg-gradient-to-r from-blue-500 to-blue-600">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-9 9a1 1 0 001.414 1.414L8 5.414V17a1 1 0 102 0V5.414l6.293 6.293a1 1 0 001.414-1.414l-9-9z"></path>
                    </svg>
                </div>
                <div>
                    <div class="font-medium">Dashboard</div>
                    <div class="text-xs text-gray-500">Overview</div>
                </div>
            </a>
            
            <!-- My Orders -->
            <a href="<?php echo $base_url . '&page=orders'; ?>" 
               class="<?php echo is_customer_nav_active('orders', $current_page); ?> whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm flex items-center transition-all duration-200">
                <div class="flex items-center justify-center flex-shrink-0 w-8 h-8 mr-3 rounded-lg bg-gradient-to-r from-green-500 to-green-600">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center font-medium">
                        My Orders
                        <?php
                        $recent_orders = $wpdb->get_var($wpdb->prepare(
                            "SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders WHERE customer_id = %d AND created_at > DATE_SUB(NOW(), INTERVAL 30 DAY)",
                            $user_info['id']
                        ));
                        if ($recent_orders > 0):
                        ?>
                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            <?php echo $recent_orders; ?> new
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="text-xs text-gray-500">Order history</div>
                </div>
            </a>
            
            <!-- My Profile -->
            <a href="<?php echo $base_url . '&page=profile'; ?>" 
               class="<?php echo is_customer_nav_active('profile', $current_page); ?> whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm flex items-center transition-all duration-200">
                <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-lg bg-gradient-to-r from-purple-500 to-purple-600">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <div class="font-medium">My Profile</div>
                    <div class="text-xs text-gray-500">Personal info</div>
                </div>
            </a>
            
            <!-- My Addresses -->
            <a href="<?php echo $base_url . '&page=addresses'; ?>" 
               class="<?php echo is_customer_nav_active('addresses', $current_page); ?> whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm flex items-center transition-all duration-200">
                <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-lg bg-gradient-to-r from-orange-500 to-orange-600">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <div class="font-medium">Addresses</div>
                    <div class="text-xs text-gray-500">Shipping info</div>
                </div>
            </a>
            
            <!-- Wishlist -->
            <a href="<?php echo $base_url . '&page=wishlist'; ?>" 
               class="<?php echo is_customer_nav_active('wishlist', $current_page); ?> whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm flex items-center transition-all duration-200">
                <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-lg bg-gradient-to-r from-red-500 to-red-600">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center font-medium">
                        Wishlist
                        <?php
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

                            if ($wishlist_count > 0):
                            ?>
                        
                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                            <?php echo $wishlist_count; ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <div class="text-xs text-gray-500">Saved items</div>
                </div>
            </a>
            
            <!-- Payment History -->
            <a href="<?php echo $base_url . '&page=payment-history'; ?>" 
               class="<?php echo is_customer_nav_active('payment-history', $current_page); ?> whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm flex items-center transition-all duration-200">
                <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-lg bg-gradient-to-r from-indigo-500 to-indigo-600">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                        <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <div class="font-medium">Payments</div>
                    <div class="text-xs text-gray-500">Payment history</div>
                </div>
            </a>
            
        </nav>
    </div>
</div>

<!-- Quick Actions Bar -->
<div class="bg-gray-100 dark:bg-gray-800">
    <div class="max-w-6xl px-4 mx-auto sm:px-6 lg:px-8">
        <div class="flex flex-col items-center justify-between py-3 sm:flex-row">
            
            <!-- Left side - Breadcrumb -->
            <div class="items-center hidden mb-2 text-sm text-gray-600 sm:flex dark:text-gray-400 sm:mb-0">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.293l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd"></path>
                </svg>
                <span>Customer Dashboard</span>
                <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                </svg>
                <span class="font-medium text-gray-900 dark:text-white">
                    <?php echo ucfirst(str_replace('-', ' ', $current_page === 'index' ? 'Overview' : $current_page)); ?>
                </span>
            </div>
            
            <!-- Right side - Quick actions -->
            <div class="flex items-center space-x-4">
                <a href="<?php echo home_url('/shop/'); ?>" 
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-white transition-colors duration-200 border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                    </svg>
                    Continue Shopping
                </a>
                
                <a href="<?php echo home_url('/cart/'); ?>" 
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-white transition-colors duration-200 bg-green-600 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                    </svg>
                    View Cart
                </a>
            </div>
            
        </div>
    </div>
</div>
