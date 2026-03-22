<?php
/**
 * Single Product Template
 * Template cho trang chi tiết sản phẩm
 */

get_header();

/** Get product ID **/
$product_id = get_the_ID();

/** Check if product exists **/
if (!$product_id || get_post_type($product_id) !== 'product') {
    wp_emeraldirect(home_url('/shop/'));
    exit;
}

/** Get product data **/
$product = get_post($product_id);
$price = shop_get_product_price($product_id);
$regular_price = shop_get_regular_price($product_id);
$sale_price = shop_get_sale_price($product_id);
$sku = shop_get_product_sku($product_id);
$stock_status = shop_get_stock_status($product_id);
$stock_quantity = shop_get_stock_quantity($product_id);
$is_managing_stock = shop_is_managing_stock($product_id);
$gallery_images = shop_get_product_gallery($product_id);
$dimensions = shop_get_product_dimensions($product_id);
$weight = shop_get_product_weight($product_id);
$is_featuemerald = shop_is_featured($product_id);

/** Get product categories **/
$categories = get_the_terms($product_id, 'product_cat');
$tags = get_the_terms($product_id, 'product_tag');

/** Check if user has this in wishlist **/
$in_wishlist = false;
if (is_user_logged_in()) {
    $user_wishlist = get_user_meta(get_current_user_id(), 'shop_wishlist', true) ?: array();
    $in_wishlist = in_array($product_id, $user_wishlist);
}
?>

