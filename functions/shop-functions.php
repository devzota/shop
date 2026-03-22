<?php
/**
 * Shop Helper Functions
 * Các functions hỗ trợ cho hệ thống shop
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

class ShopFunctions {
    
    public function __construct() {
         /* Hook để tính toán _price khi save product */
        add_action('save_post', array($this, 'calculate_product_price'), 10, 2);
        add_action('rwmb_after_save_post', array($this, 'calculate_product_price'));
    }
    
    /**
     * Tính toán và cập nhật _price dựa trên _regular_price và _sale_price
     */
    public function calculate_product_price($post_id) {
        if (get_post_type($post_id) !== 'product') {
            return;
        }
        
        $regular_price = get_post_meta($post_id, '_regular_price', true);
        $sale_price = get_post_meta($post_id, '_sale_price', true);
        
         /* _price = _sale_price nếu có và > 0, nếu không thì = _regular_price */
        $active_price = (!empty($sale_price) && $sale_price > 0) ? $sale_price : $regular_price;
        
        update_post_meta($post_id, '_price', $active_price);
    }
}

/**
 * === PRODUCT DATA FUNCTIONS ===
 */

/**
 * Lấy giá hiện tại của sản phẩm
 */
function shop_get_product_price($product_id) {
    $price = get_post_meta($product_id, '_price', true);
    return !empty($price) ? floatval($price) : 0;
}

/**
 * Lấy giá gốc của sản phẩm
 */
function shop_get_regular_price($product_id) {
    $price = get_post_meta($product_id, '_regular_price', true);
    return !empty($price) ? floatval($price) : 0;
}

/**
 * Lấy giá khuyến mãi của sản phẩm
 */
function shop_get_sale_price($product_id) {
    $price = get_post_meta($product_id, '_sale_price', true);
    return !empty($price) ? floatval($price) : 0;
}

/**
 * Kiểm tra sản phẩm có đang khuyến mãi không
 */
function shop_is_on_sale($product_id) {
    $sale_price = shop_get_sale_price($product_id);
    return $sale_price > 0;
}

/**
 * Lấy SKU sản phẩm
 */
function shop_get_product_sku($product_id) {
    return get_post_meta($product_id, '_sku', true);
}

/**
 * === STOCK FUNCTIONS ===
 */

/**
 * Lấy trạng thái kho của sản phẩm
 */
function shop_get_stock_status($product_id) {
    $status = get_post_meta($product_id, '_stock_status', true);
    return !empty($status) ? $status : 'instock';
}

/**
 * Kiểm tra sản phẩm còn hàng
 */
function shop_is_in_stock($product_id) {
    return shop_get_stock_status($product_id) === 'instock';
}

/**
 * Lấy số lượng tồn kho
 */
function shop_get_stock_quantity($product_id) {
    $quantity = get_post_meta($product_id, '_stock', true);
    return !empty($quantity) ? intval($quantity) : 0;
}

/**
 * Kiểm tra có quản lý kho không
 */
function shop_is_managing_stock($product_id) {
    return get_post_meta($product_id, '_manage_stock', true) === 'yes';
}

/**
 * === PRODUCT ATTRIBUTES ===
 */

/**
 * Lấy trọng lượng sản phẩm
 */
function shop_get_product_weight($product_id) {
    $weight = get_post_meta($product_id, '_weight', true);
    return !empty($weight) ? floatval($weight) : 0;
}

/**
 * Lấy kích thước sản phẩm
 */
function shop_get_product_dimensions($product_id) {
    return array(
        'length' => floatval(get_post_meta($product_id, '_length', true)),
        'width'  => floatval(get_post_meta($product_id, '_width', true)),
        'height' => floatval(get_post_meta($product_id, '_height', true)),
    );
}

/**
 * Kiểm tra sản phẩm nổi bật
 */
function shop_is_featured($product_id) {
    return get_post_meta($product_id, '_featured', true) === 'yes';
}

/**
 * === PRODUCT GALLERY ===
 */

/**
 * Lấy gallery images của sản phẩm
 */
function shop_get_product_gallery($product_id, $size = 'large') {
    /** Get MetaBox image_advanced field */
    $gallery = rwmb_meta('_product_image_gallery', array('size' => $size), $product_id);
    
    if (empty($gallery)) {
        return array();
    }
    
    /** MetaBox image_advanced returns array with attachment IDs as keys */
    $gallery_urls = array();
    
    foreach ($gallery as $image_data) {
        if (isset($image_data['url'])) {
            $gallery_urls[] = $image_data['url'];
        }
    }
    
    return $gallery_urls;
}

