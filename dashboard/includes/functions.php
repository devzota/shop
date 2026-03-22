<?php
/**
 * Dashboard Helper Functions
 * Functions dùng chung cho admin và customer dashboard
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

 /* ======================================== */
 /* 1. STATUS & DISPLAY FUNCTIONS */
 /* ======================================== */

/**
 * Get order status CSS classes
 */
function dashboard_get_order_status_class($status) {
    $status_colors = array(
        'completed' => 'bg-green-100 text-green-800',
        'refunded' => 'bg-purple-100 text-purple-800',
        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        'processing' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        'shipped' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
        'delivered' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    );
    
    return $status_colors[$status] ?? 'bg-gray-100 text-gray-800';
}

/**
 * Get payment status CSS classes
 */
function dashboard_get_payment_status_class($payment_status) {
    $payment_colors = array(
        'pending' => 'bg-yellow-100 text-yellow-800',
        'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        'failed' => 'bg-red-100 text-red-800',
        'refunded' => 'bg-purple-100 text-purple-800',
        'cancelled' => 'bg-gray-100 text-gray-800',
    );
    
    return $payment_colors[$payment_status] ?? 'bg-gray-100 text-gray-800';
}

/**
 * Render status badge
 */
function dashboard_render_status_badge($status, $type = 'order') {
    if ($type === 'payment') {
        $class = dashboard_get_payment_status_class($status);
    } else {
        $class = dashboard_get_order_status_class($status);
    }
    
    return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $class . '">' . ucfirst($status) . '</span>';
}

/**
 * Get priority class
 */
function dashboard_get_priority_class($priority) {
    $priority_colors = array(
        'low' => 'bg-gray-100 text-gray-800',
        'normal' => 'bg-blue-100 text-blue-800',
        'high' => 'bg-orange-100 text-orange-800',
        'urgent' => 'bg-red-100 text-red-800',
    );
    
    return $priority_colors[$priority] ?? 'bg-gray-100 text-gray-800';
}

 /* ======================================== */
 /* 2. DATE & TIME FUNCTIONS */
 /* ======================================== */

/**
 * Format date for dashboard display
 */
function dashboard_format_date($date, $format = 'M j, Y') {
    if (empty($date)) return '';
    return date($format, strtotime($date));
}

/**
 * Time ago format
 */
function dashboard_time_ago($date) {
    if (empty($date)) return '';
    
    $time_diff = time() - strtotime($date);
    
    if ($time_diff < 60) {
        return 'Just now';
    } elseif ($time_diff < 3600) {
        $minutes = floor($time_diff / 60);
        return $minutes . ' minute' . ($minutes > 1 ? 's' : '') . ' ago';
    } elseif ($time_diff < 86400) {
        $hours = floor($time_diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($time_diff < 2592000) {
        $days = floor($time_diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return dashboard_format_date($date);
    }
}

/**
 * Format datetime range
 */
function dashboard_format_datetime_range($start, $end) {
    if (empty($start) || empty($end)) return '';
    
    $start_formatted = dashboard_format_date($start, 'M j');
    $end_formatted = dashboard_format_date($end, 'M j, Y');
    
    return $start_formatted . ' - ' . $end_formatted;
}

 /* ======================================== */
 /* 3. DATA RETRIEVAL FUNCTIONS */
 /* ======================================== */

/**
 * Get order items count
 */
function dashboard_get_order_items_count($order_id) {
    global $wpdb;
    return $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d",
        $order_id
    ));
}

/**
 * Get order stats
 */
function dashboard_get_order_stats($customer_id = null) {
    global $wpdb;
    
    $where_clause = $customer_id ? "WHERE customer_id = " . intval($customer_id) : "";
    
    return $wpdb->get_row(
        "SELECT 
            COUNT(*) as total_orders,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
            SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders,
            SUM(CASE WHEN payment_status = 'completed' THEN total ELSE 0 END) as total_revenue
         FROM {$wpdb->prefix}shop_orders $where_clause"
    );
}

/**
 * Get customer stats
 */
function dashboard_get_customer_stats($customer_id) {
    global $wpdb;
    
    $stats = $wpdb->get_row($wpdb->prepare(
        "SELECT 
            COUNT(*) as total_orders,
            SUM(total) as total_spent,
            AVG(total) as average_order_value,
            MAX(created_at) as last_order_date
         FROM {$wpdb->prefix}shop_orders 
         WHERE customer_id = %d AND payment_status = 'completed'",
        $customer_id
    ));
    
     /* Calculate customer lifetime value */
    $stats->lifetime_value = $stats->total_spent;
    
    return $stats;
}

/**
 * Get recent orders
 */
function dashboard_get_recent_orders($limit = 5, $customer_id = null) {
    global $wpdb;
    
    $where_clause = $customer_id ? "WHERE customer_id = " . intval($customer_id) : "";
    
    return $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}shop_orders 
         $where_clause 
         ORDER BY created_at DESC 
         LIMIT %d",
        $limit
    ));
}

/**
 * Get top products
 */
