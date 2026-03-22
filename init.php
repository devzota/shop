<?php
/**
 * Shop System Initialization
 * File khởi tạo chính cho hệ thống shop
 */

 /* Bảo mật - không cho phép truy cập trực tiếp */
if (!defined('ABSPATH')) {
    exit;
}

class ShopSystem {
    
    public function __construct() {
        add_action('init', array($this, 'start_session'));
        $this->init_hooks();
        $this->include_files();
        $this->init_custom_roles();
    }
    /**
 * Start session for cart
 */
public function start_session() {
    if (!session_id()) {
        session_start();
    }
}
    /**
     * Khởi tạo WordPress hooks
     */
    private function init_hooks() {
        add_action('init', array($this, 'init_system'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
        
         /* Rewrite rules cho dashboard */
        add_action('init', array($this, 'add_rewrite_rules'));
        add_filter('query_vars', array($this, 'add_query_vars'));
        add_action('template_redirect', array($this, 'handle_dashboard_requests'));
    }
    
    /**
     * Include tất cả files cần thiết - CHỈ INCLUDE NẾU FILE TỒN TẠI
     */
    private function include_files() {
        $shop_path = get_template_directory() . '/shop/';
        
         /* Core functions - include nếu file tồn tại */
        $files_to_include = [
            'functions/shop-functions.php',
            'functions/shop-post-types.php',
            'functions/shop-attributes.php',
            'functions/shop-variation-helpers.php',
            'functions/customer-functions.php',
            'functions/order-functions.php',
            'dashboard/includes/auth.php',
            'dashboard/includes/functions.php',
            'ajax/shop-ajax.php',
            'ajax/admin-ajax.php',
            'ajax/customer-ajax.php',
            'payment/sepay-integration.php',
            'payment/payment-functions.php'
        ];
        
        foreach ($files_to_include as $file) {
            $file_path = $shop_path . $file;
            if (file_exists($file_path)) {
                require_once $file_path;
            }
             /* Không báo lỗi nếu file chưa tồn tại */
        }
    }
    
    /**
     * Tạo custom role cho shop customer
     */
    private function init_custom_roles() {
         /* Chỉ chạy một lần khi activate theme */
        if (get_option('shop_roles_created') !== 'yes') {
            $this->create_shop_customer_role();
            update_option('shop_roles_created', 'yes');
        }
    }
    
    /**
     * Tạo role shop_customer
     */
    private function create_shop_customer_role() {
        add_role(
            'shop_customer',
            'Shop Customer',
            array(
                'read' => true,
                'shop_view_orders' => true,
                'shop_manage_profile' => true,
                'shop_view_wishlist' => true,
                'shop_make_payment' => true,
            )
        );
    }
    
    /**
     * Khởi tạo hệ thống - CHỈ KHỞI TẠO CLASS NẾU TỒN TẠI
     */
    public function init_system() {
        new ShopPostTypes();
        
         /* Khởi tạo các class khác nếu tồn tại */
        if (class_exists('ShopAttributes')) {
            new ShopAttributes();
        }
        
        if (class_exists('ShopVariations')) {
            new ShopVariations();
        }
        
        if (class_exists('CustomerFunctions')) {
            new CustomerFunctions();
        }
        
        if (class_exists('OrderFunctions')) {
            new OrderFunctions();
        }
        
        if (class_exists('SepayIntegration')) {
            new SepayIntegration();
        }
    }
    
    /**
     * Enqueue scripts cho frontend
     */
    public function enqueue_scripts() {
        $shop_url = get_template_directory_uri() . '/shop/';
        
         /* CSS - chỉ enqueue nếu file tồn tại */
        $css_file = get_template_directory() . '/shop/css/shop.css';
        if (file_exists($css_file)) {
            wp_enqueue_style('shop-main', $shop_url . 'css/shop.css', array(), '1.0.0');
        }
        
         /* JavaScript - chỉ enqueue nếu file tồn tại */
        $js_file = get_template_directory() . '/shop/js/shop.js';
        if (file_exists($js_file)) {
            wp_enqueue_script('shop-main', $shop_url . 'js/shop.js', array('jquery'), '1.0.0', true);
            
             /* Localize script cho AJAX */
            wp_localize_script('shop-main', 'shop_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('shop_nonce'),
            ));
        }
    }
    
    /**
     * Enqueue scripts cho admin (WordPress admin)
     */
    public function admin_enqueue_scripts($hook) {
         /* Chỉ load trên product post type pages */
        global $post_type;
        if ($post_type === 'product') {
            $shop_url = get_template_directory_uri() . '/shop/';
            
            $admin_css = get_template_directory() . '/shop/css/admin.css';
            if (file_exists($admin_css)) {
                wp_enqueue_style('shop-admin', $shop_url . 'css/admin.css', array(), '1.0.0');
            }
            
            $admin_js = get_template_directory() . '/shop/js/admin.js';
            if (file_exists($admin_js)) {
                wp_enqueue_script('shop-admin', $shop_url . 'js/admin.js', array('jquery'), '1.0.0', true);
            }
        }
    }


/**
 * Thêm rewrite rules cho dashboard
 */
public function add_rewrite_rules() {
     /* Không cần rewrite rule, chỉ cần query var */
}

/**
 * Thêm query vars
 */
public function add_query_vars($vars) {
    $vars[] = 'shop_dashboard';
    return $vars;
}

/**
 * Xử lý requests đến dashboard
 */
public function handle_dashboard_requests() {
    if (isset($_GET['shop_dashboard'])) {
        $dashboard_file = get_template_directory() . '/shop/dashboard/index.php';
        if (file_exists($dashboard_file)) {
            include $dashboard_file;
            exit;
        } else {
            echo '<h1>Shop Dashboard</h1><p>Dashboard is being developed...</p>';
            exit;
        }
    }
}
    
    /**
     * Activation hook - chạy khi activate theme
     */
    public static function activate() {
         /* Flush rewrite rules */
        flush_rewrite_rules();
        
         /* Tạo database tables nếu cần */
        self::create_shop_tables();
    }
    
    /**
     * Tạo các bảng database cần thiết
     */
    private static function create_shop_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
         /* Bảng orders */
        $orders_table = $wpdb->prefix . 'shop_orders';
        $orders_sql = "CREATE TABLE $orders_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            customer_id bigint(20) NOT NULL,
            order_number varchar(50) NOT NULL,
            status varchar(20) DEFAULT 'pending',
            total decimal(10,2) NOT NULL,
            payment_method varchar(50),
            payment_status varchar(20) DEFAULT 'pending',
            shipping_address text,
            billing_address text,
            order_notes text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY order_number (order_number),
            KEY customer_id (customer_id)
        ) $charset_collate;";
        
