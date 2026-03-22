/**
 * Shop Product Variations Handler - Optimized Version
 */
class ProductVariations {
    constructor() {
        this.productId = null;
        this.basePrice = 0;
        this.baseStock = 0;
        this.selectedVariations = {};
        this.useVariationStock = false;  /* Flag để check dùng stock riêng hay chung */
        this.init();
    }

    init() {
        const container = document.getElementById('product-variations');
        if (!container) return;

        this.productId = container.dataset.productId;
        this.basePrice = parseFloat(container.dataset.basePrice);
        this.useVariationStock = container.dataset.useVariationStock === 'yes';
        
         /* Get base stock from quantity input */
        const qtyInput = document.getElementById('quantity');
        this.baseStock = qtyInput ? parseInt(qtyInput.max) : 0;
        
        this.bindEvents();
    }

    bindEvents() {
        document.querySelectorAll('.variation-input').forEach(input => {
            input.addEventListener('change', () => this.handleVariationChange());
        });
    }

    handleVariationChange() {
        this.collectSelectedVariations();
        
        const allSelected = this.isAllVariationsSelected();
        const totalAdjustment = this.calculatePriceAdjustment();
        const availableStock = this.calculateAvailableStock();
        
         /* Update UI */
        this.updatePrice(totalAdjustment);
        this.updateStockDisplay(availableStock);
        this.updateSKU();
        this.updateSummary(allSelected);
        this.updateAddToCartButton(allSelected, availableStock);
        
         /* Update image if color selected */
        this.updateProductImage();
    }

    collectSelectedVariations() {
        this.selectedVariations = {};
        
        document.querySelectorAll('.variation-group').forEach(group => {
            const attribute = group.dataset.attribute;
            const selected = group.querySelector('.variation-input:checked');
            
            if (selected) {
                this.selectedVariations[attribute] = {
                    index: selected.value,
                    name: selected.dataset.name,
                    priceAdjustment: parseFloat(selected.dataset.priceAdjustment || 0),
                    stock: parseInt(selected.dataset.stock || 0),
                    skuSuffix: selected.dataset.skuSuffix || '',
                    image: selected.dataset.image || ''
                };
            }
        });
    }

    isAllVariationsSelected() {
        const totalGroups = document.querySelectorAll('.variation-group').length;
        const selectedCount = Object.keys(this.selectedVariations).length;
        return totalGroups > 0 && totalGroups === selectedCount;
    }

    calculatePriceAdjustment() {
        return Object.values(this.selectedVariations)
            .reduce((total, variation) => total + variation.priceAdjustment, 0);
    }

    calculateAvailableStock() {
         /* Nếu không dùng variation stock, return stock chung */
        if (!this.useVariationStock) {
            return this.baseStock;
        }
        
         /* Nếu chưa chọn đủ variations, return base stock */
        if (!this.isAllVariationsSelected()) {
            return this.baseStock;
        }
        
         /* Tính min stock của các variations đã chọn */
        const stocks = Object.values(this.selectedVariations).map(v => v.stock);
        return Math.min(...stocks, this.baseStock);
    }

    updatePrice(adjustment) {
        const newPrice = this.basePrice + adjustment;
        
         /* Update main price display */
        const priceElements = document.querySelectorAll('.text-3xl.font-bold.text-red-600:not(.line-through)');
        priceElements.forEach(el => {
            el.textContent = this.formatPrice(newPrice);
        });
        
         /* Store for add to cart */
        if (document.getElementById('add-to-cart-btn')) {
            document.getElementById('add-to-cart-btn').dataset.currentPrice = newPrice;
        }
    }

    updateStockDisplay(stock) {
         /* Chỉ update quantity max, không thay đổi stock status display */
        const qtyInput = document.getElementById('quantity');
        if (qtyInput) {
            qtyInput.max = stock;
            if (parseInt(qtyInput.value) > stock) {
                qtyInput.value = Math.max(1, stock);
            }
        }
        
         /* Optional: Update stock number display nếu có */
        const stockNumber = document.querySelector('.stock-number');
        if (stockNumber && this.useVariationStock && this.isAllVariationsSelected()) {
            stockNumber.textContent = `${stock} sản phẩm`;
        }
    }