<div class="min-h-screen bg-white">
    
    <!-- Breadcrumb -->
    <?php d3v_breadcrumb();?>
    
    <!-- Product Details -->
    <div class="px-4 mx-auto mb-8 max-w-7xl sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm lg:grid lg:grid-cols-2 lg:gap-x-3 lg:items-start sm:px-0 rounded-xl">
            <!-- Product Images -->
            <div class="flex flex-col-reverse p-2"> 
                <!-- Image Gallery -->
                <div class="w-full mt-3">
                    <div class="flex gap-2 pb-2 overflow-x-auto snap-x snap-mandatory" id="product-thumbnails">
                        <?php 
                        $gallery_large      = shop_get_product_gallery( get_the_ID(), 'large' );
                        $gallery_thumbnails = shop_get_product_gallery( get_the_ID(), 'thumbnail' );
                        if ( ! empty( $gallery_large ) ) :
                        ?>
                            <?php foreach ( $gallery_large as $ztteam_index => $ztteam_large_url ) : ?>
                                <button type="button"
                                        onclick="changeMainImage('<?php echo esc_url( $ztteam_large_url ); ?>')"
                                        class="flex-shrink-0 w-20 h-20 overflow-hidden transition-all duration-200 border-2 border-transparent rounded-md snap-start hover:border-primary focus:outline-none">
                                    <img src="<?php echo esc_url( $gallery_thumbnails[ $ztteam_index ] ?? $ztteam_large_url ); ?>"
                                         alt="Ảnh sản phẩm <?php echo $ztteam_index + 1; ?>"
                                         class="object-contain object-center w-full h-full" />
                                </button>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Main Image -->
                <div class="w-full aspect-w-1 aspect-h-1">
                    <div class="relative overflow-hidden bg-white rounded-lg ">
                        <?php if ($is_featuemerald): ?>
                        <div class="absolute z-10 top-4 left-4">
                            <span class="inline-flex items-center px-3 py-1 text-sm font-medium text-yellow-800 bg-yellow-100 rounded-full ">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                Nổi bật
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (shop_is_on_sale($product_id)): ?>
                        <div class="absolute z-10 top-4 right-4">
                            <span class="inline-flex items-center px-3 py-1 text-sm font-medium text-orange-600 bg-orange-100 rounded-full ">
                                Giảm giá
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ( has_post_thumbnail( $product_id ) ) : ?>
                            <img id="main-product-image" 
                                src="<?php echo get_the_post_thumbnail_url( $product_id, 'large' ); ?>" 
                                alt="<?php echo esc_attr( $product->post_title ); ?>"
                                class="object-cover object-center w-full h-full p-4 bg-gray-100">
                        <?php else : ?>
                            <div class="flex items-center justify-center w-full bg-gray-200 h-96 animate-pulse">
                                <div class="flex items-center justify-center w-20 h-20 bg-gray-300 rounded-full">
                                    <i class="text-3xl text-gray-400 fas fa-image"></i>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
            </div>
            
            <!-- Product Info -->
            <div class="p-2">
                
                <!-- Product Title -->
                <h1 class="text-3xl font-bold text-transparent font-lexend bg-gradient-to-r from-red-600 to-orange-500 bg-clip-text">
                    <?php echo esc_html($product->post_title); ?>
                </h1>
                
                <!-- Product Categories -->
                <?php if ($categories && !is_wp_error($categories)): ?>
                <div class="mt-3">
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-500 ">Danh mục:</span>
                        <?php foreach ($categories as $category): ?>
                        <a href="<?php echo get_term_link($category); ?>" 
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800   hover:bg-gray-200 ">
                            <?php echo esc_html($category->name); ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Price -->
                <div class="mt-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <?php if (shop_is_on_sale($product_id)): ?>
                        <span class="text-3xl font-bold text-red-600 ">
                            <?php echo shop_format_price($sale_price); ?>
                        </span>
                        <span class="text-xl text-gray-500 line-through ">
                            <?php echo shop_format_price($regular_price); ?>
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-600  ">
                            Tiết kiệm <?php echo shop_format_price($regular_price - $sale_price); ?>
                        </span>
                        <?php else: ?>
                        <span class="text-3xl font-bold text-red-600 ">
                            <?php echo shop_format_price($regular_price); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Stock Status -->
                <div class="my-4">
                    <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3">

                        <?php if ($sku): ?>
                            <span class="flex items-center text-sm text-gray-500">
                                Mã SP: <?php echo esc_html($sku); ?>
                            </span>
                        <?php endif; ?>

                        <?php
                        /** Lấy thương hiệu từ taxonomy ztteam_product_brand */
                        $ztteam_brands = get_the_terms(get_the_ID(), 'ztteam_product_brand');
                        $ztteam_brand  = (!empty($ztteam_brands) && !is_wp_error($ztteam_brands)) ? $ztteam_brands[0] : null;
                        ?>

                        <?php if ($ztteam_brand): ?>
                            <span class="flex items-center text-sm text-gray-500">
                                Thương hiệu:
                                <a href="<?php echo esc_url(get_term_link($ztteam_brand)); ?>"
                                   class="ml-1 transition-colors duration-200 hover:text-primary">
                                    <?php echo esc_html($ztteam_brand->name); ?>
                                </a>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Variations -->
                <?php 
                shop_render_variation_selector($product_id); 
                ?>
                <?php
                    /**
                     * ZTTeam Hotline & Trust Badges Section
                     *
                     * @package ZTTeam
                     */

                    /** Lấy thông tin hotline từ theme options */
                    $ztteam_hotline_mua_hang_1 = get_global_contact('hotline_mua_hang_1') ?: 'Chưa nhập';
                    $ztteam_hotline_mua_hang_2 = get_global_contact('hotline_mua_hang_2') ?: 'Chưa nhập';
                    $ztteam_hotline_mien_bac   = get_global_contact('hotline_mien_bac')   ?: 'Chưa nhập';
                    $ztteam_hotline_bao_hanh   = get_global_contact('hotline_bao_hanh')   ?: 'Chưa nhập';
                    ?>

                    <div class="w-full px-4 py-4 bg-white">
                        <div class="mx-auto space-y-4 max-w-7xl">

                            <!-- Hotline Box -->
                            <div class="w-full max-w-2xl overflow-hidden border border-primary rounded-xl">

                                <!-- Header -->
                                <div class="inline-block px-4 py-2 text-sm font-semibold text-white bg-primary rounded-br-xl">
                                    Ưu đãi và hậu mãi giới hạn
                                </div>

                                <!-- Hotline Grid -->
                                <div class="grid grid-cols-2 px-4 py-3 text-sm text-gray-700 gap-x-6 gap-y-2">
                                    <span>
                                        Mua hàng:
                                        <a href="tel:<?php echo esc_attr($ztteam_hotline_mua_hang_1); ?>"
                                        class="font-medium text-gray-800 transition-colors duration-200 hover:text-primary">
                                            <?php echo esc_html($ztteam_hotline_mua_hang_1); ?>
                                        </a>
                                    </span>
                                    <span>
                                        Mua hàng:
                                        <a href="tel:<?php echo esc_attr($ztteam_hotline_mua_hang_2); ?>"
                                        class="font-medium text-gray-800 transition-colors duration-200 hover:text-primary">
                                            <?php echo esc_html($ztteam_hotline_mua_hang_2); ?>
                                        </a>
                                    </span>
                                    <span>
                                        Mua Hàng Miền Bắc:
                                        <a href="tel:<?php echo esc_attr($ztteam_hotline_mien_bac); ?>"
                                        class="font-medium text-gray-800 transition-colors duration-200 hover:text-primary">
                                            <?php echo esc_html($ztteam_hotline_mien_bac); ?>
                                        </a>
                                    </span>
                                    <span>
                                        Bảo hành - Đổi trả:
                                        <a href="tel:<?php echo esc_attr($ztteam_hotline_bao_hanh); ?>"
                                        class="font-medium text-gray-800 transition-colors duration-200 hover:text-primary">
                                            <?php echo esc_html($ztteam_hotline_bao_hanh); ?>
                                        </a>
                                    </span>
                                </div>

                            </div>

                            <!-- Trust Badges -->
                            <div class="grid grid-cols-4 gap-4 px-6 py-4 bg-gray-50 rounded-xl">

                                <!-- Badge: Chính hãng -->
                                <div class="flex flex-col items-center gap-2 text-center">
                                    <i class="text-2xl text-green-500 fa-solid fa-shield-halved"></i>
                                    <span class="text-xs font-medium text-gray-600">Chính hãng 100%</span>
                                </div>

                                <!-- Badge: Đổi trả -->
                                <div class="flex flex-col items-center gap-2 text-center">
                                    <i class="text-2xl text-blue-500 fa-solid fa-rotate-left"></i>
                                    <span class="text-xs font-medium text-gray-600">Đổi trả 30 ngày</span>
                                </div>

                                <!-- Badge: Giao hàng -->
                                <div class="flex flex-col items-center gap-2 text-center">
                                    <i class="text-2xl text-purple-500 fa-solid fa-truck-fast"></i>
                                    <span class="text-xs font-medium text-gray-600">Giao hàng nhanh</span>
                                </div>

                                <!-- Badge: Hỗ trợ -->
                                <div class="flex flex-col items-center gap-2 text-center">
                                    <i class="text-2xl text-orange-500 fa-solid fa-headset"></i>
                                    <span class="text-xs font-medium text-gray-600">Hỗ trợ 24/7</span>
                                </div>

                            </div>

                        </div>
                    </div>       
                <!-- Add to Cart Form -->
                <?php if (shop_is_in_stock($product_id)): ?>
                <form class="mt-6" onsubmit="return handleAddToCart(event)">

                    <!-- Quantity + Wishlist -->
                    <div class="flex items-center justify-between mb-6">

                        <!-- Quantity -->
                        <div class="flex items-center space-x-4">
                            <label for="quantity" class="text-sm font-medium text-gray-700">
                                Số lượng:
                            </label>
                            <div class="flex items-center space-x-3">
                                <button type="button" onclick="decreaseQuantity()"
                                    class="flex items-center justify-center w-8 h-8 text-gray-600 transition-colors duration-200 border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-600">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>

                                <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $is_managing_stock ? $stock_quantity : 999; ?>" value="1"
                                    class="w-12 text-center text-lg font-medium text-gray-900 bg-transparent border-0 focus:outline-none focus:ring-0 appearance-none [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none [-moz-appearance:textfield]">

                                <button type="button" onclick="increaseQuantity()"
                                    class="flex items-center justify-center w-8 h-8 text-gray-600 transition-colors duration-200 border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-red-600">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <?php if (shop_is_in_stock($product_id)): ?>
                            <span class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full text-emerald-600 bg-emerald-100">
                                <span class="w-2 h-2 mr-2 bg-green-600 rounded-full"></span>
                                Còn hàng
                            </span>
                            <?php if ($is_managing_stock && $stock_quantity > 0): ?>
                                <span class="hidden sm:flex items-center text-sm text-gray-500">
                                    <?php echo $stock_quantity; ?> có sẵn
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full text-emerald-600 bg-emerald-100">
                                <span class="w-2 h-2 mr-2 bg-red-600 rounded-full"></span>
                                Out of Stock
                            </span>
                        <?php endif; ?>
                        <!-- Wishlist -->
                        <?php if (is_user_logged_in()): ?>
                            <button type="button" onclick="toggleWishlist(<?php echo $product_id; ?>)"
                                id="wishlist-btn-<?php echo $product_id; ?>"
                                class="flex items-center px-4 py-2 text-sm font-medium text-orange-600 bg-white border border-orange-300 rounded-md hover:bg-orange-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                                <svg class="w-5 h-5"
                                    fill="<?php echo $in_wishlist ? 'currentColor' : 'none'; ?>" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                <span class="ml-2 hidden sm:inline">
                                    <?php echo $in_wishlist ? 'Đã thích' : 'Yêu thích'; ?>
                                </span>
                            </button>
                        <?php else: ?>
                            <a href="<?php echo esc_url(wp_login_url(get_permalink())); ?>"
                                class="flex items-center px-4 py-2 text-sm font-medium text-orange-600 bg-white border border-orange-300 rounded-md hover:bg-orange-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                <span class="ml-2 hidden sm:inline">Yêu thích</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3">

                        <!-- Chọn Sản Phẩm -->
                        <div class="relative" x-data="{ open: false }">
                            <button type="button" @click="open = !open"
                                class="flex items-center justify-center w-full px-5 py-3 text-base font-medium text-white bg-orange-500 rounded-md hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                                </svg>
                                <span class="inline">Chọn Sản Phẩm</span>
                                <svg class="w-4 h-4 ml-2 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Dropdown -->
                            <div x-show="open" @click.away="open = false"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-1"
                                class="absolute left-0 z-10 w-full mt-2 overflow-hidden bg-white border border-gray-200 rounded-md shadow-lg">

                                <!-- Đặt lịch xem xe -->
                                <button type="button" @click="open = false; document.getElementById('ztteam-booking-modal').classList.remove('hidden')"
                                    class="flex items-center w-full px-4 py-3 text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600">
                                    <svg class="w-5 h-5 mr-3 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Đặt lịch xem xe
                                </button>

                                <hr class="border-gray-100">

                                <!-- Thêm vào giỏ hàng -->
                                <button type="button" @click="open = false; document.getElementById('add-to-cart-btn').click()"
                                    class="flex items-center w-full px-4 py-3 text-sm font-medium text-gray-700 hover:bg-orange-50 hover:text-orange-600">
                                    <svg class="w-5 h-5 mr-3 text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                                    </svg>
                                    Thêm vào giỏ hàng
                                </button>
                            </div>
                        </div>

                        <!-- Trả Giá Thấp Hơn -->
                        <a href="tel:<?php echo esc_attr(get_company_phone('0904983405')); ?>"
                            class="flex items-center justify-center px-5 py-3 text-base font-medium text-white rounded-md bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-light">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="hidden sm:inline">Trả Giá Thấp Hơn</span>
                            <span class="sm:hidden">Trả Giá</span>
                        </a>
                    </div>

                    <!-- Hidden submit button -->
                    <button type="submit" id="add-to-cart-btn" class="hidden"></button>

                </form>
                <?php else: ?>
                <div class="mt-10">
                    <button disabled
                        class="flex items-center justify-center w-full px-8 py-3 text-base font-medium text-gray-500 bg-gray-300 border border-transparent rounded-md cursor-not-allowed">
                        Hết hàng
                    </button>
                </div>
                <?php endif; ?>

                
            </div>
            
        </div>

        <!-- Product Description -->
        <div class="px-2 my-5 lg:grid lg:grid-cols-3 lg:gap-x-4 lg:items-start lg:px-0">
            <div class="col-span-2 p-4 bg-white rounded-md">
                    <!-- Product Tabs -->
                    <div class="my-6">

                        <!-- Tab Navigation -->
                        <div class="flex gap-6 px-1 overflow-x-auto border-b border-gray-200">
                            <button onclick="ztteamSwitchTab('mo-ta')"
                                    id="ztteam-tab-btn-mo-ta"
                                    class="ztteam-tab-btn relative py-3 text-sm font-medium whitespace-nowrap text-primary after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-full">
                                Mô tả sản phẩm
                            </button>
                            <button onclick="ztteamSwitchTab('thong-so')"
                                    id="ztteam-tab-btn-thong-so"
                                    class="ztteam-tab-btn relative py-3 text-sm font-medium whitespace-nowrap text-gray-500 hover:text-primary after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-full after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200">
                                Thông số kỹ thuật
                            </button>
                            <button onclick="ztteamSwitchTab('huong-dan')"
                                    id="ztteam-tab-btn-huong-dan"
                                    class="ztteam-tab-btn relative py-3 text-sm font-medium whitespace-nowrap text-gray-500 hover:text-primary after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-full after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200">
                                Hướng dẫn mua hàng
                            </button>
                            <button onclick="ztteamSwitchTab('danh-gia')"
                                    id="ztteam-tab-btn-danh-gia"
                                    class="ztteam-tab-btn relative py-3 text-sm font-medium whitespace-nowrap text-gray-500 hover:text-primary after:absolute after:bottom-0 after:left-0 after:right-0 after:h-0.5 after:bg-primary after:rounded-full after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200">
                                Đánh giá
                            </button>
                        </div>


                        <!-- Tab Contents -->
                        <div class="bg-white rounded-b-lg">

                            <!-- Tab 1: Mô tả sản phẩm -->
                            <div id="ztteam-tab-mo-ta" class="py-4 text-base text-gray-700 ztteam-tab-content">
                                <h3 class="sr-only">Mô tả sản phẩm</h3>
                                <?php echo apply_filters('the_content', $product->post_content); ?>
                            </div>

                            <!-- Tab 2: Thông số kỹ thuật -->
                            <div id="ztteam-tab-thong-so" class="hidden py-4 text-base text-gray-700 ztteam-tab-content">
                                <h3 class="sr-only">Thông số kỹ thuật</h3>
                                
                            </div>

                            <!-- Tab 3: Hướng dẫn mua hàng -->
                            <div id="ztteam-tab-huong-dan" class="hidden py-4 text-base text-gray-700 ztteam-tab-content">
                                <h3 class="sr-only">Hướng dẫn mua hàng</h3>
                                <?php
                                $ztteam_page_id      = 31987;
                                $ztteam_huong_dan    = get_post($ztteam_page_id);

                                if ($ztteam_huong_dan) {
                                    echo apply_filters('the_content', $ztteam_huong_dan->post_content);
                                }
                                ?>
                            </div>

                            <!-- Tab 4: Đánh giá -->
                            <div id="ztteam-tab-danh-gia" class="hidden py-4 ztteam-tab-content">
                                <h3 class="sr-only">Đánh giá</h3>
                                <?php
                                if (class_exists('RatingSystem')) {
                                    RatingSystem::getInstance()->render_rating_system(get_the_ID());
                                }
                                ?>
                            </div>

                        </div>

                    </div>

                    <script>
                    /**
                         * ZTTeam Tab Switcher
                         *
                         * @param {string} tabName - Tên tab cần hiển thị
                         */
                        function ztteamSwitchTab(tabName) {
                            /** Ẩn tất cả tab content */
                            document.querySelectorAll('.ztteam-tab-content').forEach(function(tab) {
                                tab.classList.add('hidden');
                            });

                            /** Reset tất cả tab button */
                            document.querySelectorAll('.ztteam-tab-btn').forEach(function(btn) {
                                btn.classList.remove('text-primary');
                                btn.classList.add('text-gray-500', 'after:scale-x-0');
                            });

                            /** Hiển thị tab được chọn */
                            document.getElementById('ztteam-tab-' + tabName).classList.remove('hidden');

                            /** Active tab button được chọn */
                            const ztteamActiveBtn = document.getElementById('ztteam-tab-btn-' + tabName);
                            ztteamActiveBtn.classList.remove('text-gray-500', 'after:scale-x-0');
                            ztteamActiveBtn.classList.add('text-primary');
                        }

                    </script>

            </div>
            <div>
                <?php get_sidebar();?>
            </div>
        </div>  
        
        <?php 
        get_template_part('shop/templates/parts/related-products', null, array(
            'product_id' => get_the_ID(),
            'title' => 'Sản phẩm liên quan',
            'limit' => 10,
            'columns' => 5
        )); 
        ?>                 
    </div>
    