/**
 * === FORMATTING FUNCTIONS ===
 */

/**
 * Format giá tiền
 */
function shop_format_price($price, $currency = 'VND') {
    if (empty($price) || $price <= 0) {
        return '';
    }
    
    $formatted_price = number_format($price, 0, ',', '.');
    
    switch ($currency) {
        case 'VND':
            return $formatted_price . ' ₫';
        case 'USD':
            return '$' . $formatted_price;
        default:
            return $formatted_price . ' ' . $currency;
    }
}

/**
 * Lấy HTML hiển thị giá
 */
function shop_get_price_html($product_id) {
    $regular_price = shop_get_regular_price($product_id);
    $sale_price = shop_get_sale_price($product_id);
    
    if ($regular_price <= 0) {
        return '<span class="text-gray-500">Liên hệ</span>';
    }
    
    $html = '';
    
    if ($sale_price > 0 && $sale_price < $regular_price) {
         /* Có giá khuyến mãi */
        $html .= '<span class="text-lg font-bold text-red-600">' . shop_format_price($sale_price) . '</span> ';
        $html .= '<span class="text-sm text-gray-400 line-through">' . shop_format_price($regular_price) . '</span>';
    } else {
         /* Giá bình thường */
        $html .= '<span class="text-sm font-bold text-red-600 ">' . shop_format_price($regular_price) . '</span>';
    }
    
    return $html;
}

/**
 * === QUERY FUNCTIONS ===
 */

/**
 * Lấy danh sách sản phẩm
 */
function shop_get_products($args = array()) {
    $default_args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'meta_query'     => array(),
    );
    
    $args = wp_parse_args($args, $default_args);
    
    return new WP_Query($args);
}

/**
 * Lấy sản phẩm nổi bật
 */
function shop_get_featured_products( $limit = 8 ) {
    $ztteam_query = shop_get_products( array(
        'posts_per_page' => $limit,
        'meta_query'     => array(
            array(
                'key'   => '_featured',
                'value' => 'yes',
            ),
        ),
    ) );

    return $ztteam_query->posts;
}

/**
 * Lấy sản phẩm khuyến mãi
 */
function shop_get_sale_products( $limit = 8 ) {
    $ztteam_query = shop_get_products( array(
        'posts_per_page' => $limit,
        'meta_query'     => array(
            array(
                'key'     => '_sale_price',
                'value'   => 0,
                'compare' => '>',
                'type'    => 'NUMERIC',
            ),
        ),
    ) );

    return $ztteam_query->posts;
}
/**
 * === VIETNAM ADDRESS FUNCTIONS ===
 */

/**
 * Lấy danh sách tỉnh/thành phố
 */
function shop_get_provinces() {
    static $provinces = null;
    
    if ($provinces === null) {
        $provinces_file = get_template_directory() . '/shop/data/province.json';
        
        
        if (file_exists($provinces_file)) {
            $provinces_data = file_get_contents($provinces_file);
            

            
            $provinces_json = json_decode($provinces_data, true);

            
             /* Convert object structure to array */
            $provinces = array();
            foreach ($provinces_json as $code => $province) {
                $provinces[] = array(
                    'id' => $province['code'],
                    'name' => $province['name'],
                    'name_with_type' => $province['name_with_type'],
                    'type' => $province['type'],
                    'slug' => $province['slug']
                );
            }
        } else {
             /* Fallback data nếu file không tồn tại */
            $provinces = array(
                array('id' => '11', 'name' => 'Hà Nội', 'name_with_type' => 'Thành phố Hà Nội'),
                array('id' => '12', 'name' => 'Hồ Chí Minh', 'name_with_type' => 'Thành phố Hồ Chí Minh'),
                array('id' => '13', 'name' => 'Đà Nẵng', 'name_with_type' => 'Thành phố Đà Nẵng'),
            );
        }
    }
    
    return $provinces;
}

/**
 * Lấy danh sách phường/xã theo tỉnh
 */
