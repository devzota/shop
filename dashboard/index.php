<?php
/**
 * Shop Dashboard Main Router
 * Điều hướng chính cho dashboard system
 */


if (!defined('ABSPATH')) {
    require_once('../../../../wp-load.php');
}


require_once get_template_directory() . '/shop/dashboard/includes/auth.php';


$module = $_GET['module'] ?? '';
$page = $_GET['page'] ?? 'index';


if (!ShopDashboardAuth::is_logged_in()) {
    $auth = new ShopDashboardAuth();
    $auth->render_login_form();
    exit;
}

if (empty($module)) {
    if (ShopDashboardAuth::is_admin()) {
        wp_redirect(home_url('/?shop_dashboard=1&module=admin'));
        exit;
    } else {
        wp_redirect(home_url('/?shop_dashboard=1&module=customer'));
        exit;
    }
}
if (file_exists(__DIR__ . '/includes/header.php')) {
    require_once 'includes/header.php';
} 


if (ShopDashboardAuth::is_admin() && $module === 'admin') {

    if (file_exists(__DIR__ . '/includes/sidebar.php')) {
    require_once 'includes/sidebar.php';
}
    echo '<div class="h-auto pt-16 md:ml-64">';
    
    switch ($page) {
        case 'orders':
            if (file_exists(__DIR__ . '/admin/orders.php')) {
                include 'admin/orders.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900">Orders Management</h1>';
                echo '<p class="mt-2 text-gray-600">Orders page is being developed...</p>';
            }
            break;
            
        case 'customers':
            if (file_exists(__DIR__ . '/admin/customers.php')) {
                include 'admin/customers.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900">Customers Management</h1>';
                echo '<p class="mt-2 text-gray-600">Customers page is being developed...</p>';
            }
            break;
            
        case 'reports':
            if (file_exists(__DIR__ . '/admin/reports.php')) {
                include 'admin/reports.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900">Reports & Analytics</h1>';
                echo '<p class="mt-2 text-gray-600">Reports page is being developed...</p>';
            }
            break;
        
        case 'product-performance':
        if (file_exists(__DIR__ . '/admin/product-performance.php')) {
            include 'admin/product-performance.php';
        } else {
            echo '<h1 class="text-2xl font-bold text-gray-900">Product Performance</h1>';
            echo '<p class="mt-2 text-gray-600">Product performance page is being developed...</p>';
        }
        break;
        
        case 'settings':
            if (file_exists(__DIR__ . '/admin/settings.php')) {
                include 'admin/settings.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900">Shop Settings</h1>';
                echo '<p class="mt-2 text-gray-600">Settings page is being developed...</p>';
            }
            break;
        case 'payment-history':
            if (file_exists(__DIR__ . '/admin/payment-history.php')) {
                include 'admin/payment-history.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900 dark:text-white">My Addresses</h1>';
                echo '<p class="mt-2 text-gray-600 dark:text-white">Addresses page is being developed...</p>';
            }
            break; 
        default:
            if (file_exists(__DIR__ . '/admin/index.php')) {
                include 'admin/index.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>';
                echo '<p class="mt-2 text-gray-600">Welcome to shop admin dashboard!</p>';
                
                $products_count = wp_count_posts('product')->publish;
                $orders_count = 0;
                
                echo '<div class="grid grid-cols-1 gap-6 mt-6 md:grid-cols-3">';
                echo '<div class="p-6 bg-white rounded-lg shadow">';
                echo '<h3 class="text-lg font-medium text-gray-900">Products</h3>';
                echo '<p class="text-3xl font-bold text-blue-600">' . $products_count . '</p>';
                echo '</div>';
                echo '<div class="p-6 bg-white rounded-lg shadow">';
                echo '<h3 class="text-lg font-medium text-gray-900">Orders</h3>';
                echo '<p class="text-3xl font-bold text-green-600">' . $orders_count . '</p>';
                echo '</div>';
                echo '<div class="p-6 bg-white rounded-lg shadow">';
                echo '<h3 class="text-lg font-medium text-gray-900">Revenue</h3>';
                echo '<p class="text-3xl font-bold text-purple-600">0 ₫</p>';
                echo '</div>';
                echo '</div>';
            }
    }
    
    echo '</div>';
    
} elseif (ShopDashboardAuth::is_customer() && $module === 'customer') {
 
    if (file_exists(__DIR__ . '/includes/customer-nav.php')) {
    require_once 'includes/customer-nav.php';
}
    echo '<div class="max-w-6xl p-6 mx-auto">';
    
    switch ($page) {
        case 'profile':
            if (file_exists(__DIR__ . '/customer/profile.php')) {
                include 'customer/profile.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900">My Profile</h1>';
                echo '<p class="mt-2 text-gray-600">Profile page is being developed...</p>';
            }
            break;
            
        case 'orders':
            if (file_exists(__DIR__ . '/customer/orders.php')) {
                include 'customer/orders.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900">My Orders</h1>';
                echo '<p class="mt-2 text-gray-600">Orders page is being developed...</p>';
            }
            break;
            
        case 'wishlist':
            if (file_exists(__DIR__ . '/customer/wishlist.php')) {
                include 'customer/wishlist.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900">My Wishlist</h1>';
                echo '<p class="mt-2 text-gray-600">Wishlist page is being developed...</p>';
            }
            break;
            
        case 'addresses':
            if (file_exists(__DIR__ . '/customer/addresses.php')) {
                include 'customer/addresses.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900 dark:text-white">My Addresses</h1>';
                echo '<p class="mt-2 text-gray-600 dark:text-white">Addresses page is being developed...</p>';
            }
            break;
        case 'payment-history':
            if (file_exists(__DIR__ . '/customer/payment-history.php')) {
                include 'customer/payment-history.php';
            } else {
                echo '<h1 class="text-2xl font-bold text-gray-900 dark:text-white">My Addresses</h1>';
                echo '<p class="mt-2 text-gray-600 dark:text-white">Addresses page is being developed...</p>';
            }
            break; 
        default:
            if (file_exists(__DIR__ . '/customer/index.php')) {
                include 'customer/index.php';
            } else {
                $user_info = ShopDashboardAuth::get_current_user_info();
                echo '<h1 class="text-2xl font-bold text-gray-900">Welcome, ' . esc_html($user_info['display_name']) . '!</h1>';
                echo '<p class="mt-2 text-gray-600">Customer dashboard is being developed...</p>';
                
                echo '<div class="grid grid-cols-1 gap-6 mt-6 md:grid-cols-2">';
                echo '<div class="p-6 bg-white rounded-lg shadow">';
                echo '<h3 class="text-lg font-medium text-gray-900">Recent Orders</h3>';
                echo '<p class="mt-2 text-gray-600">No orders yet</p>';
                echo '</div>';
                echo '<div class="p-6 bg-white rounded-lg shadow">';
                echo '<h3 class="text-lg font-medium text-gray-900">Wishlist</h3>';
                echo '<p class="mt-2 text-gray-600">No items in wishlist</p>';
                echo '</div>';
                echo '</div>';
            }
    }
    
    echo '</div>';
    
} elseif (ShopDashboardAuth::is_admin() && $module === 'customer') {

    ?>
    <div class="flex items-center justify-center min-h-screen px-4 bg-gray-50 dark:bg-gray-900">
        <div class="w-full max-w-md bg-white shadow-lg dark:bg-gray-700 rounded-xl">
            <div class="p-4 mb-6 text-white bg-red-500 rounded-t-xl">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M13.477 14.89A6 6 0 015.11 6.524l8.367 8.368zm1.414-1.414L6.524 5.11a6 6 0 018.367 8.367zM18 10a8 8 0 11-16 0 8 8 0 0116 0z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h1 class="text-xl font-semibold text-white">Truy cập bị từ chối</h1>
                        <p class="text-sm text-red-100">Please use the admin dashboard instead</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-6 bg-red-100 rounded-full dark:bg-red-900">
                <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M13.477 14.89A6 6 0 015.11 6.524l8.367 8.368zm1.414-1.414L6.524 5.11a6 6 0 018.367 8.367zM18 10a8 8 0 11-16 0 8 8 0 0116 0z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="flex items-center justify-center p-4 space-x-3 dark:bg-gray-800">
                <a href="<?php echo home_url('/?shop_dashboard=1&module=admin'); ?>" 
                   class="inline-flex items-center justify-center w-full px-4 py-2 text-sm font-medium text-white transition-colors duration-200 border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path>
                    </svg>
                    Admin Dashboard
                </a>
                <a href="<?php echo home_url(); ?>" 
                   class="inline-flex items-center justify-center w-full px-4 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 bg-white border border-gray-300 rounded-md dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-9 9a1 1 0 001.414 1.414L8 5.414V17a1 1 0 102 0V5.414l6.293 6.293a1 1 0 001.414-1.414l-9-9z"></path>
                    </svg>
                    Back to Homepage
                </a>
            </div>
        </div>
    </div>
    <?php
    
} elseif (ShopDashboardAuth::is_customer() && $module === 'admin') {

    ?>
    <div class="flex items-center justify-center min-h-screen px-4 bg-gray-50 dark:bg-gray-900">
        <div class="w-full max-w-md p-8 text-center bg-white shadow-lg dark:bg-gray-800 rounded-xl">
            <div class="flex items-center justify-center w-16 h-16 mx-auto mb-6 bg-yellow-100 rounded-full dark:bg-yellow-900">
                <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <h2 class="mb-4 text-2xl font-bold text-gray-900 dark:text-white">Insufficient Permissions</h2>
            <p class="mb-6 text-gray-600 dark:text-gray-400">
                You don't have administrator privileges to access this area. Please use your customer dashboard instead.
            </p>
            <div class="space-y-3">
                <a href="<?php echo home_url('/?shop_dashboard=1&module=customer'); ?>" 
                   class="inline-flex items-center justify-center w-full px-4 py-2 text-sm font-medium text-white transition-colors duration-200 border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                    Go to My Dashboard
                </a>
                <a href="<?php echo home_url('/shop/'); ?>" 
                   class="inline-flex items-center justify-center w-full px-4 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 bg-white border border-gray-300 rounded-md dark:border-gray-600 dark:text-gray-300 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                    </svg>
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
    <?php
    
} else {

    if (ShopDashboardAuth::is_admin()) {
        wp_redirect(home_url('/?shop_dashboard=1&module=admin'));
    } else {
        wp_redirect(home_url('/?shop_dashboard=1&module=customer'));
    }
    exit;
}


if (file_exists(__DIR__ . '/includes/footer.php')) {
    require_once 'includes/footer.php';
} 
?>