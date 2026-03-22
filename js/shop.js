/**
 * Shop Common Functions
 * Các hàm JavaScript dùng chung cho shop
 */

/** Toast notification system **/
function showToast(message, type = "info") {
  const toastConfig = {
    warning: {
      bgGradient: "from-white via-gray-50 to-yellow-50",
      iconBg: "from-yellow-400 to-yellow-600",
      ringColor: "border-yellow-300",
      progressColor: "from-yellow-400 via-yellow-500 to-yellow-600",
      dotColor: "bg-yellow-500",
      title: "Cảnh báo!",
      icon: `<path
    stroke-linecap="round"
    stroke-linejoin="round"
    d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.25-8.25-3.286Zm0 13.036h.008v.008H12v-.008Z"
  />`,
    },
    error: {
      bgGradient: "from-white via-gray-50 to-red-50",
      iconBg: "from-red-400 to-red-600",
      ringColor: "border-red-300",
      progressColor: "from-red-400 via-red-500 to-red-600",
      dotColor: "bg-red-500",
      title: "Lỗi!",
      icon: `<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />`,
    },
    success: {
      bgGradient: "from-white via-gray-50 to-green-50",
      iconBg: "from-green-400 to-green-600",
      ringColor: "border-green-300",
      progressColor: "from-green-400 via-green-500 to-green-600",
      dotColor: "bg-green-500",
      title: "Thành công!",
      icon: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>`,
    },
    info: {
      bgGradient: "from-white via-gray-50 to-blue-50",
      iconBg: "from-blue-400 to-blue-600",
      ringColor: "border-blue-300",
      progressColor: "from-blue-400 via-blue-500 to-blue-600",
      dotColor: "bg-blue-500",
      title: "Thông tin",
      icon: `<path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />`,
    },
  };

  const config = toastConfig[type] || toastConfig.info;

  const toastHTML = `
    <div class="fixed top-6 right-6 bg-gradient-to-br ${
      config.bgGradient
    } rounded-2xl shadow-2xl border border-white/20 backdrop-blur-sm z-50">
      <div class="p-5 w-80">
        <!-- Header -->
        <div class="flex items-center space-x-4 mb-5">
          <div class="relative">
            <!-- Icon with ring animation -->
            <div class="w-12 h-12 relative">
              <div class="w-12 h-12 bg-gradient-to-br ${
                config.iconBg
              } rounded-full flex items-center justify-center shadow-lg">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  ${config.icon}
                </svg>
              </div>
              <!-- Ring animation -->
              <div class="absolute inset-0 w-12 h-12 border-4 ${
                config.ringColor
              } rounded-full animate-ping opacity-60"></div>
            </div>
          </div>
          
          <div class="flex-1">
            <div class="text-gray-900 font-semibold text-lg">
              ${config.title}
            </div>
            <div class="text-gray-600 text-sm">
              ${message}
            </div>
          </div>
        </div>

        <!-- Progress section -->
        <div class="space-y-4">
          <div class="flex items-center justify-between text-sm">
            <span class="text-gray-700 font-medium">Trạng thái ${
              config.title
            }</span>
            <div class="flex space-x-1">
              ${Array.from(
                { length: 4 },
                (_, i) => `
  <div class="w-2 h-2 ${
    config.dotColor
  } rounded-full animate-bounce [animation-delay:${i * 150}ms]"></div>
`,
              ).join("")}
            </div>
          </div>
        </div>
      </div>
    </div>
  `;

  const toast = document.createElement("div");
  toast.innerHTML = toastHTML;
  toast.className = `
  fixed top-6 right-6 z-50 
  w-80 px-4 py-3 
  transform translate-x-[100%] opacity-0 
  transition-all duration-500 ease-out
