<?php
/**
 * Checkout Page Template
 * Template cho trang thanh toán
 */


$is_logged_in = is_user_logged_in();
$user_info = $is_logged_in ? wp_get_current_user() : null;

 /** Get cart items from session */
$cart_items = $_SESSION['shop_cart'] ?? array();

 /** Redirect if cart is empty */
if (empty($cart_items)) {
    wp_redirect(home_url('/cart/'));
    exit;
}

$cart_total = 0;
$user_info = wp_get_current_user();

 /** Calculate cart total */
foreach ($cart_items as $item) {
     /** Use variation price if available */
    $price = isset($item['variation_price']) 
        ? $item['variation_price'] 
        : shop_get_product_price($item['product_id']);
    $cart_total += $price * $item['quantity'];
}

/** Tính thuế từ settings */
$tax_amount = 0;
if (shop_get_setting('tax_enabled', 1)) {
    $tax_rate   = shop_get_setting('tax_rate', 10);
    $tax_amount = $cart_total * ($tax_rate / 100);
}
$final_total = $cart_total + $tax_amount;

get_header();

?>

<div class="min-h-screen">

    <!-- Header -->
    <div class="shadow-sm bg-gray-50 ">
        <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center text-3xl font-bold text-gray-900 ">
                        Thanh Toán An Toàn
                    </h1>
                    <p class="mt-1 text-sm text-gray-600 ">
                        Hoàn tất đơn hàng của bạn một cách bảo mật
                    </p>
                </div>

                <!-- Back to Cart -->
                <a href="<?php echo home_url('/cart/'); ?>"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 bg-white border border-gray-600 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M7.707 14.707a1 1 0 01-1.414 0L3 11.414V13a1 1 0 11-2 0V9a1 1 0 011-1h4a1 1 0 110 2H4.414l2.293 2.293a1 1 0 010 1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                    Quay lại Giỏ hàng
                </a>
            </div>
        </div>
    </div>

    <!-- Progress Steps -->
    <div class="max-w-4xl px-8 mx-auto sm:px-6 lg:px-8">
        <?php shop_render_order_progress('checkout'); ?>
    </div>

    <!-- Main Content -->
    <div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">

        <form id="checkout-form" method="POST" action=""
            class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start xl:gap-x-16">

            <!-- Checkout Form -->
            <div class="lg:col-span-7">

                <!-- Customer Information -->
                <div class="mb-8 bg-white shadow-sm rounded-xl">
                    <div
                        class="px-6 py-4 border-b border-gray-100 rounded-t-xl bg-gradient-to-r from-gray-50 to-gray-100 ">
                        <h2 class="flex items-center text-lg font-semibold text-gray-900 ">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Thông Tin Khách Hàng
                            <?php if (!$is_logged_in): ?>
                            <span class="ml-2 text-sm">(Thanh toán không cần đăng nhập)</span>
                            <?php endif; ?>
                        </h2>
                    </div>
                    <div class="p-6">
                        <?php if (!$is_logged_in): ?>
                        <p class="mb-3 text-sm text-red-600">
                            <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Bạn đang thanh toán với tư cách khách. Chúng tôi sẽ tạo tài khoản cho bạn và gửi thông tin đăng nhập đến email của bạn.
                        </p>
                        <?php endif; ?>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="first_name"
                                    class="block mb-2 text-sm font-medium text-gray-700 ">
                                    Họ *
                                </label>
                                <input type="text" id="first_name" name="first_name" required
                                    value="<?php echo esc_attr($user_info ? $user_info->first_name : ''); ?>"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 ">
                            </div>
                            <div>
                                <label for="last_name"
                                    class="block mb-2 text-sm font-medium text-gray-700 ">
                                    Tên *
                                </label>
                                <input type="text" id="last_name" name="last_name" required
                                    value="<?php echo esc_attr($user_info ? $user_info->last_name : ''); ?>"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 ">
                            </div>
                            <div>
                                <label for="email"
                                    class="block mb-2 text-sm font-medium text-gray-700 ">
                                    Địa Chỉ Email *
                                </label>
                                <input type="email" id="email" name="email" required
                                    value="<?php echo esc_attr($user_info ? $user_info->user_email : ''); ?>"
                                    <?php echo $is_logged_in ? 'readonly class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm "' : 'class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 "'; ?>>
                                <?php if ($is_logged_in): ?>
                                <p class="mt-1 text-xs text-gray-500">Email không thể thay đổi. <a
                                        href="<?php echo home_url('/?shop_dashboard=1&module=customer&page=profile'); ?>"
                                        class="text-primary-600 hover:text-primary-800">Cập nhật trong hồ sơ</a></p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <label for="phone"
                                    class="block mb-2 text-sm font-medium text-gray-700 ">
                                    Số Điện Thoại *
                                </label>
                                <input type="tel" id="phone" name="phone" required
                                    value="<?php echo esc_attr($user_info ? get_user_meta($user_info->ID, 'phone', true) : ''); ?>"
                                    maxlength="10"
                                    pattern="0[0-9]{9}"
                                    inputmode="numeric"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                                <p id="phone-error" class="hidden mt-1.5 text-xs text-red-500">
                                    <i class="fa-solid fa-circle-exclamation mr-1"></i>
                                    Số điện thoại phải bắt đầu bằng số 0 và đủ 10 số
                                </p>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="mb-8 bg-white shadow-sm rounded-xl ">
                    <div
                        class="px-6 py-4 border-b border-gray-100 rounded-t-xl bg-gradient-to-r from-gray-50 to-gray-100 ">
                        <h2 class="flex items-center text-lg font-semibold text-gray-900 ">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Địa Chỉ Giao Hàng
                        </h2>
                    </div>
                    <div class="p-6">
                        <?php
                        global $wpdb;
                        $addresses = $wpdb->get_results($wpdb->prepare(
                            "SELECT * FROM {$wpdb->prefix}shop_customer_addresses 
                            WHERE customer_id = %d 
                            ORDER BY is_default DESC, id ASC",
                            $user_info->ID
                        ));
                        ?>

                        <?php if (!empty($addresses)): ?>
                        <!-- Saved Addresses -->
                        <div class="mb-6">
                            <label class="block mb-3 text-sm font-medium text-gray-700 ">Chọn từ địa chỉ đã lưu:</label>
                            <div class="space-y-3">
                                <?php foreach ($addresses as $index => $address): ?>
                                <div class="p-4 transition-colors duration-200 bg-gray-100 rounded-lg ">
                                    <label class="flex items-start cursor-pointer">
                                        <input type="radio" name="saved_address" value="<?php echo $address->id; ?>"
                                            <?php echo $index === 0 ? 'checked' : ''; ?>
                                            onchange="fillAddressForm(<?php echo htmlspecialchars(json_encode($address)); ?>)"
                                            class="w-4 h-4 mt-1 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                                        <div class="flex-1 ml-3">
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm font-medium text-gray-900 ">
                                                    <?php echo esc_html($address->first_name . ' ' . $address->last_name); ?>
                                                </span>
                                                <?php if ($address->is_default): ?>
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-medium bg-emerald-200 text-emerald-900">
                                                    Mặc định
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="mt-1 text-sm text-gray-600 ">
                                                <?php echo esc_html($address->address_1); ?>
                                                <br><?php echo esc_html($address->city . ', ' . $address->state); ?>
                                                <?php if ($address->phone): ?>
                                                <br>Điện thoại: <?php echo esc_html($address->phone); ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                <?php endforeach; ?>

                                <!-- Use New Address Option -->
                                <div class="p-4 transition-colors duration-200 bg-gray-100 rounded-lg ">
                                    <label class="flex items-start cursor-pointer">
                                        <input type="radio" name="saved_address" value="new"
                                            onchange="clearAddressForm()"
                                            class="w-4 h-4 mt-1 text-emerald-600 border-gray-300 focus:ring-emerald-500">
                                        <div class="ml-3">
                                            <span class="text-sm font-medium text-gray-900 ">Dùng địa chỉ mới</span>
                                            <div class="mt-1 text-sm text-gray-600 ">Nhập địa chỉ giao hàng khác</div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <!-- No saved addresses -->
                        <div class="mb-4">
                            <p class="text-sm text-gray-600 ">Không tìm thấy địa chỉ đã lưu. Vui lòng nhập địa chỉ giao hàng bên dưới.</p>
                        </div>
                        <?php endif; ?>
                        <div class="grid grid-cols-1 gap-6">
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <!-- Province -->
                                <div>
                                    <label for="province_id"
                                        class="block mb-2 text-sm font-medium text-gray-900 ">
                                        Tỉnh/Thành Phố *
                                    </label>
                                    <select id="province_id" name="province_id" required
                                        onchange="handleProvinceChange(this.value)"
                                        class="w-full px-3 py-2 text-sm text-gray-700 bg-gray-100 rounded-md focus:outline-none">
                                        <option value="">Chọn Tỉnh/Thành phố</option>
                                        <?php
                                            $provinces = shop_get_provinces();
                                            foreach ($provinces as $province):
                                            ?>
                                        <option value="<?php echo esc_attr($province['id']); ?>">
                                            <?php echo esc_html($province['name']); ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Ward -->
                                <div>
                                    <label for="ward_id"
                                        class="block mb-2 text-sm font-medium text-gray-900 ">
                                        Phường/Xã *
                                    </label>
                                    <select id="ward_id" name="ward_id" required onchange="handleWardChange(this.value)"
                                        class="w-full px-3 py-2 text-sm text-gray-700 bg-gray-100 rounded-md focus:outline-none">
                                        <option value="">Chọn Phường/Xã</option>
                                    </select>
                                    <div id="ward_loading" class="hidden mt-2">
                                        <div class="flex items-center text-sm text-gray-500">
                                            <svg class="w-4 h-4 mr-2 -ml-1 animate-spin" fill="none"
                                                viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                    stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                </path>
                                            </svg>
                                            Đang tải phường/xã...
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="address_1"
                                    class="block mb-2 text-sm font-medium text-gray-700 ">
                                    Địa Chỉ Cụ Thể *
                                </label>
                                <input type="text" id="address_1" name="address_1" required
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 ">
                            </div>
                            <!-- Address Preview -->
                            <div id="address_preview" class="hidden">
                                <label class="block mb-2 text-sm font-medium text-gray-900 ">
                                    Xem Trước Địa Chỉ
                                </label>
                                <div class="block w-full p-3 px-3 py-2 text-sm text-gray-700 border border-gray-300 rounded-md shadow-sm "
                                    id="address_preview_text">
                                    <!-- Địa chỉ sẽ được hiển thị tại đây -->
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="mb-8 bg-white shadow-sm rounded-xl ">
                    <div
                        class="px-6 py-4 border-b border-gray-100 rounded-t-xl bg-gradient-to-r from-gray-50 to-gray-100 ">
                        <h2 class="flex items-center text-lg font-semibold text-gray-900 ">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                                <path fill-rule="evenodd"
                                    d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Phương Thức Thanh Toán
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <?php
                            $ztteam_default_payment = shop_get_setting('default_payment_method', 'cod');
                            $ztteam_sepay_enabled   = shop_get_setting('sepay_enabled', 0);
                            ?>

                            <!-- SePay -->
                            <?php if ($ztteam_sepay_enabled) : ?>
                            <div class="flex items-center">
                                <input id="sepay" name="payment_method" type="radio" value="sepay"
                                       <?php checked($ztteam_default_payment, 'sepay'); ?>
                                       class="w-4 h-4 border-gray-300 focus:ring-primary-500 text-primary-600">
                                <label for="sepay" class="block ml-3 text-sm font-medium text-gray-700">
                                    <div class="flex items-center">
                                        <span>SePay - Ngân Hàng Trực Tuyến</span>
                                        <div class="flex ml-3 space-x-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                Tức thì
                                            </span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800">
                                                Bảo mật
                                            </span>
                                        </div>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Thanh toán bảo mật qua tài khoản ngân hàng hoặc ví điện tử
                                    </p>
                                </label>
                            </div>
                            <?php endif; ?>

                            <!-- Cash on Delivery -->
                            <div class="flex items-center">
                                <input id="cod" name="payment_method" type="radio" value="cod"
                                       <?php checked($ztteam_default_payment, 'cod'); ?>
                                       class="w-4 h-4 border-gray-300 focus:ring-primary-500 text-primary-600">
                                <label for="cod" class="block ml-3 text-sm font-medium text-gray-700">
                                    <div class="flex items-center">
                                        <span>Thanh Toán Khi Nhận Hàng</span>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Thanh toán khi nhận được đơn hàng
                                    </p>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="bg-white shadow-sm rounded-xl ">
                    <div
                        class="px-6 py-4 border-b border-gray-100 rounded-t-xl bg-gradient-to-r from-gray-50 to-gray-100 ">
                        <h2 class="flex items-center text-lg font-semibold text-gray-900 ">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Ghi Chú Đơn Hàng (Không bắt buộc)
                        </h2>
                    </div>
                    <div class="p-6">
                        <textarea id="order_notes" name="order_notes" rows="4"
                            placeholder="Hướng dẫn đặc biệt cho đơn hàng của bạn..."
                            class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 "></textarea>
                    </div>
                </div>

            </div>

            <!-- Order Summary -->
            <div class="mt-8 lg:col-span-5 lg:mt-0">
                <div class="sticky bg-white shadow rounded-xl top-8 ">

                    <!-- Header -->
                    <div
                        class="px-6 py-4 border-b border-gray-100 rounded-t-xl bg-gradient-to-r from-gray-50 to-gray-100 ">
                        <h2 class="text-lg font-semibold text-gray-900 ">Tóm Tắt Đơn Hàng</h2>
                    </div>
                    <!-- Order Items -->
                    <div class="p-6 border-b border-gray-100 ">
                        <div class="space-y-4">
                            <?php foreach ($cart_items as $item): 
                                $product = get_post($item['product_id']);
                                /** Use variation price if available */
                                $price = isset($item['variation_price']) 
                                    ? $item['variation_price'] 
                                    : shop_get_product_price($item['product_id']);
                                $item_total = $price * $item['quantity'];
                            ?>
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0 w-16 h-16 overflow-hidden bg-gray-100 rounded-lg ">
                                    <?php if (has_post_thumbnail($product->ID)): ?>
                                    <img src="<?php echo get_the_post_thumbnail_url($product->ID, 'thumbnail'); ?>"
                                        alt="<?php echo esc_attr($product->post_title); ?>"
                                        class="object-cover w-full h-full">
                                    <?php else: ?>
                                    <div class="flex items-center justify-center w-full h-full text-gray-400">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 truncate ">
                                        <?php echo esc_html($product->post_title); ?>
                                    </h4>
                                    <?php if (!empty($item['variation_text'])): ?>
                                    <p class="text-xs text-gray-600 mt-0.5">
                                        <?php echo esc_html($item['variation_text']); ?>
                                    </p>
                                    <?php endif; ?>
                                    <p class="text-sm text-gray-500 ">
                                        Số lượng: <?php echo $item['quantity']; ?> × <?php echo shop_format_price($price); ?>
                                    </p>
                                </div>
                                <div class="text-sm font-medium text-gray-900 ">
                                    <?php echo shop_format_price($item_total); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Totals -->
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600 ">Tạm tính</span>
                                <span class="font-medium text-gray-900 ">
                                    <?php echo shop_format_price($cart_total); ?>
                                </span>
                            </div>
                            <!-- Shipping -->
                            <div class="flex items-center justify-between py-3">
                                <span class="text-gray-600">Phí vận chuyển</span>
                                <span class="text-lg font-medium text-white"
                                      id="checkout-shipping-fee">
                                    Chọn địa chỉ
                                </span>
                            </div>

                            <!-- COD Fee -->
                            <?php if (shop_get_setting('cod_enabled', 1)) : ?>
                            <div class="flex items-center justify-between py-3" id="checkout-cod-fee-row">
                                <span class="text-gray-600">Phí COD</span>
                                <span class="text-lg font-medium text-gray-900" id="checkout-cod-fee">
                                    <?php echo shop_format_price(shop_get_setting('cod_fee', 50000)); ?>
                                </span>
                            </div>
                            <?php endif; ?>

                            <div class="flex items-center justify-between">
                                <span class="text-lg font-semibold text-gray-900">Tổng cộng</span>
                                <span class="text-2xl font-bold text-red-600" id="checkout-total">
                                    <?php echo shop_format_price($final_total); ?>
                                </span>
                            </div>
                        </div>

                        <!-- Place Order Button -->
                        <div class="mt-6">
                            <button type="submit" id="place-order-btn"
                                class="w-full px-4 py-3 text-base font-medium text-white transition-colors duration-200 bg-emerald-600 border border-transparent rounded-md shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Đặt Hàng - <?php echo shop_format_price($final_total); ?>
                            </button>
                        </div>

                        <!-- Security Info -->
                        <div class="flex items-center justify-center mt-4 text-sm text-gray-500 ">
                            <svg class="w-4 h-4 mr-2 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Thông tin thanh toán của bạn được bảo mật và mã hóa
                        </div>
                    </div>

                </div>
            </div>

        </form>

    </div>

