<?php
/**
 * Product Archive Template
 * Template cho archive sản phẩm và taxonomy
 */

get_header();

$queried_object      = get_queried_object();
$is_product_category = is_tax( 'product_cat' );
$is_product_tag      = is_tax( 'product_tag' );
$is_product_brand    = is_tax( 'ztteam_product_brand' );
$current_term        = null;

if ( $is_product_category || $is_product_tag || $is_product_brand ) {
    $current_term = $queried_object;
}
$args = array(
    'post_type' => 'product',
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC' 
);
if ($current_term) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => $current_term->taxonomy,
            'field' => 'term_id',
            'terms' => $current_term->term_id,
        ),
    );
}


$products_query = new WP_Query($args);
?>

<div class="min-h-screen transition-colors duration-200 bg-gray-50 ">
    <!-- Breadcrumb -->
    <?php d3v_breadcrumb();?>
    
    <!-- Main Content -->
    <div class="px-4 py-2 mx-auto max-w-7xl sm:px-0">
        <div class="flex flex-col gap-0 sm:gap-8 lg:flex-row">
            
            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-1/4 order-2 lg:order-1">
                <?php get_sidebar();?>
            </aside>
            
            <!-- Products Grid -->
            <div class="w-full lg:w-3/4 order-1 lg:order-2">
                <!-- Page Title -->
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h1 class="text-3xl font-bold text-transparent font-lexend bg-gradient-to-r from-primary to-primary-dark bg-clip-text">
                            <?php
                            if ($current_term) {
                                echo esc_html($current_term->name);
                            } else {
                                echo 'Tất cả sản phẩm';
                            }
                            ?>
                        </h1>
                        
                    </div>
                    
                </div>
                <?php if ($current_term && !empty($current_term->description)): ?>
                    <div class="relative my-4">
                    <!-- Content container -->
                    <div id="term-description" class="relative p-3 overflow-hidden text-gray-600 transition-all duration-300 bg-white rounded-lg max-h-32">
                        <?php echo apply_filters('term_description', $current_term->description); ?>
                        
                        <!-- Gradient overlay khi thu gọn -->
                        <div id="gradient-overlay" class="absolute bottom-0 left-0 right-0 h-16 pointer-events-none bg-gradient-to-t from-white to-transparent"></div>
                    </div>
                    
                    <!-- Toggle button -->
                    <div class="flex justify-center">
                        <button 
                            onclick="toggleDescription()"
                            id="toggle-btn"
                            class="flex items-center gap-1 px-3 py-2 mt-2 text-sm font-medium text-white transition-colors duration-200 rounded-full bg-brand-primary hover:text-emerald-200">
                            <span id="toggle-text">Xem thêm</span>
                            <svg id="toggle-icon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <script>
                function toggleDescription() {
                    const content = document.getElementById('term-description');
                    const gradient = document.getElementById('gradient-overlay');
                    const toggleText = document.getElementById('toggle-text');
                    const toggleIcon = document.getElementById('toggle-icon');
                    const toggleBtn = document.getElementById('toggle-btn');
                    
                    const isExpanded = content.classList.contains('max-h-none');
                    
                    if (isExpanded) {
                        content.classList.remove('max-h-none');
                        content.classList.add('max-h-32');
                        gradient.classList.remove('hidden');
                        toggleText.textContent = 'Xem thêm';
                        toggleIcon.classList.remove('rotate-180');
                    } else {
                        content.classList.remove('max-h-32');
                        content.classList.add('max-h-none');
                        gradient.classList.add('hidden');
                        toggleText.textContent = 'Thu gọn';
                        toggleIcon.classList.add('rotate-180');
                    }
                }

                document.addEventListener('DOMContentLoaded', function() {
                    const content = document.getElementById('term-description');
                    const toggleBtn = document.getElementById('toggle-btn');
                    
                    content.classList.add('max-h-none');
                    const actualHeight = content.scrollHeight;
                    content.classList.remove('max-h-none');
                    
                    if (actualHeight <= 128) {
                        toggleBtn.classList.add('hidden');
                        document.getElementById('gradient-overlay').classList.add('hidden');
                        content.classList.remove('max-h-32');
                        content.classList.add('max-h-none');
                    }
                });
                </script>
                <?php endif; ?>
                <!-- ZTTeam Product Filter -->
                <div class="p-4 mb-6 bg-white rounded-lg shadow-sm" id="ztteam-product-filter">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">

                        <!-- Tìm kiếm -->
                        <div>
                            <label class="block mb-1 text-xs font-medium text-gray-500">Tìm kiếm</label>
                            <input type="text"
                                   id="ztteam-filter-search"
                                   placeholder="Nhập tên sản phẩm..."
                                   class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-700 focus:outline-none focus:border-primary"
                                   autocomplete="off">
                        </div>

                        <!-- Danh mục -->
                        <div>
                            <label class="block mb-1 text-xs font-medium text-gray-500">Danh mục</label>
                            <select id="ztteam-filter-cat" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-700 focus:outline-none focus:border-primary">
                                <option value="">Tất cả danh mục</option>
                                <?php
                                $ztteam_filter_cats = get_terms(array(
                                    'taxonomy'   => 'product_cat',
                                    'hide_empty' => true,
                                    'parent'     => 0,
                                    'orderby'    => 'name',
                                    'order'      => 'ASC',
                                ));
                                if (!empty($ztteam_filter_cats) && !is_wp_error($ztteam_filter_cats)) :
                                    foreach ($ztteam_filter_cats as $ztteam_fcat) :
                                        $ztteam_fcat_selected = ($current_term && $current_term->taxonomy === 'product_cat' && $current_term->term_id == $ztteam_fcat->term_id) ? ' selected' : '';
                                ?>
                                    <option value="<?php echo esc_attr($ztteam_fcat->term_id); ?>"<?php echo $ztteam_fcat_selected; ?>>
                                        <?php echo esc_html($ztteam_fcat->name); ?>
                                    </option>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                            </select>
                        </div>

                        <!-- Thương hiệu -->
                        <div>
                            <label class="block mb-1 text-xs font-medium text-gray-500">Thương hiệu</label>
                            <select id="ztteam-filter-brand" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-700 focus:outline-none focus:border-primary">
                                <option value="">Tất cả thương hiệu</option>
                                <?php
                                $ztteam_filter_brands = get_terms(array(
                                    'taxonomy'   => 'ztteam_product_brand',
                                    'hide_empty' => true,
                                    'orderby'    => 'name',
                                    'order'      => 'ASC',
                                ));
                                if (!empty($ztteam_filter_brands) && !is_wp_error($ztteam_filter_brands)) :
                                    foreach ($ztteam_filter_brands as $ztteam_fbrand) :
                                ?>
                                    <option value="<?php echo esc_attr($ztteam_fbrand->slug); ?>">
                                        <?php echo esc_html($ztteam_fbrand->name); ?>
                                    </option>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                            </select>
                        </div>

                        <!-- Khoảng giá -->
                        <div>
                            <label class="block mb-1 text-xs font-medium text-gray-500">Khoảng giá</label>
                            <select id="ztteam-filter-price" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg bg-gray-50 text-gray-700 focus:outline-none focus:border-primary">
                                <option value="">Tất cả mức giá</option>
                                <option value="0-1000000">Dưới 1 triệu</option>
                                <option value="1000000-5000000">1 - 5 triệu</option>
                                <option value="5000000-10000000">5 - 10 triệu</option>
                                <option value="10000000-20000000">10 - 20 triệu</option>
                                <option value="20000000-50000000">20 - 50 triệu</option>
                                <option value="50000000-0">Trên 50 triệu</option>
                            </select>
                        </div>

                        <!-- Xóa bộ lọc -->
                        <div class="flex items-end col-span-1 sm:col-span-2 lg:col-span-1">
                            <button id="ztteam-filter-clear"
                                    class="w-full px-3 py-2 text-sm font-medium text-gray-600 transition-colors duration-200 border border-gray-200 rounded-lg hover:bg-gray-100 hover:text-gray-900">
                                Xóa bộ lọc
                            </button>
                        </div>

                    </div>
                </div>

                <?php
                /**
                 * Subcategory Filter - Hiển thị danh mục con khi đang ở trang danh mục
                 */
                if ($current_term && $current_term->taxonomy === 'product_cat') :

                    $ztteam_subcategories = get_terms(array(
                        'taxonomy'   => 'product_cat',
                        'hide_empty' => true,
                        'parent'     => $current_term->term_id,
                        'orderby'    => 'name',
                        'order'      => 'ASC',
                    ));

                    /** Nếu đang ở subcategory, lấy siblings (cùng cha) */
                    if (empty($ztteam_subcategories) || is_wp_error($ztteam_subcategories)) {
                        if ($current_term->parent > 0) {
                            $ztteam_subcategories = get_terms(array(
                                'taxonomy'   => 'product_cat',
                                'hide_empty' => true,
                                'parent'     => $current_term->parent,
                                'orderby'    => 'name',
                                'order'      => 'ASC',
                            ));
                        }
                    }

                    if (!empty($ztteam_subcategories) && !is_wp_error($ztteam_subcategories)) :
                        /** Xác định parent term để link "Tất cả" trỏ về đúng */
                        $ztteam_parent_term_id = ($current_term->parent > 0) ? $current_term->parent : $current_term->term_id;
                        $ztteam_parent_term    = get_term($ztteam_parent_term_id, 'product_cat');
                        $ztteam_is_viewing_parent = ($current_term->term_id === $ztteam_parent_term_id);
                ?>
                <div class="mb-6">
                    <div class="flex flex-wrap items-center gap-3">

                        <!-- Tất cả -->
                        <a href="<?php echo esc_url(get_term_link($ztteam_parent_term)); ?>"
                           class="flex flex-col items-center gap-1.5 p-2 rounded-lg border-2 transition-all duration-200 <?php echo $ztteam_is_viewing_parent ? 'border-primary bg-primary/5' : 'border-transparent bg-white hover:border-primary'; ?>">
                            <div class="flex items-center justify-center w-16 h-10">
                                <span class="text-lg leading-none text-gray-400 material-symbols-outlined">category</span>
                            </div>
                            <span class="text-xs font-semibold <?php echo $ztteam_is_viewing_parent ? 'text-primary' : 'text-gray-500'; ?>">Tất cả</span>
                        </a>

                        <?php foreach ($ztteam_subcategories as $ztteam_subcat) :
                            $ztteam_thumb_id  = get_term_meta($ztteam_subcat->term_id, 'thumbnail_id', true);
                            $ztteam_thumb_url = $ztteam_thumb_id ? wp_get_attachment_image_url($ztteam_thumb_id, 'thumbnail') : '';
                            $ztteam_is_active = ($current_term->term_id === $ztteam_subcat->term_id);
                        ?>
                            <a href="<?php echo esc_url(get_term_link($ztteam_subcat)); ?>"
                               class="flex flex-col items-center gap-1.5 p-2 rounded-lg border-2 transition-all duration-200 shadow-sm <?php echo $ztteam_is_active ? 'border-primary bg-primary/5 shadow-md' : 'border-transparent bg-white hover:border-primary hover:shadow-md'; ?>"
                               title="<?php echo esc_attr($ztteam_subcat->name); ?>">
                                <div class="flex items-center justify-center w-16 h-10 overflow-hidden">
                                    <?php if ($ztteam_thumb_url) : ?>
                                        <img src="<?php echo esc_url($ztteam_thumb_url); ?>"
                                             alt="<?php echo esc_attr($ztteam_subcat->name); ?>"
                                             class="object-contain w-full h-full">
                                    <?php else : ?>
                                        <span class="text-lg leading-none text-gray-400 material-symbols-outlined">category</span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-xs text-gray-500 transition-colors duration-200 max-w-[70px] truncate <?php echo $ztteam_is_active ? 'text-primary font-semibold' : 'hover:text-primary'; ?>">
                                    <?php echo esc_html($ztteam_subcat->name); ?>
                                </span>
                            </a>
                        <?php endforeach; ?>

                    </div>
                </div>
                <?php
                    endif;
                endif;
                ?>

                <!-- Sorting Bar -->
                <div class="p-3 mb-6 bg-gray-100 rounded-lg shadow-sm sm:p-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <!-- Results Count -->
                        <div id="products-counter" class="text-xs text-gray-600 sm:text-sm">
                            Hiển thị <?php echo $products_query->post_count; ?> trong <?php echo $products_query->found_posts; ?> sản phẩm
                        </div>

                        <!-- Controls -->
                        <div class="flex items-center justify-between gap-3 sm:justify-end">

                            <!-- View Mode Toggle -->
                            <div class="flex items-center gap-1 p-1 bg-gray-100 rounded-lg" id="ztteam-view-toggle">
                                <button class="p-2 text-white transition-colors rounded shadow-sm bg-primary ztteam-view-btn" data-view="grid" title="Dạng lưới">
                                    <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4">
                                        <rect x="3" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="3" width="7" height="7"></rect>
                                        <rect x="14" y="14" width="7" height="7"></rect>
                                        <rect x="3" y="14" width="7" height="7"></rect>
                                    </svg>
                                </button>
                                <button class="p-2 text-gray-600 transition-colors rounded ztteam-view-btn hover:text-primary" data-view="list" title="Dạng danh sách">
                                    <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4">
                                        <line x1="8" y1="6" x2="21" y2="6"></line>
                                        <line x1="8" y1="12" x2="21" y2="12"></line>
                                        <line x1="8" y1="18" x2="21" y2="18"></line>
                                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                                    </svg>
                                </button>
                                <button class="p-2 text-gray-600 transition-colors rounded ztteam-view-btn hover:text-primary" data-view="compact" title="Dạng thu gọn">
                                    <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4">
                                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                        <polyline points="2 17 12 22 22 17"></polyline>
                                        <polyline points="2 12 12 17 22 12"></polyline>
                                    </svg>
                                </button>
                            </div>

                            <!-- Sort -->
                            <select id="product-sort" onchange="sortProducts(this.value)"
                                    class="px-3 py-2 text-xs bg-white border border-gray-200 rounded-lg sm:text-sm text-gray-700 focus:outline-none focus:border-primary">
                                <option value="date-desc">Mới nhất</option>
                                <option value="date-asc">Cũ nhất</option>
                                <option value="price-asc">Giá: Thấp → Cao</option>
                                <option value="price-desc">Giá: Cao → Thấp</option>
                                <option value="title-asc">Tên: A → Z</option>
                                <option value="title-desc">Tên: Z → A</option>
                            </select>

                        </div>

                    </div>
                </div>

                
                <!-- Products Container -->
                <div id="products-container">
                    
                    <!-- Loading Skeleton (hidden by default) -->
                    <div id="loading-skeleton" class="hidden">
                        <div class="grid grid-cols-2 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                            <?php for($i = 0; $i < 8; $i++): ?>
                            <div class="animate-pulse">
                                <div class="mb-4 bg-gray-200 rounded-xl aspect-square"></div>
                                <div class="space-y-2">
                                    <div class="w-3/4 h-4 bg-gray-200 rounded "></div>
                                    <div class="w-1/2 h-4 bg-gray-200 rounded "></div>
                                    <div class="w-1/3 h-6 bg-gray-200 rounded "></div>
                                </div>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <!-- Products Grid -->
                    <?php if ($products_query->have_posts()): ?>
                    <div id="products-grid" class="grid grid-cols-2 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <?php while ($products_query->have_posts()): $products_query->the_post(); ?>
                            <?php get_template_part('shop/templates/parts/product-card', null, array('product_id' => get_the_ID())); ?>
                        <?php endwhile; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <div id="ztteam-pagination"></div>
                    <!-- Load More Button -->
                    <?php if ($products_query->max_num_pages > 1): ?>
                    <div class="flex justify-center mt-8">
                        <button id="load-more-btn" 
                                class="inline-flex items-center px-6 py-3 text-sm font-medium text-white transition-all duration-200 border border-transparent rounded-full bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary disabled:opacity-50 disabled:cursor-not-allowed"
                                data-page="1"
                                data-max-pages="<?php echo $products_query->max_num_pages; ?>"
                                onclick="loadMoreProducts()">
                            <span id="load-more-text">Xem thêm sản phẩm</span>
                            <svg id="load-more-icon" class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                            <!-- Loading spinner (hidden by default) -->
                            <svg id="load-more-spinner" class="hidden w-4 h-4 ml-2 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                    <?php endif; ?>
                    <?php else: ?>
                    <!-- No Products Found -->
                    <div class="py-12 text-center">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2m-6 0H6"></path>
                        </svg>
                        <h3 class="mb-2 text-lg font-medium text-gray-900">Không tìm thấy sản phẩm</h3>
                        <p class="mb-4 text-gray-500">
                            Hãy thử điều chỉnh bộ lọc hoặc tìm kiếm để tìm sản phẩm phù hợp.
                        </p>
                        <a href="<?php echo get_post_type_archive_link('product'); ?>" 
                           class="inline-flex items-center px-4 py-2 text-sm font-medium text-white border border-transparent rounded-full bg-primary hover:bg-primary-dark">
                            Xóa bộ lọc
                        </a>
                    </div>
                    <?php endif; ?>
                    
                </div>
                
            </div>
            
        </div>
    </div>
    
