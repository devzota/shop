<?php
/**
 * Shop Post Types and Taxonomies
 * Sử dụng Meta Box plugin cho custom fields
 */

 /* Bảo mật */
if (!defined('ABSPATH')) {
    exit;
}

class ShopPostTypes {
    
    /**
 * Đăng ký custom post type Product - theo chuẩn WooCommerce
 */
public function register_post_types() {
    $labels = array(
        'name'                  => 'Products',
        'singular_name'         => 'Product',
        'menu_name'             => 'Products',
        'name_admin_bar'        => 'Product',
        'archives'              => 'Product Archives',
        'attributes'            => 'Product Attributes',
        'parent_item_colon'     => 'Parent Product:',
        'all_items'             => 'All Products',
        'add_new_item'          => 'Add New Product',
        'add_new'               => 'Add New',
        'new_item'              => 'New Product',
        'edit_item'             => 'Edit Product',
        'update_item'           => 'Update Product',
        'view_item'             => 'View Product',
        'view_items'            => 'View Products',
        'search_items'          => 'Search Product',
        'not_found'             => 'Not found',
        'not_found_in_trash'    => 'Not found in Trash',
    );
    
    $args = array(
        'label'                 => 'Product',
        'labels'                => $labels,
        'supports'              => array('title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'page-attributes'),
        'taxonomies'            => array(),  /* Không khai báo ở đây, sẽ register riêng */
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 56,  /* Giống WooCommerce */
        'menu_icon'             => 'dashicons-cart',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'show_in_rest'     => true,
        'has_archive'           => 'product-all',  /* Giống WooCommerce */
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'product',
        'capabilities'          => array(
            'edit_post'              => 'edit_product',
            'read_post'              => 'read_product',
            'delete_post'            => 'delete_product',
            'edit_posts'             => 'edit_products',
            'edit_others_posts'      => 'edit_others_products',
            'publish_posts'          => 'publish_products',
            'read_private_posts'     => 'read_private_products',
            'delete_posts'           => 'delete_products',
            'delete_private_posts'   => 'delete_private_products',
            'delete_published_posts' => 'delete_published_products',
            'delete_others_posts'    => 'delete_others_products',
            'edit_private_posts'     => 'edit_private_products',
            'edit_published_posts'   => 'edit_published_products',
        ),
        'rewrite'               => array(
            'slug'       => 'product',
            'with_front' => false,
            'feeds'      => true,
        ),
    );
    
    register_post_type('product', $args);
    
     /* Thêm capabilities cho admin */
    $admin_role = get_role('administrator');
    if ($admin_role) {
        $admin_role->add_cap('edit_product');
        $admin_role->add_cap('read_product');
        $admin_role->add_cap('delete_product');
        $admin_role->add_cap('edit_products');
        $admin_role->add_cap('edit_others_products');
        $admin_role->add_cap('publish_products');
        $admin_role->add_cap('read_private_products');
        $admin_role->add_cap('delete_products');
        $admin_role->add_cap('delete_private_products');
        $admin_role->add_cap('delete_published_products');
        $admin_role->add_cap('delete_others_products');
        $admin_role->add_cap('edit_private_products');
        $admin_role->add_cap('edit_published_products');
    }
}

/**
 * Đăng ký taxonomies theo chuẩn WooCommerce
 */
public function register_taxonomies() {
     /* Product Category - giống WooCommerce */
    $category_labels = array(
        'name'                       => 'Product categories',
        'singular_name'              => 'Product category',
        'menu_name'                  => 'Categories',
        'all_items'                  => 'All categories',
        'parent_item'                => 'Parent category',
        'parent_item_colon'          => 'Parent category:',
        'new_item_name'              => 'New category name',
        'add_new_item'               => 'Add new category',
        'edit_item'                  => 'Edit category',
        'update_item'                => 'Update category',
        'view_item'                  => 'View category',
        'separate_items_with_commas' => 'Separate categories with commas',
        'add_or_remove_items'        => 'Add or remove categories',
        'choose_from_most_used'      => 'Choose from the most used',
        'popular_items'              => 'Popular categories',
        'search_items'               => 'Search categories',
        'not_found'                  => 'Not Found',
    );
    
    $category_args = array(
        'labels'                     => $category_labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => true,
        'query_var'                  => true,
        'capabilities'               => array(
            'manage_terms' => 'manage_product_terms',
            'edit_terms'   => 'edit_product_terms',
            'delete_terms' => 'delete_product_terms',
            'assign_terms' => 'assign_product_terms',
        ),
        'rewrite'                    => array(
            'slug'         => 'product-category',
            'with_front'   => false,
            'hierarchical' => true,
        ),
    );
    
    register_taxonomy('product_cat', array('product'), $category_args);
    
     /* Product Tag - giống WooCommerce   */
    $tag_labels = array(
        'name'                       => 'Product tags',
        'singular_name'              => 'Product tag',
        'menu_name'                  => 'Tags',
        'all_items'                  => 'All tags',
        'new_item_name'              => 'New tag name',
        'add_new_item'               => 'Add new tag',
        'edit_item'                  => 'Edit tag',
        'update_item'                => 'Update tag',
        'view_item'                  => 'View tag',
        'separate_items_with_commas' => 'Separate tags with commas',
        'add_or_remove_items'        => 'Add or remove tags',
        'choose_from_most_used'      => 'Choose from the most used',
        'popular_items'              => 'Popular tags',
        'search_items'               => 'Search tags',
        'not_found'                  => 'Not Found',
    );
    
    $tag_args = array(
        'labels'                     => $tag_labels,
        'hierarchical'               => false,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => true,
        'query_var'                  => true,
        'capabilities'               => array(
            'manage_terms' => 'manage_product_terms',
            'edit_terms'   => 'edit_product_terms',
            'delete_terms' => 'delete_product_terms',
            'assign_terms' => 'assign_product_terms',
        ),
        'rewrite'                    => array(
            'slug'       => 'product-tag',
            'with_front' => false,
        ),
    );
    
    register_taxonomy('product_tag', array('product'), $tag_args);
    
     /* Thêm capabilities cho admin */
    $admin_role = get_role('administrator');
    if ($admin_role) {
        $admin_role->add_cap('manage_product_terms');
        $admin_role->add_cap('edit_product_terms');
        $admin_role->add_cap('delete_product_terms');
        $admin_role->add_cap('assign_product_terms');
    }
}
    
    /**
 * Đăng ký Meta Boxes theo cấu trúc WooCommerce
 */
public function register_meta_boxes($meta_boxes) {
    /** Kiểm tra Meta Box plugin có active không */
    if (!class_exists('RWMB_Field')) {
        return $meta_boxes;
    }
    
    /** Product Data - theo cấu trúc WooCommerce */
    $meta_boxes[] = array(
        'title'      => 'Thông Tin Sản Phẩm',
        'post_types' => 'product',
        'context'    => 'normal',
        'priority'   => 'high',
        'fields'     => array(
            /** _sku */
            array(
                'id'   => '_sku',
                'name' => 'SKU',
                'type' => 'text',
                'desc' => 'Mã SKU sản phẩm (Đơn vị lưu kho)',
            ),
            /** _regular_price */
            array(
                'id'   => '_regular_price',
                'name' => 'Giá Gốc',
                'type' => 'number',
                'desc' => 'Giá gốc của sản phẩm',
                'min'  => 0,
                'step' => 0.01,
            ),
            /** _sale_price */
            array(
                'id'   => '_sale_price',
                'name' => 'Giá Khuyến Mãi',
                'type' => 'number',
                'desc' => 'Giá khuyến mãi của sản phẩm (không bắt buộc)',
                'min'  => 0,
                'step' => 0.01,
            ),
            /** _price (computed field) */
            array(
                'id'       => '_price',
                'name'     => 'Giá Hiện Tại',
                'type'     => 'number',
                'desc'     => 'Giá đang áp dụng (tự động tính toán)',
                'readonly' => true,
            ),
            /** _stock_status */
            array(
                'id'      => '_stock_status',
                'name'    => 'Trạng Thái Kho',
                'type'    => 'select',
                'options' => array(
                    'instock'     => 'Còn Hàng',
                    'outofstock'  => 'Hết Hàng',
                    'onbackorder' => 'Đặt Trước',
                ),
                'std' => 'instock',
            ),
            /** _stock */
            array(
                'id'   => '_stock',
                'name' => 'Số Lượng Tồn Kho',
                'type' => 'number',
                'desc' => 'Số lượng sản phẩm hiện có trong kho',
                'min'  => 0,
            ),
            /** _manage_stock */
            array(
                'id'      => '_manage_stock',
                'name'    => 'Quản Lý Kho',
                'type'    => 'select',
                'options' => array(
                    'no'  => 'Không',
                    'yes' => 'Có',
                ),
                'std' => 'no',
            ),
            /** _weight */
            array(
                'id'   => '_weight',
                'name' => 'Khối Lượng (kg)',
                'type' => 'number',
                'desc' => 'Khối lượng sản phẩm tính bằng kilogram',
                'min'  => 0,
                'step' => 0.01,
            ),
            /** _length */
            array(
                'id'   => '_length',
                'name' => 'Chiều Dài (cm)',
                'type' => 'number',
                'min'  => 0,
                'step' => 0.1,
            ),
            /** _width */
            array(
                'id'   => '_width',
                'name' => 'Chiều Rộng (cm)',
                'type' => 'number',
                'min'  => 0,
                'step' => 0.1,
            ),
            /** _height */
            array(
                'id'   => '_height',
                'name' => 'Chiều Cao (cm)',
                'type' => 'number',
                'min'  => 0,
                'step' => 0.1,
            ),
        ),
    );
    
    /** Product Gallery - theo WooCommerce */
    $meta_boxes[] = array(
        'title'      => 'Thư Viện Ảnh Sản Phẩm',
        'post_types' => 'product',
        'context'    => 'side',
        'priority'   => 'low',
        'fields'     => array(
            /** _product_image_gallery */
            array(
                'id'               => '_product_image_gallery',
                'name'             => 'Thư Viện Ảnh',
                'type'             => 'image_advanced',
                'desc'             => 'Tải lên ảnh thư viện cho sản phẩm',
                'max_file_uploads' => 20,
            ),
        ),
    );
    
    /** Product Attributes - WooCommerce style */
    $meta_boxes[] = array(
        'title'      => 'Thuộc Tính Sản Phẩm',
        'post_types' => 'product',
        'context'    => 'normal',
        'priority'   => 'default',
        'fields'     => array(
            /** _featured */
            array(
                'id'      => '_featured',
                'name'    => 'Sản Phẩm Nổi Bật',
                'type'    => 'select',
                'options' => array(
                    'no'  => 'Không',
                    'yes' => 'Có',
                ),
                'std' => 'no',
            ),
            /** _visibility */
            array(
                'id'      => '_visibility',
                'name'    => 'Hiển Thị Danh Mục',
                'type'    => 'select',
                'options' => array(
                    'visible' => 'Cửa hàng và kết quả tìm kiếm',
                    'catalog' => 'Chỉ trong cửa hàng',
                    'search'  => 'Chỉ trong kết quả tìm kiếm',
                    'hidden'  => 'Ẩn',
                ),
                'std' => 'visible',
            ),
            /** _virtual */
            array(
                'id'      => '_virtual',
                'name'    => 'Sản Phẩm Ảo',
                'type'    => 'select',
                'options' => array(
                    'no'  => 'Không',
                    'yes' => 'Có',
                ),
                'std'  => 'no',
                'desc' => 'Sản phẩm ảo là sản phẩm vô hình và không cần vận chuyển.',
            ),
            /** _downloadable */
            array(
                'id'      => '_downloadable',
                'name'    => 'Sản Phẩm Tải Xuống',
                'type'    => 'select',
                'options' => array(
                    'no'  => 'Không',
                    'yes' => 'Có',
                ),
                'std'  => 'no',
                'desc' => 'Sản phẩm tải xuống cho phép truy cập file sau khi mua hàng.',
            ),
        ),
    );

    /** Product Attributes & Variations - Dynamic system */
    $meta_boxes[] = array(
        'title'      => 'Thuộc Tính & Biến Thể Sản Phẩm',
        'post_types' => 'product',
        'context'    => 'normal',
        'priority'   => 'default',
        'fields'     => array(
            
            /** Product Type */
            array(
                'id'      => 'product_type',
                'name'    => 'Loại Sản Phẩm',
                'type'    => 'select',
                'options' => array(
                    'simple'   => 'Sản Phẩm Đơn Giản',
                    'variable' => 'Sản Phẩm Có Biến Thể',
                ),
                'std'  => 'simple',
                'desc' => 'Chọn loại sản phẩm. Sản phẩm có biến thể cho phép tạo nhiều phiên bản khác nhau.',
            ),
            
            /** Available Attributes (chỉ hiện khi variable) */
            array(
                'id'      => 'product_attributes',
                'name'    => 'Thuộc Tính Có Sẵn',
                'type'    => 'checkbox_list',
                'options' => array(
                    'color'    => 'Biến Thể Màu Sắc',
                    'size'     => 'Biến Thể Kích Thước',
                    'material' => 'Biến Thể Chất Liệu',
                    'storage'  => 'Dung Lượng Lưu Trữ',
                    'ram'      => 'Bộ Nhớ RAM',
                ),
                'visible' => array('product_type', '=', 'variable'),
                'desc'    => 'Chọn các thuộc tính mà sản phẩm này có. Mỗi thuộc tính được chọn sẽ hiển thị tùy chọn biến thể bên dưới.',
            ),
            
            /** === COLOR VARIATIONS === */
            array(
                'id'         => 'color_variations',
                'name'       => 'Biến Thể Màu Sắc',
                'type'       => 'group',
                'clone'      => true,
                'sort_clone' => true,
                'visible'    => array(
                    array('product_type', '=', 'variable'),
                    array('product_attributes', 'contains', 'color'),
                ),
                'desc'   => 'Thêm các tùy chọn màu sắc cho sản phẩm này',
                'fields' => array(
                    array(
                        'id'          => 'color_name',
                        'name'        => 'Tên Màu',
                        'type'        => 'text',
                        'placeholder' => 'VD: Đỏ, Xanh, Đen',
                        'required'    => true,
                    ),
                    array(
                        'id'   => 'color_value',
                        'name' => 'Mã Màu',
                        'type' => 'color',
                        'desc' => 'Chọn màu sắc thực tế',
                    ),
                    array(
                        'id'               => 'color_image',
                        'name'             => 'Ảnh Sản Phẩm Theo Màu',
                        'type'             => 'image_advanced',
                        'max_file_uploads' => 1,
                        'desc'             => 'Tải lên ảnh sản phẩm theo màu sắc này',
                    ),
                    array(
                        'id'   => 'color_price_adjustment',
                        'name' => 'Điều Chỉnh Giá',
                        'type' => 'number',
                        'step' => 0.01,
                        'desc' => 'Chi phí phụ thêm cho màu này (để 0 nếu giá không đổi)',
                    ),
                    array(
                        'id'          => 'color_sku_suffix',
                        'name'        => 'Hậu Tố SKU',
                        'type'        => 'text',
                        'placeholder' => 'VD: -RED, -BLU',
                        'desc'        => 'Sẽ được thêm vào SKU chính của sản phẩm',
                    ),
                    array(
                        'id'   => 'color_stock',
                        'name' => 'Tồn Kho Theo Màu',
                        'type' => 'number',
                        'min'  => 0,
                        'std'  => 0,
                    ),
                ),
            ),
            
            /** === SIZE VARIATIONS === */
            array(
                'id'         => 'size_variations',
                'name'       => 'Biến Thể Kích Thước',
                'type'       => 'group',
                'clone'      => true,
                'sort_clone' => true,
                'visible'    => array(
                    array('product_type', '=', 'variable'),
                    array('product_attributes', 'contains', 'size'),
                ),
                'desc'   => 'Thêm các tùy chọn kích thước cho sản phẩm này',
                'fields' => array(
                    array(
                        'id'          => 'size_name',
                        'name'        => 'Tên Kích Thước',
                        'type'        => 'text',
                        'placeholder' => 'VD: S, M, L, XL',
                        'required'    => true,
                    ),
                    array(
                        'id'          => 'size_label',
                        'name'        => 'Nhãn Hiển Thị Kích Thước',
                        'type'        => 'text',
                        'placeholder' => 'VD: Nhỏ, Vừa, Lớn',
                        'desc'        => 'Cách kích thước hiển thị với khách hàng',
                    ),
                    array(
                        'id'          => 'size_measurements',
                        'name'        => 'Số Đo Kích Thước',
                        'type'        => 'textarea',
                        'rows'        => 3,
                        'placeholder' => 'VD: Vòng ngực: 90cm, Chiều dài: 70cm',
                        'desc'        => 'Số đo chi tiết cho kích thước này',
                    ),
                    array(
                        'id'   => 'size_price_adjustment',
                        'name' => 'Điều Chỉnh Giá',
                        'type' => 'number',
                        'step' => 0.01,
                        'desc' => 'Chi phí phụ thêm cho kích thước này (để 0 nếu giá không đổi)',
                    ),
                    array(
                        'id'          => 'size_sku_suffix',
                        'name'        => 'Hậu Tố SKU',
                        'type'        => 'text',
                        'placeholder' => 'VD: -S, -M, -L',
                    ),
                    array(
                        'id'   => 'size_stock',
                        'name' => 'Tồn Kho Theo Kích Thước',
                        'type' => 'number',
                        'min'  => 0,
                        'std'  => 0,
                    ),
                ),
            ),
            
            /** === STORAGE VARIATIONS === */
            array(
                'id'         => 'storage_variations',
                'name'       => 'Biến Thể Dung Lượng',
                'type'       => 'group',
                'clone'      => true,
                'sort_clone' => true,
                'visible'    => array(
                    array('product_type', '=', 'variable'),
                    array('product_attributes', 'contains', 'storage'),
                ),
                'desc'   => 'Thêm các tùy chọn dung lượng lưu trữ',
                'fields' => array(
                    array(
                        'id'          => 'storage_name',
                        'name'        => 'Dung Lượng Lưu Trữ',
                        'type'        => 'text',
                        'placeholder' => 'VD: 128GB, 256GB, 512GB, 1TB',
                        'required'    => true,
                    ),
                    array(
                        'id'   => 'storage_description',
                        'name' => 'Mô Tả Dung Lượng',
                        'type' => 'textarea',
                        'rows' => 2,
                        'desc' => 'Thông tin bổ sung về tùy chọn dung lượng này',
                    ),
                    array(
                        'id'   => 'storage_price_adjustment',
                        'name' => 'Điều Chỉnh Giá',
                        'type' => 'number',
                        'step' => 0.01,
                        'desc' => 'Chi phí phụ thêm cho dung lượng này',
                    ),
                    array(
                        'id'          => 'storage_sku_suffix',
                        'name'        => 'Hậu Tố SKU',
                        'type'        => 'text',
                        'placeholder' => 'VD: -128GB, -256GB',
                    ),
                    array(
                        'id'   => 'storage_stock',
                        'name' => 'Tồn Kho Theo Dung Lượng',
                        'type' => 'number',
                        'min'  => 0,
                        'std'  => 0,
                    ),
                ),
            ),
            
            /** === MATERIAL VARIATIONS === */
            array(
                'id'         => 'material_variations',
                'name'       => 'Biến Thể Chất Liệu',
                'type'       => 'group',
                'clone'      => true,
                'sort_clone' => true,
                'visible'    => array(
                    array('product_type', '=', 'variable'),
                    array('product_attributes', 'contains', 'material'),
                ),
                'desc'   => 'Thêm các tùy chọn chất liệu khác nhau',
                'fields' => array(
                    array(
                        'id'          => 'material_name',
                        'name'        => 'Tên Chất Liệu',
                        'type'        => 'text',
                        'placeholder' => 'VD: Cotton, Polyester, Lụa, Da',
                        'required'    => true,
                    ),
                    array(
                        'id'   => 'material_description',
                        'name' => 'Mô Tả Chất Liệu',
                        'type' => 'textarea',
                        'rows' => 3,
                        'desc' => 'Mô tả đặc tính chất liệu, hướng dẫn bảo quản, v.v.',
                    ),
                    array(
                        'id'               => 'material_image',
                        'name'             => 'Ảnh Kết Cấu Chất Liệu',
                        'type'             => 'image_advanced',
                        'max_file_uploads' => 1,
                        'desc'             => 'Hiển thị kết cấu hoặc ảnh cận cảnh chất liệu',
                    ),
                    array(
                        'id'   => 'material_price_adjustment',
                        'name' => 'Điều Chỉnh Giá',
                        'type' => 'number',
                        'step' => 0.01,
                        'desc' => 'Chi phí phụ thêm cho chất liệu này',
                    ),
                    array(
                        'id'          => 'material_sku_suffix',
                        'name'        => 'Hậu Tố SKU',
                        'type'        => 'text',
                        'placeholder' => 'VD: -COT, -POL, -SIL',
                    ),
                    array(
                        'id'   => 'material_stock',
                        'name' => 'Tồn Kho Theo Chất Liệu',
                        'type' => 'number',
                        'min'  => 0,
                        'std'  => 0,
                    ),
                ),
            ),
            
        ),
    );

    return $meta_boxes;
}


/**
 * Auto-calculate _price field khi save post
 */
public function __construct() {
    add_action('init', array($this, 'register_post_types'));
    add_action('init', array($this, 'register_taxonomies'));
    add_filter('rwmb_meta_boxes', array($this, 'register_meta_boxes'));
    add_action('save_post', array($this, 'calculate_active_price'));
}

/**
 * Tính toán _price dựa trên _regular_price và _sale_price
 */
public function calculate_active_price($post_id) {
    if (get_post_type($post_id) !== 'product') {
        return;
    }
    
    $regular_price = get_post_meta($post_id, '_regular_price', true);
    $sale_price = get_post_meta($post_id, '_sale_price', true);
    
     /* _price = _sale_price nếu có, nếu không thì = _regular_price */
    $active_price = !empty($sale_price) ? $sale_price : $regular_price;
    
    update_post_meta($post_id, '_price', $active_price);
}
}
new ShopPostTypes();

/**
 * ZTTeam Product Admin Filters
 * Thêm bộ lọc danh mục và thương hiệu vào trang danh sách product
 */

if (!function_exists('ztteam_add_product_filters')) {
    /**
     * Thêm dropdown filter danh mục và thương hiệu
     *
     * @param string $post_type
     */
    function ztteam_add_product_filters($post_type) {
        if ($post_type !== 'product') {
            return;
        }

        /** Filter theo danh mục */
        $ztteam_selected_cat = isset($_GET['product_cat']) ? sanitize_text_field($_GET['product_cat']) : '';

        $ztteam_categories = get_terms(array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ));

        if (!empty($ztteam_categories) && !is_wp_error($ztteam_categories)) {
            echo '<select name="product_cat" id="filter-by-product-cat">';
            echo '<option value="">' . esc_html__('Tất cả danh mục', 'wpshoppc') . '</option>';

            foreach ($ztteam_categories as $ztteam_cat) {
                printf(
                    '<option value="%s" %s>%s</option>',
                    esc_attr($ztteam_cat->slug),
                    selected($ztteam_selected_cat, $ztteam_cat->slug, false),
                    esc_html($ztteam_cat->name)
                );
            }

            echo '</select>';
        }

        /** Filter theo thương hiệu */
        $ztteam_selected_brand = isset($_GET['ztteam_product_brand']) ? sanitize_text_field($_GET['ztteam_product_brand']) : '';

        $ztteam_brands = get_terms(array(
            'taxonomy'   => 'ztteam_product_brand',
            'hide_empty' => false,
            'orderby'    => 'name',
            'order'      => 'ASC',
        ));

        if (!empty($ztteam_brands) && !is_wp_error($ztteam_brands)) {
            echo '<select name="ztteam_product_brand" id="filter-by-product-brand">';
            echo '<option value="">' . esc_html__('Tất cả thương hiệu', 'wpshoppc') . '</option>';

            foreach ($ztteam_brands as $ztteam_brand) {
                printf(
                    '<option value="%s" %s>%s</option>',
                    esc_attr($ztteam_brand->slug),
                    selected($ztteam_selected_brand, $ztteam_brand->slug, false),
                    esc_html($ztteam_brand->name)
                );
            }

            echo '</select>';
        }
    }
}
add_action('restrict_manage_posts', 'ztteam_add_product_filters');

