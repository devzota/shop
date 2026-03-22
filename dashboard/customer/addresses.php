<?php
/**
 * Customer Addresses Management Page
 * Quản lý địa chỉ của customer
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

/** Kiểm tra authentication **/
ShopDashboardAuth::require_login();

$user_info = ShopDashboardAuth::get_current_user_info();
$customer_id = $user_info['id'];

/** Get customer addresses **/
global $wpdb;
$addresses = $wpdb->get_results($wpdb->prepare(
    "SELECT * FROM {$wpdb->prefix}shop_customer_addresses 
     WHERE customer_id = %d 
     ORDER BY is_default DESC, created_at DESC",
    $customer_id
));
?>

<div class="space-y-6">
    
    <!-- Page Header -->
    <div class="p-6 text-white shadow-sm bg-gradient-to-r from-primary-500 to-primary-600 dark:from-primary-600 dark:to-primary-700 rounded-xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="flex items-center text-2xl font-bold text-white">
                    <svg class="w-6 h-6 mr-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    My Addresses
                </h1>
                <p class="mt-1 text-gray-100">
                    Manage your shipping and billing addresses
                </p>
            </div>
            <button onclick="openAddressModal()" 
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-md bg-primary-700 dark:bg-primary-800 hover:bg-primary-900 focus:outline-none">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                </svg>
                Add New Address
            </button>
        </div>
    </div>
    
    <!-- Addresses Grid -->
    <?php if (!empty($addresses)): ?>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3" id="addresses-grid">
        <?php foreach ($addresses as $address): ?>
        <div class="relative p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl dark:border-gray-700" 
             data-address-id="<?php echo $address->id; ?>">
            
            <!-- Default Badge -->
            <?php if ($address->is_default): ?>
            <div class="absolute top-4 right-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                    Default
                </span>
            </div>
            <?php endif; ?>
            
            <!-- Address Type -->
            <div class="mb-4">
                <h3 class="text-lg font-medium text-gray-900 capitalize dark:text-white">
                    <?php echo esc_html($address->type); ?> Address
                </h3>
            </div>
            
            <!-- Address Details -->
            <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                <p class="font-medium text-gray-900 dark:text-white">
                    <?php echo esc_html($address->first_name . ' ' . $address->last_name); ?>
                </p>
                
                <?php if ($address->company): ?>
                <p><?php echo esc_html($address->company); ?></p>
                <?php endif; ?>
                
                <p><?php echo esc_html($address->address_1); ?></p>
                
                <?php if ($address->address_2): ?>
                <p><?php echo esc_html($address->address_2); ?></p>
                <?php endif; ?>
                
                <p>
                    <?php echo esc_html($address->city . ', ' . $address->state . ' ' . $address->postcode); ?>
                </p>
                
                <?php if ($address->phone): ?>
                <p class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                    </svg>
                    <?php echo esc_html($address->phone); ?>
                </p>
                <?php endif; ?>
            </div>
            
            <!-- Actions -->
            <div class="flex items-center justify-between mt-6">
                <div class="flex space-x-2">
                    <button onclick="editAddress(<?php echo $address->id; ?>)" 
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                        Edit
                    </button>
                    <?php if (!$address->is_default): ?>
                    <button onclick="setDefaultAddress(<?php echo $address->id; ?>)" 
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                        Set Default
                    </button>
                    <button onclick="deleteAddress(<?php echo $address->id; ?>)" 
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                        Delete
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php else: ?>
    
    <!-- Empty State -->
    <div class="p-12 text-center bg-white shadow-sm dark:bg-gray-800 rounded-xl">
        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        <h3 class="mb-2 text-lg font-medium text-gray-900 dark:text-white">No addresses yet</h3>
        <p class="mb-6 text-gray-500 dark:text-gray-400">
            Add your first address to make checkout faster and easier.
        </p>
        <button onclick="openAddressModal()" 
                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:ring-offset-gray-800">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
            </svg>
            Add Your First Address
        </button>
    </div>
    
    <?php endif; ?>
    
</div>

