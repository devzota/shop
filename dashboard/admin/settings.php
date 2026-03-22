<?php
/**
 * Admin Settings Page
 * Cài đặt hệ thống shop
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

/** Kiểm tra quyền admin **/
ShopDashboardAuth::require_admin();

/** Xử lý lưu settings **/
if ($_POST && wp_verify_nonce($_POST['shop_settings_nonce'], 'shop_settings')) {
    $settings = array();
    
/** Tax & Fees **/
    $settings['tax_enabled'] = isset($_POST['tax_enabled']) ? 1 : 0;
    $settings['tax_rate'] = floatval($_POST['tax_rate']);
    $settings['cod_enabled'] = isset($_POST['cod_enabled']) ? 1 : 0;
    $settings['cod_fee'] = floatval($_POST['cod_fee']);
    
/** Shipping **/
    $settings['shipping_enabled'] = isset($_POST['shipping_enabled']) ? 1 : 0;
    $settings['default_shipping_fee'] = floatval($_POST['default_shipping_fee']);
    $settings['free_shipping_threshold'] = floatval($_POST['free_shipping_threshold']);
    
/** Orders **/
    $settings['order_prefix'] = sanitize_text_field($_POST['order_prefix']);
    $settings['order_email_enabled'] = isset($_POST['order_email_enabled']) ? 1 : 0;
    
/** Payment **/
    $settings['default_payment_method'] = sanitize_text_field($_POST['default_payment_method']);
    $settings['sepay_enabled'] = isset($_POST['sepay_enabled']) ? 1 : 0;
    $settings['sepay_api_key'] = sanitize_text_field($_POST['sepay_api_key']);
    $settings['sepay_secret_key'] = sanitize_text_field($_POST['sepay_secret_key']);
    
/** Email Templates **/
    $settings['email_order_confirmation'] = wp_kses_post(
        stripslashes($_POST['email_order_confirmation'])
    );
    $settings['email_status_change'] = wp_kses_post(
        stripslashes($_POST['email_status_change'])
    );
    $settings['email_welcome'] = wp_kses_post(
        stripslashes($_POST['email_welcome'])
    );
    
/** Lưu settings **/
    update_option('shop_settings', $settings);
    
    $success_message = 'Settings saved successfully!';
}

/** Load current settings **/
$settings = get_option('shop_settings', array());
$defaults = array(
    'tax_enabled' => 1,
    'tax_rate' => 10,
    'cod_enabled' => 1,
    'cod_fee' => 30000,
    'shipping_enabled' => 1,
    'default_shipping_fee' => 30000,
    'free_shipping_threshold' => 500000,
    'order_prefix' => 'ORD-',
    'order_email_enabled' => 1,
    'default_payment_method' => 'cod',
    'sepay_enabled' => 0,
    'sepay_api_key' => '',
    'sepay_secret_key' => '',
    'email_order_confirmation' => "Thân gửi {customer_name},\n\nĐơn hàng {order_number} của quý khách đã được ghi nhận.\n\nTổng tiền: {order_total}\n\nChúng tôi sẽ liên hệ xác nhận sớm nhất.\n\nTrân trọng,\n{shop_name}",
    'email_status_change'      => "Thân gửi {customer_name},\n\nĐơn hàng {order_number} của quý khách đã được cập nhật trạng thái: {order_status}\n\nTrân trọng,\n{shop_name}",
    'email_welcome'            => "Xin chào {customer_name}!\n\nCảm ơn quý khách đã đăng ký tài khoản tại {shop_name}.\n\nThông tin đăng nhập:\n- Tên đăng nhập: {username}\n- Mật khẩu: {password}\n- Link đăng nhập: {login_url}\n\nChúc quý khách mua sắm vui vẻ!",
);

$settings = array_merge($defaults, $settings);
?>