if (!function_exists('ztteam_filter_products_by_taxonomy')) {
    /**
     * Xử lý query khi filter theo danh mục và thương hiệu
     *
     * @param WP_Query $query
     */
    function ztteam_filter_products_by_taxonomy($query) {
        global $pagenow;

        if (
            !is_admin() ||
            $pagenow !== 'edit.php' ||
            !isset($_GET['post_type']) ||
            $_GET['post_type'] !== 'product' ||
            !$query->is_main_query()
        ) {
            return;
        }

        $ztteam_tax_query = array();

        /** Lọc theo danh mục */
        if (!empty($_GET['product_cat'])) {
            $ztteam_tax_query[] = array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => sanitize_text_field($_GET['product_cat']),
            );
        }

        /** Lọc theo thương hiệu */
        if (!empty($_GET['ztteam_product_brand'])) {
            $ztteam_tax_query[] = array(
                'taxonomy' => 'ztteam_product_brand',
                'field'    => 'slug',
                'terms'    => sanitize_text_field($_GET['ztteam_product_brand']),
            );
        }

        if (!empty($ztteam_tax_query)) {
            $ztteam_tax_query['relation'] = 'AND';
            $query->set('tax_query', $ztteam_tax_query);
        }
    }
}
add_action('parse_query', 'ztteam_filter_products_by_taxonomy');