</div>

<script>
let isLoadingMore = false;

/** ZTTeam Archive Global State */
const ztteamCurrentTerm = <?php echo $current_term ? json_encode(array(
    'taxonomy' => $current_term->taxonomy,
    'term_id'  => $current_term->term_id,
)) : 'null'; ?>;

function loadMoreProducts() {
    if (isLoadingMore) return;
    
    const button = document.getElementById('load-more-btn');
    const currentPage = parseInt(button.dataset.page);
    const maxPages = parseInt(button.dataset.maxPages);
    const text = document.getElementById('load-more-text');
    const icon = document.getElementById('load-more-icon');
    const spinner = document.getElementById('load-more-spinner');
    
    /** Check if we've reached the last page */
    if (currentPage >= maxPages) {
        button.classList.add('hidden');
        return;
    }
    
    /** Set loading state */
    isLoadingMore = true;
    button.disabled = true;
    text.textContent = 'Đang tải...';
    icon.classList.add('hidden');
    spinner.classList.remove('hidden');
    
    /** Prepare body params */
    const bodyParams = {
        action:    'load_more_products',
        page:      currentPage + 1,
        view_mode: ztteamCurrentView,
        nonce:     shop_ajax.nonce,
    };
    
    /** Add taxonomy data if exists */
    if (ztteamCurrentTerm) {
        bodyParams.taxonomy = ztteamCurrentTerm.taxonomy;
        bodyParams.term_id = ztteamCurrentTerm.term_id;
    }
    
    /** Fetch more products */
    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(bodyParams)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            /** Append new products to grid */
            const productsGrid = document.getElementById('products-grid');
            productsGrid.insertAdjacentHTML('beforeend', data.data.html);
            
            /** Update products counter */
            updateProductsCounter(
                document.querySelectorAll('#products-grid > *').length,
                data.data.found_posts
            );
            
            /** Update button state */
            button.dataset.page = currentPage + 1;
            
            /** Check if we've reached the last page */
            if ((currentPage + 1) >= maxPages) {
                button.classList.add('hidden');
            } else {
                /** Reset button state */
                text.textContent = 'Xem thêm sản phẩm';
                icon.classList.remove('hidden');
                spinner.classList.add('hidden');
                button.disabled = false;
            }
            
            /** Show success message */
            showToast(`Đã tải thêm ${data.data.count} sản phẩm`, 'success');
            
        } else {
            showToast('Không có sản phẩm nào để tải thêm', 'info');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra khi tải sản phẩm', 'error');
    })
    .finally(() => {
        /** Always reset loading state */
        isLoadingMore = false;
        text.textContent = 'Xem thêm sản phẩm';
        icon.classList.remove('hidden');
        spinner.classList.add('hidden');
        button.disabled = false;
    });
}