function dashboard_get_top_products($limit = 10) {
    global $wpdb;
    
    return $wpdb->get_results($wpdb->prepare(
        "SELECT 
            oi.product_id,
            oi.product_name,
            SUM(oi.quantity) as total_sold,
            SUM(oi.total) as total_revenue
         FROM {$wpdb->prefix}shop_order_items oi
         JOIN {$wpdb->prefix}shop_orders o ON oi.order_id = o.id
         WHERE o.payment_status = 'completed'
         GROUP BY oi.product_id, oi.product_name
         ORDER BY total_sold DESC
         LIMIT %d",
        $limit
    ));
}

 /* ======================================== */
 /* 4. UI COMPONENTS FUNCTIONS */
 /* ======================================== */

/**
 * Render pagination
 */
function dashboard_render_pagination($current_page, $total_pages, $base_url) {
    if ($total_pages <= 1) return '';
    
    $html = '<div class="flex items-center justify-between">';
    
     /* Info text */
    $html .= '<div class="text-sm text-gray-700">';
    $html .= 'Page ' . $current_page . ' of ' . number_format($total_pages);
    $html .= '</div>';
    
     /* Pagination buttons */
    $html .= '<div class="flex space-x-2">';
    
     /* Previous button */
    if ($current_page > 1) {
        $prev_url = add_query_arg('paged', $current_page - 1, $base_url);
        $html .= '<a href="' . esc_url($prev_url) . '" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Previous</a>';
    }
    
     /* Page numbers */
    $start_page = max(1, $current_page - 2);
    $end_page = min($total_pages, $current_page + 2);
    
    for ($i = $start_page; $i <= $end_page; $i++) {
        $page_url = add_query_arg('paged', $i, $base_url);
        $active_class = ($i == $current_page) ? 'text-white bg-primary-600 border-primary-600' : 'text-gray-500 bg-white border-gray-300 hover:bg-gray-50';
        $html .= '<a href="' . esc_url($page_url) . '" class="px-3 py-2 text-sm font-medium ' . $active_class . ' border rounded-md">' . $i . '</a>';
    }
    
     /* Next button */
    if ($current_page < $total_pages) {
        $next_url = add_query_arg('paged', $current_page + 1, $base_url);
        $html .= '<a href="' . esc_url($next_url) . '" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Next</a>';
    }
    
    $html .= '</div></div>';
    return $html;
}

/**
 * Render empty state
 */