if (!function_exists('ztteam_add_product_price_column')) {
    /**
     * Thêm cột giá vào danh sách product trong WP Admin
     *
     * @param array $columns
     * @return array
     */
    function ztteam_add_product_price_column($columns) {
        $ztteam_new_columns = array();

        foreach ($columns as $ztteam_key => $ztteam_value) {
            $ztteam_new_columns[$ztteam_key] = $ztteam_value;

            /** Thêm cột giá sau cột title */
            if ($ztteam_key === 'title') {
                $ztteam_new_columns['ztteam_price'] = __('Giá', 'wpshoppc');
            }
        }

        return $ztteam_new_columns;
    }
}
add_filter('manage_product_posts_columns', 'ztteam_add_product_price_column');

if (!function_exists('ztteam_render_product_price_column')) {
    /**
     * Hiển thị giá trong cột product list
     *
     * @param string $column
     * @param int $post_id
     */
    function ztteam_render_product_price_column($column, $post_id) {
        if ($column !== 'ztteam_price') {
            return;
        }

        $ztteam_regular_price = shop_get_regular_price($post_id);
        $ztteam_sale_price    = shop_get_sale_price($post_id);
        $ztteam_has_sale = !empty($ztteam_sale_price) && $ztteam_sale_price > 0;

        if (empty($ztteam_regular_price)) {
            echo '<span class="na">&mdash;</span>';
            return;
        }

        if ($ztteam_has_sale) {
            /** Tính % giảm giá */
            $ztteam_discount = round((($ztteam_regular_price - $ztteam_sale_price) / $ztteam_regular_price) * 100);

            echo '<del class="sale">' . esc_html(shop_format_price($ztteam_regular_price)) . '</del>';
            echo '<br>';
            echo '<ins>' . esc_html(shop_format_price($ztteam_sale_price)) . '</ins>';
            echo '<br>';
            echo '<span class="post-state">' . esc_html("-{$ztteam_discount}%") . '</span>';
        } else {
            echo '<span>' . esc_html(shop_format_price($ztteam_regular_price)) . '</span>';
        }
    }
}
add_action('manage_product_posts_custom_column', 'ztteam_render_product_price_column', 10, 2);