</div>

<script>
function fillAddressForm(address) {
    document.getElementById('first_name').value = address.first_name || '';
    document.getElementById('last_name').value = address.last_name || '';
    document.getElementById('address_1').value = address.address_1 || '';
    document.getElementById('phone').value = address.phone || '';

    showToast('Đã điền địa chỉ từ danh sách đã lưu', 'success');
}

function clearAddressForm() {
    document.getElementById('first_name').value = '';
    document.getElementById('last_name').value = '';
    document.getElementById('address_1').value = '';
    document.getElementById('phone').value = '';

    showToast('Sẵn sàng nhập địa chỉ mới', 'info');
}

document.addEventListener('DOMContentLoaded', function() {
    const firstAddressRadio = document.querySelector('input[name="saved_address"]:checked');
    if (firstAddressRadio && firstAddressRadio.value !== 'new') {
        firstAddressRadio.dispatchEvent(new Event('change'));
    }
});

document.getElementById('checkout-form').addEventListener('submit', function(e) {
    e.preventDefault();

    /** Validate số điện thoại trước khi submit */
    if (!ztteamValidatePhone()) {
        ztteamPhoneInput.focus();
        ztteamPhoneInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    const submitBtn = document.getElementById('place-order-btn');
    const originalText = submitBtn.innerHTML;

    setButtonLoading(submitBtn, true);

    const formData = new FormData(this);
    formData.append('action', 'process_checkout');
    formData.append('shipping_fee', currentShippingFee);
    formData.append('nonce', '<?php echo wp_create_nonce('shop_checkout_nonce'); ?>');

    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.data.redirect_url === 'sepay_payment') {

                    processSepayPayment(data.data.order_id, data.data.amount, submitBtn, originalText);
                } else {

                    window.location.href = data.data.redirect_url;
                }
            } else {
                showToast(data.data.message || 'Lỗi khi xử lý đơn hàng', 'error');
                setButtonLoading(submitBtn, false);
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(error => {
            showToast('Lỗi khi xử lý đơn hàng', 'error');
            setButtonLoading(submitBtn, false);
            submitBtn.innerHTML = originalText;
        });
});