/**
 * Update products counter
 *
 * @param {number} newCount    - Số sản phẩm hiển thị hiện tại
 * @param {number} totalFound  - Tổng số sản phẩm tìm được
 */
function updateProductsCounter(newCount, totalFound) {
    const counter = document.getElementById('products-counter');
    if (counter) {
        counter.innerHTML = `Hiển thị ${newCount} trong ${totalFound} sản phẩm`;
    }
}
/**
 * Sort products functionality
 */
function sortProducts(sortValue) {
    showLoadingSkeleton();

    const bodyParams = {
        action:    'sort_products',
        sort:      sortValue,
        view_mode: ztteamCurrentView,
        nonce:     shop_ajax.nonce,
    };

    if (ztteamCurrentTerm) {
        bodyParams.taxonomy = ztteamCurrentTerm.taxonomy;
        bodyParams.term_id  = ztteamCurrentTerm.term_id;
    }

    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams(bodyParams)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const productsGrid = document.getElementById('products-grid');
            productsGrid.innerHTML = data.data.html;
            updateProductsCounter(data.data.count, data.data.found_posts);
            updateLoadMoreButton(data.data.max_pages);
            showToast(`Đã sắp xếp ${data.data.found_posts} sản phẩm`, 'success');
        } else {
            showToast('Có lỗi xảy ra khi sắp xếp', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra khi sắp xếp sản phẩm', 'error');
    })
    .finally(() => {
        hideLoadingSkeleton();
    });
}