function shop_get_wards_by_province($province_code) {
    static $wards_cache = array();
    
    if (!isset($wards_cache[$province_code])) {
        $wards_file = get_template_directory() . '/shop/data/ward.json';
        if (file_exists($wards_file)) {
            $wards_data = file_get_contents($wards_file);
            $all_wards_json = json_decode($wards_data, true);
            
             /* Convert object structure and filter by parent_code */
            $wards_cache[$province_code] = array();
            foreach ($all_wards_json as $code => $ward) {
                if ($ward['parent_code'] === $province_code) {
                    $wards_cache[$province_code][] = array(
                        'id' => $ward['code'],
                        'name' => $ward['name'],
                        'name_with_type' => $ward['name_with_type'],
                        'type' => $ward['type'],
                        'slug' => $ward['slug'],
                        'parent_code' => $ward['parent_code'],
                        'path' => $ward['path'],
                        'path_with_type' => $ward['path_with_type']
                    );
                }
            }
        } else {
            $wards_cache[$province_code] = array();
        }
    }
    
    return $wards_cache[$province_code];
}

/**
 * Lấy thông tin tỉnh theo code
 */
function shop_get_province_by_code($province_code) {
    $provinces_file = get_template_directory() . '/shop/data/province.json';
    if (file_exists($provinces_file)) {
        $provinces_data = file_get_contents($provinces_file);
        $provinces_json = json_decode($provinces_data, true);
        
        foreach ($provinces_json as $code => $province) {
            if ($province['code'] === $province_code) {
                return array(
                    'id' => $province['code'],
                    'name' => $province['name'],
                    'name_with_type' => $province['name_with_type'],
                    'type' => $province['type'],
                    'slug' => $province['slug']
                );
            }
        }
    }
    return null;
}

/**
 * Lấy thông tin phường/xã theo code
 */
function shop_get_ward_by_code($ward_code) {
    static $ward_cache = array();
    
    if (!isset($ward_cache[$ward_code])) {
        $wards_file = get_template_directory() . '/shop/data/ward.json';
        if (file_exists($wards_file)) {
            $wards_data = file_get_contents($wards_file);
            $all_wards_json = json_decode($wards_data, true);
            
            foreach ($all_wards_json as $code => $ward) {
                if ($ward['code'] === $ward_code) {
                    $ward_cache[$ward_code] = array(
                        'id' => $ward['code'],
                        'name' => $ward['name'],
                        'name_with_type' => $ward['name_with_type'],
                        'type' => $ward['type'],
                        'slug' => $ward['slug'],
                        'parent_code' => $ward['parent_code'],
                        'path' => $ward['path'],
                        'path_with_type' => $ward['path_with_type']
                    );
                    break;
                }
            }
        }
        
        if (!isset($ward_cache[$ward_code])) {
            $ward_cache[$ward_code] = null;
        }
    }
    
    return $ward_cache[$ward_code];
}

/**
 * Format địa chỉ đầy đủ
 */
function shop_format_full_address($address_data) {
    $parts = array();
    
     /* Địa chỉ chi tiết */
    if (!empty($address_data['address_1'])) {
        $parts[] = $address_data['address_1'];
    }
    
    if (!empty($address_data['address_2'])) {
        $parts[] = $address_data['address_2'];
    }
    
     /* Phường/xã */
    if (!empty($address_data['ward_code'])) {
        $ward = shop_get_ward_by_code($address_data['ward_code']);
        if ($ward) {
            $parts[] = $ward['name_with_type'];
        }
    }
    
     /* Tỉnh/thành phố */
    if (!empty($address_data['province_code'])) {
        $province = shop_get_province_by_code($address_data['province_code']);
        if ($province) {
            $parts[] = $province['name_with_type'];
        }
    }
    
    return implode(', ', array_filter($parts));
}

/**
 * Validate địa chỉ Việt Nam
 */
