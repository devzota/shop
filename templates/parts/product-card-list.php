<?php
/**
 * Product Card - List View
 * 
 * @package ZTTeam
 */

if (!defined('ABSPATH')) {
    exit;
}

$product_id = isset($args['product_id']) ? $args['product_id'] : get_the_ID();
$product    = get_post($product_id);

if (!$product || $product->post_type !== 'product') {
    return;
}

$price           = shop_get_product_price($product_id);
$regular_price   = shop_get_regular_price($product_id);
$sale_price      = shop_get_sale_price($product_id);
$is_on_sale      = shop_is_on_sale($product_id);
$is_featured     = shop_is_featured($product_id);
$in_stock        = shop_is_in_stock($product_id);
$sku             = shop_get_product_sku($product_id);

$discount_percent = 0;
if ($is_on_sale && $regular_price > 0) {
    $discount_percent = round((($regular_price - $sale_price) / $regular_price) * 100);
}

$user_wishlist = array();
if (is_user_logged_in()) {
    $user_wishlist = get_user_meta(get_current_user_id(), 'shop_wishlist', true) ?: array();
}
$is_in_wishlist = in_array($product_id, $user_wishlist);
?>

<div class="relative flex gap-4 p-3 transition-all duration-300 bg-white shadow-sm product-card group rounded-xl hover:shadow-xl sm:p-4">

    <!-- Product Image -->
    <div class="relative flex-shrink-0 overflow-hidden bg-gray-100 w-36 h-36 sm:w-48 sm:h-48 rounded-xl">

        <!-- Badges -->
        <div class="absolute z-10 flex flex-col gap-1 top-2 left-2">
            <?php if ($is_on_sale && $discount_percent > 0) : ?>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-red-500 text-white">
                    -<?php echo $discount_percent; ?>%
                </span>
            <?php endif; ?>
            <?php if ($is_featured) : ?>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-yellow-500 text-white">
                    Nổi bật
                </span>
            <?php endif; ?>
            <?php if (!$in_stock) : ?>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-gray-500 text-white">
                    Hết hàng
                </span>
            <?php endif; ?>
        </div>

        <!-- Image -->
        <a href="<?php echo get_permalink($product_id); ?>" class="block w-full h-full">
            <?php if (has_post_thumbnail($product_id)) : ?>
                <img src="<?php echo get_the_post_thumbnail_url($product_id, 'medium'); ?>"
                     alt="<?php echo esc_attr($product->post_title); ?>"
                     class="object-contain w-full h-full p-2 transition-transform duration-500 group-hover:scale-105"
                     loading="lazy">
            <?php else : ?>
                <div class="flex items-center justify-center w-full h-full text-gray-400">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
            <?php endif; ?>
        </a>
    </div>

    <!-- Product Info -->
    <div class="flex flex-col flex-1 min-w-0">

        <!-- Category -->
        <?php
        $categories = get_the_terms($product_id, 'product_cat');
        if ($categories && !is_wp_error($categories)) :
            $category = $categories[0];
        ?>
            <div class="mb-1 text-xs text-gray-500">
                <?php echo esc_html($category->name); ?>
            </div>
        <?php endif; ?>

        <!-- Title -->
        <h3 class="mb-1 text-sm font-semibold text-gray-900 transition-colors duration-200 sm:text-base line-clamp-2 group-hover:text-primary">
            <a href="<?php echo get_permalink($product_id); ?>">
                <?php echo esc_html($product->post_title); ?>
            </a>
        </h3>

        <!-- SKU -->
        <?php if ($sku) : ?>
            <p class="mb-1 text-xs text-gray-400">SKU: <?php echo esc_html($sku); ?></p>
        <?php endif; ?>

        <!-- Excerpt -->
        <?php $excerpt = get_the_excerpt($product_id); ?>
        <?php if ($excerpt) : ?>
            <p class="hidden mb-2 text-sm text-gray-500 sm:block line-clamp-2">
                <?php echo esc_html(wp_trim_words($excerpt, 20, '...')); ?>
            </p>
        <?php endif; ?>

        <!-- Rating + Stock -->
        <div class="flex items-center gap-3 mb-2">
            <div class="flex items-center gap-1">
                <div class="flex text-yellow-400">
                    <?php for ($i = 0; $i < 5; $i++) : ?>
                        <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    <?php endfor; ?>
                </div>
                <span class="text-xs text-gray-500">(0)</span>
            </div>
            <div class="text-xs">
                <?php if ($in_stock) : ?>
                    <span class="flex items-center text-green-600">
                        <div class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1"></div>
                        Còn hàng
                    </span>
                <?php else : ?>
                    <span class="flex items-center text-red-600">
                        <div class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1"></div>
                        Hết hàng
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Price -->
        <div class="flex items-center gap-2 mb-3">
            <?php if ($is_on_sale) : ?>
                <span class="text-lg font-bold text-red-600"><?php echo shop_format_price($sale_price); ?></span>
                <span class="text-sm text-gray-400 line-through"><?php echo shop_format_price($regular_price); ?></span>
            <?php else : ?>
                <span class="text-lg font-bold text-red-600"><?php echo shop_format_price($price); ?></span>
            <?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center gap-2 mt-auto">
            <!-- Quick View -->
            <button onclick="quickViewProduct(<?php echo $product_id; ?>)"
                    class="p-2 text-gray-600 transition-colors duration-200 bg-gray-100 rounded-lg hover:bg-gray-200 hover:text-primary"
                    title="Xem nhanh">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                </svg>
            </button>

            <!-- Wishlist -->
            <button onclick="toggleWishlist(<?php echo $product_id; ?>)"
                    class="p-2 transition-colors duration-200 bg-gray-100 rounded-lg hover:bg-gray-200"
                    title="Yêu thích"
                    id="wishlist-btn-<?php echo $product_id; ?>">
                <svg class="w-4 h-4 <?php echo $is_in_wishlist ? 'text-red-600' : 'text-gray-600'; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </button>

            <?php if ($in_stock) : ?>
                <!-- Add to Cart -->
                <button onclick="addToCart(<?php echo $product_id; ?>)"
                        class="flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-white transition-colors duration-200 rounded-lg bg-primary hover:bg-primary-dark">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                    </svg>
                    <span class="hidden sm:inline">Thêm giỏ hàng</span>
                </button>

                <!-- Buy Now -->
                <a href="<?php echo get_permalink($product_id); ?>"
                   class="flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-white transition-colors duration-200 rounded-lg bg-secondary hover:bg-secondary-dark">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 9H10a3 3 0 013 3v1a1 1 0 102 0v-1a5 5 0 00-5-5H8.414l1.293-1.293z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="hidden sm:inline">Mua ngay</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>