function processSepayPayment(orderId, amount, submitBtn, originalText) {
    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'create_sepay_payment',
                order_id: orderId,
                amount: amount,
                nonce: '<?php echo wp_create_nonce('shop_checkout_nonce'); ?>'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {

                showQRCodeModal(data.data);
                startPaymentPolling(orderId);
                setButtonLoading(submitBtn, false);
                submitBtn.innerHTML = originalText;
            } else {
                showToast(data.data.message || 'Lỗi khi tạo thanh toán', 'error');
                setButtonLoading(submitBtn, false);
                submitBtn.innerHTML = originalText;
            }
        })
        .catch(error => {
            console.error('SePay Error:', error);
            showToast('Lỗi khi xử lý thanh toán', 'error');
            setButtonLoading(submitBtn, false);
            submitBtn.innerHTML = originalText;
        });
}

function showQRCodeModal(paymentData) {

    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50';
    modal.innerHTML = `
        <div class="relative w-2/4 mx-auto bg-white rounded-lg top-20">
            <div class="bg-white rounded-lg shadow-sm ">
                <div class="flex items-center justify-between px-6 py-4 rounded-t-lg bg-gradient-to-r from-emerald-500 to-emerald-600">
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center justify-center flex-shrink-0 w-8 h-8 rounded-full bg-white/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-white">Quét mã QR để thanh toán!</h1>
                            <p class="text-sm text-emerald-100">Cảm ơn bạn đã mua hàng</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2">
                
                <div class="px-5 py-2 mb-4">
                    <img src="${paymentData.qr_code_url}" alt="Mã QR" class="mx-auto rounded-lg">
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 ">Ngân hàng</span>
                        <span class="font-mono text-sm text-gray-900 ">${paymentData.bank_name}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 ">Số tài khoản</span>
                        <span class="font-mono text-sm text-gray-900 ">${paymentData.account_number}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 ">Số tiền</span>
                        <span class="font-mono text-sm text-gray-900 ">${formatPrice(paymentData.amount)}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 ">Nội dung</span>
                        <span class="font-mono text-sm text-gray-900 ">${paymentData.content}</span>
                    </div>
                </div>
                
                
            </div>
            <div class="p-4 text-white bg-red-500 rounded-b-lg">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 backdrop-blur-md bg-white/80 rounded-xl">
                        <i class="text-2xl text-red-700 fas fa-info-circle"></i>
                    </div>
                    
                    <div class="text-sm">
                        <p class="">Vui lòng chuyển khoản đúng số tiền và nội dung để đơn hàng được xử lý tự động.</p>
                    </div>
                    
                </div>
            </div>
        </div>
    `;

    document.body.appendChild(modal);
    window.currentQRModal = modal;
}