/**
 * Show loading skeleton
 */
function showLoadingSkeleton() {
    const productsGrid = document.getElementById('products-grid');
    const loadingSkeleton = document.getElementById('loading-skeleton');
    
    if (productsGrid && loadingSkeleton) {
        productsGrid.classList.add('hidden');
        loadingSkeleton.classList.remove('hidden');
    }
}

/**
 * Hide loading skeleton
 */
function hideLoadingSkeleton() {
    const productsGrid = document.getElementById('products-grid');
    const loadingSkeleton = document.getElementById('loading-skeleton');
    
    if (productsGrid && loadingSkeleton) {
        productsGrid.classList.remove('hidden');
        loadingSkeleton.classList.add('hidden');
    }
}

/**
 * Update load more button after sort
 */
function updateLoadMoreButton(maxPages) {
    const button = document.getElementById('load-more-btn');
    if (button) {
        button.dataset.page = '1';
        button.dataset.maxPages = maxPages;
        
        if (maxPages > 1) {
            button.classList.remove('hidden');
            button.disabled = false;
            document.getElementById('load-more-text').textContent = 'Xem thêm sản phẩm';
            document.getElementById('load-more-icon').classList.remove('hidden');
            document.getElementById('load-more-spinner').classList.add('hidden');
        } else {
            button.classList.add('hidden');
        }
    }
}
/**
 * ZTTeam View Mode
 */