function dashboard_render_empty_state($title, $description, $button_text = '', $button_url = '', $icon = '') {
    $default_icon = '<svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
    </svg>';
    
    $icon_html = $icon ?: $default_icon;
    
    $html = '
    <div class="p-12 text-center bg-white border border-gray-200 shadow-sm rounded-xl">
        ' . $icon_html . '
        <h3 class="mb-2 text-lg font-medium text-gray-900">' . esc_html($title) . '</h3>
        <p class="mb-6 text-gray-500">' . esc_html($description) . '</p>';
    
    if ($button_text && $button_url) {
        $html .= '<a href="' . esc_url($button_url) . '" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md bg-primary-600 hover:bg-primary-700">' . esc_html($button_text) . '</a>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Render loading state
 */
function dashboard_render_loading_state($message = 'Loading...') {
    return '
    <div class="flex items-center justify-center py-12">
        <div class="flex items-center space-x-3">
            <svg class="w-5 h-5 mr-3 -ml-1 animate-spin text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-gray-600">' . esc_html($message) . '</span>
        </div>
    </div>';
}

/**
 * Render breadcrumb
 */
function dashboard_render_breadcrumb($items) {
    if (empty($items)) return '';
    
    $html = '<nav class="flex mb-4" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">';
    
    foreach ($items as $index => $item) {
        $is_last = ($index === count($items) - 1);
        
        $html .= '<li class="inline-flex items-center">';
        
        if (!$is_last && isset($item['url'])) {
            $html .= '<a href="' . esc_url($item['url']) . '" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary dark:text-gray-400 dark:hover:text-white"><i class="mr-2 fas fa-home"></i>' . esc_html($item['title']) . '</a>';
        } else {
            $html .= '<div class="flex items-center">';
            if ($index > 0) {
                $html .= '<i class="mr-2 text-gray-400 fas fa-chevron-right"></i>';
            }
            $html .= '<span class="text-sm font-medium text-gray-500 dark:text-gray-400">' . esc_html($item['title']) . '</span>';
            $html .= '</div>';
        }
        
        $html .= '</li>';
    }
    
    $html .= '</ol></nav>';
    return $html;
}

/**
 * Render alert
 */
function dashboard_render_alert($message, $type = 'info', $dismissible = true) {
    $type_classes = array(
        'success' => 'bg-green-50 border-green-200 text-green-700',
        'error' => 'bg-red-50 border-red-200 text-red-700',
        'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-700',
        'info' => 'bg-blue-50 border-blue-200 text-blue-700',
    );
    
    $class = $type_classes[$type] ?? $type_classes['info'];
    $dismiss_class = $dismissible ? 'alert-auto-hide' : '';
    
    $html = '<div class="' . $class . ' border px-4 py-3 rounded ' . $dismiss_class . '">';
    $html .= esc_html($message);
    
    if ($dismissible) {
        $html .= '<button type="button" class="float-right ml-4 text-lg font-semibold" onclick="this.parentElement.remove()">&times;</button>';
    }
    
    $html .= '</div>';
    return $html;
}

 /* ======================================== */
 /* 5. FORM & INPUT FUNCTIONS */
 /* ======================================== */

/**
 * Render select field
 */
function dashboard_render_select_field($name, $options, $selected = '', $attributes = array()) {
    $attr_string = '';
    foreach ($attributes as $key => $value) {
        $attr_string .= ' ' . esc_attr($key) . '="' . esc_attr($value) . '"';
    }
    
    $html = '<select name="' . esc_attr($name) . '" id="' . esc_attr($name) . '"' . $attr_string . '>';
    
    foreach ($options as $value => $label) {
        $selected_attr = selected($selected, $value, false);
        $html .= '<option value="' . esc_attr($value) . '"' . $selected_attr . '>' . esc_html($label) . '</option>';
    }
    
    $html .= '</select>';
    return $html;
}

/**
 * Render date range picker
 */
function dashboard_render_date_range_picker($name_from, $name_to, $value_from = '', $value_to = '') {
    $html = '<div class="grid grid-cols-1 gap-4 md:grid-cols-2">';
    $html .= '<div>';
    $html .= '<label for="' . esc_attr($name_from) . '" class="block mb-1 text-sm font-medium text-gray-700">From Date</label>';
    $html .= '<input type="date" id="' . esc_attr($name_from) . '" name="' . esc_attr($name_from) . '" value="' . esc_attr($value_from) . '" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">';
    $html .= '</div>';
    $html .= '<div>';
    $html .= '<label for="' . esc_attr($name_to) . '" class="block mb-1 text-sm font-medium text-gray-700">To Date</label>';
    $html .= '<input type="date" id="' . esc_attr($name_to) . '" name="' . esc_attr($name_to) . '" value="' . esc_attr($value_to) . '" class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">';
    $html .= '</div>';
    $html .= '</div>';
    
    return $html;
}

/**
 * Render search box
 */
function dashboard_render_search_box($placeholder = 'Search...', $value = '', $name = 'search') {
    return '<div class="relative">
        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <input type="text" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" placeholder="' . esc_attr($placeholder) . '" class="block w-full py-2 pl-10 pr-3 text-sm leading-5 placeholder-gray-500 bg-white border border-gray-300 rounded-md focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-primary-500 focus:border-primary-500">
    </div>';
}

/**
 * Render filter buttons
 */
function dashboard_render_filter_buttons($filters, $active_filter = '') {
    $html = '<div class="flex space-x-2">';
    
    foreach ($filters as $key => $label) {
        $active_class = ($key === $active_filter) ? 'bg-primary-100 text-primary-700 border-primary-300' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50';
        $html .= '<button type="button" onclick="filterBy(\'' . esc_js($key) . '\')" class="px-3 py-2 text-sm font-medium border rounded-md ' . $active_class . '">' . esc_html($label) . '</button>';
    }
    
    $html .= '</div>';
    return $html;
}

 /* ======================================== */
 /* 6. PERMISSION & SECURITY FUNCTIONS */
 /* ======================================== */

/**
 * Check if user can view order
 */
function dashboard_can_view_order($order_id, $user_id = null) {
    if (!$user_id) {
        $user_id = get_current_user_id();
    }
    
     /* Admin can view all orders */
    if (current_user_can('manage_options')) {
        return true;
    }
    
     /* Customer can only view their own orders */
    global $wpdb;
    $order = $wpdb->get_row($wpdb->prepare(
        "SELECT customer_id FROM {$wpdb->prefix}shop_orders WHERE id = %d",
        $order_id
    ));
    
    return $order && $order->customer_id == $user_id;
}

/**
 * Check if user can edit customer
 */
function dashboard_can_edit_customer($customer_id) {
     /* Only admin can edit customers */
    if (!current_user_can('manage_options')) {
        return false;
    }
    
     /* Cannot edit other admins */
    $user = get_user_by('ID', $customer_id);
    if ($user && user_can($user, 'manage_options')) {
        return false;
    }
    
    return true;
}

/**
 * Sanitize dashboard input
 */
function dashboard_sanitize_dashboard_input($input, $type = 'text') {
    switch ($type) {
        case 'email':
            return sanitize_email($input);
        case 'url':
            return esc_url_raw($input);
        case 'textarea':
            return sanitize_textarea_field($input);
        case 'html':
            return wp_kses_post($input);
        case 'int':
            return intval($input);
        case 'float':
            return floatval($input);
        case 'text':
        default:
            return sanitize_text_field($input);
    }
}

/**
 * Verify dashboard nonce
 */
function dashboard_verify_dashboard_nonce($action = 'shop_nonce') {
    $nonce = $_POST['nonce'] ?? $_GET['_wpnonce'] ?? '';
    return wp_verify_nonce($nonce, $action);
}

 /* ======================================== */
 /* 7. EXPORT & REPORT FUNCTIONS */
 /* ======================================== */

/**
 * Export orders to CSV
 */
function dashboard_export_orders_csv($orders) {
    if (empty($orders)) return false;
    
    $filename = 'orders_export_' . date('Y-m-d_H-i-s') . '.csv';
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    
     /* CSV headers */
    fputcsv($output, array(
        'Order Number',
        'Customer',
        'Email',
        'Date',
        'Status',
        'Payment Status',
        'Total',
        'Items Count'
    ));
    
     /* CSV data */
    foreach ($orders as $order) {
        $customer = get_user_by('ID', $order->customer_id);
        $items_count = dashboard_get_order_items_count($order->id);
        
        fputcsv($output, array(
            $order->order_number,
            $customer ? $customer->display_name : 'Guest',
            $customer ? $customer->user_email : '',
            dashboard_format_date($order->created_at),
            ucfirst($order->status),
            ucfirst($order->payment_status),
            shop_format_price($order->total),
            $items_count
        ));
    }
    
    fclose($output);
    exit;
}

/**
 * Calculate revenue stats
 */
function dashboard_calculate_revenue_stats($date_from = '', $date_to = '') {
    global $wpdb;
    
    $where_conditions = array("payment_status = 'completed'");
    $params = array();
    
    if (!empty($date_from)) {
        $where_conditions[] = "DATE(created_at) >= %s";
        $params[] = $date_from;
    }
    
    if (!empty($date_to)) {
        $where_conditions[] = "DATE(created_at) <= %s";
        $params[] = $date_to;
    }
    
    $where_clause = implode(' AND ', $where_conditions);
    
    $query = "SELECT 
        COUNT(*) as total_orders,
        SUM(total) as total_revenue,
        AVG(total) as average_order_value,
        MIN(total) as min_order_value,
        MAX(total) as max_order_value
    FROM {$wpdb->prefix}shop_orders 
    WHERE $where_clause";
    
    if (!empty($params)) {
        return $wpdb->get_row($wpdb->prepare($query, $params));
    } else {
        return $wpdb->get_row($query);
    }
}

/**
 * Get sales chart data
 */
function dashboard_get_sales_chart_data($period = '7days') {
    global $wpdb;
    
    switch ($period) {
        case '7days':
            $days = 7;
            $format = '%Y-%m-%d';
            break;
        case '30days':
            $days = 30;
            $format = '%Y-%m-%d';
            break;
        case '12months':
            $days = 365;
            $format = '%Y-%m';
            break;
        default:
            $days = 7;
            $format = '%Y-%m-%d';
    }
    
    $results = $wpdb->get_results($wpdb->prepare(
        "SELECT 
            DATE_FORMAT(created_at, %s) as period_date,
            COUNT(*) as orders_count,
            SUM(total) as revenue
         FROM {$wpdb->prefix}shop_orders 
         WHERE created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)
         AND payment_status = 'completed'
         GROUP BY period_date
         ORDER BY period_date ASC",
        $format, $days
    ));
    
    return $results;
}

 /* ======================================== */
 /* 8. NOTIFICATION FUNCTIONS */
 /* ======================================== */

/**
 * Add notification
 */
function dashboard_add_notification($user_id, $message, $type = 'info') {
    $notifications = get_user_meta($user_id, 'dashboard_notifications', true) ?: array();
    
    $notification = array(
        'id' => uniqid(),
        'message' => $message,
        'type' => $type,
        'read' => false,
        'created_at' => current_time('mysql')
    );
    
    array_unshift($notifications, $notification);
    
     /* Keep only last 50 notifications */
    $notifications = array_slice($notifications, 0, 50);
    
    update_user_meta($user_id, 'dashboard_notifications', $notifications);
    
    return $notification['id'];
}

/**
 * Get notifications
 */
function dashboard_get_notifications($user_id, $unread_only = false) {
    $notifications = get_user_meta($user_id, 'dashboard_notifications', true) ?: array();
    
    if ($unread_only) {
        $notifications = array_filter($notifications, function($notification) {
            return !$notification['read'];
        });
    }
    
    return $notifications;
}

/**
 * Mark notification as read
 */
function dashboard_mark_notification_read($user_id, $notification_id) {
    $notifications = get_user_meta($user_id, 'dashboard_notifications', true) ?: array();
    
    foreach ($notifications as &$notification) {
        if ($notification['id'] === $notification_id) {
            $notification['read'] = true;
            break;
        }
    }
    
    update_user_meta($user_id, 'dashboard_notifications', $notifications);
}

 /* ======================================== */
 /* 9. CACHE & PERFORMANCE FUNCTIONS */
 /* ======================================== */

/**
 * Cache dashboard stats
 */
function dashboard_cache_stats($key, $data, $expiry = 3600) {
    return set_transient('dashboard_stats_' . $key, $data, $expiry);
}

/**
 * Get cached stats
 */
function dashboard_get_cached_stats($key) {
    return get_transient('dashboard_stats_' . $key);
}

/**
 * Clear dashboard cache
 */
function dashboard_clear_dashboard_cache($pattern = '') {
    global $wpdb;
    
    if (empty($pattern)) {
        $pattern = 'dashboard_stats_%';
    }
    
    $wpdb->query($wpdb->prepare(
        "DELETE FROM {$wpdb->options} 
         WHERE option_name LIKE %s",
        '_transient_' . $pattern
    ));
    
    $wpdb->query($wpdb->prepare(
        "DELETE FROM {$wpdb->options} 
         WHERE option_name LIKE %s",
        '_transient_timeout_' . $pattern
    ));
}

 /* ======================================== */
 /* 10. UTILITY FUNCTIONS */
 /* ======================================== */

/**
 * Truncate text
 */
function dashboard_truncate_text($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    
    return substr($text, 0, $length) . $suffix;
}

/**
 * Format file size
 */
function dashboard_format_file_size($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

/**
 * Generate unique order number
 */
function dashboard_generate_order_number() {
    $prefix = 'ORD';
    $date = date('Ymd');
    $random = wp_rand(1000, 9999);
    
    $order_number = $prefix . '-' . $date . '-' . $random;
    
     /* Check if exists */
    global $wpdb;
    $exists = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM {$wpdb->prefix}shop_orders WHERE order_number = %s",
        $order_number
    ));
    
     /* If exists, try again */
    if ($exists) {
        return dashboard_generate_order_number();
    }
    
    return $order_number;
}

