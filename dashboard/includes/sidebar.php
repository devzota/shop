<?php
/**
 * Modern Admin Sidebar với Flowbite + Tailwind
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

 /* Chỉ hiển thị cho admin */
if (!ShopDashboardAuth::is_admin()) {
    return;
}

$current_page = $_GET['page'] ?? 'index';
$base_url = home_url('/?shop_dashboard=1&module=admin');
global $wpdb;
/**
 * Helper function để check active menu
 */
function is_sidebar_menu_active($page, $current_page) {
    return $page === $current_page ? 'bg-primary-100 text-primary-700 dark:bg-primary-700 dark:text-white' : 'text-gray-900 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700';
}
?>

<!-- Sidebar -->
<aside class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full bg-white pt-14 md:translate-x-0 dark:bg-gray-800" 
        aria-label="Sidenav" id="drawer-navigation">
    
    <div class="h-full px-3 py-5 overflow-y-auto bg-white dark:bg-gray-900">
        
        
        <!-- Main Navigation -->
        <ul class="space-y-2">
            
            <!-- Dashboard Overview -->
            <li>
                <a href="<?php echo $base_url; ?>" 
                   class="<?php echo is_sidebar_menu_active('index', $current_page); ?> flex items-center p-2 text-base font-medium rounded-lg group">
                    <svg class="w-6 h-6 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white <?php echo $current_page === 'index' ? 'text-primary-600' : ''; ?>" 
                         fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                        <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                    </svg>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>
            
            <!-- Orders Management -->
            <li>
                <a href="<?php echo $base_url . '&page=orders'; ?>" 
                    class="<?php echo is_sidebar_menu_active('orders', $current_page); ?> flex items-center p-2 text-base font-medium rounded-lg group">
                    
                    <svg class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white" 
                         fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="flex-1 ml-3 text-left whitespace-nowrap">Orders</span>
                </a>
                
            </li>
            
            <!-- Customers -->
            <li>
                <a href="<?php echo $base_url . '&page=customers'; ?>" 
                   class="<?php echo is_sidebar_menu_active('customers', $current_page); ?> flex items-center p-2 text-base font-medium rounded-lg group">
                    <svg class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white <?php echo $current_page === 'customers' ? 'text-primary-600' : ''; ?>" 
                         fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                    </svg>
                    <span class="ml-3">Customers</span>
                </a>
            </li>
            
            <!-- Products (External Link) -->
            <li>
                <a href="<?php echo admin_url('edit.php?post_type=product'); ?>" target="_blank"
                   class="flex items-center p-2 text-base font-medium text-gray-900 transition duration-75 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 dark:text-white group">
                    <svg class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white" 
                         fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="flex-1 ml-3 whitespace-nowrap">Products</span>
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11 3a1 1 0 100 2h2.586l-6.293 6.293a1 1 0 101.414 1.414L15 6.414V9a1 1 0 102 0V4a1 1 0 00-1-1h-5z"></path>
                        <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h8a2 2 0 002-2v-1a1 1 0 10-2 0v1H5V7h1a1 1 0 000-2H5z"></path>
                    </svg>
                </a>
            </li>
            
        </ul>
        
        <!-- Analytics & Reports Section -->
        <ul class="pt-5 space-y-2">
            <li>
                <button type="button" 
                        class="flex items-center w-full p-2 text-base font-medium text-gray-900 transition duration-75 rounded-lg group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700" 
                        aria-controls="dropdown-analytics" data-collapse-toggle="dropdown-analytics">
                    <svg class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white" 
                         fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                    </svg>
                    <span class="flex-1 ml-3 text-left whitespace-nowrap">Analytics</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                <ul id="dropdown-analytics" class="<?php echo in_array($current_page, ['reports', 'product-performance']) ? '' : 'hidden'; ?> py-2 space-y-2">
                    <li>
                        <a href="<?php echo $base_url . '&page=reports'; ?>" 
                           class="<?php echo is_sidebar_menu_active('reports', $current_page); ?> flex items-center p-2 pl-11 w-full text-base font-medium rounded-lg transition duration-75 group">
                            Sales Reports
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo $base_url . '&page=product-performance'; ?>" 
                           class="<?php echo is_sidebar_menu_active('product-performance', $current_page); ?> flex items-center w-full p-2 text-base font-medium text-gray-900 transition duration-75 rounded-lg pl-11 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700">
                            Product Performance
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="<?php echo $base_url . '&page=payment-history'; ?>" 
                   class="<?php echo is_sidebar_menu_active('payment-history', $current_page); ?> flex items-center p-2 text-base font-medium rounded-lg group">
                    <svg 
                    class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white <?php echo $current_page === 'payment-history' ? 'text-primary-600' : ''; ?>"
                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                    </svg>

                    <span class="ml-3">Payment Management</span>
                </a>
            </li>
            <!-- Settings -->
            <li>
                <a href="<?php echo $base_url . '&page=settings'; ?>" 
                   class="<?php echo is_sidebar_menu_active('settings', $current_page); ?> flex items-center p-2 text-base font-medium rounded-lg group">
                    <svg class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white <?php echo $current_page === 'settings' ? 'text-primary-600' : ''; ?>" 
                         fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="ml-3">Settings</span>
                </a>
            </li>
            
        </ul>
        
        <!-- Quick Stats Card -->
        <div class="pt-5">
            <div class="p-4 text-white rounded-lg bg-gradient-to-r from-primary-500 to-primary-600">
                <h3 class="mb-3 text-sm font-semibold">Quick Stats</h3>
                <div class="space-y-2">
                    <?php
                     /* Products count */
                    $products_count = wp_count_posts('product')->publish;
                    echo '<div class="flex justify-between text-sm">';
                    echo '<span class="text-primary-100">Products:</span>';
                    echo '<span class="font-semibold">' . $products_count . '</span>';
                    echo '</div>';
                    
                     /* Orders count */
                    $orders_count = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders");
                    echo '<div class="flex justify-between text-sm">';
                    echo '<span class="text-primary-100">Orders:</span>';
                    echo '<span class="font-semibold">' . intval($orders_count) . '</span>';
                    echo '</div>';
                    
                     /* Customers count */
                    $customers_count = count_users()['total_users'];
                    echo '<div class="flex justify-between text-sm">';
                    echo '<span class="text-primary-100">Users:</span>';
                    echo '<span class="font-semibold">' . $customers_count . '</span>';
                    echo '</div>';
                    ?>
                </div>
                <div class="pt-3 mt-3 border-t border-primary-400">
                    <a href="<?php echo $base_url . '&page=reports'; ?>" 
                       class="flex items-center text-xs text-primary-100 hover:text-white">
                        View detailed reports
                        <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- Bottom Actions -->
    <div class="absolute bottom-0 left-0 z-20 justify-center w-full p-2 space-x-4 bg-white lg:flex dark:bg-gray-800">
        <a href="<?php echo home_url(); ?>" target="_blank" 
           class="inline-flex justify-center p-2 text-gray-500 rounded cursor-pointer dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-600"
           title="Go to Homepage">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-9 9a1 1 0 001.414 1.414L8 5.414V17a1 1 0 102 0V5.414l6.293 6.293a1 1 0 001.414-1.414l-9-9z"></path>
            </svg>
        </a>
        
        <a href="<?php echo admin_url(); ?>" target="_blank" 
           class="inline-flex justify-center p-2 text-gray-500 rounded cursor-pointer dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-600"
           title="WordPress Admin">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
            </svg>
        </a>
    </div>
    
</aside>

<!-- Mobile sidebar backdrop -->
<div class="fixed inset-0 z-30 hidden bg-gray-900 bg-opacity-50" id="drawer-backdrop"></div>