<?php
/**
 * Customer Wishlist Page
 * Hiển thị sản phẩm yêu thích của customer
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

/** Kiểm tra authentication **/
ShopDashboardAuth::require_login();

$user_info = ShopDashboardAuth::get_current_user_info();
$customer_id = $user_info['id'];

/** Get customer wishlist **/
$wishlist_ids = get_user_meta($customer_id, 'shop_wishlist', true) ?: array();

/** Get wishlist products **/
$wishlist_products = array();
if (!empty($wishlist_ids)) {
    $wishlist_products = get_posts(array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'post__in' => $wishlist_ids,
        'posts_per_page' => -1,
        'orderby' => 'post__in'
    ));
}

/** Pagination **/
$page = $_GET['paged'] ?? 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

$total_items = count($wishlist_products);
$wishlist_products = array_slice($wishlist_products, $offset, $per_page);
$total_pages = ceil($total_items / $per_page);
?>

<div class="space-y-6">
    
    <!-- Page Header -->
    <div class="p-6 text-white shadow-sm bg-gradient-to-r from-primary-500 to-primary-600 dark:from-primary-600 dark:to-primary-700 rounded-xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="flex items-center text-2xl font-bold text-white">
                    <svg class="w-6 h-6 mr-3 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
                    </svg>
                    Sản Phẩm Yêu Thích
                </h1>
                <p class="mt-1 text-white">
                    Các sản phẩm yêu thích bạn đã lưu để xem sau
                </p>
            </div>
        </div>
    </div>
    
    <!-- Wishlist Items -->
    <?php if (!empty($wishlist_products)): ?>
    
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <?php foreach ($wishlist_products as $product): ?>
        <div class="overflow-hidden transition-shadow duration-300 bg-white shadow-sm dark:bg-gray-800 rounded-xl hover:shadow-lg group" 
             data-product-id="<?php echo $product->ID; ?>">
            
            <!-- Product Image -->
            <div class="relative overflow-hidden bg-gray-100 aspect-square dark:bg-gray-700">
                <?php if (has_post_thumbnail($product->ID)): ?>
                    <img src="<?php echo get_the_post_thumbnail_url($product->ID, 'medium'); ?>" 
                         alt="<?php echo esc_attr($product->post_title); ?>"
                         class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105">
                <?php else: ?>
                    <div class="flex items-center justify-center w-full h-full text-gray-400 dark:text-gray-500">
                        <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                <?php endif; ?>
                
                <!-- Remove from Wishlist Button -->
                <button onclick="removeFromWishlist(<?php echo $product->ID; ?>)" 
                        class="absolute z-10 p-2 text-gray-400 transition-colors duration-200 bg-white rounded-full shadow-md top-3 right-3 dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-red-900 hover:text-red-500"
                        title="Xóa khỏi danh sách yêu thích">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                
                <!-- Stock Status -->
                <div class="absolute z-10 top-3 left-3">
                    <?php if (shop_is_in_stock($product->ID)): ?>
                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full dark:bg-green-900 dark:text-green-200">
                        <div class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1"></div>
                        Còn Hàng
                    </span>
                    <?php else: ?>
                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full dark:bg-red-900 dark:text-red-200">
                        <div class="w-1.5 h-1.5 bg-red-400 rounded-full mr-1"></div>
                        Hết Hàng
                    </span>
                    <?php endif; ?>
                </div>

            </div>
            
            <!-- Product Info -->
            <div class="p-4">
                <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white line-clamp-2">
                    <a href="<?php echo get_permalink($product->ID); ?>" 
                       class="transition-colors duration-200 hover:text-primary-600 dark:hover:text-primary-400">
                        <?php echo esc_html($product->post_title); ?>
                    </a>
                </h3>
                
                <!-- Price -->
                <div class="mb-3">
                    <?php echo shop_get_price_html($product->ID); ?>
                </div>
                
                <!-- Product Meta -->
                <div class="flex items-center justify-between mb-4 text-sm text-gray-500 dark:text-gray-400">
                    <?php $sku = shop_get_product_sku($product->ID); ?>
                    <?php if ($sku): ?>
                    <span>SKU: <?php echo esc_html($sku); ?></span>
                    <?php endif; ?>
                    
                    <?php if (shop_is_featured($product->ID)): ?>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        Nổi Bật
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="px-6 py-4 bg-white shadow-sm dark:bg-gray-800 rounded-xl">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700 dark:text-gray-300">
                Hiển thị <?php echo $offset + 1; ?> đến <?php echo min($offset + $per_page, $total_items); ?> 
                trong tổng số <?php echo $total_items; ?> sản phẩm
            </div>
            <div class="flex space-x-2">
                <?php if ($page > 1): ?>
                <a href="<?php echo add_query_arg('paged', $page - 1); ?>" 
                   class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Trước
                </a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="<?php echo add_query_arg('paged', $i); ?>" 
                   class="px-3 py-2 text-sm font-medium <?php echo $i == $page ? 'text-white bg-primary-600' : 'text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700'; ?> rounded-md">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                <a href="<?php echo add_query_arg('paged', $page + 1); ?>" 
                   class="px-3 py-2 text-sm font-medium text-gray-500 bg-white rounded-md dark:text-gray-400 dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Tiếp
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    
    <!-- Empty Wishlist -->
    <div class="p-12 text-center bg-white shadow-sm dark:bg-gray-800 rounded-xl">
        <svg class="w-16 h-16 mx-auto mb-6 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
        </svg>
        <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">Danh sách yêu thích trống</h3>
        <p class="mb-6 text-gray-500 dark:text-gray-400">
            Khám phá các sản phẩm tuyệt vời và thêm vào danh sách yêu thích để lưu lại xem sau!
        </p>
        <a href="<?php echo home_url('/shop/'); ?>" 
           class="inline-flex items-center px-6 py-3 text-base font-medium text-white transition-colors duration-200 border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:ring-offset-gray-800">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
            </svg>
            Bắt Đầu Mua Sắm
        </a>
    </div>
    
    <?php endif; ?>
    