function closeQRModal() {
    if (window.currentQRModal) {
        window.currentQRModal.remove();
        window.currentQRModal = null;
    }
}

function checkPaymentStatus(orderNumber) {
    showToast('Đang kiểm tra trạng thái thanh toán...', 'info');

    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'check_payment_status',
                order_number: orderNumber,
                nonce: '<?php echo wp_create_nonce('shop_nonce'); ?>'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.payment_status === 'completed') {
                closeQRModal();
                showToast('Thanh toán thành công!', 'success');
                setTimeout(() => {
                    window.location.href = 'https://wptheme.store/sites/acpro/order-success/?order=' + data
                        .data.order_number;
                }, 1000);
            } else {
                showToast('Chưa nhận được thanh toán. Vui lòng thử lại sau.', 'info');
            }
        });
}

function startPaymentPolling(orderId) {
    const pollInterval = setInterval(() => {
        fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'check_payment_status',
                    order_id: orderId,
                    nonce: '<?php echo wp_create_nonce('shop_nonce'); ?>'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.data.payment_status === 'completed') {

                        clearInterval(pollInterval);
                        closeQRModal();
                        showToast('Thanh toán thành công!', 'success');

                        setTimeout(() => {
                            window.location.href =
                                'https://wptheme.store/sites/acpro/order-success/?order=' + data
                                .data.order_number;
                        }, 1500);
                    }
                }
            })
            .catch(error => {
                console.error('Lỗi kiểm tra thanh toán:', error);
            });
    }, 3000);


    setTimeout(() => {
        clearInterval(pollInterval);
    }, 600000);
}

