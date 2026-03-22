<?php
/**
 * SePay Payment Integration
 * Tích hợp thanh toán SePay
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

class SepayIntegration {
    
    private $api_url = 'https://my.sepay.vn/userapi/transactions/create';
    private $account_number;
    private $api_key;
    private $bank_code;
    
    public function __construct() {
         /* SePay configuration - NÊN LƯU TRONG OPTIONS */
        $this->account_number = get_option('sepay_account_number', '');
        $this->api_key = get_option('sepay_api_key', '');
        $this->bank_code = get_option('sepay_bank_code', 'MB');  /* MB Bank default */
        
         /* Hooks */
        add_action('wp_ajax_create_sepay_payment', array($this, 'create_payment'));
        add_action('wp_ajax_nopriv_create_sepay_payment', array($this, 'create_payment'));

        add_action('wp_ajax_check_payment_status', array($this, 'check_payment_status'));
        add_action('wp_ajax_nopriv_check_payment_status', array($this, 'check_payment_status'));

        add_action('init', array($this, 'handle_callback'));
    }
    
    /**
     * Tạo giao dịch SePay
     */
    public function create_payment() {
        if (!wp_verify_nonce($_POST['nonce'], 'shop_checkout_nonce')) {
            wp_die('Security check failed');
        }
        
        $order_id = intval($_POST['order_id']);
        $amount = floatval($_POST['amount']);
        
         /* Get order details */
        global $wpdb;
        $order = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}shop_orders WHERE id = %d",
            $order_id
        ));
        
        if (!$order) {
            wp_send_json_error(array('message' => 'Order not found'));
        }
        
         /* Tạo nội dung chuyển khoản */
        $content = 'DH' . $order->order_number;
        
         /* Tạo QR code URL */
        $qr_url = $this->generate_qr_url($amount, $content);
        
         /* Update order status */
        $wpdb->update(
            $wpdb->prefix . 'shop_orders',
            array(
                'payment_status' => 'pending',
                'order_notes' => $order->order_notes . "\nQR Content: " . $content,
            ),
            array('id' => $order_id),
            array('%s', '%s'),
            array('%d')
        );
        
        wp_send_json_success(array(
            'qr_code_url' => $qr_url,
            'account_number' => $this->account_number,
            'bank_name' => $this->get_bank_name(),
            'amount' => $amount,
            'content' => $content,
            'order_number' => $order->order_number,
        ));
    }

    /**
     * Tạo QR code URL
     */
    private function generate_qr_url($amount, $content) {
        $params = array(
            'acc' => $this->account_number,
            'bank' => $this->bank_code,
            'amount' => intval($amount),
            'des' => $content,
            'template' => 'compact',  /* hoặc 'print', 'qr_only' */
            'download' => 'false'
        );
        
        return 'https://qr.sepay.vn/img?' . http_build_query($params);
    }

    /**
     * Lấy tên ngân hàng
     */
    private function get_bank_name() {
        $banks = array(
            'MB' => 'MB Bank',
            'VCB' => 'Vietcombank',
            'TCB' => 'Techcombank',
            'ACB' => 'ACB',
            'VTB' => 'VietinBank',
            'BIDV' => 'BIDV',
            'SHB' => 'SHB',
            'VPB' => 'VPBank',
        );
        
        return $banks[$this->bank_code] ?? $this->bank_code;
    }
        

        
    /**
     * Xử lý callback từ SePay
     */
    public function handle_callback() {
         /* SePay webhook URL: /?sepay_webhook=1 */
        if (isset($_GET['sepay_webhook'])) {
            $this->process_webhook();
        }
    }
    /**
     * Xử lý SePay webhook - FIXED VERSION
     */
    private function process_webhook() {
        error_log('=== SEPAY WEBHOOK START ===');
        
         /* Lấy raw JSON data */
        $raw_input = file_get_contents('php://input');
        $json_data = json_decode($raw_input, true);
        
        if (!$json_data) {
            error_log('ERROR: Failed to parse JSON');
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid JSON'));
            exit;
        }
        
         /* Extract data từ SePay format */
        $transaction_id = isset($json_data['id']) ? sanitize_text_field($json_data['id']) : '';
        $amount = isset($json_data['transferAmount']) ? floatval($json_data['transferAmount']) : 0;
        $content = isset($json_data['content']) ? sanitize_text_field($json_data['content']) : '';
        $transfer_type = isset($json_data['transferType']) ? sanitize_text_field($json_data['transferType']) : '';
        $status = ($transfer_type === 'in' && $amount > 0) ? 'success' : 'failed';
        
        error_log("Webhook data - Transaction: $transaction_id, Amount: $amount, Content: $content, Status: $status");
        
         /* Validate required data */
        if (empty($transaction_id) || $amount <= 0 || empty($content)) {
            error_log('ERROR: Invalid webhook data');
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid webhook data'));
            exit;
        }
        
         /* Extract order number từ content */
        $extracted_order = '';
        if (preg_match('/DH(ORD\d+)/', $content, $matches)) {
            $extracted_order = $matches[1];
            error_log("Extracted order from content: $extracted_order");
        } else {
            error_log('ERROR: Could not extract order number from content: ' . $content);
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid content format'));
            exit;
        }
        
         /* Chuẩn hóa order number để tìm kiếm */
         /* ORD202507264732 → ORD-20250726-4732 */
        $normalized_order = '';
        if (preg_match('/^ORD(\d{8})(\d+)$/', $extracted_order, $matches)) {
            $date_part = $matches[1];  /* 20250726 */
            $number_part = $matches[2];  /* 4732 */
            $normalized_order = "ORD-$date_part-$number_part";
            error_log("Normalized order number: $normalized_order");
        } else {
             /* Nếu không match pattern, dùng nguyên bản */
            $normalized_order = $extracted_order;
            error_log("Using original order number: $normalized_order");
        }
        
         /* Tìm order trong database với cả 2 format */
        global $wpdb;
        $order = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}shop_orders WHERE order_number = %s OR order_number = %s",
            $extracted_order,
            $normalized_order
        ));
        
        if (!$order) {
            error_log("ERROR: Order not found - Tried: $extracted_order and $normalized_order");
            http_response_code(404);
            echo json_encode(array('error' => 'Order not found'));
            exit;
        }
        
        error_log("SUCCESS: Found order #{$order->id} - {$order->order_number}");
        
         /* Kiểm tra đã xử lý chưa */
        if (strpos($order->order_notes, "SePay Transaction: $transaction_id") !== false) {
            error_log("Payment already processed for transaction: $transaction_id");
            http_response_code(200);
            echo json_encode(array(
                'success' => true,
                'message' => 'Payment already processed',
                'order_id' => $order->id,
                'order_number' => $order->order_number
            ));
            exit;
        }
        
         /* Kiểm tra amount */
        if (abs($amount - $order->total) > 1) {
            error_log("ERROR: Amount mismatch - Webhook: $amount, Order: {$order->total}");
            http_response_code(400);
            echo json_encode(array('error' => 'Amount mismatch'));
            exit;
        }
        
         /* Cập nhật order */
        $payment_status = ($status === 'success') ? 'completed' : 'failed';
        $order_status = ($status === 'success') ? 'processing' : 'pending';
        
        $updated_notes = $order->order_notes . "\nSePay Transaction: " . $transaction_id;
        $updated_notes .= "\nPayment Date: " . current_time('mysql');
        $updated_notes .= "\nAmount Paid: " . number_format($amount, 0, '.', ',') . ' VND';
        
        $updated = $wpdb->update(
            $wpdb->prefix . 'shop_orders',
            array(
                'payment_status' => $payment_status,
                'status' => $order_status,
                'updated_at' => current_time('mysql'),
                'order_notes' => $updated_notes
            ),
            array('id' => $order->id),
            array('%s', '%s', '%s', '%s'),
            array('%d')
        );
        
        if ($updated !== false) {
            $this->log_webhook_transaction($order->id, $transaction_id, $status, $amount, $content);
            
            error_log("SUCCESS: Order {$order->order_number} updated - Status: $order_status, Payment: $payment_status");
            
            if ($status === 'success') {
                $this->send_payment_confirmation_email($order);
            }
            
            http_response_code(200);
            echo json_encode(array(
                'success' => true,
                'message' => 'Order updated successfully',
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'transaction_id' => $transaction_id
            ));
        } else {
            error_log('ERROR: Failed to update order: ' . $order->id . ' - ' . $wpdb->last_error);
            http_response_code(500);
            echo json_encode(array('error' => 'Failed to update order'));
        }
        
        error_log('=== SEPAY WEBHOOK END ===');
        exit;
    }
    /**
     * Get SePay transaction ID from order notes
     */
    public function get_sepay_transaction_id($order_id) {
        global $wpdb;
        
        $order = $wpdb->get_row($wpdb->prepare(
            "SELECT order_notes FROM {$wpdb->prefix}shop_orders WHERE id = %d",
            $order_id
        ));
        
        if ($order && preg_match('/SePay Transaction: (\d+)/', $order->order_notes, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
    /**
     * Log webhook transaction
     */
    private function log_webhook_transaction($order_id, $transaction_id, $status, $amount, $content) {
        $log_entry = sprintf(
            '[%s] Webhook - Order #%d - Transaction: %s - Status: %s - Amount: %s - Content: %s',
            current_time('mysql'),
            $order_id,
            $transaction_id,
            $status,
            number_format($amount, 0, '.', ',') . ' VND',
            $content
        );
        
         /* Log to WordPress error log */
        error_log($log_entry);
        
         /* Optional: Log to custom file */
        $log_file = get_template_directory() . '/shop/logs/payment.log';
        if (file_exists(dirname($log_file))) {
            error_log($log_entry . PHP_EOL, 3, $log_file);
        }
    }
    /**
     * Send payment confirmation email
     */
    private function send_payment_confirmation_email($order) {
        /** Kiểm tra email notification có được bật không */
        if (!shop_get_setting('order_email_enabled', 1)) {
            return;
        }

        $customer_email = '';
        if ($order->customer_id) {
            $customer = get_user_by('ID', $order->customer_id);
            $customer_email = $customer ? $customer->user_email : '';
        }

        if (empty($customer_email)) {
            return;
        }

        /** Dùng hàm gửi email chuẩn với template từ settings */
        shop_send_order_email($order->id, 'order_confirmation');
    }
        
    /**
     * Check payment status via AJAX
     */
    public function check_payment_status() {
        if (!wp_verify_nonce($_POST['nonce'], 'shop_nonce')) {
            wp_die('Security check failed');
        }
        
        $order_id = intval($_POST['order_id']);
        
        global $wpdb;
        $order = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}shop_orders WHERE id = %d",
            $order_id
        ));
        
        if (!$order) {
            wp_send_json_error(array('message' => 'Order not found'));
        }
        
        wp_send_json_success(array(
            'payment_status' => $order->payment_status,
            'order_status' => $order->status,
            'order_number' => $order->order_number,
        ));
    }
}
 /* Initialize SePay integration */
new SepayIntegration();