    updateSKU() {
        const skuSuffixes = Object.values(this.selectedVariations)
            .map(v => v.skuSuffix)
            .filter(s => s);
            
        if (skuSuffixes.length === 0) return;
        
        const skuElement = Array.from(document.querySelectorAll('.text-sm.text-gray-500'))
            .find(el => el.textContent.includes('Mã SP:'));
            
        if (skuElement) {
            const baseSKU = skuElement.textContent.replace('Mã SP: ', '').replace(/-[A-Z]+-[A-Z]+$/, '');
            skuElement.textContent = `Mã SP: ${baseSKU}${skuSuffixes.join('')}`;
        }
    }

    updateSummary(allSelected) {
        const summary = document.getElementById('variation-summary');
        if (!summary) return;
        
        if (allSelected) {
            summary.classList.remove('hidden');
            
            const labels = {
                'color': 'Màu',
                'size': 'Kích thước',
                'material': 'Chất liệu',
                'storage': 'Dung lượng',
                'ram': 'RAM'
            };
            
            const selectedText = Object.entries(this.selectedVariations)
                .map(([attr, data]) => `${labels[attr] || attr}: ${data.name}`)
                .join(' & ');
                
            document.getElementById('selected-variations-text').textContent = selectedText;
        } else {
            summary.classList.add('hidden');
        }
    }

    updateProductImage() {
     /* Check ALL variations for images, not just color */
        let imageToUpdate = null;
        
         /* Priority order: check each variation type for image */
        const priorityOrder = ['color', 'material', 'size', 'storage', 'ram'];
        
        for (let attr of priorityOrder) {
            if (this.selectedVariations[attr] && this.selectedVariations[attr].image) {
                imageToUpdate = this.selectedVariations[attr].image;
                break;  /* Use first found image */
            }
        }
        
         /* Update main image if found */
        if (imageToUpdate) {
            const mainImage = document.getElementById('main-product-image');
            if (mainImage) {
                mainImage.src = imageToUpdate;
            }
        }
    }

    updateAddToCartButton(allSelected) {
        const addToCartBtn = document.getElementById('add-to-cart-btn');
        const buyNowBtn = document.getElementById('buy-now-btn');
        
        const quantityInput = document.getElementById('quantity');
        const stock = quantityInput ? parseInt(quantityInput.max) : 0;
        
        if (!allSelected) {
            if (addToCartBtn) {
                addToCartBtn.disabled = true;
                addToCartBtn.classList.add('opacity-50', 'cursor-not-allowed');
                addToCartBtn.innerHTML = `
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                    </svg>
                    Chọn thuộc tính
                `;
            }
            
            if (buyNowBtn) {
                buyNowBtn.disabled = true;
                buyNowBtn.classList.add('opacity-50', 'cursor-not-allowed');
                buyNowBtn.innerHTML = `
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-4 4"></path>
                    </svg>
                    Chọn thuộc tính
                `;
            }
        } else if (stock <= 0) {
            if (addToCartBtn) {
                addToCartBtn.disabled = true;
                addToCartBtn.classList.add('opacity-50', 'cursor-not-allowed');
                addToCartBtn.textContent = 'Hết hàng';
            }
            
            if (buyNowBtn) {
                buyNowBtn.disabled = true;
                buyNowBtn.classList.add('opacity-50', 'cursor-not-allowed');
                buyNowBtn.textContent = 'Hết hàng';
            }
        } else {
            if (addToCartBtn) {
                addToCartBtn.disabled = false;
                addToCartBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                addToCartBtn.innerHTML = `
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                    </svg>
                    Thêm giỏ hàng
                `;
            }
            
            if (buyNowBtn) {
                buyNowBtn.disabled = false;
                buyNowBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                buyNowBtn.innerHTML = `
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-4 4"></path>
                    </svg>
                    Mua ngay
                `;
            }
        }
    }

    formatPrice(price) {
        return new Intl.NumberFormat('vi-VN').format(price) + ' ₫';
    }

    getSelectedVariations() {
        return this.selectedVariations;
    }
}

 /* Initialize */
document.addEventListener('DOMContentLoaded', () => {
    window.productVariations = new ProductVariations();
});

function handleVariationChange() {
    if (window.productVariations) {
        window.productVariations.handleVariationChange();
    }
}