</div>

<script>
 if (typeof shop_ajax === 'undefined') {
    window.shop_ajax = {
        ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
        nonce: '<?php echo wp_create_nonce('shop_nonce'); ?>'
    };
}
/** Remove from wishlist **/
function removeFromWishlist(productId) {
    if (!confirm('Bạn có chắc muốn xóa sản phẩm này khỏi danh sách yêu thích?')) {
        return;
    }
    
    const productCard = document.querySelector(`[data-product-id="${productId}"]`);
    
    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action: 'remove_from_wishlist',
            product_id: productId,
            nonce: shop_ajax.nonce
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
/** Remove product card with animation **/
            productCard.style.transition = 'all 0.3s ease-out';
            productCard.style.transform = 'scale(0.8)';
            productCard.style.opacity = '0';
            
            setTimeout(() => {
                productCard.remove();
                
/** Check if wishlist is empty **/
                const remainingItems = document.querySelectorAll('[data-product-id]');
                if (remainingItems.length === 0) {
                    location.reload();
                }
            }, 300);
            
            showToast('Đã xóa khỏi danh sách yêu thích', 'success');
        } else {
            showToast(data.data.message || 'Lỗi khi xóa khỏi danh sách yêu thích', 'error');
        }
    })
    .catch(error => {
        showToast('Lỗi khi xóa khỏi danh sách yêu thích', 'error');
    });
}


function addAllToCart() {
    if (!confirm('Thêm tất cả sản phẩm yêu thích vào giỏ hàng?')) {
        return;
    }
    
    const productIds = Array.from(document.querySelectorAll('[data-product-id]'))
        .map(element => element.getAttribute('data-product-id'));
    
    let addedCount = 0;
    let totalItems = productIds.length;
    
    productIds.forEach(productId => {
        fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                action: 'add_to_cart',
                product_id: productId,
                quantity: 1,
                nonce: shop_ajax.nonce
            })
        })
        .then(response => response.json())
        .then(data => {
            addedCount++;
            if (addedCount === totalItems) {
                showToast(`Đã thêm ${totalItems} sản phẩm vào giỏ hàng!`, 'success');
            }
        })
        .catch(error => {
            console.error('Lỗi khi thêm sản phẩm vào giỏ hàng:', error);
        });
    });
}

</script>