</div>

<script>
/**
 * Handle Buy Now
 */
function handleBuyNow(event) {
    event.preventDefault();
    
    const quantity = parseInt(document.getElementById('quantity').value);
    const button = document.getElementById('buy-now-btn');
    const originalText = button.innerHTML;
    
    let variationsData = {};
    if (window.productVariations) {
        const selected = window.productVariations.getSelectedVariations();
        if (Object.keys(selected).length === 0) {
            showToast('Vui lòng chọn đầy đủ thuộc tính sản phẩm', 'error');
            return false;
        }
        variationsData = selected;
    }
    
    setButtonLoading(button, true);
    
    const formData = new URLSearchParams();
    formData.append('action', 'buy_now');
    formData.append('product_id', <?php echo $product_id; ?>);
    formData.append('quantity', quantity);
    formData.append('variations', JSON.stringify(variationsData));
    formData.append('nonce', shop_ajax.nonce);

    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount(data.data.cart_count);
            showToast('Đang chuyển đến trang thanh toán...', 'success');
            
            setTimeout(() => {
                window.location.href = data.data.redirect_url;
            }, 1000);
        } else {
            showToast(data.data.message || 'Có lỗi xảy ra', 'error');
            setButtonLoading(button, false);
            button.innerHTML = originalText;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra', 'error');
        setButtonLoading(button, false);
        button.innerHTML = originalText;
    });
    
    return false;
}

