<?php
/**
 * Customer Orders Page - Modern UI
 * Hiển thị lịch sử đơn hàng của customer với dark mode
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

 /* Kiểm tra authentication */
ShopDashboardAuth::require_login();

$user_info = ShopDashboardAuth::get_current_user_info();
$customer_id = $user_info['id'];

 /* Get customer orders */
global $wpdb;
$orders = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}shop_orders 
     WHERE customer_id = %d 
     ORDER BY created_at DESC",
    $customer_id
));

 /* Pagination */
$page = $_GET['paged'] ?? 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

$total_orders = count($orders);
$orders = array_slice($orders, $offset, $per_page);
$total_pages = ceil($total_orders / $per_page);

 /* Calculate stats */
$total_spent = $wpdb->get_var($wpdb->prepare(
    "SELECT SUM(total) FROM {$wpdb->prefix}shop_orders 
     WHERE customer_id = %d AND payment_status = 'completed'",
    $customer_id
));

$pending_orders = $wpdb->get_var($wpdb->prepare(
    "SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders 
     WHERE customer_id = %d AND status = 'pending'",
    $customer_id
));
?>

<div class="space-y-6">
    
    <!-- Header with Stats -->
    <div class="p-8 text-white shadow-sm bg-gradient-to-r from-primary-500 to-primary-600 dark:from-primary-600 dark:to-primary-700 rounded-xl">
        <div class="flex flex-col items-start justify-between md:flex-row md:items-center">
            <div>
                <h1 class="flex items-center mb-2 text-3xl font-bold">
                    <div class="flex items-center justify-center w-10 h-10 mr-4 rounded-lg bg-white/20">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    Đơn Hàng Của Tôi
                </h1>
                <p class="text-lg text-primary-100">
                    Theo dõi và quản lý đơn hàng của bạn
                </p>
            </div>
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-2 gap-4 mt-6 md:mt-0">
                <div class="p-4 text-center rounded-lg bg-white/10 backdrop-blur-sm">
                    <div class="text-2xl font-bold"><?php echo $total_orders; ?></div>
                    <div class="text-sm text-primary-100">Tổng Đơn Hàng</div>
                </div>
                <div class="p-4 text-center rounded-lg bg-white/10 backdrop-blur-sm">
                    <div class="text-2xl font-bold"><?php echo shop_format_price($total_spent ?: 0); ?></div>
                    <div class="text-sm text-primary-100">Tổng Chi Tiêu</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filter Tabs -->
    <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 rounded-xl">
        <div class="">
            <nav class="flex px-6 space-x-8" aria-label="Tabs">
                <?php
                $current_filter = $_GET['filter'] ?? 'all';
                $filters = array(
                    'all'        => 'Tất Cả',
                    'pending'    => 'Chờ Xác Nhận',
                    'processing' => 'Đang Xử Lý', 
                    'shipped'    => 'Đang Giao',
                    'delivered'  => 'Đã Giao'
                );
                
                foreach ($filters as $key => $label):
                    $is_active = $current_filter === $key;
                    $count = $wpdb->get_var($wpdb->prepare(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders 
                         WHERE customer_id = %d" . ($key !== 'all' ? " AND status = '$key'" : ""),
                        $customer_id
                    ));
                ?>
                <a href="<?php echo add_query_arg('filter', $key, remove_query_arg('paged')); ?>" 
                   class="<?php echo $is_active ? 'border-primary-500 text-primary-600 dark:text-primary-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'; ?> whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center">
                    <?php echo $label; ?>
                    <?php if ($count > 0): ?>
                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $is_active ? 'bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'; ?>">
                        <?php echo $count; ?>
                    </span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </div>
    
    <!-- Orders List -->
    <?php if (!empty($orders)): ?>
    
    <div class="space-y-4">
        <?php foreach ($orders as $order): 
             /** Skip if filter doesn't match */
            if ($current_filter !== 'all' && $order->status !== $current_filter) continue;
            
             /** Get order items */
            $order_items = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d LIMIT 3",
                $order->id
            ));
            
            $total_items = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d",
                $order->id
            ));
        ?>
        
        <!-- Order Card -->
        <div class="overflow-hidden transition-shadow duration-200 bg-white shadow-sm dark:bg-gray-800 rounded-xl hover:shadow-md">
            
            <!-- Order Header -->
            <div class="px-6 py-4 bg-gray-100 dark:bg-gray-700/50">
                <div class="flex flex-col justify-between sm:flex-row sm:items-center">
                    <div class="flex items-center space-x-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Đơn hàng <?php echo esc_html($order->order_number); ?>
                            </h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Đặt ngày <?php echo date('d/m/Y', strtotime($order->created_at)); ?>
                            </p>
                        </div>
                        
                        <!-- Status Badge -->
                        <?php
                        $status_config = array(
                            'pending' => array(
                                'bg'   => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                'icon' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>'
                            ),
                            'processing' => array(
                                'bg'   => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                'icon' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path></svg>'
                            ),
                            'shipped' => array(
                                'bg'   => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
                                'icon' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"></path><path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707L16 7.586A1 1 0 0015.414 7H14z"></path></svg>'
                            ),
                            'delivered' => array(
                                'bg'   => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                'icon' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>'
                            ),
                            'cancelled' => array(
                                'bg'   => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                'icon' => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>'
                            )
                        );

                        $status_labels = array(
                            'pending'    => 'Chờ Xác Nhận',
                            'processing' => 'Đang Xử Lý',
                            'shipped'    => 'Đang Giao',
                            'delivered'  => 'Đã Giao',
                            'cancelled'  => 'Đã Hủy',
                        );
                        
                        $config       = $status_config[$order->status] ?? $status_config['pending'];
                        $status_label = $status_labels[$order->status] ?? ucfirst($order->status);
                        ?>
                        <div class="flex items-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo $config['bg']; ?>">
                                <?php echo $config['icon']; ?>
                                <span class="ml-1"><?php echo $status_label; ?></span>
                            </span>
                        </div>
                    </div>
                    
                    <div class="flex items-center mt-4 space-x-4 sm:mt-0">
                        <div class="text-right">
                            <div class="text-lg font-bold text-gray-900 dark:text-white">
                                <?php echo shop_format_price($order->total); ?>
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                <?php echo $total_items; ?> sản phẩm
                            </div>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex space-x-2">
                            <button onclick="viewCustomerOrderDetails(<?php echo $order->id; ?>)" 
                                    class="inline-flex items-center px-3 py-1 text-sm font-medium leading-4 rounded-full shadow-sm text-primary-700 bg-primary-200 dark:text-gray-300 dark:bg-gray-700 hover:bg-primary-600 hover:text-primary-100 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                                </svg>
                                Xem
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Items Preview -->
            <div class="px-6 py-4">
                <div class="flex items-center space-x-4">
                    <?php foreach ($order_items as $index => $item): ?>
                    <div class="flex items-center space-x-3 <?php echo $index > 0 ? 'border-l border-gray-200 dark:border-gray-700 pl-4' : ''; ?>">
                        <div class="flex-shrink-0 w-12 h-12 overflow-hidden bg-gray-100 rounded-lg dark:bg-gray-700">
                            <?php if (has_post_thumbnail($item->product_id)): ?>
                                <img src="<?php echo get_the_post_thumbnail_url($item->product_id, 'thumbnail'); ?>" 
                                     alt="<?php echo esc_attr($item->product_name); ?>"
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
                            <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                <?php echo esc_html($item->product_name); ?>
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Số lượng: <?php echo $item->quantity; ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if ($total_items > 3): ?>
                    <div class="pl-4 text-sm text-gray-500 border-l border-gray-200 dark:text-gray-400 dark:border-gray-700">
                        +<?php echo $total_items - 3; ?> sản phẩm khác
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Progress Bar for Status -->
                <div class="mt-4">
                    <?php
                    $status_steps = array('pending', 'processing', 'shipped', 'delivered');
                    $status_step_labels = array(
                        'pending'    => 'Chờ XN',
                        'processing' => 'Xử Lý',
                        'shipped'    => 'Đang Giao',
                        'delivered'  => 'Đã Giao',
                    );
                    $current_step = array_search($order->status, $status_steps);
                    if ($current_step === false) $current_step = 0;
                    ?>
                    <div class="flex items-center">
                        <?php foreach ($status_steps as $index => $step): ?>
                        <div class="flex items-center <?php echo $index < count($status_steps) - 1 ? 'flex-1' : ''; ?>">
                            <div class="flex items-center justify-center w-8 h-8 rounded-full <?php echo $index <= $current_step ? 'bg-primary-600 text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-400 dark:text-gray-500'; ?>">
                                <?php if ($index <= $current_step): ?>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                <?php else: ?>
                                <span class="text-xs font-medium"><?php echo $index + 1; ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if ($index < count($status_steps) - 1): ?>
                            <div class="flex-1 h-0.5 mx-2 <?php echo $index < $current_step ? 'bg-primary-600' : 'bg-gray-200 dark:bg-gray-600'; ?>"></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex justify-between mt-2">
                        <?php foreach ($status_steps as $step): ?>
                        <span class="text-xs text-gray-500 dark:text-gray-400"><?php echo $status_step_labels[$step]; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
        </div>
        
        <?php endforeach; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="px-6 py-4 bg-white shadow-sm dark:bg-gray-800 rounded-xl">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700 dark:text-gray-300">
                Hiển thị <?php echo $offset + 1; ?> đến <?php echo min($offset + $per_page, $total_orders); ?> 
                trong tổng số <?php echo $total_orders; ?> đơn hàng
            </div>
            <div class="flex space-x-2">
                <?php if ($page > 1): ?>
                <a href="<?php echo add_query_arg('paged', $page - 1); ?>" 
                   class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    Trước
                </a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="<?php echo add_query_arg('paged', $i); ?>" 
                   class="px-3 py-2 text-sm font-medium <?php echo $i == $page ? 'text-white bg-primary-600' : 'text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600'; ?> rounded-md">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                <a href="<?php echo add_query_arg('paged', $page + 1); ?>" 
                   class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    Tiếp
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    
    <!-- Empty State -->
    <div class="p-12 text-center bg-white shadow-sm dark:bg-gray-800 rounded-xl">
        <div class="flex items-center justify-center w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full dark:bg-gray-700">
            <svg class="w-12 h-12 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l-1 12H6L5 9z"></path>
            </svg>
        </div>
        <h3 class="mb-2 text-xl font-semibold text-gray-900 dark:text-white">Chưa có đơn hàng nào</h3>
        <p class="max-w-sm mx-auto mb-8 text-gray-500 dark:text-gray-400">
            Bạn chưa đặt đơn hàng nào. Hãy bắt đầu mua sắm để xem đơn hàng tại đây.
        </p>
        <a href="<?php echo home_url('/shop/'); ?>" 
           class="inline-flex items-center px-6 py-3 text-base font-medium text-white transition-colors duration-200 border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
            </svg>
            Bắt Đầu Mua Sắm
        </a>
    </div>
    
    <?php endif; ?>
    
