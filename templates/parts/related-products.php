<?php
/**
 * Related Products Template Part
 * Hiển thị sản phẩm liên quan
 * 
 * Parameters:
 * - product_id: ID sản phẩm hiện tại
 * - title: Tiêu đề section
 * - limit: Số sản phẩm hiển thị
 * - columns: Số cột desktop
 */

if (!defined('ABSPATH')) {
    exit;
}

$current_product_id = isset($args['product_id']) ? $args['product_id'] : get_the_ID();
$section_title = isset($args['title']) ? $args['title'] : 'Related Products';
$limit = isset($args['limit']) ? intval($args['limit']) : 4;
$columns = isset($args['columns']) ? intval($args['columns']) : 4;

$categories = wp_get_post_terms($current_product_id, 'product_cat', array('fields' => 'ids'));

if (empty($categories)) {
    return;
}

$related_args = array(
    'post_type' => 'product',
    'posts_per_page' => $limit,
    'post__not_in' => array($current_product_id),
    'orderby' => 'rand',
    'meta_query' => array(
        array(
            'key' => '_stock_status',
            'value' => 'instock',
            'compare' => '='
        )
    ),
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field' => 'term_id',
            'terms' => $categories,
            'operator' => 'IN'
        )
    )
);

$related_products = new WP_Query($related_args);

if (!$related_products->have_posts()) {
    $related_args = array(
        'post_type' => 'product',
        'posts_per_page' => $limit,
        'post__not_in' => array($current_product_id),
        'orderby' => 'rand',
        'meta_query' => array(
            array(
                'key' => '_stock_status',
                'value' => 'instock',
                'compare' => '='
            )
        )
    );
    $related_products = new WP_Query($related_args);
}

if (!$related_products->have_posts()) {
    return;
}

$grid_classes = array(
    2 => 'sm:grid-cols-2',
    3 => 'sm:grid-cols-2 lg:grid-cols-3',
    4 => 'sm:grid-cols-2 lg:grid-cols-4',
    5 => 'sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5',
    6 => 'sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6'
);

$grid_class = isset($grid_classes[$columns]) ? $grid_classes[$columns] : $grid_classes[4];
?>

<!-- Related Products Section -->
<section class="related-products">
    <div class="mx-auto max-w-7xl">
        
        <!-- Section Header -->
        <div class="my-4">
            <h2 class="text-2xl font-bold text-transparent font-lexend bg-gradient-to-r from-red-500 to-red-800 bg-clip-text">
                <?php echo esc_html($section_title); ?>
            </h2>
        </div>
        
        <!-- Products Grid -->
        <div class="grid grid-cols-2 <?php echo esc_attr($grid_class); ?> gap-3">
            
            <?php
            while ($related_products->have_posts()) : $related_products->the_post();
                get_template_part('shop/templates/parts/product-card', null, array(
                    'product_id' => get_the_ID()
                ));
            endwhile;
            wp_reset_postdata();
            ?>
            
        </div>
        
        <!-- View All Link (optional) -->
        <?php if ($categories): ?>
        <div class="mt-8 text-center">
            <a href="<?php echo get_term_link($categories[0], 'product_cat'); ?>" 
               class="inline-flex items-center px-6 py-3 text-base font-medium text-red-700 transition-colors duration-200 bg-red-100 border border-transparent rounded-lg hover:bg-red-200 ">
                Xem thêm sản phẩm
                <svg class="w-5 h-5 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </a>
        </div>
        <?php endif; ?>
        
    </div>
</section>