document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        if (this.value === 'cod') {
            showToast('Đã chọn COD', 'info');
        }
    });
});

let currentShippingFee = 0;

function handleProvinceChange(provinceId) {


    const wardSelect = document.getElementById('ward_id');
    const wardLoading = document.getElementById('ward_loading');
    const addressPreview = document.getElementById('address_preview');


    wardSelect.innerHTML = '<option value="">Chọn Phường/Xã</option>';
    wardSelect.disabled = true;


    addressPreview.classList.add('hidden');

    if (!provinceId) {
        return;
    }


    wardLoading.classList.remove('hidden');



    fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'get_wards_by_province',
                province_id: provinceId,
                nonce: shop_ajax.nonce
            })
        })
        .then(response => {
            return response.json();
        })
        .then(data => {

            wardLoading.classList.add('hidden');

            if (data.success) {
                wardSelect.disabled = false;

                data.data.wards.forEach(ward => {
                    const option = document.createElement('option');
                    option.value = ward.id;
                    option.textContent = ward.name;
                    wardSelect.appendChild(option);
                });


                calculateShippingFee(provinceId);
            } else {
                console.error('Lỗi AJAX:', data);
                showToast('Lỗi khi tải danh sách phường/xã', 'error');
            }
        })
        .catch(error => {
            console.error('Lỗi Fetch:', error);
            wardLoading.classList.add('hidden');
            wardSelect.disabled = false;
            showToast('Lỗi khi tải danh sách phường/xã', 'error');
        });
}