/**
 * Get avatar URL
 */
function dashboard_get_avatar_url($user_id, $size = 96) {
    $user = get_user_by('ID', $user_id);
    if (!$user) return '';
    
    return get_avatar_url($user->user_email, array('size' => $size));
}

/**
 * Format address
 */
function dashboard_format_address($address_array) {
    if (empty($address_array) || !is_array($address_array)) {
        return '';
    }
    
    $parts = array();
    
    if (!empty($address_array['address_1'])) {
        $parts[] = $address_array['address_1'];
    }
    
    if (!empty($address_array['address_2'])) {
        $parts[] = $address_array['address_2'];
    }
    
    if (!empty($address_array['city'])) {
        $parts[] = $address_array['city'];
    }
    
    if (!empty($address_array['state'])) {
        $parts[] = $address_array['state'];
    }
    
    if (!empty($address_array['postcode'])) {
        $parts[] = $address_array['postcode'];
    }
    
    return implode(', ', $parts);
}

 /* ======================================== */
 /* 11. ANALYTICS FUNCTIONS */
 /* ======================================== */

/**
 * Get conversion rate
 */
function dashboard_get_conversion_rate($period = '30days') {
    global $wpdb;
    
    $days = ($period === '7days') ? 7 : 30;
    
     /* Get total visitors (simplified - using order attempts) */
    $total_attempts = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders 
         WHERE created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)",
        $days
    ));
    
     /* Get successful orders */
    $successful_orders = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders 
         WHERE created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)
         AND payment_status = 'completed'",
        $days
    ));
    
    if ($total_attempts == 0) return 0;
    
    return round(($successful_orders / $total_attempts) * 100, 2);
}