<div class="min-h-screen transition-colors duration-200 bg-gray-100 dark:bg-gray-900">

    <div class="bg-white dark:bg-gray-800">
        <div class="px-6 py-6">
            <!-- Breadcrumb -->
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href=""
                            class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary dark:text-gray-400 dark:hover:text-white">
                            <i class="mr-2 fas fa-home"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="mx-2 text-gray-400 fas fa-chevron-right"></i>
                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Shop Settings</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div
                            class="flex items-center justify-center w-12 h-12 shadow-lg bg-gradient-to-br from-primary-600 to-primary-800 rounded-xl">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Shop Settings</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Configure your shop system settings</p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex mt-4 space-x-3 sm:mt-0">

                </div>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    <?php if (isset($success_message)): ?>
    <div class="mx-6 mt-4">
        <div class="px-4 py-3 text-green-800 rounded-lg bg-green-50 dark:bg-green-900/20 dark:text-green-200">
            <?php echo $success_message; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Settings Form -->
    <div class="p-6">
        <form method="POST" class="space-y-6">
            <?php wp_nonce_field('shop_settings', 'shop_settings_nonce'); ?>

            <!-- Tax & Fees Settings -->
            <div class="p-6 transition-colors duration-200 bg-white rounded-lg dark:bg-gray-800">
                <h2 class="flex items-center mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    <svg class="w-5 h-5 mr-2 text-primary-600 dark:text-primary-400" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z">
                        </path>
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z"
                            clip-rule="evenodd"></path>
                    </svg>
                    Tax & Fees Settings
                </h2>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <!-- VAT Settings -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Enable VAT Tax</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="tax_enabled" value="1"
                                    <?php checked($settings['tax_enabled'], 1); ?> class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600">
                                </div>
                            </label>
                        </div>

                        <div>
                            <label for="tax_rate"
                                class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                VAT Tax Rate (%)
                            </label>
                            <input type="number" id="tax_rate" name="tax_rate"
                                value="<?php echo esc_attr($settings['tax_rate']); ?>" min="0" max="100" step="0.1"
                                class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>

                    <!-- COD Settings -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Enable COD Fee</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="cod_enabled" value="1"
                                    <?php checked($settings['cod_enabled'], 1); ?> class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600">
                                </div>
                            </label>
                        </div>

                        <div>
                            <label for="cod_fee"
                                class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                COD Fee (VND)
                            </label>
                            <input type="number" id="cod_fee" name="cod_fee"
                                value="<?php echo esc_attr($settings['cod_fee']); ?>" min="0" step="1000"
                                class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>

                </div>
            </div>

            <!-- Shipping Settings -->
            <div class="p-6 transition-colors duration-200 bg-white rounded-lg dark:bg-gray-800">
                <h2 class="flex items-center mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    <svg class="w-5 h-5 mr-2 text-primary-600 dark:text-primary-400" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z">
                        </path>
                        <path
                            d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707L16 7.586A1 1 0 0015.414 7H14z">
                        </path>
                    </svg>
                    Shipping Settings
                </h2>

                <div class="space-y-4">

                    <div class="flex items-center justify-between">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Enable Shipping Fee</label>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="shipping_enabled" value="1"
                                <?php checked($settings['shipping_enabled'], 1); ?> class="sr-only peer">
                            <div
                                class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600">
                            </div>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label for="default_shipping_fee"
                                class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Default Shipping Fee (VND)
                            </label>
                            <input type="number" id="default_shipping_fee" name="default_shipping_fee"
                                value="<?php echo esc_attr($settings['default_shipping_fee']); ?>" min="0" step="1000"
                                class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>

                        <div>
                            <label for="free_shipping_threshold"
                                class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Free Shipping From (VND)
                            </label>
                            <input type="number" id="free_shipping_threshold" name="free_shipping_threshold"
                                value="<?php echo esc_attr($settings['free_shipping_threshold']); ?>" min="0"
                                step="10000"
                                class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>

                </div>
            </div>

            <!-- Order Settings -->
            <div class="p-6 transition-colors duration-200 bg-white rounded-lg dark:bg-gray-800">
                <h2 class="flex items-center mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    <svg class="w-5 h-5 mr-2 text-primary-600 dark:text-primary-400" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                            clip-rule="evenodd"></path>
                    </svg>
                    Order Settings
                </h2>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    <div>
                        <label for="order_prefix"
                            class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Order Number Prefix
                        </label>
                        <input type="text" id="order_prefix" name="order_prefix"
                            value="<?php echo esc_attr($settings['order_prefix']); ?>" placeholder="ORD-"
                            class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Example: ORD-20241201-1234</p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Email
                                Notifications</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="order_email_enabled" value="1"
                                    <?php checked($settings['order_email_enabled'], 1); ?> class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600">
                                </div>
                            </label>
                        </div>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Send email notifications for orders</p>
                    </div>

                </div>
            </div>

            <!-- Payment Settings -->
            <div class="p-6 transition-colors duration-200 bg-white rounded-lg dark:bg-gray-800">
                <h2 class="flex items-center mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    <svg class="w-5 h-5 mr-2 text-primary-600 dark:text-primary-400" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path>
                        <path fill-rule="evenodd"
                            d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"
                            clip-rule="evenodd"></path>
                    </svg>
                    Payment Settings
                </h2>

                <div class="space-y-6">

                    <!-- Default Payment Method -->
                    <div>
                        <label for="default_payment_method"
                            class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Default Payment Method
                        </label>
                        <select id="default_payment_method" name="default_payment_method"
                            class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="cod" <?php selected($settings['default_payment_method'], 'cod'); ?>>Cash on
                                Delivery</option>
                            <option value="sepay" <?php selected($settings['default_payment_method'], 'sepay'); ?>>SePay
                                - Online Banking</option>
                        </select>
                    </div>

                    <!-- SePay Settings -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Enable SePay</label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="sepay_enabled" value="1"
                                    <?php checked($settings['sepay_enabled'], 1); ?> class="sr-only peer">
                                <div
                                    class="w-11 h-6 bg-gray-200 dark:bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600">
                                </div>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label for="sepay_api_key"
                                    class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    SePay API Key
                                </label>
                                <input type="text" id="sepay_api_key" name="sepay_api_key"
                                    value="<?php echo esc_attr($settings['sepay_api_key']); ?>"
                                    placeholder="Enter SePay API Key"
                                    class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                            </div>

                            <div>
                                <label for="sepay_secret_key"
                                    class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    SePay Secret Key
                                </label>
                                <input type="password" id="sepay_secret_key" name="sepay_secret_key"
                                    value="<?php echo esc_attr($settings['sepay_secret_key']); ?>"
                                    placeholder="Enter SePay Secret Key"
                                    class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                            </div>
                        </div>

                        <!-- Test SePay Connection -->
                        <div>
                            <button type="button" onclick="testSepayConnection()"
                                class="px-4 py-2 text-white transition-colors duration-200 bg-blue-600 rounded-lg hover:bg-blue-700">
                                Test SePay Connection
                            </button>
                            <div id="sepay-test-result" class="mt-2"></div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Email Templates -->
            <div class="p-6 transition-colors duration-200 bg-white rounded-lg dark:bg-gray-800">
                <h2 class="flex items-center mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                    <svg class="w-5 h-5 mr-2 text-primary-600 dark:text-primary-400" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                    </svg>
                    Email Templates
                </h2>

                <div class="space-y-6">

                    <!-- Order Confirmation Email -->
                    <div>
                        <label for="email_order_confirmation"
                            class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Order Confirmation Email
                        </label>
                        <textarea id="email_order_confirmation" name="email_order_confirmation" rows="6"
                            class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="Email template for order confirmation..."><?php echo esc_textarea($settings['email_order_confirmation']); ?></textarea>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Available variables: {customer_name}, {order_number}, {order_total}, {order_items},
                            {shipping_address}
                        </p>
                    </div>

                    <!-- Status Change Email -->
                    <div>
                        <label for="email_status_change"
                            class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Order Status Change Email
                        </label>
                        <textarea id="email_status_change" name="email_status_change" rows="6"
                            class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="Email template for status changes..."><?php echo esc_textarea($settings['email_status_change']); ?></textarea>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Available variables: {customer_name}, {order_number}, {order_status}, {tracking_number}
                        </p>
                    </div>

                    <!-- Welcome Email -->
                    <div>
                        <label for="email_welcome"
                            class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Welcome Email
                        </label>
                        <textarea id="email_welcome" name="email_welcome" rows="6"
                            class="block w-full px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500"
                            placeholder="Email template for new customers..."><?php echo esc_textarea($settings['email_welcome']); ?></textarea>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Available variables: {customer_name}, {customer_email}, {shop_name}, {shop_url}
                        </p>
                    </div>

                    <!-- Test Email -->
                    <div class="flex items-center space-x-4">
                        <input type="email" id="test_email" placeholder="Enter email to test"
                            class="flex-1 px-3 py-2 text-gray-900 transition-colors duration-200 rounded-lg bg-gray-50 dark:bg-gray-700 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <button type="button" onclick="sendTestEmail()"
                            class="px-4 py-2 text-white transition-colors duration-200 bg-green-600 rounded-lg hover:bg-green-700">
                            Send Test Email
                        </button>
                    </div>

                </div>
            </div>

            <!-- Save Button -->
            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-3 font-medium text-white transition-colors duration-200 rounded-lg bg-primary-600 hover:bg-primary-700">
                    Save Settings
                </button>
            </div>

        </form>
    </div>