function handleWardChange(wardId) {
    const provinceId = document.getElementById('province_id').value;

    if (provinceId && wardId) {

        calculateShippingFee(provinceId, wardId);


        updateAddressPreview();
    }
}

function calculateShippingFee(provinceId, wardId = null) {
    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action:      'calculate_shipping_fee',
            province_id: provinceId,
            ward_id:     wardId || '',
            cart_total:  <?php echo $cart_total; ?>,
            nonce:       shop_ajax.nonce
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            currentShippingFee = data.data.shipping_fee;

            if (data.data.is_free_shipping) {
                showToast('Miễn phí vận chuyển!', 'info');
            } else {
                /** Kiểm tra có gần đạt free shipping threshold không */
                const threshold = data.data.free_threshold;
                if (threshold > 0) {
                    const remaining = threshold - <?php echo $cart_total; ?>;
                    if (remaining > 0) {
                        showToast('Mua thêm ' + formatPrice(remaining) + ' để được miễn phí ship!', 'info');
                    }
                } else {
                    showToast('Đã áp dụng phí ship ' + data.data.formatted_fee, 'info');
                }
            }

            updateOrderTotal();
        }
    })
    .catch(error => {
        console.error('Lỗi tính phí vận chuyển:', error);
    });
}


function updateAddressPreview() {
    const address1 = document.getElementById('address_1').value;
    const provinceSelect = document.getElementById('province_id');
    const wardSelect = document.getElementById('ward_id');

    if (!address1 || !provinceSelect.value || !wardSelect.value) {
        document.getElementById('address_preview').classList.add('hidden');
        return;
    }

    const provinceName = provinceSelect.options[provinceSelect.selectedIndex].text;
    const wardName = wardSelect.options[wardSelect.selectedIndex].text;

    let fullAddress = address1;
    fullAddress += ', ' + wardName + ', ' + provinceName;

    document.getElementById('address_preview_text').textContent = fullAddress;
    document.getElementById('address_preview').classList.remove('hidden');
}

