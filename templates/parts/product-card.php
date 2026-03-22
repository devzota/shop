<?php
/**
 * Product Card Template Part
 * Reusable product card component
 * 
 * @param $product_id - ID của sản phẩm
 */

if (!defined('ABSPATH')) {
    exit;
}

$product_id = isset($args['product_id']) ? $args['product_id'] : get_the_ID();
$product = get_post($product_id);

if (!$product || $product->post_type !== 'product') {
    return;
}

$price = shop_get_product_price($product_id);
$regular_price = shop_get_regular_price($product_id);
$sale_price = shop_get_sale_price($product_id);
$is_on_sale = shop_is_on_sale($product_id);
$is_featured = shop_is_featured($product_id);
$in_stock = shop_is_in_stock($product_id);
$sku = shop_get_product_sku($product_id);

$discount_percent = 0;
if ($is_on_sale && $regular_price > 0) {
    $discount_percent = round((($regular_price - $sale_price) / $regular_price) * 100);
}
$user_wishlist = array();
if (is_user_logged_in()) {
    $user_wishlist = get_user_meta(get_current_user_id(), 'shop_wishlist', true) ?: array();
}
?>

<div class="relative overflow-hidden transition-all duration-300 bg-white shadow-sm product-card group rounded-xl hover:shadow-xl">
    
    <!-- Product Image -->
    <div class="relative overflow-hidden bg-gray-100 aspect-square ">
        
        <!-- Badges -->
        <div class="absolute z-10 flex flex-col gap-2 top-3 left-3">
            <?php if ($is_on_sale && $discount_percent > 0): ?>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-500 text-white">
                -<?php echo $discount_percent; ?>%
            </span>
            <?php endif; ?>
            
            <?php if ($is_featured): ?>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-500 text-white">
                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                </svg>
                Nổi bật
            </span>
            <?php endif; ?>
            
            <?php if (!$in_stock): ?>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-gray-500 text-white">
                Hết hàng
            </span>
            <?php endif; ?>
        </div>
        
        <!-- Product Image -->
        <?php if (has_post_thumbnail($product_id)): ?>
            <img src="<?php echo get_the_post_thumbnail_url($product_id, 'medium'); ?>" 
                 alt="<?php echo esc_attr($product->post_title); ?>"
                 class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform duration-500"
                 loading="lazy">
        <?php else: ?>
            <div class="flex items-center justify-center w-full h-full text-gray-400 ">
                <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                </svg>
            </div>
        <?php endif; ?>
        
        <!-- Quick Actions Overlay -->
        <div class="absolute inset-0 flex items-center justify-center transition-all duration-300 bg-black bg-opacity-0 opacity-0 group-hover:bg-opacity-20 group-hover:opacity-100">
            <div class="flex gap-2 transition-transform duration-300 transform translate-y-4 group-hover:translate-y-0">
                
                <!-- Quick View Button -->
                <button onclick="quickViewProduct(<?php echo $product_id; ?>)" 
                        class="p-3 transition-colors duration-200 bg-white rounded-full shadow-lg hover:bg-gray-100 "
                        title="Quick View">
                    <svg class="w-5 h-5 text-gray-700 " fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                
                <!-- Add to Cart Button -->
                <?php if ($in_stock): ?>
                <button onclick="addToCart(<?php echo $product_id; ?>)" 
                        class="p-3 transition-colors duration-200 bg-red-600 rounded-full shadow-lg hover:bg-red-700"
                        title="Add to Cart">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                    </svg>
                </button>
                <?php endif; ?>
                
                <!-- Wishlist Button -->
                <?php $is_in_wishlist = in_array(get_the_ID(), $user_wishlist); ?>
                <button onclick="toggleWishlist(<?php echo $product_id; ?>)" 
                        class="p-3 transition-colors duration-200 bg-white rounded-full shadow-lg hover:bg-gray-100 "
                        title="Add to Wishlist"
                        id="wishlist-btn-<?php echo $product_id; ?>">
                    <svg class="w-5 h-5 <?php echo $is_in_wishlist ? 'text-red-600 ' : 'text-gray-700 '; ?> " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </button>
                
            </div>
        </div>
    </div>
    
    <!-- Product Info -->
    <div class="p-2">
        
        <!-- Category -->
        <?php
        $categories = get_the_terms($product_id, 'product_cat');
        if ($categories && !is_wp_error($categories)):
            $category = $categories[0];
        ?>
        <div class="mb-1 text-xs text-gray-500 ">
            <?php echo esc_html($category->name); ?>
        </div>
        <?php endif; ?>
        
        <!-- Product Title -->
        <h3 class="text-sm font-semibold text-gray-900  mb-2 line-clamp-2 min-h-[2.5rem]">
            <a href="<?php echo get_permalink($product_id); ?>" 
               class="transition-colors duration-200 hover:text-primary-600 ">
                <?php echo esc_html($product->post_title); ?>
            </a>
        </h3>
        
        <!-- Rating (placeholder for future) -->
        <div class="flex items-center justify-between gap-1 mb-2">
            <div class="flex text-yellow-400">
                <?php for($i = 0; $i < 5; $i++): ?>
                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                </svg>
                
                <?php endfor; ?>
                <span class="text-xs text-gray-500 ">(0)</span>
            </div>
            
            <!-- Stock Status -->
            <div class="text-xs">
                <?php if ($in_stock): ?>
                <span class="flex items-center text-green-600 ">
                    <div class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1"></div>
                    Còn hàng
                </span>
                <?php else: ?>
                <span class="flex items-center text-red-600 ">
                    <div class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1"></div>
                    Hết hàng
                </span>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Price -->
        
        <div class="flex">
            <?php if ($is_on_sale): ?>
            <div class="flex items-center justify-between gap-2">
                <span class="text-sm font-bold text-red-600 ">
                    <?php echo shop_format_price($sale_price); ?>
                </span>
                <span class="text-sm text-gray-400 line-through">
                    <?php echo shop_format_price($regular_price); ?>
                </span>
            </div>
            <?php else: ?>
            <span class="text-lg font-bold text-red-600 ">
                <?php echo shop_format_price($price); ?>
            </span>
            <?php endif; ?>
        </div>
            
        
    </div>
    
</div>


<!-- Quick View Modal Container -->
<div id="quick-view-modal" class="fixed inset-0 z-50 hidden">
    <!-- Background overlay -->
    <div class="fixed inset-0 transition-opacity bg-gray-900 bg-opacity-75" onclick="closeQuickView()"></div>

    <!-- Modal wrapper căn giữa -->
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <!-- Modal content -->
        <div class="relative w-full max-w-4xl bg-white rounded-lg shadow-xl overflow-y-auto max-h-[90vh]">

            <!-- Close Button -->
            <button onclick="closeQuickView()"
                    class="absolute z-10 flex items-center justify-center w-8 h-8 text-gray-400 transition-colors bg-gray-100 rounded-full top-3 right-3 hover:bg-gray-200 hover:text-gray-600">
                <i class="text-sm fas fa-times"></i>
            </button>

            <div id="quick-view-content" class="p-4">
                <!-- Content will be loaded here via AJAX -->
            </div>
        </div>
    </div>
</div>
