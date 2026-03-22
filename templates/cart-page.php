<?php
/**
 * Cart Page Template
 * Template cho trang giỏ hàng
 */

get_header();

$cart_items = $_SESSION['shop_cart'] ?? array();
$cart_total = 0;
?>

<div class="min-h-screen">
    
    <!-- Header -->
    <div class="bg-white border-b border-gray-200 shadow-sm ">
        <div class="px-4 py-6 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="flex items-center text-2xl font-bold text-gray-900 ">
                        Giỏ hàng
                    </h1>
                    <p class="mt-1 text-sm text-gray-600 ">
                        <?php echo count($cart_items); ?> sản phẩm trong giỏ hàng
                    </p>
                </div>
                
                <!-- Continue Shopping -->
                <a href="<?php echo home_url('/shop/'); ?>" 
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 transition-colors duration-200 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.707 14.707a1 1 0 01-1.414 0L3 11.414V13a1 1 0 11-2 0V9a1 1 0 011-1h4a1 1 0 110 2H4.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                    </svg>
                    Tiếp tục mua sắm
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-4xl px-8 mx-auto sm:px-6 lg:px-8">
        <?php shop_render_order_progress('cart'); ?>
    </div>

    <div class="px-4 py-8 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <?php if (!empty($cart_items)): ?>
        
        <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 lg:items-start xl:gap-x-16">
            
            <div class="lg:col-span-7">
                <div class="overflow-hidden bg-white shadow-sm rounded-xl">
                    
                    <div class="px-6 py-4 border-b border-gray-200 rounded-t-xl bg-gradient-to-r from-gray-50 to-gray-100 ">
                        <h2 class="text-lg font-semibold text-gray-900 ">Sản phẩm trong giỏ</h2>
                    </div>
                    
                    <div class="divide-y divide-gray-200 ">
                        <?php foreach ($cart_items as $item_id => $item): 
                            $product = get_post($item['product_id']);
                            
                            $price = isset($item['variation_price']) 
                                ? $item['variation_price'] 
                                : shop_get_product_price($item['product_id']);
                            
                            $item_total = $price * $item['quantity'];
                            $cart_total += $item_total;
                        ?>
                        <div class="items-center hidden p-6 space-x-4 lg:flex" data-item-id="<?php echo $item_id; ?>">
                            
                            <div class="flex-shrink-0 w-20 h-20 overflow-hidden bg-gray-100 rounded-lg">
                                <?php if (has_post_thumbnail($product->ID)): ?>
                                    <img src="<?php echo get_the_post_thumbnail_url($product->ID, 'thumbnail'); ?>" 
                                         alt="<?php echo esc_attr($product->post_title); ?>"
                                         class="object-cover w-full h-full">
                                <?php else: ?>
                                    <div class="flex items-center justify-center w-full h-full text-gray-400">
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-medium text-gray-900 truncate ">
                                    <a href="<?php echo get_permalink($product->ID); ?>" class="hover:text-primary-600">
                                        <?php echo esc_html($product->post_title); ?>
                                    </a>
                                </h3>
                                
                                <?php if (!empty($item['variation_text'])): ?>
                                <div class="mt-1 text-sm text-gray-600">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-gray-100">
                                        <?php echo esc_html($item['variation_text']); ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                                
                                <p class="mt-1 text-sm text-gray-500 ">
                                    Mã SP: <?php 
                                    if (!empty($item['variations'])) {
                                        echo esc_html(shop_generate_variation_sku($product->ID, $item['variations']));
                                    } else {
                                        echo shop_get_product_sku($product->ID) ?: 'N/A';
                                    }
                                    ?>
                                </p>
                                
                                <p class="mt-2 text-lg font-semibold text-gray-900 ">
                                    <?php 
                                    $display_price = isset($item['variation_price']) 
                                        ? $item['variation_price'] 
                                        : shop_get_product_price($product->ID);
                                    echo shop_format_price($display_price); 
                                    ?>
                                </p>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <button type="button" 
                                        onclick="updateQuantity('<?php echo $item_id; ?>', -1)"
                                        class="flex items-center justify-center w-5 h-5 text-gray-600 border border-gray-300 rounded-full hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    -
                                </button>
                                
                                <span class="text-lg font-medium text-gray-900 min-w-[2rem] text-center" id="qty-<?php echo $item_id; ?>">
                                    <?php echo $item['quantity']; ?>
                                </span>
                                
                                <button type="button" 
                                        onclick="updateQuantity('<?php echo $item_id; ?>', 1)"
                                        class="flex items-center justify-center w-5 h-5 text-gray-600 border border-gray-300 rounded-full hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    +
                                </button>
                            </div>
                            
                            <div class="text-right">
                                <p class="text-lg font-semibold text-red-700 " id="total-<?php echo $item_id; ?>">
                                    <?php echo shop_format_price($item_total); ?>
                                </p>
                                <button type="button" 
                                        onclick="removeItem('<?php echo $item_id; ?>')"
                                        class="flex items-center mt-1 text-sm text-red-600 hover:text-red-800">
                                    Xóa
                                </button>
                            </div>
                            
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                </div>
            </div>
            
            <div class="mt-8 lg:col-span-5 lg:mt-0">
                <div class="sticky bg-white shadow-sm rounded-xl top-8">
                    
                    <div class="px-6 py-4 border-b border-gray-200 rounded-t-xl bg-gradient-to-r from-gray-50 to-gray-100 ">
                        <h2 class="text-lg font-semibold text-gray-900 ">Tóm tắt đơn hàng</h2>
                    </div>
                    
                    <div class="p-6">
                        
                        <div class="flex items-center justify-between py-3">
                            <span class="text-gray-600 ">Tạm tính</span>
                            <span class="text-lg font-medium text-red-900 " id="cart-subtotal">
                                <?php echo shop_format_price($cart_total); ?>
                            </span>
                        </div>
                        
                        <div class="flex items-center justify-between py-4">
                            <span class="text-xl font-semibold text-gray-900 ">Tổng cộng</span>
                            <span class="text-2xl font-bold text-primary-600 " id="cart-total">
                                <?php echo shop_format_price($cart_total); ?>
                            </span>
                        </div>
                        
                        <div class="mt-6">
                            <a href="<?php echo home_url('/checkout/'); ?>" 
                               class="flex items-center justify-center w-full px-4 py-3 text-base font-medium text-white transition-colors duration-200 bg-emerald-600 border border-transparent rounded-md shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                                Tiến hành thanh toán
                            </a>
                        </div>
                        
                        <div class="flex items-center justify-center mt-4 text-sm text-gray-500">
                            Thanh toán an toàn với mã hóa SSL
                        </div>
                        
                    </div>
                    
                </div>
            </div>
            
        </div>
        
        <?php else: ?>
        
        <div class="py-16 text-center">
            <div class="max-w-md mx-auto">
                <h2 class="mb-4 text-2xl font-bold text-gray-900">Giỏ hàng của bạn đang trống</h2>
                <p class="mb-8 text-gray-600">
                    Có vẻ bạn chưa thêm sản phẩm nào vào giỏ hàng. Hãy bắt đầu mua sắm ngay!
                </p>
                <a href="<?php echo home_url('/shop/'); ?>" 
                   class="inline-flex items-center px-6 py-3 text-base font-medium text-white transition-colors duration-200 border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    Bắt đầu mua sắm
                </a>
            </div>
        </div>
        
        <?php endif; ?>
        
    </div>
    