let ztteamCurrentView = localStorage.getItem('ztteam_view_mode') || 'grid';

/**
 * Switch view mode - gọi AJAX lấy HTML mới từ template tương ứng
 * @param {string} mode - grid | list | compact
 */
function ztteamSwitchView(mode, force) {
    if (mode === ztteamCurrentView && !force) return;

    ztteamCurrentView = mode;
    localStorage.setItem('ztteam_view_mode', mode);
    ztteamSetActiveViewBtn(mode);
    ztteamUpdateGridClasses(mode);

    showLoadingSkeleton();

    /** Lấy sort hiện tại */
    const sortEl = document.getElementById('product-sort');
    const sortValue = sortEl ? sortEl.value : 'date-desc';

    const bodyParams = {
        action:    'sort_products',
        sort:      sortValue,
        view_mode: mode,
        nonce:     shop_ajax.nonce,
    };

    if (ztteamCurrentTerm) {
        bodyParams.taxonomy = ztteamCurrentTerm.taxonomy;
        bodyParams.term_id  = ztteamCurrentTerm.term_id;
    }

    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams(bodyParams)
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success) {
            document.getElementById('products-grid').innerHTML = data.data.html;
            updateProductsCounter(data.data.count, data.data.found_posts);
            updateLoadMoreButton(data.data.max_pages);
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra', 'error');
    })
    .finally(function() {
        hideLoadingSkeleton();
    });
}

