<?php
/**
 * Modern Dashboard Header với Flowbite + Tailwind
 */
/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}
$user_info = ShopDashboardAuth::get_current_user_info();
$is_admin = ShopDashboardAuth::is_admin();
$logout_url = ShopDashboardAuth::get_logout_url();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $is_admin ? 'Admin Dashboard' : 'Customer Dashboard'; ?> - Shop System</title>
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/shop/assets/css/tailwind.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
</head>
<body class="antialiased bg-gray-50 dark:bg-gray-950">

    <!-- Top Navigation -->
    <nav class="h-16 px-4 py-2.5 dark:bg-gray-900 bg-gray-100 fixed left-0 right-0 top-0 z-50">
        <div class="flex flex-wrap items-center justify-between">
            
            <!-- Left side -->
            <div class="flex items-center justify-start">
                <?php if ($is_admin): ?>
                <!-- Mobile menu button -->
                <button  data-drawer-target="drawer-navigation" data-drawer-toggle="drawer-navigation" 
                        aria-controls="drawer-navigation" 
                        class="p-2 mr-2 text-gray-600 rounded-lg cursor-pointer md:hidden hover:text-gray-900 hover:bg-gray-100 focus:bg-gray-100 dark:focus:bg-gray-700 focus:ring-2 focus:ring-gray-100 dark:focus:ring-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                <?php endif; ?>
                <!-- Logo -->
                <a href="<?php echo home_url('/?shop_dashboard=1&module=' . ($is_admin ? 'admin' : 'customer')); ?>" 
                   class="flex items-center justify-between mr-4">
                    <div class="flex items-center">
                        <div class="flex items-center justify-center w-8 h-8 mr-3 rounded-lg bg-gradient-to-r from-primary-500 to-primary-600">
                            <?php if ($is_admin): ?>
                                <!-- Shop/Store Icon -->
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 2L3 7v11a2 2 0 002 2h10a2 2 0 002-2V7l-7-5zM6 9a1 1 0 112 0v6H6V9zm6 0a1 1 0 112 0v6h-2V9z" clip-rule="evenodd"/>
                                </svg>
                            <?php else: ?>
                                <!-- User Icon -->
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                            <?php endif; ?>
                        </div>
                        <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">
                            <?php echo $is_admin ? 'Admin Panel' : 'My Account'; ?>
                        </span>
                    </div>
                </a>
            </div>
            
            <!-- Right side -->
            <div class="flex items-center lg:order-2">
                
                <!-- Notifications -->
                <button type="button" data-dropdown-toggle="notification-dropdown" 
                        class="p-2 mr-1 text-gray-500 rounded-lg hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-700 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600">
                    <span class="sr-only">View notifications</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path>
                    </svg>
                    <!-- Notification badge -->
                    <div class="flex absolute -mt-5 ml-2.5">
                        <div class="relative">
                            <div class="w-3 h-3 bg-red-500 border-2 border-white rounded-full dark:border-gray-900"></div>
                        </div>
                    </div>
                </button>
                
                <!-- Notifications dropdown -->
                <div class="z-50 hidden max-w-sm my-4 overflow-hidden text-base list-none bg-white divide-y divide-gray-100 shadow-lg rounded-xl dark:divide-gray-600 dark:bg-gray-700" 
                     id="notification-dropdown">
                    <div class="block px-4 py-2 text-base font-medium text-center text-gray-700 bg-gray-50 dark:bg-gray-600 dark:text-gray-300">
                        Notifications
                    </div>
                    <div>
                        <?php if ($is_admin): ?>
                        <a href="#" class="flex px-4 py-3 border-b hover:bg-gray-100 dark:hover:bg-gray-600 dark:border-gray-600">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center rounded-full w-11 h-11 bg-primary-100 dark:bg-primary-900">
                                    <svg class="w-6 h-6 text-primary-600 dark:text-primary-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 16a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="w-full pl-3">
                                <div class="text-gray-500 font-normal text-sm mb-1.5 dark:text-gray-400">
                                    New order received from <span class="font-semibold text-gray-900 dark:text-white">Customer #1234</span>
                                </div>
                                <div class="text-xs font-medium text-primary-600 dark:text-primary-500">2 minutes ago</div>
                            </div>
                        </a>
                        <?php else: ?>
                        <a href="#" class="flex px-4 py-3 border-b hover:bg-gray-100 dark:hover:bg-gray-600 dark:border-gray-600">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center bg-green-100 rounded-full w-11 h-11 dark:bg-green-900">
                                    <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="w-full pl-3">
                                <div class="text-gray-500 font-normal text-sm mb-1.5 dark:text-gray-400">
                                    Your order <span class="font-semibold text-gray-900 dark:text-white">#ORD-001</span> has been shipped
                                </div>
                                <div class="text-xs font-medium text-primary-600 dark:text-primary-500">1 hour ago</div>
                            </div>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <button type="button" data-dropdown-toggle="apps-dropdown" 
                        class="p-2 text-gray-500 rounded-lg hover:text-gray-900 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-white dark:hover:bg-gray-700 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600">
                    <span class="sr-only">Quick actions</span>
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                </button>
                
                <!-- Apps dropdown -->
                <div class="z-50 hidden max-w-sm my-4 overflow-hidden text-base list-none bg-white divide-y divide-gray-100 shadow-lg rounded-xl dark:bg-gray-700 dark:divide-gray-600" 
                     id="apps-dropdown">
                    <div class="block px-4 py-2 text-base font-medium text-center text-gray-700 bg-gray-50 dark:bg-gray-600 dark:text-gray-300">
                        Quick Actions
                    </div>
                    <div class="grid grid-cols-3 gap-4 p-4">
                        <a href="<?php echo home_url(); ?>" target="_blank" 
                           class="block p-4 text-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 group">
                            <svg class="mx-auto mb-1 text-gray-400 w-7 h-7 group-hover:text-gray-500 dark:text-gray-400 dark:group-hover:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-9 9a1 1 0 001.414 1.414L8 5.414V17a1 1 0 102 0V5.414l6.293 6.293a1 1 0 001.414-1.414l-9-9z"></path>
                            </svg>
                            <div class="text-sm text-gray-900 dark:text-white">Home</div>
                        </a>
                        
                        <a href="<?php echo home_url('/shop/'); ?>" target="_blank" 
                           class="block p-4 text-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 group">
                            <svg class="mx-auto mb-1 text-gray-400 w-7 h-7 group-hover:text-gray-500 dark:text-gray-400 dark:group-hover:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="text-sm text-gray-900 dark:text-white">Shop</div>
                        </a>
                        
                        <?php if ($is_admin): ?>
                        <a href="<?php echo admin_url('edit.php?post_type=product'); ?>" target="_blank" 
                           class="block p-4 text-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 group">
                            <svg class="mx-auto mb-1 text-gray-400 w-7 h-7 group-hover:text-gray-500 dark:text-gray-400 dark:group-hover:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm2.5 3a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm6.207.293a1 1 0 00-1.414 0l-6 6a1 1 0 101.414 1.414l6-6a1 1 0 000-1.414zM12.5 10a1.5 1.5 0 100 3 1.5 1.5 0 000-3z" clip-rule="evenodd"></path>
                            </svg>
                            <div class="text-sm text-gray-900 dark:text-white">Products</div>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- User Menu -->
                <button type="button" 
                        class="flex mx-3 text-sm bg-gray-800 rounded-full md:mr-0 focus:ring-4 focus:ring-gray-300 dark:focus:ring-gray-600" 
                        id="user-menu-button" aria-expanded="false" data-dropdown-toggle="dropdown">
                    <span class="sr-only">Open user menu</span>

                    <img src="<?php echo dashboard_get_avatar_url($user_info['id'], '50'); ?>" class="flex items-center justify-center w-8 h-8 rounded-full " />
                        
                </button>
                
                <!-- User dropdown -->
                <div class="z-50 hidden w-56 my-4 text-base list-none bg-white divide-y divide-gray-100 shadow rounded-xl dark:bg-gray-700 dark:divide-gray-600" 
                    id="dropdown">
                    <div class="px-4 py-3">
                        <span class="block text-sm font-semibold text-gray-900 dark:text-white">
                            <?php echo esc_html($user_info['display_name']); ?>
                        </span>
                        <span class="block text-sm text-gray-900 truncate dark:text-white">
                            <?php echo esc_html($user_info['email']); ?>
                        </span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400">
                            <?php echo ucfirst($user_info['role']); ?> Account
                        </span>
                    </div>
                    <ul class="py-1 text-gray-700 dark:text-gray-300">
                        <!-- THÊM DARK MODE TOGGLE -->
                        <li>
                            <button onclick="toggleDarkMode()" 
                                class="flex items-center w-full px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-400 dark:hover:text-white">
                                <svg id="theme-toggle-dark-icon" class="hidden w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                                </svg>
                                <svg id="theme-toggle-light-icon" class="hidden w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2L13.09 8.26L20 9L14 14.74L15.18 21.02L10 17.77L4.82 21.02L6 14.74L0 9L6.91 8.26L10 2Z"></path>
                                </svg>
                                <span id="theme-toggle-text">Toggle Dark Mode</span>
                            </button>
                        </li>
                        
                        <?php if (!$is_admin): ?>
                        <li>
                            <a href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=profile'); ?>" 
                            class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-400 dark:hover:text-white">
                                My Profile
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=orders'); ?>" 
                            class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-600 dark:text-gray-400 dark:hover:text-white">
                                My Orders
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    <ul class="py-1 text-gray-700 dark:text-gray-300">
                        <li>
                            <a href="<?php echo $logout_url; ?>" 
                            class="block px-4 py-2 text-sm rounded-b-xl hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">
                                Sign out
                            </a>
                        </li>
                    </ul>
                </div>
                
            </div>
        </div>
    </nav>
    
    <!-- Main content wrapper -->
    <div class="min-h-screen">