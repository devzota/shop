<?php
/**
 * Order Success Page Template
 * Template cho trang cảm ơn sau khi đặt hàng
 */

$order_number = sanitize_text_field($_GET['order'] ?? '');
$payment_status = sanitize_text_field($_GET['payment'] ?? 'completed');

 /** Check order number TRƯỚC khi get_header() */
if (empty($order_number)) {
    wp_redirect(home_url('/shop/'));
    exit;
}

 /** Get order details TRƯỚC get_header() */
global $wpdb;
$order = $wpdb->get_row($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}shop_orders WHERE order_number = %s",
    $order_number
));

if (!$order) {
    wp_redirect(home_url('/shop/'));
    exit;
}

 /** Get order items */
$order_items = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d",
    $order->id
));

 /** SAU KHI CHECK XONG MỚI get_header() */
get_header();
?>

<div class="min-h-screen py-8">
    <div class="max-w-4xl px-8 mx-auto sm:px-6 lg:px-8">
        <!-- Progress Steps -->
        <?php shop_render_order_progress('success'); ?>
    </div>
    <div class="max-w-4xl px-4 py-6 mx-auto sm:px-6 lg:px-8">
        
        <!-- Success Header - Compact -->
        <div class="mb-6 bg-white border border-gray-200 rounded-lg shadow-sm ">
            <div class="flex items-center justify-between px-6 py-4 rounded-t-lg bg-gradient-to-r from-emerald-500 to-emerald-600">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-full bg-white/20">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-white">Đặt Hàng Thành Công!</h1>
                        <p class="text-sm text-emerald-100">Cảm ơn bạn đã mua hàng</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="mb-1 text-xs text-emerald-100">Đơn hàng #</p>
                    <p class="font-mono text-lg font-bold text-white"><?php echo esc_html($order_number); ?></p>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            
            <!-- Order Details - Left Column -->
            <div class="space-y-4 lg:col-span-2">
                
                <!-- Order Information Card -->
                <div class="bg-white rounded-lg shadow-sm ">
                    <div class="px-4 py-3 bg-gray-100 rounded-t-lg ">
                        <h2 class="flex items-center text-base font-semibold text-gray-900 ">
                            <svg class="w-4 h-4 mr-2 text-gray-500 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Thông Tin Đơn Hàng
                        </h2>
                    </div>
                    <div class="px-4 py-4">
                        <dl class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <dt class="mb-1 font-medium text-gray-500 ">Mã Đơn Hàng</dt>
                                <dd class="px-2 py-1 font-mono text-xs text-gray-900 rounded bg-gray-50 ">
                                    <?php echo esc_html($order->order_number); ?>
                                </dd>
                            </div>
                            <div>
                                <dt class="mb-1 font-medium text-gray-500 ">Ngày Đặt Hàng</dt>
                                <dd class="text-gray-900 ">
                                    <?php echo date('d/m/Y', strtotime($order->created_at)); ?>
                                </dd>
                            </div>
                            <div>
                                <dt class="mb-1 font-medium text-gray-500 ">Phương Thức Thanh Toán</dt>
                                <dd class="flex items-center text-gray-900 ">
                                    <svg class="w-3 h-3 mr-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"></path>
                                    </svg>
                                    <span class="text-xs">
                                        <?php echo $order->payment_method === 'sepay' ? 'SePay - Ngân Hàng Trực Tuyến' : 'Thanh Toán Khi Nhận Hàng'; ?> 
                                        
                                    </span>
                                    <span class="inline-flex items-center px-2 py-1 ml-2 text-xs font-medium text-emerald-800 bg-emerald-100 rounded-full ">
                                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full mr-1"></span>
                                        <?php echo ucfirst($order->payment_status); ?>
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="mb-1 font-medium text-gray-500 ">Trạng Thái</dt>
                                <dd>
                                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-800 ">
                                        <span class="w-1.5 h-1.5 bg-amber-400 rounded-full mr-1"></span>
                                        <?php echo ucfirst($order->status); ?>
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Order Items Card -->
                <div class="bg-white rounded-lg shadow-sm ">
                    <div class="px-4 py-3 bg-gray-100 rounded-t-lg ">
                        <h3 class="flex items-center text-base font-semibold text-gray-900 ">
                            <svg class="w-4 h-4 mr-2 text-gray-500 " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            Sản Phẩm Đã Đặt
                        </h3>
                    </div>
                    <div class="px-4 py-4">
                        <div class="space-y-3">
                            <?php foreach ($order_items as $item): 
                                /** Parse product data to get variations */
                                $product_data = json_decode($item->product_data, true) ?: array();
                                $has_variations = !empty($product_data['variation_text']);
                                
                                /** Extract base product name and variation text */
                                $product_name_parts = explode(' - ', $item->product_name);
                                $base_product_name = $product_name_parts[0];
                                $variation_text = $has_variations ? ($product_data['variation_text'] ?? '') : '';
                            ?>
                            <div class="flex items-center p-3 space-x-3 rounded-lg bg-gray-50 ">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 overflow-hidden bg-gray-200 rounded-lg ">
                                        <?php if (has_post_thumbnail($item->product_id)): ?>
                                            <img src="<?php echo get_the_post_thumbnail_url($item->product_id, 'thumbnail'); ?>" 
                                                alt="<?php echo esc_attr($base_product_name); ?>"
                                                class="object-cover w-full h-full">
                                        <?php else: ?>
                                            <div class="flex items-center justify-center w-full h-full text-gray-400">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                                </svg>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 truncate ">
                                        <?php echo esc_html($base_product_name); ?>
                                    </h4>
                                    <?php if ($variation_text): ?>
                                    <p class="mt-0.5 text-xs text-gray-600">
                                        <?php echo esc_html($variation_text); ?>
                                    </p>
                                    <?php endif; ?>
                                    <div class="flex items-center mt-1 space-x-3 text-xs text-gray-500">
                                        <span>Số lượng: <span class="font-medium"><?php echo $item->quantity; ?></span></span>
                                        <?php if (!empty($product_data['sku'])): ?>
                                        <span>SKU: <?php echo esc_html($product_data['sku']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">
                                        <?php echo shop_format_price($item->price); ?> × <?php echo $item->quantity; ?>
                                    </p>
                                    <p class="text-sm font-bold text-gray-900 ">
                                        <?php echo shop_format_price($item->total); ?>
                                    </p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Order Total -->
                        <!-- Order Total -->
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <?php 
                    /** Debug: Tính tổng từ items */
                    $calculated_subtotal = 0;
                    foreach ($order_items as $item) {
                        $calculated_subtotal += $item->total;
                        
                        /** Debug từng item */
                        echo "<!-- Item: {$item->product_name}, Price: {$item->price}, Qty: {$item->quantity}, Total: {$item->total} -->";
                    }
                    
                    /** Debug so sánh */
                    echo "<!-- Calculated Subtotal: {$calculated_subtotal} -->";
                    echo "<!-- Order Total from DB: {$order->total} -->";
                    ?>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-base font-semibold text-gray-900">Tổng cộng</span>
                        <span class="text-xl font-bold text-emerald-600">
                            <?php echo shop_format_price($order->total); ?>
                        </span>
                    </div>
                </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address - Right Column -->
            <div class="lg:col-span-1">
                <div class="sticky bg-white rounded-lg shadow-sm top-4">
                    <div class="px-4 py-3 bg-gray-100 rounded-t-lg ">
                        <h3 class="flex items-center text-base font-semibold text-gray-900 ">
                            <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Địa Chỉ Giao Hàng
                        </h3>
                    </div>
                    <div class="px-4 py-4">
                        <?php 
                        $shipping_address = json_decode($order->shipping_address, true);
                        if ($shipping_address):
                        ?>
                        <div class="p-3 rounded-lg bg-gray-50 ">
                            <p class="mb-2 text-sm font-semibold text-gray-900 ">
                                <?php echo esc_html($shipping_address['first_name'] . ' ' . $shipping_address['last_name']); ?>
                            </p>
                            <div class="space-y-1 text-xs text-gray-600 ">
                                <p><?php echo esc_html($shipping_address['address_1']); ?></p>
                                <?php if (!empty($shipping_address['address_2'])): ?>
                                    <p><?php echo esc_html($shipping_address['address_2']); ?></p>
                                <?php endif; ?>
                                <p class=""><?php echo get_ward_full_path($shipping_address['state']);?></p>
                                <p>
                                    <?php echo esc_html($shipping_address['phone']); ?>
                                </p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col justify-center gap-4 mt-12 sm:flex-row">
            <a href="<?php echo home_url('/shop/'); ?>" 
               class="inline-flex items-center justify-center px-8 py-3 text-base font-medium text-blue-100 transition-all duration-200 bg-blue-700 rounded-full shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 ">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path>
                </svg>
                Tiếp Tục Mua Sắm
            </a>
            
            <?php if (is_user_logged_in()): ?>
            <a href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=orders'); ?>" 
               class="inline-flex items-center justify-center px-8 py-3 text-base font-medium text-white transition-all duration-200 rounded-full shadow-sm bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Xem Đơn Hàng Của Tôi
            </a>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php get_footer(); ?>