`;

  document.body.appendChild(toast);

  setTimeout(() => {
    toast.classList.remove("translate-x-[100%]", "opacity-0");
    toast.classList.add("translate-x-0", "opacity-100");
  }, 50);

  setTimeout(() => {
    toast.classList.remove("translate-x-0", "opacity-100");
    toast.classList.add("translate-x-[100%]", "opacity-0");

    setTimeout(() => toast.remove(), 500);
  }, 3000);
}

/** Format price function **/
function formatPrice(amount) {
  return new Intl.NumberFormat("vi-VN", {
    style: "currency",
    currency: "VND",
  }).format(amount);
}

/** Add to cart function **/
function addToCart(productId, quantity = 1) {
  console.log("Adding product:", productId, "quantity:", quantity);

  return fetch(shop_ajax.ajax_url, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: new URLSearchParams({
      action: "add_to_cart",
      product_id: productId,
      quantity: quantity,
      nonce: shop_ajax.nonce,
    }),
  })
    .then((response) => response.json())
    .then((data) => {
      console.log("Server response:", data);
      if (data.success) {
        showToast("Product added to cart!", "success");
        updateCartCount(data.data.cart_count);
        return data;
      } else {
        showToast(data.data.message || "Error adding to cart", "error");
        throw error;
      }
    })
    .catch((error) => {
      console.error("Error:", error);
      showToast("Error adding to cart", "error");
    });
}

/** Update cart count in header **/
function updateCartCount(count) {
  const cartCountElements = document.querySelectorAll(".cart-count");
  cartCountElements.forEach((element) => {
    if (count > 0) {
      element.classList.remove("hidden");
    } else {
      element.classList.add("hidden");
    }
  });
}

/** Loading button state **/
function setButtonLoading(button, loading = true) {
  if (loading) {
    button.disabled = true;
    button.innerHTML = `
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Processing...
        `;
  } else {
    button.disabled = false;
    /** Restore original text - should be handled by caller **/
  }
}

/** Confirm dialog with custom styling **/
function confirmAction(message, callback) {
  if (confirm(message)) {
    callback();
  }
}

/** Smooth scroll to element **/
function scrollToElement(elementId) {
  const element = document.getElementById(elementId);
  if (element) {
    element.scrollIntoView({
      behavior: "smooth",
      block: "start",
    });
  }
}

/** Toggle wishlist (add/remove) **/
function toggleWishlist(productId) {
  if (!isUserLoggedIn()) {
    showToast("Please login to add to wishlist", "error");
    return;
  }

  const button = document.getElementById("wishlist-btn-" + productId);
  const icon = button.querySelector("svg");

  /** Check current state **/
  const isInWishlist = icon.getAttribute("fill") !== "none";
  const action = isInWishlist ? "remove_from_wishlist" : "add_to_wishlist";

  fetch(shop_ajax.ajax_url, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: new URLSearchParams({
      action: action,
      product_id: productId,
      nonce: shop_ajax.nonce,
    }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        /** Update button state **/
        if (action === "add_to_wishlist") {
          /** Change to filled heart **/
          icon.setAttribute("fill", "currentColor");
          icon.setAttribute("stroke", "none");
          button.classList.add("text-red-600");
          button.classList.remove("text-gray-900");
          showToast("Added to wishlist!", "info");
        } else {
          /** Change to outline heart **/
          icon.setAttribute("fill", "none");
          icon.setAttribute("stroke", "currentColor");
          button.classList.remove("text-red-600");
          button.classList.add("text-gray-900");
          showToast("Removed from wishlist", "warning");
        }

        /** Update wishlist count if exists **/
        updateWishlistCount(data.data.wishlist_count);
      } else {
        showToast(data.data.message || "Error updating wishlist", "error");
      }
    })
    .catch((error) => {
      showToast("Error updating wishlist", "error");
    });
}

/** Check if user is logged in **/
function isUserLoggedIn() {
  /** Simple check - you can make this more robust **/
  return (
    document.body.classList.contains("logged-in") ||
    document.querySelector(".admin-bar") !== null
  );
}

/** Update wishlist count in header/navigation **/
function updateWishlistCount(count) {
  const wishlistCountElements = document.querySelectorAll(".wishlist-count");
  wishlistCountElements.forEach((element) => {
    element.textContent = count;
    if (count > 0) {
      element.classList.remove("hidden");
    } else {
      element.classList.add("hidden");
    }
  });
}

/** Mini Cart System **/
let miniCartOpen = false;

/** Toggle mini cart **/
function toggleMiniCart() {
  const miniCart = document.getElementById("mini-cart");

  if (miniCartOpen) {
    closeMiniCart();
  } else {
    openMiniCart();
  }
}

/** Open mini cart **/
function openMiniCart() {
  const miniCart = document.getElementById("mini-cart");
  miniCart.classList.remove("hidden");
  miniCartOpen = true;

  /** Load cart items **/
  loadMiniCartItems();

  /** Close on outside click **/
  setTimeout(() => {
    document.addEventListener("click", closeMiniCartOnOutsideClick);
  }, 100);
}

/** Close mini cart **/
function closeMiniCart() {
  const miniCart = document.getElementById("mini-cart");
  miniCart.classList.add("hidden");
  miniCartOpen = false;

  /** Remove outside click listener **/
  document.removeEventListener("click", closeMiniCartOnOutsideClick);
}

/** Close mini cart on outside click **/
function closeMiniCartOnOutsideClick(event) {
  const miniCart = document.getElementById("mini-cart");
  const cartButton = event.target.closest('[onclick="toggleMiniCart()"]');

  if (!miniCart.contains(event.target) && !cartButton) {
    closeMiniCart();
  }
}

/** Load mini cart items **/
function loadMiniCartItems() {
  fetch(shop_ajax.ajax_url, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: new URLSearchParams({
      action: "get_mini_cart",
      nonce: shop_ajax.nonce,
    }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        updateMiniCartContent(data.data);
      } else {
        showEmptyMiniCart();
      }
    })
    .catch((error) => {
      console.error("Error loading mini cart:", error);
      showEmptyMiniCart();
    });
}

/** Update mini cart content **/
function updateMiniCartContent(cartData) {
  const itemsContainer = document.getElementById("mini-cart-items");
  const footer = document.getElementById("mini-cart-footer");
  const total = document.getElementById("mini-cart-total");

  if (cartData.items && cartData.items.length > 0) {
    /** Show items **/
    let itemsHTML = "";
    cartData.items.forEach((item) => {
      itemsHTML += `
                <div class="px-4 py-3 ">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 w-12 h-12 bg-gray-100 rounded-md overflow-hidden">
                            ${
                              item.image
                                ? `<img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover">`
                                : `<div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>`
                            }
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-medium text-gray-900 truncate">
                                ${item.name}
                            </h4>
                            ${
                              item.has_variations
                                ? `
                            <p class="text-xs text-gray-600 mt-0.5">
                                ${item.variation_text}
                            </p>
                        `
                                : ""
                            }
                            <p class="text-xs text-gray-500">
                                ${item.quantity} × ${item.price_formatted}
                            </p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-medium text-gray-900">
                                ${item.total_formatted}
                            </span>
                            <button onclick="removeMiniCartItem('${item.key}')" 
                                    class="text-red-500 hover:text-red-700 p-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            `;
    });

    itemsContainer.innerHTML = itemsHTML;
    total.textContent = cartData.total_formatted;
    footer.classList.remove("hidden");
  } else {
    showEmptyMiniCart();
  }

  /** Update cart count **/
  updateCartCount(cartData.count || 0);
}