function shop_validate_vietnam_address($address_data) {
    $errors = array();
    
     /* Kiểm tra tỉnh/thành phố */
    if (empty($address_data['province_code'])) {
        $errors[] = 'Vui lòng chọn Tỉnh/Thành phố';
    } else {
        $province = shop_get_province_by_code($address_data['province_code']);
        if (!$province) {
            $errors[] = 'Tỉnh/Thành phố không hợp lệ';
        }
    }
    
     /* Kiểm tra phường/xã */
    if (empty($address_data['ward_code'])) {
        $errors[] = 'Vui lòng chọn Phường/Xã';
    } else {
        $ward = shop_get_ward_by_code($address_data['ward_code']);
        if (!$ward) {
            $errors[] = 'Phường/Xã không hợp lệ';
        } elseif ($ward['parent_code'] !== $address_data['province_code']) {
            $errors[] = 'Phường/Xã không thuộc Tỉnh/Thành phố đã chọn';
        }
    }
    
     /* Kiểm tra địa chỉ chi tiết */
    if (empty($address_data['address_1'])) {
        $errors[] = 'Vui lòng nhập địa chỉ chi tiết';
    }
    
    return $errors;
}

/**
 * Tính phí ship theo địa chỉ
 *
 * @param string $province_code Mã tỉnh/thành
 * @param string|null $ward_code Mã phường/xã
 * @param float $cart_total Tổng giỏ hàng để kiểm tra miễn phí ship
 * @return float
 */
function shop_calculate_shipping_fee($province_code, $ward_code = null, $cart_total = 0) {
    /** Kiểm tra shipping có được bật không */
    if (!shop_get_setting('shipping_enabled', 1)) {
        return 0;
    }

    $province = shop_get_province_by_code($province_code);
    if (!$province) {
        return 0;
    }

    /** Kiểm tra free shipping threshold */
    $free_threshold = shop_get_setting('free_shipping_threshold', 0);
    if ($free_threshold > 0 && $cart_total >= $free_threshold) {
        return 0;
    }

    /** Danh sách tỉnh miễn phí ship - có thể mở rộng sau */
    $free_shipping_provinces = [];

    if (in_array($province_code, $free_shipping_provinces)) {
        return 0;
    }

    /** Lấy phí ship mặc định từ settings */
    return shop_get_setting('default_shipping_fee', 50000);
}


function get_province_name($city_code) {
    $province = shop_get_province_by_code($city_code);
    return $province['name'] ?? 'Không rõ';
}
function get_ward_full_path($ward_code) {
    $ward = shop_get_ward_by_code($ward_code);
    return isset($ward['path_with_type']) ? $ward['path_with_type'] : null;
}
/**
 * Hiển thị order progress steps
 */
function shop_render_order_progress($current_page = 'cart') {
    $steps = array(
        'cart' => array(
            'title' => 'Cart',
            'url' => home_url('/cart/'),
            'index' => 0
        ),
        'checkout' => array(
            'title' => 'Checkout', 
            'url' => home_url('/checkout/'),
            'index' => 1
        ),
        'success' => array(
            'title' => 'Complete',
            'url' => '',
            'index' => 2
        )
    );
    
    $current_step = isset($steps[$current_page]) ? $steps[$current_page]['index'] : 0;
    $step_keys = array_keys($steps);
    ?>
    <div class="mt-4">
        <div class="flex items-center">
            <?php foreach ($steps as $key => $step): ?>
            <div class="flex items-center <?php echo $step['index'] < count($steps) - 1 ? 'flex-1' : ''; ?>">
                <div class="flex items-center justify-center w-8 h-8 rounded-full <?php echo $step['index'] <= $current_step ? 'bg-emerald-600 text-white' : 'bg-gray-200  text-gray-400 '; ?>">
                    <?php if ($step['index'] <= $current_step): ?>
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    <?php else: ?>
                    <span class="text-xs font-medium"><?php echo $step['index'] + 1; ?></span>
                    <?php endif; ?>
                </div>
                <?php if ($step['index'] < count($steps) - 1): ?>
                <div class="flex-1 h-0.5 mx-2 <?php echo $step['index'] < $current_step ? 'bg-emerald-600' : 'bg-gray-200 '; ?>"></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="flex items-center mt-2">
            <?php foreach ($steps as $key => $step): ?>
            <?php if ($step['index'] < $current_step || ($step['index'] == $current_step && $key !== 'success')): ?>
            <a href="<?php echo $step['url']; ?>" class="flex-1 text-xs capitalize text-emerald-600 hover:text-emerald-800 ">
                <?php echo $step['title']; ?>
            </a>
            <?php else: ?>
            <span class="<?php echo $step['index'] < count($steps) - 1 ? 'flex-1' : ''; ?> text-xs text-gray-500 capitalize "><?php echo $step['title']; ?></span>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}
/**
 * === PRODUCT VARIATIONS FUNCTIONS ===
 */