</div>

<script>

function updateQuantity(itemId, change) {

    const qtyElement = document.getElementById('qty-' + itemId);
    const totalElement = document.getElementById('total-' + itemId);

    const currentQty = parseInt(qtyElement.textContent);
    const newQty = Math.max(1, currentQty + change);

    qtyElement.textContent = newQty;

    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {

        method: 'POST',
        headers: {

            'Content-Type': 'application/x-www-form-urlencoded',

        },

        body: new URLSearchParams({

            action: 'update_cart_quantity',
            item_id: itemId,
            quantity: newQty,
            nonce: '<?php echo wp_create_nonce('shop_cart_nonce'); ?>'

        })

    })

    .then(response => response.json())

    .then(data => {

        if (data.success) {

            totalElement.textContent = data.data.item_total;

            updateCartTotals(data.data.cart_total);

            showToast('Cập nhật giỏ hàng thành công', 'success');

        } else {

            qtyElement.textContent = currentQty;

            showToast('Lỗi khi cập nhật giỏ hàng', 'error');

        }

    })

}

function removeItem(itemId) {

    if (!confirm('Bạn có chắc muốn xóa sản phẩm này?')) return;

    const itemElement = document.querySelector(`[data-item-id="${itemId}"]`);

    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {

        method: 'POST',
        headers: {

            'Content-Type': 'application/x-www-form-urlencoded',

        },

        body: new URLSearchParams({

            action: 'remove_cart_item',
            item_id: itemId,
            nonce: '<?php echo wp_create_nonce('shop_cart_nonce'); ?>'

        })

    })

    .then(response => response.json())

    .then(data => {

        if (data.success) {

            itemElement.remove();

            updateCartTotals(data.data.cart_total);

            showToast('Đã xóa sản phẩm khỏi giỏ hàng', 'success');

            if (data.data.cart_count === 0) location.reload();

        } else {

            showToast('Lỗi khi xóa sản phẩm', 'error');

        }

    });

}

</script>

<?php get_footer(); ?>