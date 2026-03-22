<?php
/**
 * Customer Payment History
 * Lịch sử thanh toán của khách hàng
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

/** Kiểm tra authentication **/
ShopDashboardAuth::require_login();

$user_info = ShopDashboardAuth::get_current_user_info();
$customer_id = $user_info['id'];

/** Get all orders with payment info **/
global $wpdb;
$orders = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}shop_orders 
     WHERE customer_id = %d 
     ORDER BY created_at DESC",
    $customer_id
));

/** Initialize SePay integration to get transaction IDs **/
$sepay = new SepayIntegration();
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="p-6 text-white shadow-sm bg-gradient-to-r from-primary-500 to-primary-600 dark:from-primary-600 dark:to-primary-700 rounded-xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="flex items-center text-2xl font-bold text-white">
                    <svg class="w-6 h-6 mr-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    Payment History
                </h1>
                <p class="mt-1 text-gray-100">
                    View all your payment transactions and order history
                </p>
            </div>
            <button
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-md bg-primary-700 dark:bg-primary-800 hover:bg-primary-900 focus:outline-none">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                </svg>
                Total Orders: <?php echo count($orders); ?>
            </button>
        </div>
    </div>
    <?php if (!empty($orders)): ?>
    
    <!-- Payment History Cards -->
    <div class="space-y-4">
        <?php foreach ($orders as $order): 
/** Get SePay transaction ID if exists **/
            $sepay_transaction_id = $sepay->get_sepay_transaction_id($order->id);
            
/** Payment method display **/
            $payment_method_display = '';
            $payment_method_icon = '';
            $payment_method_color = '';
            
            switch ($order->payment_method) {
                case 'sepay':
                    $payment_method_display = 'SePay (Bank Transfer)';
                    $payment_method_icon = '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"></path></svg>';
                    $payment_method_color = 'text-blue-600 dark:text-blue-400';
                    break;
                case 'cod':
                    $payment_method_display = 'Cash on Delivery';
                    $payment_method_icon = '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path></svg>';
                    $payment_method_color = 'text-green-600 dark:text-green-400';
                    break;
                default:
                    $payment_method_display = ucfirst($order->payment_method);
                    $payment_method_icon = '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm0 2h12v8H4V6z" clip-rule="evenodd"></path></svg>';
                    $payment_method_color = 'text-gray-600 dark:text-gray-400';
                    break;
            }
            
/** Order status colors **/
            $order_status_colors = array(
                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                'processing' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                'shipped' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
                'delivered' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                'completed' => 'bg-green-200 text-green-800 dark:bg-green-900 dark:text-green-200',
                'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
            );
            
/** Payment status colors **/
            $payment_status_colors = array(
                'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                'failed' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                'refunded' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200'
            );
            
            $order_status_class = $order_status_colors[$order->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
            $payment_status_class = $payment_status_colors[$order->payment_status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200';
        ?>
        
        <div class="p-6 transition-shadow duration-200 bg-white dark:bg-gray-800 rounded-xl hover:shadow-md">
            
            <!-- Card Header -->
            <div class="flex flex-col mb-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center mb-2 space-x-3 sm:mb-0">
                    <div class="p-2 bg-gray-100 rounded-lg dark:bg-gray-700">
                        <svg class="w-6 h-6 text-gray-600 dark:text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            <?php echo esc_html($order->order_number); ?>
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            <?php echo date('F j, Y \a\t g:i A', strtotime($order->created_at)); ?>
                        </p>
                    </div>
                </div>
                
                <div class="text-right">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                        <?php echo shop_format_price($order->total); ?>
                    </p>
                </div>
            </div>
            
            <!-- Payment & Order Status -->
            <div class="grid grid-cols-1 gap-4 mb-4 sm:grid-cols-2">
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Payment Method</p>
                    <div class="flex items-center space-x-2">
                        <span class="<?php echo $payment_method_color; ?>">
                            <?php echo $payment_method_icon; ?>
                        </span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                            <?php echo $payment_method_display; ?>
                        </span>
                    </div>
                </div>
                
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Status</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $order_status_class; ?>">
                            Order: <?php echo ucfirst($order->status); ?>
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $payment_status_class; ?>">
                            Payment: <?php echo ucfirst($order->payment_status); ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Transaction Details (for SePay) -->
            <?php if ($order->payment_method === 'sepay' && $sepay_transaction_id): ?>
            <div class="p-3 mb-4 border border-blue-200 rounded-lg bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-sm font-medium text-blue-800 dark:text-blue-200">
                        SePay Transaction ID: <?php echo esc_html($sepay_transaction_id); ?>
                    </span>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Order Notes (if any) -->
            <?php if (!empty($order->order_notes)): ?>
            <div class="mb-4">
                <p class="mb-1 text-sm font-medium text-gray-600 dark:text-gray-400">Order Notes</p>
                <div class="p-2 rounded-lg bg-gray-50 dark:bg-gray-700">
                    <p class="text-sm text-gray-700 whitespace-pre-line dark:text-gray-300">
                        <?php 
/** Only show customer notes, not system notes **/
                        $notes_lines = explode("\n", $order->order_notes);
                        $customer_notes = array();
                        foreach ($notes_lines as $line) {
                            if (!preg_match('/^(QR Content:|SePay Transaction:|Payment Date:|Amount Paid:)/', $line)) {
                                $customer_notes[] = $line;
                            }
                        }
                        echo esc_html(implode("\n", array_filter($customer_notes)));
                        ?>
                    </p>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Action Buttons -->
            <div class="flex flex-col gap-3 pt-4 sm:flex-row">
                <a href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=orders&order_id=' . $order->id); ?>" 
                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                    </svg>
                    View Details
                </a>
                
                <?php if ($order->payment_status === 'completed'): ?>
                <button onclick="downloadInvoice('<?php echo $order->order_number; ?>')"
                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 dark:bg-primary-500 dark:hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                    Download Invoice
                </button>
                <?php endif; ?>
                
                <?php if ($order->status === 'delivered' && $order->payment_status === 'completed'): ?>
                <a href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=reviews&order_id=' . $order->id); ?>"
                   class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-yellow-700 bg-yellow-100 border border-yellow-300 rounded-md hover:bg-yellow-200 dark:bg-yellow-900 dark:text-yellow-200 dark:border-yellow-700 dark:hover:bg-yellow-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                    Write Review
                </a>
                <?php endif; ?>
            </div>
            
        </div>
        
        <?php endforeach; ?>
    </div>
    
    <?php else: ?>
    
    <!-- Empty State -->
    <div class="p-12 text-center bg-white shadow-sm dark:bg-gray-800 rounded-xl">
        <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full dark:bg-gray-700">
            <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
        </div>
        <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No Payment History</h3>
        <p class="mb-6 text-gray-500 dark:text-gray-400">
            You haven't made any orders yet. Start shopping to see your payment history here.
        </p>
        <a href="<?php echo home_url('/shop/'); ?>" 
           class="inline-flex items-center px-6 py-3 text-sm font-medium text-white border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 dark:bg-primary-500 dark:hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
            </svg>
            Start Shopping
        </a>
    </div>
    
    <?php endif; ?>
    
</div>

<script>
function downloadInvoice(orderNumber) {
    alert('Invoice download for order ' + orderNumber + ' will be implemented soon.');
}
</script>