</div>

<script>
if (typeof shop_ajax === 'undefined') {
    window.shop_ajax = {
        ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
        nonce: '<?php echo wp_create_nonce('shop_nonce'); ?>'
    };
}
/** Test SePay connection **/
function testSepayConnection() {
    const apiKey = document.getElementById('sepay_api_key').value;
    const secretKey = document.getElementById('sepay_secret_key').value;
    const resultDiv = document.getElementById('sepay-test-result');

    if (!apiKey || !secretKey) {
        resultDiv.innerHTML =
            '<div class="text-sm text-red-600 dark:text-red-400">Please enter both API Key and Secret Key</div>';
        return;
    }

    resultDiv.innerHTML = '<div class="text-sm text-blue-600 dark:text-blue-400">Testing connection...</div>';

    fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'test_sepay_connection',
                api_key: apiKey,
                secret_key: secretKey,
                nonce: shop_ajax.nonce
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                resultDiv.innerHTML =
                    '<div class="text-sm text-green-600 dark:text-green-400">✅ Connection successful!</div>';
            } else {
                resultDiv.innerHTML = '<div class="text-sm text-red-600 dark:text-red-400">❌ ' + (data.data
                    .message || 'Connection failed') + '</div>';
            }
        })
        .catch(error => {
            resultDiv.innerHTML = '<div class="text-sm text-red-600 dark:text-red-400">❌ Connection error</div>';
        });
}

/** Send test email **/
function sendTestEmail() {
    const testEmail = document.getElementById('test_email').value;

    if (!testEmail) {
        showToast('Please enter test email address', 'error');
        return;
    }

    fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'send_test_email',
                test_email: testEmail,
                nonce: shop_ajax.nonce
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Test email sent successfully!', 'success');
            } else {
                showToast(data.data.message || 'Failed to send test email', 'error');
            }
        })
        .catch(error => {
            showToast('Error sending test email', 'error');
        });
}
</script>