<!-- Address Modal -->
<div id="address-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        
        <!-- Background overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75 dark:bg-gray-900 dark:bg-opacity-75" onclick="closeAddressModal()"></div>
        
        <!-- Modal content -->
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl dark:bg-gray-800 sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-gray-100 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white" id="modal-title">
                        Add New Address
                    </h3>
                    <button onclick="closeAddressModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Modal Body -->
            <form id="address-form" class="px-6 py-4 bg-white dark:bg-gray-800">
                <input type="hidden" id="address-id" name="address_id">
                
                <div class="grid grid-cols-1 gap-4">
                    
                    <!-- Address Type -->
                    <div>
                        <label for="address-type" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Address Type *
                        </label>
                        <select id="address-type" name="type" required
                                class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                            <option value="shipping">Shipping</option>
                            <option value="billing">Billing</option>
                        </select>
                    </div>
                    
                    <!-- Name Fields -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="first-name" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                                First Name *
                            </label>
                            <input type="text" id="first-name" name="first_name" required
                                   class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                        <div>
                            <label for="last-name" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Last Name *
                            </label>
                            <input type="text" id="last-name" name="last_name" required
                                   class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>
                    
                    <!-- Company -->
                    <div>
                        <label for="company" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Company (Optional)
                        </label>
                        <input type="text" id="company" name="company"
                               class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                    </div>
                    
                    <!-- Address Lines -->
                    <div>
                        <label for="address-1" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Street Address *
                        </label>
                        <input type="text" id="address-1" name="address_1" required
                               class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                    </div>
                    
                    <div>
                        <label for="address-2" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Apartment, suite, etc. (Optional)
                        </label>
                        <input type="text" id="address-2" name="address_2"
                               class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                    </div>
                    
                    <!-- City, State, Postcode -->
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="city" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                                City *
                            </label>
                            <input type="text" id="city" name="city" required
                                   class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                        <div>
                            <label for="state" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                                State *
                            </label>
                            <select id="state" name="state" required
                                    class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                                <option value="">Select State</option>
                                <option value="HN">Hà Nội</option>
                                <option value="HCM">TP. Hồ Chí Minh</option>
                                <option value="DN">Đà Nẵng</option>
                                <option value="HP">Hải Phòng</option>
                                <option value="CT">Cần Thơ</option>
                            </select>
                        </div>
                        <div>
                            <label for="postcode" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Postcode *
                            </label>
                            <input type="text" id="postcode" name="postcode" required
                                   class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                    </div>
                    
                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Phone Number
                        </label>
                        <input type="tel" id="phone" name="phone"
                               class="block w-full px-3 py-2 text-sm bg-gray-100 rounded-md focus:outline-none dark:bg-gray-700 dark:text-white">
                    </div>
                    
                    <!-- Default Address -->
                    <div class="flex items-center">
                        <input id="is-default" name="is_default" type="checkbox" 
                               class="w-4 h-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700">
                        <label for="is-default" class="block ml-2 text-sm text-gray-700 dark:text-gray-300">
                            Set as default address
                        </label>
                    </div>
                    
                </div>
            </form>
            
            <!-- Modal Footer -->
            <div class="flex justify-end px-6 py-4 space-x-3 bg-gray-50 dark:bg-gray-700">
                <button onclick="closeAddressModal()" 
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white rounded-md dark:border-gray-600 dark:text-gray-300 dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:ring-offset-gray-800">
                    Cancel
                </button>
                <button onclick="saveAddress()" id="save-address-btn"
                        class="px-4 py-2 text-sm font-medium text-white border border-transparent rounded-md bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:ring-offset-gray-800">
                    Save Address
                </button>
            </div>
            
        </div>
    </div>
</div>

<script>

if (typeof shop_ajax === 'undefined') {
    window.shop_ajax = {
        ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
        nonce: '<?php echo wp_create_nonce('shop_nonce'); ?>'
    };
}

let isEditMode = false;