/**
 * Cập nhật tổng tiền checkout
 */
function updateOrderTotal() {
    const cartSubtotal    = <?php echo $cart_total; ?>;
    const taxAmount       = <?php echo $tax_amount; ?>;
    const codFeeAmount    = <?php echo shop_get_setting('cod_enabled', 1) ? shop_get_setting('cod_fee', 50000) : 0; ?>;
    const codFeeRow       = document.getElementById('checkout-cod-fee-row');
    const codFeeElement   = document.getElementById('checkout-cod-fee');
    const paymentMethod   = document.querySelector('input[name="payment_method"]:checked');
    const isCod           = paymentMethod && paymentMethod.value === 'cod';

    /** Tính COD fee theo payment method */
    const currentCodFee   = isCod ? codFeeAmount : 0;
    const newTotal        = cartSubtotal + taxAmount + currentShippingFee + currentCodFee;

    /** Hiển thị/ẩn dòng COD fee */
    if (codFeeRow) {
        if (isCod && codFeeAmount > 0) {
            codFeeRow.classList.remove('hidden');
        } else {
            codFeeRow.classList.add('hidden');
        }
    }

    /** Update COD fee text */
    if (codFeeElement) {
        codFeeElement.textContent = formatPrice(currentCodFee);
    }

    /** Update shipping fee */
    const shippingFeeElement = document.getElementById('checkout-shipping-fee');
    if (currentShippingFee === 0) {
        shippingFeeElement.textContent = 'Miễn phí';
        shippingFeeElement.className = 'text-lg font-medium text-emerald-600';
    } else {
        shippingFeeElement.textContent = formatPrice(currentShippingFee);
        shippingFeeElement.className = 'text-lg font-medium text-gray-900';
    }

    /** Update total */
    const totalElement = document.getElementById('checkout-total');
    if (totalElement) {
        totalElement.textContent = formatPrice(newTotal);
    }

    /** Update place order button */
    const placeOrderBtn = document.getElementById('place-order-btn');
    if (placeOrderBtn) {
        placeOrderBtn.innerHTML = `Đặt Hàng - ${formatPrice(newTotal)}`;
    }
}