if (!function_exists('ztteam_product_price_column_sortable')) {
    /**
     * Cho phép sort theo giá
     *
     * @param array $columns
     * @return array
     */
    function ztteam_product_price_column_sortable($columns) {
        $columns['ztteam_price'] = 'price';
        return $columns;
    }
}
add_filter('manage_edit-product_sortable_columns', 'ztteam_product_price_column_sortable');

if (!function_exists('ztteam_product_price_orderby')) {
    /**
     * Xử lý sort theo giá
     *
     * @param WP_Query $query
     */
    function ztteam_product_price_orderby($query) {
        if (!is_admin() || !$query->is_main_query()) {
            return;
        }

        if ($query->get('orderby') === 'price') {
            $query->set('meta_key', '_price');
            $query->set('orderby', 'meta_value_num');
        }
    }
}
add_action('pre_get_posts', 'ztteam_product_price_orderby');

if (!function_exists('ztteam_add_featured_column')) {
    /**
     * Thêm cột nổi bật vào danh sách product trong WP Admin
     *
     * @param array $columns
     * @return array
     */
    function ztteam_add_featured_column($columns) {
        $ztteam_new_columns = array();

        foreach ($columns as $ztteam_key => $ztteam_value) {
            /** Thêm cột nổi bật sau cột title */
            if ($ztteam_key === 'title') {
                $ztteam_new_columns[$ztteam_key] = $ztteam_value;
                $ztteam_new_columns['ztteam_featured'] = '<span class="dashicons dashicons-star-filled" title="Nổi bật"></span>';
            } else {
                $ztteam_new_columns[$ztteam_key] = $ztteam_value;
            }
        }

        return $ztteam_new_columns;
    }
}
add_filter('manage_product_posts_columns', 'ztteam_add_featured_column');