/**
 * Get average order value
 */
function dashboard_get_average_order_value($period = '30days') {
    global $wpdb;
    
    $days = ($period === '7days') ? 7 : 30;
    
    $result = $wpdb->get_var($wpdb->prepare(
        "SELECT AVG(total) FROM {$wpdb->prefix}shop_orders 
         WHERE created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)
         AND payment_status = 'completed'",
        $days
    ));
    
    return floatval($result);
}

/**
 * Get customer lifetime value
 */
function dashboard_get_customer_lifetime_value($customer_id) {
    global $wpdb;
    
    $result = $wpdb->get_var($wpdb->prepare(
        "SELECT SUM(total) FROM {$wpdb->prefix}shop_orders 
         WHERE customer_id = %d AND payment_status = 'completed'",
        $customer_id
    ));
    
    return floatval($result);
}

/**
 * Get popular payment methods
 */
function dashboard_get_popular_payment_methods() {
    global $wpdb;
    
    return $wpdb->get_results(
        "SELECT 
            payment_method,
            COUNT(*) as usage_count,
            ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders)), 2) as percentage
         FROM {$wpdb->prefix}shop_orders 
         WHERE payment_status = 'completed'
         GROUP BY payment_method
         ORDER BY usage_count DESC"
    );
}

 /* ======================================== */
 /* 12. INTEGRATION FUNCTIONS */
 /* ======================================== */

/**
 * Send order notification
 */
function dashboard_send_order_notification($order_id, $type = 'new_order') {
    global $wpdb;
    
    $order = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}shop_orders WHERE id = %d",
        $order_id
    ));
    
    if (!$order) return false;
    
    $customer = get_user_by('ID', $order->customer_id);
    
    switch ($type) {
        case 'new_order':
            $subject = 'New Order Confirmation - ' . $order->order_number;
            $message = 'Thank you for your order. Your order number is: ' . $order->order_number;
            break;
        case 'order_shipped':
            $subject = 'Your Order Has Been Shipped - ' . $order->order_number;
            $message = 'Good news! Your order ' . $order->order_number . ' has been shipped.';
            break;
        case 'order_delivered':
            $subject = 'Order Delivered - ' . $order->order_number;
            $message = 'Your order ' . $order->order_number . ' has been delivered.';
            break;
        default:
            return false;
    }
    
    if ($customer) {
        wp_mail($customer->user_email, $subject, $message);
        dashboard_add_notification($customer->ID, $message, 'info');
    }
    
    return true;
}