/**
 * Check if product is variable
 */
/**
 * Get product attributes - FIX THIS
 */
function shop_get_product_attributes($product_id) {
     /* Sửa lại: lấy đúng meta field */
    $attributes = rwmb_meta('product_attributes', '', $product_id);
    
     /* Debug */
    error_log('Product attributes for ID ' . $product_id . ': ' . print_r($attributes, true));
    
    return is_array($attributes) ? $attributes : array();
}

/**
 * Get variations by attribute type - FIX THIS
 */
function shop_get_attribute_variations($product_id, $attribute_type) {
     /* Sửa lại: lấy đúng meta field với rwmb_meta */
    $variations = rwmb_meta($attribute_type . '_variations', '', $product_id);
    
     /* Debug */
    error_log($attribute_type . ' variations for ID ' . $product_id . ': ' . print_r($variations, true));
    
    return is_array($variations) ? $variations : array();
}

/**
 * Check if product is variable - FIX THIS
 */
function shop_is_variable_product($product_id) {
     /* Sửa lại: lấy đúng meta field */
    $product_type = rwmb_meta('product_type', '', $product_id);
    
     /* Debug */
    error_log('Product type for ID ' . $product_id . ': ' . $product_type);
    
    return $product_type === 'variable';
}


/**
 * Calculate variation price
 */
function shop_get_variation_price($product_id, $base_price, $attribute_type, $variation_index) {
    $variations = shop_get_attribute_variations($product_id, $attribute_type);
    
    if (isset($variations[$variation_index])) {
        $adjustment = floatval($variations[$variation_index][$attribute_type . '_price_adjustment'] ?? 0);
        return $base_price + $adjustment;
    }
    
    return $base_price;
}

/**
 * Get product price range for variable products
 * Dùng giá tuyệt đối, không cộng thêm
 */
function shop_get_variable_price_range($product_id) {
    if (!shop_is_variable_product($product_id)) {
        return shop_format_price(shop_get_product_price($product_id));
    }
    
    $base_price = shop_get_product_price($product_id);
    $all_variations = shop_get_all_variations($product_id);
    $prices = array();
    
     /* Thu thập tất cả giá từ variations */
    foreach ($all_variations as $attribute_type => $variations) {
        foreach ($variations as $variation) {
            $price_field = $attribute_type . '_price_adjustment';
            if (!empty($variation[$price_field])) {
                 /* Dùng giá trong variation làm giá tuyệt đối */
                $prices[] = floatval($variation[$price_field]);
            }
        }
    }
    
     /* Nếu không có variation prices, dùng base price */
    if (empty($prices)) {
        return shop_format_price($base_price);
    }
    
     /* Thêm base price vào nếu cần */
    $prices[] = $base_price;
    
     /* Lấy min và max */
    $min_price = min($prices);
    $max_price = max($prices);
    
    if ($min_price === $max_price) {
        return shop_format_price($min_price);
    }
    
    return shop_format_price($min_price) . ' - ' . shop_format_price($max_price);
}

/**
 * Get all product variations - FIX
 */
function shop_get_all_variations($product_id) {
    $attributes = rwmb_meta('product_attributes', '', $product_id);
    
    if (empty($attributes) || !is_array($attributes)) {
        return array();
    }
    
    $all_variations = array();
    
    foreach ($attributes as $attribute) {
        $variations = rwmb_meta($attribute . '_variations', '', $product_id);
        if (!empty($variations) && is_array($variations)) {
            $all_variations[$attribute] = $variations;
        }
    }
    
    return $all_variations;
}

/**
 * Generate variation SKU
 */
function shop_generate_variation_sku($product_id, $selected_variations) {
    $base_sku = shop_get_product_sku($product_id);
    
     /* Nếu không có variations, return base SKU */
    if (empty($selected_variations) || !is_array($selected_variations)) {
        return $base_sku;
    }
    
    $suffixes = array();
    
    foreach ($selected_variations as $attribute_type => $variation_data) {
         /* Check if variation_data is array with index */
        if (!is_array($variation_data) || !isset($variation_data['index'])) {
            continue;
        }
        
        $variations = shop_get_attribute_variations($product_id, $attribute_type);
        $variation_index = $variation_data['index'];
        
        if (isset($variations[$variation_index])) {
            $suffix = $variations[$variation_index][$attribute_type . '_sku_suffix'] ?? '';
            if (!empty($suffix)) {
                $suffixes[] = $suffix;
            }
        }
    }
    
    return $base_sku . implode('', $suffixes);
}
/**
 * Get variation stock with fallback to product stock
 */