         /* Bảng order items */
        $order_items_table = $wpdb->prefix . 'shop_order_items';
        $order_items_sql = "CREATE TABLE $order_items_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            order_id mediumint(9) NOT NULL,
            product_id bigint(20) NOT NULL,
            product_name varchar(255) NOT NULL,
            quantity int(11) NOT NULL,
            price decimal(10,2) NOT NULL,
            total decimal(10,2) NOT NULL,
            product_data text,
            PRIMARY KEY (id),
            KEY order_id (order_id),
            KEY product_id (product_id)
        ) $charset_collate;";
        
         /* Bảng customer addresses */
        $addresses_table = $wpdb->prefix . 'shop_customer_addresses';
        $addresses_sql = "CREATE TABLE $addresses_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            customer_id bigint(20) NOT NULL,
            type varchar(20) NOT NULL,
            first_name varchar(50),
            last_name varchar(50),
            company varchar(100),
            address_1 varchar(255),
            address_2 varchar(255),
            city varchar(100),
            state varchar(100),
            postcode varchar(20),
            country varchar(2),
            phone varchar(20),
            is_default tinyint(1) DEFAULT 0,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY customer_id (customer_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($orders_sql);
        dbDelta($order_items_sql);
        dbDelta($addresses_sql);
    }
}

 /* Khởi tạo hệ thống shop */
new ShopSystem();

 /* Hook activation */
add_action('after_switch_theme', array('ShopSystem', 'activate'));

/**
 * Đăng ký template cho các trang tùy chỉnh
 */
function shop_register_templates($template) {
    global $post;
    
     /* Trang chi tiết sản phẩm */
    if (is_singular('product')) {
        $template_path = get_template_directory() . '/shop/templates/single-product.php';
        if (file_exists($template_path)) {
            return $template_path;
        }
    }
    
     /* Trang lưu trữ sản phẩm (archive) */
    if (is_post_type_archive('product') || is_tax('product_cat') || is_tax('product_tag')) {
        $template_path = get_template_directory() . '/shop/templates/archive-product.php';
        if (file_exists($template_path)) {
            return $template_path;
        }
    }
    
     /* Kiểm tra các trang tùy chỉnh */
    if (is_page() && $post) {
        
         /* Trang shop */
        if (is_page('shop')) {
            $template_path = get_template_directory() . '/shop/templates/shop-page.php';
            if (file_exists($template_path)) {
                return $template_path;
            }
        }
        
         /* Trang giỏ hàng */
        if (is_page('cart')) {
            $template_path = get_template_directory() . '/shop/templates/cart-page.php';
            if (file_exists($template_path)) {
                return $template_path;
            }
        }
        
         /* Trang thanh toán */
        if (is_page('checkout')) {
            $template_path = get_template_directory() . '/shop/templates/checkout-page.php';
            if (file_exists($template_path)) {
                return $template_path;
            }
        }
        
         /* Trang cảm ơn */
        if (is_page('order-success')) {
            $template_path = get_template_directory() . '/shop/templates/order-success.php';
            if (file_exists($template_path)) {
                return $template_path;
            }
        }
         /* Trang cảm ơn */
        if (is_page('login')) {
            $template_path = get_template_directory() . '/shop/templates/login-form.php';
            if (file_exists($template_path)) {
                return $template_path;
            }
        }
    }
    
    return $template;
}
add_filter('template_include', 'shop_register_templates');

/**
 * Redirect shop page to archive functionality
 */
function redirect_shop_page_to_archive() {
    if (is_page('shop')) {
        $archive_url = get_post_type_archive_link('product');
        
        /** Preserve query parameters */
        if (!empty($_GET)) {
            $archive_url = add_query_arg($_GET, $archive_url);
        }
        
        wp_redirect($archive_url, 301);
        exit;
    }
}
add_action('template_redirect', 'redirect_shop_page_to_archive');