/**
 * Update inventory from order
 */
function dashboard_update_inventory_from_order($order_id, $action = 'decrease') {
    global $wpdb;
    
    $order_items = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}shop_order_items WHERE order_id = %d",
        $order_id
    ));
    
    foreach ($order_items as $item) {
        if (shop_is_managing_stock($item->product_id)) {
            $current_stock = shop_get_stock_quantity($item->product_id);
            
            if ($action === 'decrease') {
                $new_stock = max(0, $current_stock - $item->quantity);
            } else {
                $new_stock = $current_stock + $item->quantity;
            }
            
            update_post_meta($item->product_id, '_stock', $new_stock);
            
             /* Update stock status */
            if ($new_stock <= 0) {
                update_post_meta($item->product_id, '_stock_status', 'outofstock');
            } else {
                update_post_meta($item->product_id, '_stock_status', 'instock');
            }
        }
    }
    
    return true;
}

 /* ======================================== */
 /* 13. TEMPLATE & LAYOUT FUNCTIONS */
 /* ======================================== */

/**
 * Get page title
 */
function dashboard_get_page_title($module, $page) {
    $titles = array(
        'admin' => array(
            'index' => 'Admin Dashboard',
            'orders' => 'Manage Orders',
            'customers' => 'Manage Customers',
            'reports' => 'Reports & Analytics',
            'settings' => 'Shop Settings',
        ),
        'customer' => array(
            'index' => 'My Dashboard',
            'orders' => 'My Orders',
            'profile' => 'My Profile',
            'addresses' => 'My Addresses',
            'wishlist' => 'My Wishlist',
            'payment-history' => 'Payment History',
        ),
    );
    
    return $titles[$module][$page] ?? 'Dashboard';
}

/**
 * Get dashboard URL
 */
function dashboard_get_dashboard_url($module, $page = '', $params = array()) {
    $url = home_url('/?shop_dashboard=1&module=' . $module);
    
    if (!empty($page)) {
        $url .= '&page=' . $page;
    }
    
    if (!empty($params)) {
        $url = add_query_arg($params, $url);
    }
    
    return $url;
}

/**
 * Render tabs
 */
function dashboard_render_tabs($tabs, $active_tab) {
    $html = '<div class="border-b border-gray-200">';
    $html .= '<nav class="flex -mb-px space-x-8">';
    
    foreach ($tabs as $key => $tab) {
        $active_class = ($key === $active_tab) ? 'border-primary-500 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300';
        $html .= '<a href="' . esc_url($tab['url']) . '" class="' . $active_class . ' whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">';
        $html .= esc_html($tab['title']);
        $html .= '</a>';
    }
    
    $html .= '</nav></div>';
    return $html;
}

 /* ======================================== */
 /* 14. ORDER MANAGEMENT FUNCTIONS */
 /* ======================================== */

/**
 * Check if order can be cancelled
 */
function dashboard_can_cancel_order($order_id) {
    global $wpdb;
    
    $order = $wpdb->get_row($wpdb->prepare(
        "SELECT status, payment_status FROM {$wpdb->prefix}shop_orders WHERE id = %d",
        $order_id
    ));
    
    if (!$order) return false;
    
     /* Can cancel if pending or processing and not yet paid */
    return in_array($order->status, array('pending', 'processing')) && 
           $order->payment_status !== 'completed';
}

/**
 * Check if order can be refunded
 */
function dashboard_can_refund_order($order_id) {
    global $wpdb;
    
    $order = $wpdb->get_row($wpdb->prepare(
        "SELECT status, payment_status FROM {$wpdb->prefix}shop_orders WHERE id = %d",
        $order_id
    ));
    
    if (!$order) return false;
    
     /* Can refund if completed and paid */
    return $order->status === 'completed' && $order->payment_status === 'completed';
}

/**
 * Get order timeline
 */
function dashboard_get_order_timeline($order_id) {
    global $wpdb;
    
    $order = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}shop_orders WHERE id = %d",
        $order_id
    ));
    
    if (!$order) return array();
    
    $timeline = array(
        array(
            'status' => 'created',
            'title' => 'Order Created',
            'date' => $order->created_at,
            'completed' => true,
        ),
    );
    
     /* Add status-based timeline */
    $status_timeline = array(
        'processing' => 'Order Processing',
        'shipped' => 'Order Shipped',
        'delivered' => 'Order Delivered',
        'completed' => 'Order Completed',
    );
    
    foreach ($status_timeline as $status => $title) {
        $timeline[] = array(
            'status' => $status,
            'title' => $title,
            'date' => ($order->status === $status) ? $order->updated_at : null,
            'completed' => in_array($order->status, array_keys($status_timeline)) && 
                          array_search($status, array_keys($status_timeline)) <= 
                          array_search($order->status, array_keys($status_timeline)),
        );
    }
    
    return $timeline;
}

 /* ======================================== */
 /* 15. CUSTOMER MANAGEMENT FUNCTIONS */
 /* ======================================== */

/**
 * Get customer order history
 */
function dashboard_get_customer_order_history($customer_id, $limit = 10) {
    global $wpdb;
    
    return $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}shop_orders 
         WHERE customer_id = %d 
         ORDER BY created_at DESC 
         LIMIT %d",
        $customer_id, $limit
    ));
}