/**
 * Set active state cho view buttons
 * @param {string} mode - grid | list | compact
 */
function ztteamSetActiveViewBtn(mode) {
    document.querySelectorAll('.ztteam-view-btn').forEach(function(btn) {
        if (btn.dataset.view === mode) {
            btn.classList.add('bg-primary', 'text-white', 'shadow-sm');
            btn.classList.remove('text-gray-600', 'hover:text-primary');
        } else {
            btn.classList.remove('bg-primary', 'text-white', 'shadow-sm');
            btn.classList.add('text-gray-600', 'hover:text-primary');
        }
    });
}

/**
 * Update grid container classes theo view mode
 * @param {string} mode - grid | list | compact
 */
function ztteamUpdateGridClasses(mode) {
    const grid = document.getElementById('products-grid');
    if (!grid) return;

    /** Remove all layout classes */
    grid.className = '';

    if (mode === 'grid') {
        grid.className = 'grid grid-cols-2 gap-3 sm:grid-cols-2 lg:grid-cols-4';
    } else if (mode === 'list') {
        grid.className = 'flex flex-col gap-4';
    } else if (mode === 'compact') {
        grid.className = 'grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-5';
    }
}

/** Bind click events */
document.querySelectorAll('.ztteam-view-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        ztteamSwitchView(this.dataset.view);
    });
});
/** Restore saved view mode on load */
ztteamSetActiveViewBtn(ztteamCurrentView);
ztteamUpdateGridClasses(ztteamCurrentView);
document.addEventListener('DOMContentLoaded', function() {
    if (ztteamCurrentView !== 'grid') {
        ztteamSwitchView(ztteamCurrentView, true);
    }
});
/**
 * ZTTeam Product Filter
 */