/** Change main image **/
function changeMainImage(imageUrl) {
    document.getElementById('main-product-image').src = imageUrl;
}

/** Quantity controls **/
function increaseQuantity() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.getAttribute('max'));
    const current = parseInt(input.value);
    if (current < max) {
        input.value = current + 1;
    }
}

function decreaseQuantity() {
    const input = document.getElementById('quantity');
    const current = parseInt(input.value);
    if (current > 1) {
        input.value = current - 1;
    }
}

/** Handle add to cart **/
function handleAddToCart(event) {
    event.preventDefault();
    
    const quantity = parseInt(document.getElementById('quantity').value);
    const button = document.getElementById('add-to-cart-btn');
    const originalText = button.innerHTML;
    
     /* Get variations if product is variable */
    let variationsData = {};
    if (window.productVariations) {
        const selected = window.productVariations.getSelectedVariations();
        if (Object.keys(selected).length === 0) {
            showToast('Vui lòng chọn đầy đủ thuộc tính sản phẩm', 'error');
            return false;
        }
        variationsData = selected;
    }
    
     /* Set loading state */
    setButtonLoading(button, true);
    
     /* Add to cart with variations (dùng function mới) */
    addToCartWithVariations(<?php echo $product_id; ?>, quantity, variationsData);
    
     /* Reset button after delay */
    setTimeout(() => {
        setButtonLoading(button, false);
        button.innerHTML = originalText;
    }, 2000);
    
    return false;
}

 /* NEW FUNCTION - Add to cart with variations support */