/**
 * Calculate customer stats
 */
function dashboard_calculate_customer_stats($customer_id) {
    global $wpdb;
    
    $stats = $wpdb->get_row($wpdb->prepare(
        "SELECT 
            COUNT(*) as total_orders,
            SUM(total) as total_spent,
            AVG(total) as average_order_value,
            MAX(created_at) as last_order_date,
            MIN(created_at) as first_order_date
         FROM {$wpdb->prefix}shop_orders 
         WHERE customer_id = %d",
        $customer_id
    ));
    
     /* Calculate customer segment */
    if ($stats->total_spent > 1000000) {
        $stats->segment = 'VIP';
    } elseif ($stats->total_spent > 500000) {
        $stats->segment = 'Premium';
    } elseif ($stats->total_orders > 5) {
        $stats->segment = 'Regular';
    } else {
        $stats->segment = 'New';
    }
    
    return $stats;
}

/**
 * Get customer addresses
 */
function dashboard_get_customer_addresses($customer_id) {
    global $wpdb;
    
    return $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}shop_customer_addresses 
         WHERE customer_id = %d 
         ORDER BY is_default DESC, created_at DESC",
        $customer_id
    ));
}

/**
 * Block customer
 */
function dashboard_block_customer($customer_id, $reason = '') {
    $user = get_user_by('ID', $customer_id);
    if (!$user) return false;
    
     /* Cannot block admins */
    if (user_can($user, 'manage_options')) {
        return false;
    }
    
    update_user_meta($customer_id, 'account_blocked', true);
    update_user_meta($customer_id, 'block_reason', $reason);
    update_user_meta($customer_id, 'blocked_at', current_time('mysql'));
    
     /* Add notification */
    dashboard_add_notification(
        $customer_id, 
        'Your account has been temporarily blocked. Please contact support for assistance.', 
        'warning'
    );
    
    return true;
}

 /* ======================================== */
 /* 16. PRODUCT & INVENTORY FUNCTIONS */
 /* ======================================== */

/**
 * Check low stock products
 */
function dashboard_check_low_stock_products($threshold = 10) {
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_query' => array(
            'relation' => 'AND',
            array(
                'key' => '_manage_stock',
                'value' => 'yes',
            ),
            array(
                'key' => '_stock',
                'value' => $threshold,
                'compare' => '<=',
                'type' => 'NUMERIC',
            ),
        ),
    );
    
    return get_posts($args);
}

/**
 * Update product stock
 */
function dashboard_update_product_stock($product_id, $quantity, $operation = 'set') {
    if (!shop_is_managing_stock($product_id)) {
        return false;
    }
    
    $current_stock = shop_get_stock_quantity($product_id);
    
    switch ($operation) {
        case 'increase':
            $new_stock = $current_stock + $quantity;
            break;
        case 'decrease':
            $new_stock = max(0, $current_stock - $quantity);
            break;
        case 'set':
        default:
            $new_stock = max(0, $quantity);
            break;
    }
    
    update_post_meta($product_id, '_stock', $new_stock);
    
     /* Update stock status */
    if ($new_stock <= 0) {
        update_post_meta($product_id, '_stock_status', 'outofstock');
    } else {
        update_post_meta($product_id, '_stock_status', 'instock');
    }
    
    return $new_stock;
}

/**
 * Get bestselling products
 */
function dashboard_get_bestselling_products($period = '30days', $limit = 10) {
    global $wpdb;
    
    $days = ($period === '7days') ? 7 : 30;
    
    return $wpdb->get_results($wpdb->prepare(
        "SELECT 
            oi.product_id,
            oi.product_name,
            SUM(oi.quantity) as total_sold,
            SUM(oi.total) as total_revenue,
            COUNT(DISTINCT o.id) as order_count
         FROM {$wpdb->prefix}shop_order_items oi
         JOIN {$wpdb->prefix}shop_orders o ON oi.order_id = o.id
         WHERE o.payment_status = 'completed'
         AND o.created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)
         GROUP BY oi.product_id, oi.product_name
         ORDER BY total_sold DESC
         LIMIT %d",
        $days, $limit
    ));
}

/**
 * Calculate product profit
 */
function dashboard_calculate_product_profit($product_id) {
    $selling_price = shop_get_product_price($product_id);
    $cost_price = get_post_meta($product_id, '_cost_price', true) ?: 0;
    
    $profit = $selling_price - $cost_price;
    $profit_margin = ($selling_price > 0) ? ($profit / $selling_price) * 100 : 0;
    
    return array(
        'selling_price' => $selling_price,
        'cost_price' => $cost_price,
        'profit' => $profit,
        'profit_margin' => round($profit_margin, 2),
    );
}

 /* ======================================== */
 /* 17. SETTINGS & CONFIGURATION FUNCTIONS */
 /* ======================================== */

/**
 * Get shop setting
 */
function dashboard_get_shop_setting($key, $default = '') {
    $settings = get_option('shop_settings', array());
    return isset($settings[$key]) ? $settings[$key] : $default;
}

/**
 * Update shop setting
 */