if (!function_exists('ztteam_render_featured_column')) {
    /**
     * Hiển thị icon ngôi sao toggle nổi bật
     *
     * @param string $column
     * @param int $post_id
     */
    function ztteam_render_featured_column($column, $post_id) {
        if ($column !== 'ztteam_featured') {
            return;
        }

        $ztteam_is_featured = shop_is_featured($post_id);
        $ztteam_nonce       = wp_create_nonce('ztteam_toggle_featured_' . $post_id);
        $ztteam_icon_class  = $ztteam_is_featured ? 'dashicons-star-filled' : 'dashicons-star-empty';

        printf(
            '<button type="button" class="ztteam-toggle-featured button-link" data-product-id="%d" data-nonce="%s" title="%s">
                <span class="dashicons %s"></span>
            </button>',
            esc_attr($post_id),
            esc_attr($ztteam_nonce),
            $ztteam_is_featured ? esc_attr('Bỏ nổi bật') : esc_attr('Đánh dấu nổi bật'),
            esc_attr($ztteam_icon_class)
        );
    }
}
add_action('manage_product_posts_custom_column', 'ztteam_render_featured_column', 10, 2);


if (!function_exists('ztteam_featured_column_admin_js')) {
    /**
     * Thêm JS xử lý toggle nổi bật trong WP Admin
     */
    function ztteam_featured_column_admin_js() {
        $ztteam_screen = get_current_screen();
        if (!$ztteam_screen || $ztteam_screen->post_type !== 'product') {
            return;
        }
        ?>
        <script>
        /**
         * ZTTeam Toggle Featured Product
         */
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.ztteam-toggle-featured').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const ztteamBtn       = this;
                    const ztteamProductId = ztteamBtn.dataset.productId;
                    const ztteamNonce     = ztteamBtn.dataset.nonce;
                    const ztteamIcon      = ztteamBtn.querySelector('.dashicons');

                    ztteamBtn.disabled = true;

                    const ztteamFormData = new FormData();
                    ztteamFormData.append('action', 'ztteam_toggle_featured');
                    ztteamFormData.append('product_id', ztteamProductId);
                    ztteamFormData.append('nonce', ztteamNonce);

                    fetch(ajaxurl, {
                        method: 'POST',
                        body: ztteamFormData
                    })
                    .then(function(res) { return res.json(); })
                    .then(function(data) {
                        if (data.success) {
                            ztteamIcon.className = 'dashicons ' + data.data.icon_class;
                            ztteamBtn.title      = data.data.title;
                        }
                        ztteamBtn.disabled = false;
                    })
                    .catch(function() {
                        ztteamBtn.disabled = false;
                    });
                });
            });
        });
        </script>
        <?php
    }
}
add_action('admin_footer', 'ztteam_featured_column_admin_js');
