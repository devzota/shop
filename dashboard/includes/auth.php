<?php
/**
 * Dashboard Authentication System
 * Xử lý đăng nhập, đăng ký, quên mật khẩu độc lập cho dashboard
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

class ShopDashboardAuth {

    /**
     * Lỗi đăng nhập hiện tại
     *
     * @var string
     */
    private $login_error = '';

    /**
     * Khởi tạo class và đăng ký tất cả hooks
     */
    public function __construct() {
        add_action('init', array($this, 'handle_login'));
        add_action('init', array($this, 'handle_logout'));

        /** AJAX handlers — Register **/
        add_action('wp_ajax_nopriv_ztteam_ajax_register', array($this, 'ajax_register'));

        /** AJAX handlers — Forgot Password **/
        add_action('wp_ajax_nopriv_ztteam_ajax_forgot_password', array($this, 'ajax_forgot_password'));

        /** Gán role shop_customer sau khi đăng ký **/
        add_action('user_register', array($this, 'assign_customer_role'));
    }


    /**
     * Xử lý đăng nhập truyền thống (non-AJAX)
     */
    public function handle_login() {
        if (isset($_POST['shop_login']) && wp_verify_nonce($_POST['shop_nonce'], 'shop_login')) {
            $username = sanitize_text_field($_POST['username']);
            $password = $_POST['password'];
            $remember = isset($_POST['remember']);

            $user = wp_authenticate($username, $password);

            if (!is_wp_error($user)) {
                wp_set_current_user($user->ID);
                wp_set_auth_cookie($user->ID, $remember);

                /** Redirect dựa trên role **/
                if (current_user_can('manage_options')) {
                    wp_redirect(home_url('/?shop_dashboard=1&module=admin'));
                } else {
                    wp_redirect(home_url('/?shop_dashboard=1&module=customer'));
                }
                exit;
            } else {
                $this->login_error = $user->get_error_message();
            }
        }
    }

    /**
     * Xử lý đăng xuất
     */
    public function handle_logout() {
        if (isset($_GET['shop_logout']) && wp_verify_nonce($_GET['_wpnonce'], 'shop_logout')) {
            wp_logout();
            wp_redirect(home_url('/?shop_dashboard=1'));
            exit;
        }
    }

    /**
     * AJAX: Xử lý đăng ký tài khoản mới
     * Action: ztteam_ajax_register
     */
    public function ajax_register() {
        /** Verify nonce **/
        if (!isset($_POST['register_nonce']) || !wp_verify_nonce($_POST['register_nonce'], 'ztteam_register_ajax')) {
            wp_send_json_error(array('message' => 'Security check failed. Please refresh and try again.'));
        }

        $email      = sanitize_email($_POST['email'] ?? '');
        $password   = $_POST['password'] ?? '';
        $first_name = sanitize_text_field($_POST['first_name'] ?? '');
        $last_name  = sanitize_text_field($_POST['last_name'] ?? '');

        /** Validate email **/
        if (empty($email) || !is_email($email)) {
            wp_send_json_error(array('message' => 'Please enter a valid email address.'));
        }

        /** Validate password **/
        if (empty($password) || strlen($password) < 8) {
            wp_send_json_error(array('message' => 'Password must be at least 8 characters long.'));
        }

        /** Kiểm tra email đã tồn tại **/
        if (email_exists($email)) {
            wp_send_json_error(array('message' => 'An account with this email already exists.'));
        }

        /** Generate username từ email (theo chuẩn WooCommerce) **/
        $username = $this->ztteam_generate_username($email, $first_name, $last_name);

        /** Tạo user **/
        $user_id = wp_create_user($username, $password, $email);

        if (is_wp_error($user_id)) {
            wp_send_json_error(array('message' => $user_id->get_error_message()));
        }

        /** Cập nhật first name, last name, display name **/
        $display_name = trim($first_name . ' ' . $last_name) ?: $username;

        wp_update_user(array(
            'ID'           => $user_id,
            'first_name'   => $first_name,
            'last_name'    => $last_name,
            'display_name' => $display_name,
        ));

        /** Gán role shop_customer **/
        $user = new WP_User($user_id);
        $user->set_role('shop_customer');

        wp_send_json_success(array(
            'message' => 'Account created successfully! Please sign in to continue.',
        ));
    }

    /**
     * AJAX: Xử lý quên mật khẩu
     * Action: ztteam_ajax_forgot_password
     */
    public function ajax_forgot_password() {
        /** Verify nonce **/
        if (!isset($_POST['forgot_nonce']) || !wp_verify_nonce($_POST['forgot_nonce'], 'ztteam_forgot_ajax')) {
            wp_send_json_error(array('message' => 'Security check failed. Please refresh and try again.'));
        }

        $user_login = sanitize_text_field($_POST['user_login'] ?? '');

        if (empty($user_login)) {
            wp_send_json_error(array('message' => 'Please enter your email address.'));
        }

        /** Validate email format **/
        if (!is_email($user_login)) {
            wp_send_json_error(array('message' => 'Please enter a valid email address.'));
        }

        /** Tìm user theo email **/
        $user = get_user_by('email', $user_login);

        /**
         * Nếu không tìm thấy, vẫn trả về success để tránh user enumeration.
         * Đây là security best practice.
         */
        if (!$user) {
            wp_send_json_success(array(
                'message' => 'If this email is registered, you will receive a reset link shortly.',
            ));
        }

        /** Sử dụng WordPress core retrieve_password **/
        $result = $this->ztteam_send_password_reset($user->user_login);

        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $result->get_error_message()));
        }

        wp_send_json_success(array(
            'message' => 'Password reset link has been sent to your email address.',
        ));
    }

    /**
     * Gửi email reset mật khẩu qua WordPress core
     *
     * @param string $user_login Username hoặc email
     * @return true|WP_Error
     */
    private function ztteam_send_password_reset($user_login) {
        global $wpdb, $wp_hasher;

        $user = get_user_by('login', $user_login);

        if (!$user) {
            return new WP_Error('invalid_user', 'User not found.');
        }

        /** Tạo reset key **/
        $key = get_password_reset_key($user);

        if (is_wp_error($key)) {
            return $key;
        }

        /** Sử dụng WordPress built-in email **/
        $reset_url = network_site_url("wp-login.php?action=rp&key={$key}&login=" . rawurlencode($user->user_login), 'login');

        $message  = __('Someone has requested a password reset for the following account:') . "\r\n\r\n";
        $message .= network_home_url('/') . "\r\n\r\n";
        $message .= sprintf(__('Username: %s'), $user->user_login) . "\r\n\r\n";
        $message .= __('If this was a mistake, ignore this email and nothing will happen.') . "\r\n\r\n";
        $message .= __('To reset your password, visit the following address:') . "\r\n\r\n";
        $message .= $reset_url . "\r\n";

        $title = sprintf(__('[%s] Password Reset'), get_bloginfo('name'));

        /** Áp dụng filter chuẩn WordPress **/
        $title   = apply_filters('retrieve_password_title', $title, $user->user_login, $user);
        $message = apply_filters('retrieve_password_message', $message, $key, $user->user_login, $user);

        if ($message && !wp_mail($user->user_email, wp_specialchars_decode($title), $message)) {
            return new WP_Error('mail_failed', 'The email could not be sent. Please contact the administrator.');
        }

        return true;
    }

    /**
     * Generate username từ email theo chuẩn WooCommerce
     *
     * @param string $email
     * @param string $first_name
     * @param string $last_name
     * @return string
     */
    private function ztteam_generate_username($email, $first_name = '', $last_name = '') {
        $username_parts = array();

        if ($first_name) {
            $username_parts[] = sanitize_user(strtolower($first_name), true);
        }

        if ($last_name) {
            $username_parts[] = sanitize_user(strtolower($last_name), true);
        }

        /** Fallback: dùng phần trước @ của email **/
        if (empty($username_parts)) {
            $email_parts    = explode('@', $email);
            $username_parts[] = sanitize_user(strtolower($email_parts[0]), true);
        }

        $username = implode('', $username_parts);

        /** Loại bỏ ký tự không hợp lệ **/
        $username = preg_replace('/[^a-z0-9_\-]/', '', $username);

        if (empty($username)) {
            $username = 'user';
        }

        /** Đảm bảo username là unique **/
        $original_username = $username;
        $suffix = 1;

        while (username_exists($username)) {
            $username = $original_username . $suffix;
            $suffix++;
        }

        return $username;
    }

    /**
     * Hook: Gán role shop_customer cho user mới đăng ký
     * Dùng như fallback nếu ajax_register không gán được
     *
     * @param int $user_id
     */
    public function assign_customer_role($user_id) {
        $user = new WP_User($user_id);

        /** Chỉ gán nếu chưa có role nào hoặc là subscriber **/
        if (empty($user->roles) || in_array('subscriber', $user->roles, true)) {
            $user->set_role('shop_customer');
        }
    }

    /**
     * Kiểm tra user đã đăng nhập
     *
     * @return bool
     */
    public static function is_logged_in() {
        return is_user_logged_in();
    }

    /**
     * Kiểm tra user là admin
     *
     * @return bool
     */
    public static function is_admin() {
        return current_user_can('manage_options');
    }

    /**
     * Kiểm tra user là customer
     *
     * @return bool
     */
    public static function is_customer() {
        return is_user_logged_in() && (current_user_can('shop_customer') || !current_user_can('manage_options'));
    }

    /**
     * Yêu cầu đăng nhập, redirect nếu chưa login
     */
    public static function require_login() {
        if (!self::is_logged_in()) {
            wp_redirect(home_url('/login/'));
            exit;
        }
    }

    /**
     * Yêu cầu quyền admin
     */
    public static function require_admin() {
        if (!self::is_admin()) {
            wp_die('Access denied. Admin privileges required.');
        }
    }

    /**
     * Lấy thông tin user hiện tại
     *
     * @return array|null
     */
    public static function get_current_user_info() {
        if (!self::is_logged_in()) {
            return null;
        }

        $user = wp_get_current_user();

        return array(
            'id'           => $user->ID,
            'username'     => $user->user_login,
            'email'        => $user->user_email,
            'display_name' => $user->display_name,
            'first_name'   => $user->first_name,
            'last_name'    => $user->last_name,
            'role'         => self::is_admin() ? 'admin' : 'customer',
        );
    }

    /**
     * Lấy URL đăng xuất có nonce
     *
     * @return string
     */
    public static function get_logout_url() {
        return wp_nonce_url(
            add_query_arg('shop_logout', '1', home_url('/?shop_dashboard=1')),
            'shop_logout'
        );
    }

    /**
     * Render form đăng nhập — redirect về unified login page
     *
     * @param string $error
     */
    public function render_login_form($error = '') {
        wp_redirect(home_url('/login/'));
        exit;
    }
}

/** Khởi tạo authentication system **/
new ShopDashboardAuth();