/** Show empty mini cart **/
function showEmptyMiniCart() {
  const itemsContainer = document.getElementById("mini-cart-items");
  const footer = document.getElementById("mini-cart-footer");

  itemsContainer.innerHTML = `
        <div class="px-4 py-8 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l-1 12H6L5 9z"></path>
            </svg>
            <p class="text-gray-500">Your cart is empty</p>
            <a href="/shop/"
            }" class="inline-block mt-4 bg-green-600 text-white rounded-full px-3 py-2 hover:bg-green-700 text-sm font-medium">
                Start Shopping
            </a>
        </div>
    `;
  footer.classList.add("hidden");
  updateCartCount(0);
}

/** Remove item from mini cart **/
function removeMiniCartItem(itemKey) {
  if (!confirm("Remove this item from cart?")) {
    return;
  }

  fetch(shop_ajax.ajax_url, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: new URLSearchParams({
      action: "remove_mini_cart_item",
      item_id: itemKey,
      nonce: shop_ajax.nonce,
    }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        showToast("Item removed from cart", "success");
        loadMiniCartItems(); /* Reload mini cart */
      } else {
        showToast("Error removing item", "error");
      }
    })
    .catch((error) => {
      showToast("Error removing item", "error");
    });
}

/** Update add to cart function để refresh mini cart **/
const originalAddToCart = addToCart;
addToCart = function (productId, quantity = 1) {
  originalAddToCart(productId, quantity).then(() => {
    /** Refresh mini cart if it's open **/
    if (miniCartOpen) {
      loadMiniCartItems();
    }
  });
};