function dashboard_update_shop_setting($key, $value) {
    $settings = get_option('shop_settings', array());
    $settings[$key] = $value;
    return update_option('shop_settings', $settings);
}

/**
 * Get email templates
 */
function dashboard_get_email_templates() {
    return array(
        'new_order' => array(
            'subject' => 'Order Confirmation - {order_number}',
            'content' => 'Thank you for your order. Your order number is: {order_number}',
        ),
        'order_shipped' => array(
            'subject' => 'Your Order Has Been Shipped - {order_number}',
            'content' => 'Good news! Your order {order_number} has been shipped.',
        ),
        'order_delivered' => array(
            'subject' => 'Order Delivered - {order_number}',
            'content' => 'Your order {order_number} has been delivered.',
        ),
    );
}

/**
 * Get tax settings
 */
function dashboard_get_tax_settings() {
    return array(
        'tax_rate' => dashboard_get_shop_setting('tax_rate', 10),
        'tax_included' => dashboard_get_shop_setting('tax_included', false),
        'tax_label' => dashboard_get_shop_setting('tax_label', 'VAT'),
    );
}

 /* ======================================== */
 /* 18. MOBILE & RESPONSIVE FUNCTIONS */
 /* ======================================== */

/**
 * Check if mobile view
 */
function dashboard_is_mobile_view() {
    return wp_is_mobile();
}

/**
 * Render mobile menu
 */
function dashboard_render_mobile_menu($menu_items) {
    $html = '<div class="md:hidden">';
    $html .= '<select onchange="window.location.href=this.value" class="block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500">';
    
    foreach ($menu_items as $url => $label) {
        $selected = (strpos($_SERVER['REQUEST_URI'], $url) !== false) ? 'selected' : '';
        $html .= '<option value="' . esc_url($url) . '" ' . $selected . '>' . esc_html($label) . '</option>';
    }
    
    $html .= '</select></div>';
    return $html;
}

/**
 * Get responsive table class
 */
function dashboard_get_responsive_table_class() {
    return 'overflow-x-auto sm:overflow-x-visible';
}
/**
 * === SETTINGS FUNCTIONS ===
 */

/**
 * Get shop setting
 */
function shop_get_setting($key, $default = null) {
    static $settings = null;
    
    if ($settings === null) {
        $settings = get_option('shop_settings', array());
    }
    
    return isset($settings[$key]) ? $settings[$key] : $default;
}

/**
 * Calculate tax amount
 */
function shop_calculate_tax($amount) {
    if (!shop_get_setting('tax_enabled', 1)) {
        return 0;
    }
    
    $tax_rate = shop_get_setting('tax_rate', 10);
    return $amount * ($tax_rate / 100);
}

/**
 * Calculate COD fee
 */
function shop_calculate_cod_fee($payment_method) {
    if ($payment_method !== 'cod' || !shop_get_setting('cod_enabled', 1)) {
        return 0;
    }
    
    return shop_get_setting('cod_fee', 30000);
}

/**
 * Calculate shipping fee
 */
function shop_calculate_shipping_fee_by_settings($cart_total, $province_id = null) {
    if (!shop_get_setting('shipping_enabled', 1)) {
        return 0;
    }
    
     /* Free shipping threshold */
    $free_threshold = shop_get_setting('free_shipping_threshold', 500000);
    if ($cart_total >= $free_threshold) {
        return 0;
    }
    
     /* Use Vietnam address function if province provided */
    if ($province_id) {
        return shop_calculate_shipping_fee($province_id);
    }
    
     /* Default shipping fee */
    return shop_get_setting('default_shipping_fee', 30000);
}

/**
 * Generate order number
 */
function shop_generate_order_number() {
    $prefix = shop_get_setting('order_prefix', 'ORD-');
    $date = date('Ymd');
    $random = wp_rand(1000, 9999);
    
    return $prefix . $date . '-' . $random;
}

/**
 * Send order email
 */
function shop_send_order_email($order_id, $template_type = 'order_confirmation') {
    if (!shop_get_setting('order_email_enabled', 1)) {
        return false;
    }
    
    global $wpdb;
    $order = $wpdb->get_row($wpdb->prepare(
        "SELECT * FROM {$wpdb->prefix}shop_orders WHERE id = %d",
        $order_id
    ));
    
    if (!$order) {
        return false;
    }
    
    $customer = get_userdata($order->customer_id);
    if (!$customer) {
        return false;
    }
    
     /* Get email template */
    $template_key = 'email_' . $template_type;
    $template = shop_get_setting($template_key, '');
    
    if (empty($template)) {
        return false;
    }
    
     /* Replace variables */
    $variables = array(
        '{customer_name}' => $customer->display_name,
        '{order_number}' => $order->order_number,
        '{order_total}' => shop_format_price($order->total),
        '{order_status}' => ucfirst($order->status),
        '{shop_name}' => get_bloginfo('name'),
        '{shop_url}' => home_url(),
    );
    
    $subject = 'Order ' . $order->order_number . ' - ' . get_bloginfo('name');
    $message = str_replace(array_keys($variables), array_values($variables), $template);
    
    return wp_mail($customer->user_email, $subject, $message);
}