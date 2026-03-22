<?php
/**
 * Variation Display Helpers
 * Keep code DRY and maintainable
 */

/**
 * Render variation selector
 */
function shop_render_variation_selector($product_id) {
    if (!shop_is_variable_product($product_id)) {
        return;
    }
    
    $all_variations = shop_get_all_variations($product_id);
    if (empty($all_variations)) {
        return;
    }
    
    $base_price = shop_get_product_price($product_id);
    ?>
    
    <div id="product-variations" class="my-6 space-y-4" 
         data-product-id="<?php echo $product_id; ?>" 
         data-base-price="<?php echo $base_price; ?>">
        
        <?php foreach ($all_variations as $type => $variations): ?>
            <?php shop_render_variation_group($type, $variations); ?>
        <?php endforeach; ?>
        
        <!-- Summary -->
        <div id="variation-summary" class="hidden p-4 mt-4 rounded-lg bg-gray-50">
            <div class="text-sm text-gray-600">
                <span class="font-medium">Đã chọn:</span>
                <span id="selected-variations-text"></span>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Render single variation group
 */
function shop_render_variation_group($type, $variations) {
    $labels = [
        'color' => 'Màu sắc',
        'size' => 'Kích thước',
        'material' => 'Chất liệu',
        'storage' => 'Dung lượng',
        'ram' => 'RAM'
    ];
    
    $label = $labels[$type] ?? ucfirst($type);
    ?>
    
    <div class="variation-group" data-attribute="<?php echo $type; ?>">
        <label class="block mb-3 text-sm font-medium text-gray-700">
            <?php echo $label; ?> <span class="text-red-500">*</span>
        </label>
        
        <div class="flex flex-wrap gap-2">
            <?php foreach ($variations as $index => $variation): ?>
                <?php shop_render_variation_option($type, $index, $variation); ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

/**
 * Render single variation option
 */
function shop_render_variation_option($type, $index, $variation) {
     /* Get all data in one place */
    $data = shop_get_variation_data($type, $variation);
    
     /* Build data attributes string */
    $data_attrs = '';
    foreach ($data as $key => $value) {
        if ($value !== '') {
            $data_attrs .= sprintf(' data-%s="%s"', $key, esc_attr($value));
        }
    }
    ?>
    
    <label class="relative cursor-pointer">
        <input type="radio" 
               name="variation_<?php echo $type; ?>" 
               value="<?php echo $index; ?>"
               <?php echo $data_attrs; ?>
               class="sr-only peer variation-input"
               onchange="handleVariationChange()">
        
        <?php if ($type === 'color' && !empty($data['color'])): ?>
            <!-- Color Swatch -->
            <span class="flex items-center justify-center w-10 h-10 transition-all border-2 border-gray-300 rounded-full peer-checked:border-emerald-500 peer-checked:ring-2 peer-checked:ring-emerald-200 hover:border-gray-400"
                  style="background-color: <?php echo $data['color']; ?>;"
                  title="<?php echo esc_attr($data['name']); ?>">
                <svg class="hidden w-5 h-5 text-white peer-checked:block" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            </span>
            <span class="block mt-1 text-xs text-center text-gray-600">
                <?php echo esc_html($data['name']); ?>
            </span>
        <?php else: ?>
            <!-- Button Style -->
            <span class="flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 transition-all bg-white border-2 border-gray-300 rounded-lg peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 hover:bg-gray-50">
                <?php echo esc_html($data['label'] ?: $data['name']); ?>
            </span>
        <?php endif; ?>
    </label>
    <?php
}

/**
 * Get variation data in unified format
 */
function shop_get_variation_data($type, $variation) {
    $prefix = $type . '_';
    
     /* Common data for all types */
    $data = [
        'attribute' => $type,
        'name' => $variation[$prefix . 'name'] ?? '',
        'label' => $variation[$prefix . 'label'] ?? '',
        'price-adjustment' => $variation[$prefix . 'price_adjustment'] ?? 0,
        'sku-suffix' => $variation[$prefix . 'sku_suffix'] ?? '',
        'stock' => $variation[$prefix . 'stock'] ?? 0,
    ];
    
     /* Add image if exists */
    if (!empty($variation[$prefix . 'image'])) {
        $data['image'] = wp_get_attachment_url($variation[$prefix . 'image'][0]);
    }
    
     /* Type-specific data */
    if ($type === 'color') {
        $data['color'] = $variation['color_value'] ?? '#ccc';
    }
    
    if ($type === 'size' && !empty($variation['size_measurements'])) {
        $data['measurements'] = $variation['size_measurements'];
    }
    
    return $data;
}