/** Initialize mini cart on page load **/
document.addEventListener("DOMContentLoaded", function () {
  /** Load initial cart count **/
  fetch(shop_ajax.ajax_url, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: new URLSearchParams({
      action: "get_cart_count",
      nonce: shop_ajax.nonce,
    }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        updateCartCount(data.data.cart_count);
      }
    })
    .catch((error) => {
      console.error("Error loading cart count:", error);
    });
});

function scrollSubcategories(categoryId, direction) {
  const carousel = document.getElementById("subcat-carousel-" + categoryId);

  if (!carousel) {
    console.error("Carousel not found with ID: subcat-carousel-" + categoryId);
    return;
  }

  const scrollAmount = 200;
  const currentScroll = carousel.scrollLeft;

  if (direction === "next") {
    carousel.scrollTo({
      left: currentScroll + scrollAmount,
      behavior: "smooth",
    });
  } else if (direction === "prev") {
    carousel.scrollTo({
      left: currentScroll - scrollAmount,
      behavior: "smooth",
    });
  }
}

/**
 * Quick view product
 */
function quickViewProduct(productId) {
  const modal = document.getElementById("quick-view-modal");
  const content = document.getElementById("quick-view-content");

  if (!modal || !content) return;

  modal.classList.remove("hidden");
  content.innerHTML =
    '<div class="p-8 text-center"><div class="w-12 h-12 mx-auto border-b-2 rounded-full animate-spin border-primary-600"></div></div>';

  fetch(shop_ajax.ajax_url, {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: new URLSearchParams({
      action: "quick_view_product",
      product_id: productId,
      nonce: shop_ajax.nonce,
    }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        content.innerHTML = data.data.html;
      } else {
        showToast("Error loading product details", "error");
        closeQuickView();
      }
    })
    .catch((error) => {
      console.error("Error:", error);
      showToast("Error loading product details", "error");
      closeQuickView();
    });
}

/**
 * Close quick view modal
 */
function closeQuickView() {
  const modal = document.getElementById("quick-view-modal");
  if (!modal) return;
  modal.classList.add("hidden");
}

/**
 * Quick view change main image
 */
function ztteamQuickViewChangeImage(ztteamUrl, ztteamBtn) {
  const ztteamMainImg = document.getElementById("quick-view-main-image");
  if (ztteamMainImg) {
    ztteamMainImg.src = ztteamUrl;
  }

  document.querySelectorAll(".ztteam-qv-thumb").forEach(function (ztteamEl) {
    ztteamEl.classList.remove("border-primary");
    ztteamEl.classList.add("border-transparent");
  });

  if (ztteamBtn) {
    ztteamBtn.classList.add("border-primary");
    ztteamBtn.classList.remove("border-transparent");
  }
}