function addToCartWithVariations(productId, quantity, variations) {
     /* Prepare form data */
    const formData = new URLSearchParams();
    formData.append('action', 'add_to_cart');
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('variations', JSON.stringify(variations));
    formData.append('nonce', shop_ajax.nonce);

    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
             /* Update cart count in header */
            updateCartCount(data.data.cart_count);
            
             /* Show success message với variation info */
            let message = 'Đã thêm vào giỏ hàng';
            if (data.data.cart_item.variations) {
                message += '<br><small>' + data.data.cart_item.variations + '</small>';
            }
            showToast(message, 'success');
            
        } else {
            showToast(data.data.message || 'Có lỗi xảy ra', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra khi thêm vào giỏ hàng', 'error');
    });
}

/** Toggle wishlist **/
function toggleWishlist(productId) {
    const button = document.getElementById('wishlist-btn');
    const svg = button.querySelector('svg');
    const text = button.querySelector('span');
    const isInWishlist = svg.classList.contains('text-brand-primary');
    
    const action = isInWishlist ? 'remove_from_wishlist' : 'add_to_wishlist';
    
    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action: action,
            product_id: productId,
            nonce: shop_ajax.nonce
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (isInWishlist) {
                 /* Remove from wishlist */
                svg.classList.remove('text-brand-primary');
                svg.setAttribute('fill', 'none');
                if (text) text.textContent = 'Add to Wishlist';
                showToast('Removed from wishlist', 'success');
            } else {
                 /* Add to wishlist */
                svg.classList.add('text-brand-primary');
                svg.setAttribute('fill', 'currentColor');
                if (text) text.textContent = 'Remove from Wishlist';
                showToast('Added to wishlist', 'success');
            }
        } else {
            showToast(data.data.message || 'Error updating wishlist', 'error');
        }
    })
    .catch(error => {
        showToast('Error updating wishlist', 'error');
    });
}