document.getElementById('address_1').addEventListener('input', updateAddressPreview);

document.getElementById('checkout-form').addEventListener('submit', function(e) {
    const provinceId = document.getElementById('province_id').value;
    const wardId = document.getElementById('ward_id').value;
    const address1 = document.getElementById('address_1').value;

    if (!provinceId) {
        e.preventDefault();
        showToast('Vui lòng chọn Tỉnh/Thành phố', 'error');
        return;
    }

    if (!wardId) {
        e.preventDefault();
        showToast('Vui lòng chọn Phường/Xã', 'error');
        return;
    }

    if (!address1.trim()) {
        e.preventDefault();
        showToast('Vui lòng nhập địa chỉ chi tiết', 'error');
        return;
    }

});

/**
 * ZTTeam Phone Number Validation
 * Chỉ cho phép nhập 10 số, bắt đầu bằng số 0
 */
const ztteamPhoneInput = document.getElementById('phone');
const ztteamPhoneError = document.getElementById('phone-error');

/** Chỉ cho phép nhập số */
ztteamPhoneInput.addEventListener('keypress', function(e) {
    if (!/[0-9]/.test(e.key)) {
        e.preventDefault();
    }
});

/** Chặn paste ký tự không phải số */
ztteamPhoneInput.addEventListener('paste', function(e) {
    e.preventDefault();
    const ztteamPasted = (e.clipboardData || window.clipboardData)
        .getData('text')
        .replace(/\D/g, '')
        .slice(0, 10);
    this.value = ztteamPasted;
});

/** Validate realtime khi blur */
ztteamPhoneInput.addEventListener('blur', function() {
    ztteamValidatePhone();
});

/** Ẩn error khi đang nhập */
ztteamPhoneInput.addEventListener('input', function() {
    ztteamPhoneError.classList.add('hidden');
});

/**
 * Hàm validate số điện thoại
 *
 * @returns {boolean}
 */
function ztteamValidatePhone() {
    const ztteamPhone = ztteamPhoneInput.value.trim();
    const ztteamIsValid = /^0[0-9]{9}$/.test(ztteamPhone);

    if (!ztteamIsValid) {
        ztteamPhoneInput.classList.add('border-red-400', 'focus:ring-red-400', 'focus:border-red-400');
        ztteamPhoneInput.classList.remove('border-gray-300');
        ztteamPhoneError.classList.remove('hidden');
    } else {
        ztteamPhoneInput.classList.remove('border-red-400', 'focus:ring-red-400', 'focus:border-red-400');
        ztteamPhoneInput.classList.add('border-gray-300');
        ztteamPhoneError.classList.add('hidden');
    }

    return ztteamIsValid;
}
/** Update total khi đổi payment method */
document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        updateOrderTotal();
    });
});
</script>
<?php get_footer(); ?>