function openAddressModal(addressData = null) {
    const modal = document.getElementById('address-modal');
    const form = document.getElementById('address-form');
    const title = document.getElementById('modal-title');
    

    form.reset();
    document.getElementById('address-id').value = '';
    
    if (addressData) {

        isEditMode = true;
        title.textContent = 'Edit Address';
        

        Object.keys(addressData).forEach(key => {
            const field = document.getElementById(key.replace('_', '-'));
            if (field) {
                if (field.type === 'checkbox') {
                    field.checked = addressData[key] == 1;
                } else {
                    field.value = addressData[key];
                }
            }
        });
        
        document.getElementById('address-id').value = addressData.id;
    } else {

        isEditMode = false;
        title.textContent = 'Add New Address';
    }
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}


function closeAddressModal() {
    document.getElementById('address-modal').classList.add('hidden');
    document.body.style.overflow = 'auto';
    isEditMode = false;
}


function saveAddress() {
    const form = document.getElementById('address-form');
    const formData = new FormData(form);
    const saveBtn = document.getElementById('save-address-btn');
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('border-red-500', 'ring-red-500', 'ring-1');
            isValid = false;
        } else {
            field.classList.remove('border-red-500', 'ring-red-500', 'ring-1');
        }
    });
    
    if (!isValid) {
        showToast('Please fill in all required fields', 'error');
        return;
    }
    
    setButtonLoading(saveBtn, true);
    
    const ajaxData = new URLSearchParams();
    ajaxData.append('action', isEditMode ? 'update_customer_address' : 'add_customer_address');
    ajaxData.append('nonce', shop_ajax.nonce);
    
    for (let [key, value] of formData.entries()) {
        ajaxData.append(key, value);
    }
    
    if (!formData.has('is_default')) {
        ajaxData.append('is_default', '0');
    } else {
        ajaxData.set('is_default', '1');
    }
    
    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: ajaxData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.data.message, 'success');
            closeAddressModal();
            
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.data.message || 'Error saving address', 'error');
        }
    })
    .catch(error => {
        showToast('Error saving address', 'error');
    })
    .finally(() => {
        setButtonLoading(saveBtn, false);
        saveBtn.textContent = 'Save Address';
    });
}

/** Edit address **/
function editAddress(addressId) {
    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action: 'get_customer_address',
            address_id: addressId,
            nonce: shop_ajax.nonce
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            openAddressModal(data.data);
        } else {
            showToast('Error loading address', 'error');
        }
    })
    .catch(error => {
        showToast('Error loading address', 'error');
    });
}

function setDefaultAddress(addressId) {
    if (!confirm('Set this as your default address?')) {
        return;
    }
    
    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action: 'set_default_address',
            address_id: addressId,
            nonce: shop_ajax.nonce
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Default address updated', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(data.data.message || 'Error updating default address', 'error');
        }
    })
    .catch(error => {
        showToast('Error updating default address', 'error');
    });
}


function deleteAddress(addressId) {
    if (!confirm('Are you sure you want to delete this address? This action cannot be undone.')) {
        return;
    }
    
    fetch(shop_ajax.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            action: 'delete_customer_address',
            address_id: addressId,
            nonce: shop_ajax.nonce
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Address deleted successfully', 'success');
            

            const addressCard = document.querySelector(`[data-address-id="${addressId}"]`);
            if (addressCard) {
                addressCard.remove();
            }
            

            const grid = document.getElementById('addresses-grid');
            if (grid && grid.children.length === 0) {
                setTimeout(() => location.reload(), 1000);
            }
        } else {
            showToast(data.data.message || 'Error deleting address', 'error');
        }
    })
    .catch(error => {
        showToast('Error deleting address', 'error');
    });
}
if (typeof setButtonLoading === 'undefined') {
    function setButtonLoading(button, loading = true) {
        if (loading) {
            button.disabled = true;
            button.innerHTML = `
                <svg class="inline w-5 h-5 mr-3 -ml-1 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing...
            `;
        } else {
            button.disabled = false;

        }
    }
}


document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && !document.getElementById('address-modal').classList.contains('hidden')) {
        closeAddressModal();
    }
});
</script>

<?php
if (class_exists('CustomerAjax')) {
    echo '<script>console.log("CustomerAjax class found");</script>';
} else {
    echo '<script>console.log("CustomerAjax class NOT found");</script>';
}
?>