</div>

<!-- Customer Order Details Modal -->
<div id="customer-order-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 dark:bg-gray-900 dark:bg-opacity-75" onclick="closeCustomerOrderModal()"></div>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl dark:bg-gray-800 sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <div class="px-6 py-4 bg-gray-100 dark:bg-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white" id="customer-modal-title">Chi Tiết Đơn Hàng</h3>
                    <button onclick="closeCustomerOrderModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="px-6 py-4 overflow-y-auto bg-white dark:bg-gray-800 max-h-96" id="customer-modal-content">
                <div class="py-8 text-center">
                    <svg class="w-8 h-8 mx-auto animate-spin text-primary-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="mt-2 text-gray-500 dark:text-gray-400">Đang tải chi tiết đơn hàng...</p>
                </div>
            </div>
            <div class="flex justify-end px-6 py-4 bg-gray-100 dark:bg-gray-700">
                <button onclick="closeCustomerOrderModal()" 
                        class="px-4 py-2 text-sm font-medium text-white rounded-md bg-primary-800 dark:text-gray-300 dark:bg-gray-800 hover:bg-primary-700 dark:hover:bg-gray-700">
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>


<script>
 if (typeof shop_ajax === 'undefined') {
    window.shop_ajax = {
        ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
        nonce: '<?php echo wp_create_nonce('shop_nonce'); ?>'
    };
}
function viewCustomerOrderDetails(orderId) {
    document.getElementById('customer-order-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            action: 'get_customer_order_details',
            order_id: orderId,
            nonce: shop_ajax.nonce
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('customer-modal-title').textContent = 'Order #' + data.data.order_number;
            document.getElementById('customer-modal-content').innerHTML = data.data.html;
        } else {
            document.getElementById('customer-modal-content').innerHTML = 
                '<div class="py-8 text-center"><p class="text-red-600 dark:text-red-400">Error loading order details</p></div>';
        }
    });
}

function closeCustomerOrderModal() {
    document.getElementById('customer-order-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

</script>