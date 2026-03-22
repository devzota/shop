<?php
/**
 * Customer Profile Page
 * Quản lý thông tin cá nhân của customer
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

/** Kiểm tra authentication **/
ShopDashboardAuth::require_login();

$user_info = ShopDashboardAuth::get_current_user_info();
$user_id = $user_info['id'];
$user = get_userdata($user_id);

/** Handle form submission **/
$success_message = '';
$error_message = '';

if ($_POST && wp_verify_nonce($_POST['profile_nonce'], 'update_profile')) {
    
/** Update basic info **/
    if (isset($_POST['update_profile'])) {
        $first_name = sanitize_text_field($_POST['first_name']);
        $last_name = sanitize_text_field($_POST['last_name']);
        $email = sanitize_email($_POST['email']);
        $phone = sanitize_text_field($_POST['phone']);
        $bio = sanitize_textarea_field($_POST['bio']);
        
/** Validate email **/
        if (!is_email($email)) {
            $error_message = 'Please enter a valid email address.';
        } else {
/** Check if email is already used by another user **/
            $email_exists = email_exists($email);
            if ($email_exists && $email_exists != $user_id) {
                $error_message = 'This email is already registered to another account.';
            } else {
/** Update user data **/
                $updated = wp_update_user(array(
                    'ID' => $user_id,
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'user_email' => $email,
                    'display_name' => $first_name . ' ' . $last_name,
                ));
                
                if (!is_wp_error($updated)) {
/** Update custom fields **/
                    update_user_meta($user_id, 'phone', $phone);
                    update_user_meta($user_id, 'bio', $bio);
                    
                    $success_message = 'Profile updated successfully!';
                    
/** Refresh user data **/
                    $user = get_userdata($user_id);
                } else {
                    $error_message = 'Error updating profile: ' . $updated->get_error_message();
                }
            }
        }
    }
    
/** Update password **/
    if (isset($_POST['update_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
/** Verify current password **/
        if (!wp_check_password($current_password, $user->user_pass, $user_id)) {
            $error_message = 'Current password is incorrect.';
        } elseif (strlen($new_password) < 6) {
            $error_message = 'New password must be at least 6 characters long.';
        } elseif ($new_password !== $confirm_password) {
            $error_message = 'New passwords do not match.';
        } else {
/** Update password **/
            wp_set_password($new_password, $user_id);
            $success_message = 'Password updated successfully!';
        }
    }
}

/** Get user meta **/
$phone = get_user_meta($user_id, 'phone', true);
$bio = get_user_meta($user_id, 'bio', true);
?>

<div class="space-y-6">
    
    <!-- Page Header -->
    <div class="p-6 text-white shadow-sm bg-gradient-to-r from-primary-500 to-primary-600 dark:from-primary-600 dark:to-primary-700 rounded-xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="flex items-center mb-2 text-3xl font-bold">
                    <div class="flex items-center justify-center w-10 h-10 mr-4 rounded-lg bg-white/20">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                     My Profile
                </h1>
                <p class="mt-1 text-white">
                    Manage your personal information and account settings
                </p>
            </div>
            <div class="text-right">
                <div class="text-sm text-white">Member since</div>
                <div class="text-sm font-medium text-white">
                    <?php echo date('F Y', strtotime($user->user_registered)); ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if ($success_message): ?>
    <div class="px-4 py-3 text-green-700 border border-green-200 rounded-lg bg-green-50 dark:bg-green-900 dark:border-green-700 dark:text-green-200 alert-auto-hide">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
            </svg>
            <?php echo esc_html($success_message); ?>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if ($error_message): ?>
    <div class="px-4 py-3 text-red-700 border border-red-200 rounded-lg bg-red-50 dark:bg-red-900 dark:border-red-700 dark:text-red-200 alert-auto-hide">
        <div class="flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <?php echo esc_html($error_message); ?>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        
        <!-- Profile Picture & Basic Info -->
        <div class="lg:col-span-1">
            <div class="p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl">
                
                <!-- Avatar -->
                <div class="mb-6 text-center">
                    <div class="flex items-center justify-center w-24 h-24 mx-auto mb-4 text-2xl font-bold text-white rounded-full bg-gradient-to-r from-primary-500 to-primary-600">
                        <?php echo mb_strtoupper(mb_substr($user->display_name, 0, 2, 'UTF-8'), 'UTF-8');?>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        <?php echo esc_html($user->display_name); ?>
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        <?php echo esc_html($user->user_email); ?>
                    </p>
                </div>
                
                <!-- Quick Stats -->
                <div class="space-y-3">
                    <?php
                    global $wpdb;
                    $total_orders = $wpdb->get_var($wpdb->prepare(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}shop_orders WHERE customer_id = %d",
                        $user_id
                    ));
                    $total_spent = $wpdb->get_var($wpdb->prepare(
                        "SELECT SUM(total) FROM {$wpdb->prefix}shop_orders WHERE customer_id = %d AND payment_status = 'completed'",
                        $user_id
                    ));
                    $wishlist_count = count(get_user_meta($user_id, 'shop_wishlist', true) ?: []);
                    ?>
                    
                    <div class="flex items-center justify-between py-2">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Orders</span>
                        <span class="font-medium text-gray-900 dark:text-white"><?php echo intval($total_orders); ?></span>
                    </div>
                    
                    <div class="flex items-center justify-between py-2">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Spent</span>
                        <span class="font-medium text-gray-900 dark:text-white"><?php echo shop_format_price($total_spent ?: 0); ?></span>
                    </div>
                    
                    <div class="flex items-center justify-between py-2">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Wishlist Items</span>
                        <span class="font-medium text-gray-900 dark:text-white"><?php echo $wishlist_count; ?></span>
                    </div>
                </div>
                
            </div>
        </div>
        
        <!-- Profile Forms -->
        <div class="space-y-6 lg:col-span-2">
            
            <!-- Personal Information -->
            <div class="p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl">
                <h3 class="flex items-center mb-6 text-lg font-semibold text-gray-900 dark:text-white">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
                    </svg>
                    Personal Information
                </h3>
                
                <form method="POST" data-validate>
                    <?php wp_nonce_field('update_profile', 'profile_nonce'); ?>
                    
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        
                        <!-- First Name -->
                        <div>
                            <label for="first_name" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                First Name *
                            </label>
                            <input type="text" id="first_name" name="first_name" required
                                   value="<?php echo esc_attr($user->first_name); ?>"
                                   class="block w-full px-3 py-2 bg-gray-100 rounded-md shadow-sm focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                        
                        <!-- Last Name -->
                        <div>
                            <label for="last_name" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Last Name *
                            </label>
                            <input type="text" id="last_name" name="last_name" required
                                   value="<?php echo esc_attr($user->last_name); ?>"
                                   class="block w-full px-3 py-2 bg-gray-100 rounded-md shadow-sm focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Email Address *
                            </label>
                            <input type="email" id="email" name="email" required
                                   value="<?php echo esc_attr($user->user_email); ?>"
                                   class="block w-full px-3 py-2 bg-gray-100 rounded-md shadow-sm focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                        
                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Phone Number
                            </label>
                            <input type="tel" id="phone" name="phone"
                                   value="<?php echo esc_attr($phone); ?>"
                                   class="block w-full px-3 py-2 bg-gray-100 rounded-md shadow-sm focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                        
                    </div>
                    
                    <!-- Bio -->
                    <div class="mt-6">
                        <label for="bio" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            Bio
                        </label>
                        <textarea id="bio" name="bio" rows="3"
                                  placeholder="Tell us a little about yourself..."
                                  class="block w-full px-3 py-2 bg-gray-100 rounded-md shadow-sm focus:outline-none dark:bg-gray-700 dark:text-white"><?php echo esc_textarea($bio); ?></textarea>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="mt-6">
                        <button type="submit" name="update_profile"
                                class="w-full px-6 py-2 text-sm font-medium text-white transition-colors duration-200 border border-transparent rounded-md md:w-auto bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                            <svg class="inline w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Update Profile
                        </button>
                    </div>
                    
                </form>
            </div>
            
            <!-- Change Password -->
            <div class="p-6 bg-white shadow-sm dark:bg-gray-800 rounded-xl">
                <h3 class="flex items-center mb-6 text-lg font-semibold text-gray-900 dark:text-white">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                    </svg>
                    Change Password
                </h3>
                
                <form method="POST" data-validate>
                    <?php wp_nonce_field('update_profile', 'profile_nonce'); ?>
                    
                    <div class="space-y-6">
                        
                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Current Password *
                            </label>
                            <input type="password" id="current_password" name="current_password" required
                                   class="block w-full px-3 py-2 bg-gray-100 rounded-md shadow-sm focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                        
                        <!-- New Password -->
                        <div>
                            <label for="new_password" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                New Password *
                            </label>
                            <input type="password" id="new_password" name="new_password" required minlength="6"
                                   class="block w-full px-3 py-2 bg-gray-100 rounded-md shadow-sm focus:outline-none dark:bg-gray-700 dark:text-white">
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Password must be at least 6 characters long
                            </p>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div>
                            <label for="confirm_password" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                Confirm New Password *
                            </label>
                            <input type="password" id="confirm_password" name="confirm_password" required minlength="6"
                                   class="block w-full px-3 py-2 bg-gray-100 rounded-md shadow-sm focus:outline-none dark:bg-gray-700 dark:text-white">
                        </div>
                        
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="mt-6">
                        <button type="submit" name="update_password"
                                class="w-full px-6 py-2 text-sm font-medium text-white transition-colors duration-200 bg-red-600 border border-transparent rounded-md md:w-auto hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="inline w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                            </svg>
                            Update Password
                        </button>
                    </div>
                    
                </form>
            </div>
            
        </div>
        
    </div>
    
</div>

<script>
document.getElementById('confirm_password').addEventListener('input', function() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = this.value;
    
    if (newPassword !== confirmPassword) {
        this.setCustomValidity('Passwords do not match');
        this.classList.add('border-red-500');
    } else {
        this.setCustomValidity('');
        this.classList.remove('border-red-500');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert-auto-hide');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease-out';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 5000);
    });
});
</script>