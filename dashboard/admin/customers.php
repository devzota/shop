<?php
/**
 * Admin Customers Management Page
 * Quản lý khách hàng cho admin
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

 /* Kiểm tra quyền admin */
ShopDashboardAuth::require_admin();

 /* Get filter parameters */
$role_filter = $_GET['role'] ?? '';
$search = $_GET['search'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

 /* Build user query args */
$user_args = array(
    'number' => 5,
    'paged' => $_GET['paged'] ?? 1,
    'orderby' => 'registered',
    'order' => 'DESC',
);

if (!empty($role_filter)) {
    $user_args['role'] = $role_filter;
}

if (!empty($search)) {
    $user_args['search'] = '*' . $search . '*';
    $user_args['search_columns'] = array('user_login', 'user_email', 'display_name');
}

if (!empty($date_from)) {
    $user_args['date_query'] = array(
        array(
            'after' => $date_from,
            'inclusive' => true,
        ),
    );
}

if (!empty($date_to)) {
    if (!isset($user_args['date_query'])) {
        $user_args['date_query'] = array();
    }
    $user_args['date_query'][] = array(
        'before' => $date_to . ' 23:59:59',
        'inclusive' => true,
    );
}

 /* Get users */
$user_query = new WP_User_Query($user_args);
$users = $user_query->get_results();
$total_users = $user_query->get_total();

 /* Get customer statistics */
global $wpdb;
$customer_stats = $wpdb->get_row(
    "SELECT 
        COUNT(DISTINCT u.ID) as total_customers,
        COUNT(DISTINCT CASE WHEN o.customer_id IS NOT NULL THEN u.ID END) as customers_with_orders,
        COUNT(DISTINCT CASE WHEN o.created_at > DATE_SUB(NOW(), INTERVAL 30 DAY) THEN u.ID END) as active_customers,
        AVG(order_totals.total_spent) as avg_spent_per_customer
     FROM {$wpdb->users} u
     LEFT JOIN {$wpdb->prefix}shop_orders o ON u.ID = o.customer_id
     LEFT JOIN (
         SELECT customer_id, SUM(total) as total_spent 
         FROM {$wpdb->prefix}shop_orders 
         WHERE payment_status = 'completed'
         GROUP BY customer_id
     ) order_totals ON u.ID = order_totals.customer_id"
);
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
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Customers Management</span>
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
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Customers Management</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Theo dõi và quản lý tất cả khách hàng</p>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex mt-4 space-x-3 sm:mt-0">
                    
                </div>
            </div>
        </div>
    </div>
<div class="px-6 py-8 space-y-6">
    
    <!-- Customer Statistics -->
    <div class="grid grid-cols-2 gap-6 md:grid-cols-4">
        
        <!-- Total Customers -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg dark:bg-blue-900">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Customers</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white"><?php echo number_format($total_users); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Customers with Orders -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg dark:bg-green-900">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">With Orders</p>
                    <p class="text-2xl font-bold text-green-600 dark:text-green-400"><?php echo number_format($customer_stats->customers_with_orders); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Active Customers (30 days) -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg dark:bg-purple-900">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Active (30d)</p>
                    <p class="text-2xl font-bold text-purple-600 dark:text-purple-400"><?php echo number_format($customer_stats->active_customers); ?></p>
                </div>
            </div>
        </div>
        
        <!-- Average Spent -->
       <div class="p-6 bg-white dark:bg-gray-800 rounded-xl">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg dark:bg-yellow-900">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Avg. Spent</p>
                    <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400"><?php echo shop_format_price($customer_stats->avg_spent_per_customer ?: 0); ?></p>
                </div>
            </div>
        </div>
        
    </div>
    
    
    <!-- Customers Table -->
    <?php if (!empty($users)): ?>
    
    <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 rounded-xl ">
        
        <!-- Table Header -->
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700">
            <div class="grid grid-cols-12 gap-4 text-sm font-medium text-gray-900 dark:text-white">
                <div class="col-span-3">Customer</div>
                <div class="col-span-2">Role</div>
                <div class="col-span-2">Registered</div>
                <div class="col-span-2">Orders</div>
                <div class="col-span-2">Total Spent</div>
            </div>
        </div>
        
        <!-- Customers -->
        <div class="divide-y divide-gray-50/20 dark:divide-gray-800">
            <?php foreach ($users as $user): 
                 /* Get customer order stats */
                $customer_orders = $wpdb->get_row($wpdb->prepare(
                    "SELECT 
                        COUNT(*) as total_orders,
                        SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as total_spent,
                        MAX(created_at) as last_order_date
                     FROM {$wpdb->prefix}shop_orders 
                     WHERE customer_id = %d",
                    $user->ID
                ));
                
                $user_roles = $user->roles;
                $primary_role = !empty($user_roles) ? $user_roles[0] : 'subscriber';
                $is_blocked = get_user_meta($user->ID, 'account_blocked', true);
            ?>
            <div class="px-6 py-4 transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-gray-700">
                <div class="grid items-center grid-cols-12 gap-4">
                    
                    <!-- Customer Info -->
                    <div class="col-span-3">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <?php echo get_avatar($user->ID, 40, '', '', array('class' => 'rounded-full')); ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-gray-900 truncate dark:text-white">
                                    <?php echo esc_html($user->display_name ?: $user->user_login); ?>
                                    <?php if ($is_blocked): ?>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 ml-2">
                                            Blocked
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-sm text-gray-500 truncate dark:text-gray-400">
                                    <?php echo esc_html($user->user_email); ?>
                                </div>
                                <div class="text-xs text-gray-400 dark:text-gray-500">
                                    ID: #<?php echo $user->ID; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Role -->
                    <div class="col-span-2">
                        <?php
                        $role_colors = array(
                            'administrator' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                            'shop_customer' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                            'subscriber' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
                        );
                        $role_class = $role_colors[$primary_role] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
                        ?>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $role_class; ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $primary_role)); ?>
                        </span>
                    </div>
                    
                    <!-- Registered Date -->
                    <div class="col-span-2">
                        <div class="text-sm text-gray-900 dark:text-white">
                            <?php echo date('M j, Y', strtotime($user->user_registered)); ?>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            <?php echo human_time_diff(strtotime($user->user_registered), current_time('timestamp')); ?> ago
                        </div>
                    </div>
                    
                    <!-- Orders Count -->
                    <div class="col-span-2">
                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                            <?php echo number_format($customer_orders->total_orders); ?>
                        </div>
                        <?php if ($customer_orders->last_order_date): ?>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            Last: <?php echo date('M j', strtotime($customer_orders->last_order_date)); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Total Spent -->
                    <div class="col-span-2">
                        <div class="font-medium text-gray-900 dark:text-white">
                            <?php echo shop_format_price($customer_orders->total_spent ?: 0); ?>
                        </div>
                        <?php if ($customer_orders->total_orders > 0): ?>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            Avg: <?php echo shop_format_price(($customer_orders->total_spent ?: 0) / $customer_orders->total_orders); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
    </div>
    
    <!-- Pagination -->
    <?php
    $total_pages = ceil($total_users / 5);
    $current_page = $_GET['paged'] ?? 1;
    if ($total_pages > 1):
    ?>
    <div class="px-6 py-4 bg-white shadow-sm dark:bg-gray-800 rounded-xl">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700 dark:text-gray-300">
                Showing <?php echo (($current_page - 1) * 20) + 1; ?> to <?php echo min($current_page * 20, $total_users); ?> 
                of <?php echo number_format($total_users); ?> customers
            </div>
            <div class="flex space-x-2">
                <?php if ($current_page > 1): ?>
                <a href="<?php echo add_query_arg('paged', $current_page - 1); ?>" 
                   class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    Previous
                </a>
                <?php endif; ?>
                
                <?php
                $start_page = max(1, $current_page - 2);
                $end_page = min($total_pages, $current_page + 2);
                
                for ($i = $start_page; $i <= $end_page; $i++):
                ?>
                <a href="<?php echo add_query_arg('paged', $i); ?>" 
                   class="px-3 py-2 text-sm font-medium <?php echo $i == $current_page ? 'text-white bg-primary-600 ' : 'text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600'; ?>  rounded-md">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
                
                <?php if ($current_page < $total_pages): ?>
                <a href="<?php echo add_query_arg('paged', $current_page + 1); ?>" 
                   class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    Next
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    
    <!-- Empty State -->
    <div class="p-12 text-center bg-white shadow-sm dark:bg-gray-800 rounded-xl ">
        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
        </svg>
        <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No customers found</h3>
        <p class="mb-6 text-gray-500 dark:text-gray-400">
            <?php if (!empty($search) || !empty($role_filter) || !empty($date_from) || !empty($date_to)): ?>
                No customers match your current filters. Try adjusting your search criteria.
            <?php else: ?>
                No customers have registered yet. Customers will appear here once they create accounts.
            <?php endif; ?>
        </p>
    </div>
    
    <?php endif; ?>
    
</div>