function handleVariationChange() {
    console.log('Variation changed!');
    
     /* Get all selected variations */
    const selectedVariations = {};
    document.querySelectorAll('.variation-input:checked').forEach(input => {
        const attribute = input.dataset.attribute;
        selectedVariations[attribute] = {
            index: input.value,
            name: input.dataset.name,
            priceAdjustment: parseFloat(input.dataset.priceAdjustment || 0),
            stock: parseInt(input.dataset.stock || 0),
            skuSuffix: input.dataset.skuSuffix || ''
        };
        console.log(`Selected ${attribute}:`, selectedVariations[attribute]);
    });
    
     /* Test: Show selected variations */
    if (Object.keys(selectedVariations).length > 0) {
        document.getElementById('variation-summary').classList.remove('hidden');
        document.getElementById('selected-variations-text').textContent = 
            Object.values(selectedVariations).map(v => v.name).join(', ');
    }
}
</script>
<?php if (shop_is_variable_product($product_id)): ?>
<script src="<?php echo get_template_directory_uri(); ?>/shop/js/shop-variations.js"></script>
<?php endif; ?>
<!-- Modal Đặt lịch xem xe -->
<div id="ztteam-booking-modal" class="fixed inset-0 z-50 hidden">

    <!-- Overlay -->
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"
        onclick="document.getElementById('ztteam-booking-modal').classList.add('hidden')"></div>

    <!-- Modal Content -->
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="relative w-full max-w-lg bg-white rounded-lg shadow-2xl">

            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Đặt lịch xem xe</h3>
                <button type="button"
                    onclick="document.getElementById('ztteam-booking-modal').classList.add('hidden')"
                    class="p-1 text-gray-400 rounded-md hover:text-gray-600 hover:bg-gray-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <form id="ztteam-booking-form" class="ajax-form" data-form-name="ztteam-booking-form">

                <!-- Hidden Configs -->
                <input type="hidden" name="form_to" value="">
                <input type="hidden" name="form_required" value="payment_method,fullname,phone,booking_date,booking_time">
                <input type="hidden" name="form_subject" value="Đặt lịch xem xe: <?php echo esc_attr(get_the_title($product_id)); ?> - {{payment_method}} - Khách hàng: {{fullname}} - SĐT: {{phone}}">
                <input type="hidden" name="form_validate" value="phone:phone">
                <input type="hidden" name="form_success_message" value="Đặt lịch thành công! Chúng tôi sẽ liên hệ xác nhận sớm nhất.">
                <input type="hidden" name="product_id" value="<?php echo esc_attr($product_id); ?>">
                <input type="hidden" name="product_name" value="<?php echo esc_attr(get_the_title($product_id)); ?>">

                <div class="px-6 py-4 space-y-4">

                    <!-- Thông tin xe -->
                    <div class="flex items-center p-3 rounded-md bg-orange-50">
                        <?php if (has_post_thumbnail($product_id)): ?>
                            <img src="<?php echo esc_url(get_the_post_thumbnail_url($product_id, 'thumbnail')); ?>"
                                alt="<?php echo esc_attr(get_the_title($product_id)); ?>"
                                class="object-cover w-12 h-12 mr-3 rounded-md">
                        <?php endif; ?>
                        <div>
                            <p class="text-sm font-medium text-gray-900"><?php echo esc_html(get_the_title($product_id)); ?></p>
                            <?php if ($sku): ?>
                                <p class="text-xs text-gray-500">Mã SP: <?php echo esc_html($sku); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Họ tên -->
                    <div class="form-group">
                        <label for="ztteam_fullname" class="block mb-1 text-sm font-medium text-gray-700">Họ và tên</label>
                        <input type="text" id="ztteam_fullname" name="fullname" required
                            placeholder="Nhập họ và tên"
                            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>

                    <!-- Số điện thoại -->
                    <div class="form-group">
                        <label for="ztteam_phone" class="block mb-1 text-sm font-medium text-gray-700">Số điện thoại</label>
                        <input type="tel" id="ztteam_phone" name="phone" required
                            placeholder="Nhập số điện thoại"
                            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                    </div>

                    <!-- Ngày xem xe + Khung giờ -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="form-group">
                            <label for="ztteam_booking_date" class="block mb-1 text-sm font-medium text-gray-700">Ngày xem xe</label>
                            <input type="date" id="ztteam_booking_date" name="booking_date" required
                                min="<?php echo date('Y-m-d'); ?>"
                                class="w-full px-4 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                        </div>
                        <div class="form-group">
                            <label for="ztteam_booking_time" class="block mb-1 text-sm font-medium text-gray-700">Khung giờ</label>
                            <select id="ztteam_booking_time" name="booking_time" required
                                class="w-full px-4 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
                                <option value="">Chọn khung giờ</option>
                                <option value="Sáng (8h - 12h)">Sáng (8h - 12h)</option>
                                <option value="Chiều (13h - 17h)">Chiều (13h - 17h)</option>
                                <option value="Tối (18h - 20h)">Tối (18h - 20h)</option>
                            </select>
                        </div>
                    </div>
                    <!-- Hình thức thanh toán -->
                    <div class="form-group">
                        <label class="block mb-2 text-sm font-medium text-gray-700">Hình thức thanh toán</label>
                        <div class="relative grid grid-cols-3 p-1 rounded-lg bg-gray-100" x-data="{ payment: 'Trả góp' }">

                            <!-- Slider Background -->
                            <div class="absolute top-1 bottom-1 left-1 w-[calc(33.333%-3px)] bg-white rounded-md shadow-md transition-all duration-300 ease-in-out"
                                :class="{
                                    'translate-x-0': payment === 'Trả góp',
                                    'translate-x-[calc(100%+4px)]': payment === 'Tất toán',
                                    'translate-x-[calc(200%+8px)]': payment === 'Một phần'
                                }"></div>

                            <!-- Trả góp -->
                            <label class="relative z-10 cursor-pointer">
                                <input class="sr-only" type="radio" name="payment_method" value="Trả góp" required checked
                                    x-model="payment" />
                                <div class="flex items-center justify-center px-2 py-2 text-xs font-medium transition-colors duration-300 rounded-md sm:px-4 sm:text-sm"
                                    :class="payment === 'Trả góp' ? 'text-orange-600' : 'text-gray-500 hover:text-gray-700'">
                                    <svg class="w-4 h-4 mr-1 sm:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                    Trả góp
                                </div>
                            </label>

                            <!-- Tất toán -->
                            <label class="relative z-10 cursor-pointer">
                                <input class="sr-only" type="radio" name="payment_method" value="Tất toán" required
                                    x-model="payment" />
                                <div class="flex items-center justify-center px-2 py-2 text-xs font-medium transition-colors duration-300 rounded-md sm:px-4 sm:text-sm"
                                    :class="payment === 'Tất toán' ? 'text-orange-600' : 'text-gray-500 hover:text-gray-700'">
                                    <svg class="w-4 h-4 mr-1 sm:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    Tất toán
                                </div>
                            </label>

                            <!-- Một phần -->
                            <label class="relative z-10 cursor-pointer">
                                <input class="sr-only" type="radio" name="payment_method" value="Một phần" required
                                    x-model="payment" />
                                <div class="flex items-center justify-center px-2 py-2 text-xs font-medium transition-colors duration-300 rounded-md sm:px-4 sm:text-sm"
                                    :class="payment === 'Một phần' ? 'text-orange-600' : 'text-gray-500 hover:text-gray-700'">
                                    <svg class="w-4 h-4 mr-1 sm:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                                    </svg>
                                    Một phần
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Ghi chú -->
                    <div class="form-group">
                        <label for="ztteam_note" class="block mb-1 text-sm font-medium text-gray-700">Ghi chú</label>
                        <textarea id="ztteam_note" name="note" rows="3"
                            placeholder="Ghi chú thêm (không bắt buộc)"
                            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-md resize-none focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500"></textarea>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200">
                    <button type="reset"
                        onclick="document.getElementById('ztteam-booking-modal').classList.add('hidden')"
                        class="px-5 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400">
                        Huỷ
                    </button>
                    <button type="submit"
                        class="px-5 py-2 text-sm font-medium text-white bg-orange-500 rounded-md hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
                        <span class="submit-text">Đặt lịch xem xe</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php get_footer(); ?>