(function() {
    const ztteamFilterSearch = document.getElementById('ztteam-filter-search');
    const ztteamFilterCat    = document.getElementById('ztteam-filter-cat');
    const ztteamFilterBrand  = document.getElementById('ztteam-filter-brand');
    const ztteamFilterPrice  = document.getElementById('ztteam-filter-price');
    const ztteamFilterClear  = document.getElementById('ztteam-filter-clear');

    if (!ztteamFilterSearch) return;

    let ztteamFilterTimer = null;

    /**
     * Lấy tất cả giá trị filter hiện tại
     * @return {object}
     */
    function ztteamGetFilterValues() {
        const priceVal = ztteamFilterPrice.value;
        let minPrice   = '';
        let maxPrice   = '';

        if (priceVal) {
            const priceParts = priceVal.split('-');
            minPrice = priceParts[0];
            maxPrice = priceParts[1];
        }

        return {
            search:    ztteamFilterSearch.value.trim(),
            cat:       ztteamFilterCat.value,
            brand:     ztteamFilterBrand.value,
            min_price: minPrice,
            max_price: maxPrice,
        };
    }

    /**
     * Gọi AJAX filter sản phẩm
     */
    function ztteamApplyFilter() {
        showLoadingSkeleton();

        const filters   = ztteamGetFilterValues();
        const sortEl    = document.getElementById('product-sort');
        const sortValue = sortEl ? sortEl.value : 'date-desc';

        const bodyParams = {
            action:    'ztteam_filter_products',
            search:    filters.search,
            cat:       filters.cat,
            brand:     filters.brand,
            min_price: filters.min_price,
            max_price: filters.max_price,
            sort:      sortValue,
            view_mode: ztteamCurrentView,
            nonce:     shop_ajax.nonce,
        };

        /** Thêm taxonomy hiện tại nếu có */
        if (ztteamCurrentTerm) {
            bodyParams.taxonomy = ztteamCurrentTerm.taxonomy;
            bodyParams.term_id  = ztteamCurrentTerm.term_id;
        }

        fetch(shop_ajax.ajax_url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams(bodyParams)
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.success) {
                document.getElementById('products-grid').innerHTML = data.data.html;
                updateProductsCounter(data.data.count, data.data.found_posts);
                updateLoadMoreButton(data.data.max_pages);
            } else {
                document.getElementById('products-grid').innerHTML =
                    '<div class="col-span-full py-12 text-center text-gray-500">Không tìm thấy sản phẩm phù hợp</div>';
                updateProductsCounter(0, 0);
                updateLoadMoreButton(0);
            }
        })
        .catch(function(error) {
            console.error('Error:', error);
            showToast('Có lỗi xảy ra', 'error');
        })
        .finally(function() {
            hideLoadingSkeleton();
        });
    }

    /** Search input — debounce 500ms */
    ztteamFilterSearch.addEventListener('input', function() {
        clearTimeout(ztteamFilterTimer);
        ztteamFilterTimer = setTimeout(ztteamApplyFilter, 500);
    });

    /** Select change — filter ngay */
    ztteamFilterCat.addEventListener('change', ztteamApplyFilter);
    ztteamFilterBrand.addEventListener('change', ztteamApplyFilter);
    ztteamFilterPrice.addEventListener('change', ztteamApplyFilter);

    /** Xóa bộ lọc */
    ztteamFilterClear.addEventListener('click', function() {
        ztteamFilterSearch.value = '';
        ztteamFilterCat.value    = '';
        ztteamFilterBrand.value  = '';
        ztteamFilterPrice.value  = '';
        ztteamApplyFilter();
    });
})();

</script>

<?php
wp_reset_postdata();
get_footer();
?>