function shop_get_variation_stock($product_id, $selected_variations = array()) {
     /* Nếu không có variations, dùng stock chung */
    if (empty($selected_variations) || !is_array($selected_variations)) {
        return shop_get_stock_quantity($product_id);
    }
    
     /* Check if managing stock per variation */
    $use_variation_stock = get_post_meta($product_id, '_manage_variation_stock', true) === 'yes';
    
    if (!$use_variation_stock) {
         /* Dùng stock chung của product */
        return shop_get_stock_quantity($product_id);
    }
    
     /* Tính stock theo variations (lấy min của các variation được chọn) */
    $min_stock = PHP_INT_MAX;
    foreach ($selected_variations as $attribute => $data) {
         /* Check if data is array with index */
        if (!is_array($data) || !isset($data['index'])) {
            continue;
        }
        
        $variations = shop_get_attribute_variations($product_id, $attribute);
        $variation_index = $data['index'];
        
        if (isset($variations[$variation_index])) {
            $stock = intval($variations[$variation_index][$attribute . '_stock'] ?? 0);
            $min_stock = min($min_stock, $stock);
        }
    }
    
    return $min_stock === PHP_INT_MAX ? shop_get_stock_quantity($product_id) : $min_stock;
}
/**
 * Calculate variation price with all adjustments
 */
function shop_calculate_variation_price($product_id, $selected_variations = array()) {
    $base_price = shop_get_product_price($product_id);
    
     /* Nếu không có variations, return base price */
    if (empty($selected_variations) || !is_array($selected_variations)) {
        return $base_price;
    }
    
    $total_adjustment = 0;
    
    foreach ($selected_variations as $attribute => $data) {
         /* Check if data is array with index */
        if (!is_array($data) || !isset($data['index'])) {
            continue;
        }
        
        $variations = shop_get_attribute_variations($product_id, $attribute);
        $variation_index = $data['index'];
        
        if (isset($variations[$variation_index])) {
            $adjustment = floatval($variations[$variation_index][$attribute . '_price_adjustment'] ?? 0);
            $total_adjustment += $adjustment;
        }
    }
    
    return $base_price + $total_adjustment;
}

/**
 * Load archive-product.php cho taxonomy ztteam_product_brand
 */
function ztteam_brand_taxonomy_template( $template ) {
    if ( is_tax( 'ztteam_product_brand' ) ) {
        $ztteam_custom = locate_template( 'shop/templates/archive-product.php' );
        if ( $ztteam_custom ) {
            return $ztteam_custom;
        }
    }
    return $template;
}
add_filter( 'template_include', 'ztteam_brand_taxonomy_template' );

/**
 * Lấy khoảng giá min/max của tất cả sản phẩm
 * 
 * @return array ['min' => int, 'max' => int]
 */
function ztteam_get_price_range() {
    $ztteam_cached = get_transient('ztteam_price_range');

    if ($ztteam_cached !== false) {
        return $ztteam_cached;
    }

    global $wpdb;

    $ztteam_result = $wpdb->get_row("
        SELECT MIN(CAST(meta_value AS UNSIGNED)) as min_price,
               MAX(CAST(meta_value AS UNSIGNED)) as max_price
        FROM {$wpdb->postmeta} pm
        INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
        WHERE pm.meta_key = '_price'
        AND p.post_type = 'product'
        AND p.post_status = 'publish'
        AND pm.meta_value > 0
    ");

    $ztteam_range = array(
        'min' => $ztteam_result ? intval($ztteam_result->min_price) : 0,
        'max' => $ztteam_result ? intval($ztteam_result->max_price) : 50000000,
    );

    /** Cache 1 giờ */
    set_transient('ztteam_price_range', $ztteam_range, HOUR_IN_SECONDS);

    return $ztteam_range;
}

/** Clear price range cache khi save product */
add_action('save_post_product', 'ztteam_clear_price_range_cache');

function ztteam_clear_price_range_cache() {
    delete_transient('ztteam_price_range');
}

/* Khởi tạo class */
new ShopFunctions();