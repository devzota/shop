<?php
/**
 * Universal Login Page Template
 * Template: page-login.php
 * Xử lý 3 tabs: Login, Register, Forgot Password
 */

/** Redirect nếu đã đăng nhập **/
if (is_user_logged_in()) {
    if (current_user_can('manage_options')) {
        wp_redirect(home_url('/?shop_dashboard=1&module=admin'));
    } else {
        wp_redirect(home_url('/?shop_dashboard=1&module=customer'));
    }
    exit;
}

get_header();
?>

<div class="flex items-center justify-center min-h-screen p-4 bg-gradient-to-br from-gray-50 to-gray-100 sm:px-6 lg:px-4">
    <div class="flex items-center justify-center min-h-screen rounded-3xl bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="w-full max-w-6xl overflow-hidden shadow-2xl rounded-3xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[600px]">

                <!-- ========================================
                     Left Side - Decorative Panel
                     ======================================== -->
                <div class="relative flex items-center justify-center p-12 bg-gradient-to-br from-green-400 via-green-500 to-green-600">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute top-0 left-0 w-full h-full">
                            <div class="absolute w-32 h-32 bg-white rounded-full top-12 left-12 opacity-20"></div>
                            <div class="absolute w-24 h-24 bg-white rounded-full top-32 right-16 opacity-15"></div>
                            <div class="absolute w-16 h-16 bg-white rounded-full opacity-25 bottom-24 left-20"></div>
                            <div class="absolute w-40 h-40 bg-white rounded-full bottom-12 right-12 opacity-10"></div>
                        </div>
                    </div>

                    <!-- Main Illustration -->
                    <div class="relative z-10 text-center">
                        <div class="relative mx-auto mb-8">
                            <div class="flex items-center justify-center w-48 h-48 border-4 rounded-full border-white/30">
                                <div class="flex items-center justify-center border-4 rounded-full w-36 h-36 border-white/50 animate-pulse">
                                    <div class="flex items-center justify-center w-24 h-24 bg-white rounded-full shadow-2xl">
                                        <svg class="w-10 h-10 text-green-800" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12,1L3,5V11C3,16.55 6.84,21.74 12,23C17.16,21.74 21,16.55 21,11V5L12,1M12,7C13.4,7 14.8,8.6 14.8,10V11.5C15.4,12.1 16,12.8 16,14V18C16,19.1 15.1,20 14,20H10C8.9,20 8,19.1 8,18V14C8,12.8 8.6,12.1 9.2,11.5V10C9.2,8.6 10.6,7 12,7M12,8.2C11.2,8.2 10.5,8.7 10.5,10V11.5H13.5V10C13.5,8.7 12.8,8.2 12,8.2Z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute w-8 h-8 bg-yellow-300 rounded-full -top-4 -right-4 animate-bounce"></div>
                            <div class="absolute w-6 h-6 bg-blue-300 rounded-full -bottom-2 -left-6 animate-pulse"></div>
                        </div>

                        <!-- Dynamic Left Panel Text -->
                        <div id="panel-login" class="panel-content transition-all duration-300">
                            <h3 class="mb-3 text-2xl font-bold text-white">Chào Mừng Trở Lại!</h3>
                            <p class="mb-6 text-green-100">Đăng nhập để truy cập bảng điều khiển và quản lý tài khoản của bạn.</p>
                        </div>
                        <div id="panel-register" class="panel-content hidden transition-all duration-300">
                            <h3 class="mb-3 text-2xl font-bold text-white">Tham Gia Cùng Chúng Tôi!</h3>
                            <p class="mb-6 text-green-100">Tạo tài khoản và bắt đầu hành trình của bạn cùng chúng tôi.</p>
                        </div>
                        <div id="panel-forgot" class="panel-content hidden transition-all duration-300">
                            <h3 class="mb-3 text-2xl font-bold text-white">Đặt Lại Mật Khẩu</h3>
                            <p class="mb-6 text-green-100">Nhập email của bạn và chúng tôi sẽ gửi liên kết đặt lại mật khẩu.</p>
                        </div>

                        <!-- Feature Icons -->
                        <div class="flex justify-center mt-8 space-x-6">
                            <div class="flex flex-col items-center">
                                <div class="flex items-center justify-center w-12 h-12 mb-2 rounded-full bg-white/20">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm text-white">Bảo Mật</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="flex items-center justify-center w-12 h-12 mb-2 rounded-full bg-white/20">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <span class="text-sm text-white">Nhanh Chóng</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <div class="flex items-center justify-center w-12 h-12 mb-2 rounded-full bg-white/20">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17,8C8,10 5.9,16.17 3.82,21.34L5.71,22L6.66,19.7C7.14,19.87 7.64,20 8,20C19,20 22,3 22,3C21,5 14,5.25 9,6.25C4,7.25 2,11.5 2,13.5C2,15.5 3.75,17.25 3.75,17.25C7,8 17,8 17,8Z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm text-white">Tin Cậy</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================
                     Right Side - Forms Panel
                     ======================================== -->
                <div class="flex items-center justify-center p-12">
                    <div class="w-full max-w-md">

                        <!-- Tab Navigation -->
                        <div class="flex mb-8 border-b border-gray-200">
                            <button type="button"
                                    data-tab="login"
                                    class="ztteam-tab-btn flex-1 pb-3 text-sm font-semibold text-green-600 border-b-2 border-green-600 transition-all duration-200"
                                    aria-selected="true">
                                Đăng Nhập
                            </button>
                            <button type="button"
                                    data-tab="register"
                                    class="ztteam-tab-btn flex-1 pb-3 text-sm font-semibold text-gray-400 border-b-2 border-transparent hover:text-gray-600 transition-all duration-200"
                                    aria-selected="false">
                                Đăng Ký
                            </button>
                            <button type="button"
                                    data-tab="forgot"
                                    class="ztteam-tab-btn flex-1 pb-3 text-sm font-semibold text-gray-400 border-b-2 border-transparent hover:text-gray-600 transition-all duration-200"
                                    aria-selected="false">
                                Quên Mật Khẩu
                            </button>
                        </div>

                        <!-- ============================
                             TAB 1: LOGIN FORM
                             ============================ -->
                        <div id="tab-login" class="ztteam-tab-content">
                            <!-- Brand Section -->
                            <div class="mb-8 text-center">
                                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 rounded-full shadow-lg bg-gradient-to-r from-green-600 to-green-700">
                                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12,1L3,5V11C3,16.55 6.84,21.74 12,23C17.16,21.74 21,16.55 21,11V5L12,1M12,7C13.4,7 14.8,8.6 14.8,10V11.5C15.4,12.1 16,12.8 16,14V18C16,19.1 15.1,20 14,20H10C8.9,20 8,19.1 8,18V14C8,12.8 8.6,12.1 9.2,11.5V10C9.2,8.6 10.6,7 12,7M12,8.2C11.2,8.2 10.5,8.7 10.5,10V11.5H13.5V10C13.5,8.7 12.8,8.2 12,8.2Z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Chào Mừng Trở Lại</h2>
                                <p class="mt-1 text-gray-600">Đăng nhập để tiếp tục hành trình của bạn</p>
                            </div>

                            <form id="ztteam-login-form" class="space-y-6" novalidate>
                                <?php wp_nonce_field('shop_login_ajax', 'login_nonce'); ?>

                                <!-- Username Field -->
                                <div class="space-y-2">
                                    <label for="login_username" class="block text-sm font-semibold text-gray-700">
                                        Tên Đăng Nhập hoặc Email
                                    </label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400 transition-colors duration-200 group-focus-within:text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <input id="login_username" name="username" type="text" required
                                               class="block w-full py-4 pl-12 pr-4 text-gray-900 transition-all duration-200 border border-gray-200 bg-gray-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent hover:border-gray-300"
                                               placeholder="Nhập tên đăng nhập hoặc email">
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div class="space-y-2">
                                    <label for="login_password" class="block text-sm font-semibold text-gray-700">
                                        Mật Khẩu
                                    </label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400 transition-colors duration-200 group-focus-within:text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <input id="login_password" name="password" type="password" required
                                               class="block w-full py-4 pl-12 pr-12 text-gray-900 transition-all duration-200 border border-gray-200 bg-gray-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent hover:border-gray-300"
                                               placeholder="Nhập mật khẩu của bạn">
                                        <button type="button" class="ztteam-toggle-password absolute inset-y-0 right-0 flex items-center pr-4 transition-colors duration-200 hover:bg-gray-100 rounded-r-xl">
                                            <svg class="eye-open w-5 h-5 text-gray-400 hover:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            <svg class="eye-closed hidden w-5 h-5 text-gray-400 hover:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 9.542 3a9.284 9.284 0 00-3.8.828l-1.035-1.035zm3.586 3.586A4 4 0 0013 10.586l-1.586-1.586A2 2 0 009 7.586l-1.707-1.707zm2.707 2.707L8.586 7.172A2 2 0 0010 9.586z" clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Remember Me & Forgot Password -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <input id="remember" name="remember" type="checkbox"
                                               class="w-4 h-4 text-green-600 transition-colors duration-200 bg-gray-100 border-gray-300 rounded focus:ring-green-500 focus:ring-2">
                                        <label for="remember" class="ml-3 text-sm font-medium text-gray-700 cursor-pointer">
                                            Ghi nhớ đăng nhập
                                        </label>
                                    </div>
                                    <button type="button"
                                            data-tab="forgot"
                                            class="ztteam-tab-btn text-sm font-semibold text-green-600 transition-colors duration-200 hover:text-green-500 hover:underline">
                                        Quên mật khẩu?
                                    </button>
                                </div>

                                <!-- Submit Button -->
                                <div class="pt-2">
                                    <button type="submit"
                                            class="ztteam-submit-btn group relative w-full flex justify-center items-center py-4 px-6 text-base font-semibold rounded-xl text-white bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transform transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl">
                                        <span class="btn-text flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M3 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1zm7.707 3.293a1 1 0 010 1.414L9.414 9H17a1 1 0 110 2H9.414l1.293 1.293a1 1 0 01-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            Đăng Nhập Vào Tài Khoản
                                        </span>
                                        <span class="btn-loading hidden flex items-center">
                                            <svg class="w-5 h-5 mr-3 -ml-1 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Đang đăng nhập...
                                        </span>
                                    </button>
                                </div>

                                <!-- Switch to Register -->
                                <div class="pt-6 text-center border-t border-gray-200">
                                    <p class="text-sm text-gray-600">
                                        Chưa có tài khoản?
                                        <button type="button"
                                                data-tab="register"
                                                class="ztteam-tab-btn ml-1 font-semibold text-green-600 transition-colors duration-200 hover:text-green-500 hover:underline">
                                            Đăng ký tại đây
                                        </button>
                                    </p>
                                </div>
                            </form>
                        </div>

                        <!-- ============================
                             TAB 2: REGISTER FORM
                             ============================ -->
                        <div id="tab-register" class="ztteam-tab-content hidden">
                            <div class="mb-8 text-center">
                                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 rounded-full shadow-lg bg-gradient-to-r from-green-600 to-green-700">
                                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M15,14C12.33,14 7,15.33 7,18V20H23V18C23,15.33 17.67,14 15,14M6,10V7H4V10H1V12H4V15H6V12H9V10M15,12A4,4 0 0,0 19,8A4,4 0 0,0 15,4A4,4 0 0,0 11,8A4,4 0 0,0 15,12Z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Tạo Tài Khoản</h2>
                                <p class="mt-1 text-gray-600">Tham gia ngay hôm nay và bắt đầu sử dụng</p>
                            </div>

                            <form id="ztteam-register-form" class="space-y-5" novalidate>
                                <?php wp_nonce_field('ztteam_register_ajax', 'register_nonce'); ?>

                                <!-- First Name & Last Name -->
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <label for="reg_first_name" class="block text-sm font-semibold text-gray-700">
                                            Họ
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <svg class="w-4 h-4 text-gray-400 group-focus-within:text-green-500 transition-colors duration-200" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                                </svg>
                                            </div>
                                            <input id="reg_first_name" name="first_name" type="text"
                                                   class="block w-full py-3 pl-9 pr-3 text-gray-900 transition-all duration-200 border border-gray-200 bg-gray-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent hover:border-gray-300 text-sm"
                                                   placeholder="Nhập họ">
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <label for="reg_last_name" class="block text-sm font-semibold text-gray-700">
                                            Tên
                                        </label>
                                        <div class="relative group">
                                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                                <svg class="w-4 h-4 text-gray-400 group-focus-within:text-green-500 transition-colors duration-200" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                                </svg>
                                            </div>
                                            <input id="reg_last_name" name="last_name" type="text"
                                                   class="block w-full py-3 pl-9 pr-3 text-gray-900 transition-all duration-200 border border-gray-200 bg-gray-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent hover:border-gray-300 text-sm"
                                                   placeholder="Nhập tên">
                                        </div>
                                    </div>
                                </div>

                                <!-- Email Field -->
                                <div class="space-y-2">
                                    <label for="reg_email" class="block text-sm font-semibold text-gray-700">
                                        Địa Chỉ Email <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400 transition-colors duration-200 group-focus-within:text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                            </svg>
                                        </div>
                                        <input id="reg_email" name="email" type="email" required
                                               class="block w-full py-4 pl-12 pr-4 text-gray-900 transition-all duration-200 border border-gray-200 bg-gray-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent hover:border-gray-300"
                                               placeholder="Nhập địa chỉ email của bạn">
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div class="space-y-2">
                                    <label for="reg_password" class="block text-sm font-semibold text-gray-700">
                                        Mật Khẩu <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400 transition-colors duration-200 group-focus-within:text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <input id="reg_password" name="password" type="password" required
                                               class="block w-full py-4 pl-12 pr-12 text-gray-900 transition-all duration-200 border border-gray-200 bg-gray-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent hover:border-gray-300"
                                               placeholder="Tạo mật khẩu mạnh">
                                        <button type="button" class="ztteam-toggle-password absolute inset-y-0 right-0 flex items-center pr-4 transition-colors duration-200 hover:bg-gray-100 rounded-r-xl">
                                            <svg class="eye-open w-5 h-5 text-gray-400 hover:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                                            </svg>
                                            <svg class="eye-closed hidden w-5 h-5 text-gray-400 hover:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 9.542 3a9.284 9.284 0 00-3.8.828l-1.035-1.035zm3.586 3.586A4 4 0 0013 10.586l-1.586-1.586A2 2 0 009 7.586l-1.707-1.707zm2.707 2.707L8.586 7.172A2 2 0 0010 9.586z" clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <!-- Password Strength Indicator -->
                                    <div id="ztteam-password-strength" class="hidden mt-2">
                                        <div class="flex space-x-1 mb-1">
                                            <div class="strength-bar h-1.5 flex-1 rounded-full bg-gray-200 transition-all duration-300"></div>
                                            <div class="strength-bar h-1.5 flex-1 rounded-full bg-gray-200 transition-all duration-300"></div>
                                            <div class="strength-bar h-1.5 flex-1 rounded-full bg-gray-200 transition-all duration-300"></div>
                                            <div class="strength-bar h-1.5 flex-1 rounded-full bg-gray-200 transition-all duration-300"></div>
                                        </div>
                                        <p id="ztteam-strength-text" class="text-xs text-gray-500"></p>
                                    </div>
                                </div>

                                <!-- Confirm Password Field -->
                                <div class="space-y-2">
                                    <label for="reg_password_confirm" class="block text-sm font-semibold text-gray-700">
                                        Xác Nhận Mật Khẩu <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400 transition-colors duration-200 group-focus-within:text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                        <input id="reg_password_confirm" name="password_confirm" type="password" required
                                               class="block w-full py-4 pl-12 pr-4 text-gray-900 transition-all duration-200 border border-gray-200 bg-gray-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent hover:border-gray-300"
                                               placeholder="Nhập lại mật khẩu để xác nhận">
                                    </div>
                                    <p id="ztteam-password-match" class="hidden text-xs"></p>
                                </div>

                                <!-- Submit Button -->
                                <div class="pt-2">
                                    <button type="submit"
                                            class="ztteam-submit-btn group relative w-full flex justify-center items-center py-4 px-6 text-base font-semibold rounded-xl text-white bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transform transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl">
                                        <span class="btn-text flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M15,14C12.33,14 7,15.33 7,18V20H23V18C23,15.33 17.67,14 15,14M6,10V7H4V10H1V12H4V15H6V12H9V10M15,12A4,4 0 0,0 19,8A4,4 0 0,0 15,4A4,4 0 0,0 11,8A4,4 0 0,0 15,12Z"></path>
                                            </svg>
                                            Tạo Tài Khoản Của Tôi
                                        </span>
                                        <span class="btn-loading hidden flex items-center">
                                            <svg class="w-5 h-5 mr-3 -ml-1 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Đang tạo tài khoản...
                                        </span>
                                    </button>
                                </div>

                                <!-- Switch to Login -->
                                <div class="pt-6 text-center border-t border-gray-200">
                                    <p class="text-sm text-gray-600">
                                        Đã có tài khoản?
                                        <button type="button"
                                                data-tab="login"
                                                class="ztteam-tab-btn ml-1 font-semibold text-green-600 transition-colors duration-200 hover:text-green-500 hover:underline">
                                            Đăng nhập tại đây
                                        </button>
                                    </p>
                                </div>
                            </form>
                        </div>

                        <!-- ============================
                             TAB 3: FORGOT PASSWORD FORM
                             ============================ -->
                        <div id="tab-forgot" class="ztteam-tab-content hidden">
                            <div class="mb-8 text-center">
                                <div class="flex items-center justify-center w-20 h-20 mx-auto mb-4 rounded-full shadow-lg bg-gradient-to-r from-green-600 to-green-700">
                                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12,1C8.676,1 6,3.676 6,7V8H4V23H20V8H18V7C18,3.676 15.324,1 12,1M12,3C14.276,3 16,4.724 16,7V8H8V7C8,4.724 9.724,3 12,3M12,13A2,2 0 0,1 14,15A2,2 0 0,1 12,17A2,2 0 0,1 10,15A2,2 0 0,1 12,13Z"></path>
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900">Quên Mật Khẩu?</h2>
                                <p class="mt-1 text-gray-600">Nhập email để nhận liên kết đặt lại mật khẩu</p>
                            </div>

                            <form id="ztteam-forgot-form" class="space-y-6" novalidate>
                                <?php wp_nonce_field('ztteam_forgot_ajax', 'forgot_nonce'); ?>

                                <!-- Email Field -->
                                <div class="space-y-2">
                                    <label for="forgot_email" class="block text-sm font-semibold text-gray-700">
                                        Địa Chỉ Email <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400 transition-colors duration-200 group-focus-within:text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                            </svg>
                                        </div>
                                        <input id="forgot_email" name="user_login" type="email" required
                                               class="block w-full py-4 pl-12 pr-4 text-gray-900 transition-all duration-200 border border-gray-200 bg-gray-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent hover:border-gray-300"
                                               placeholder="Nhập email đã đăng ký của bạn">
                                    </div>
                                </div>

                                <!-- Info Note -->
                                <div class="flex items-start p-4 rounded-xl bg-green-50 border border-green-200">
                                    <svg class="w-5 h-5 text-green-600 mt-0.5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                    </svg>
                                    <p class="text-sm text-green-700">
                                        Chúng tôi sẽ gửi liên kết đặt lại mật khẩu đến địa chỉ email đã đăng ký của bạn. Vui lòng kiểm tra hộp thư đến và thư mục spam.
                                    </p>
                                </div>

                                <!-- Submit Button -->
                                <div class="pt-2">
                                    <button type="submit"
                                            class="ztteam-submit-btn group relative w-full flex justify-center items-center py-4 px-6 text-base font-semibold rounded-xl text-white bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transform transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] shadow-lg hover:shadow-xl">
                                        <span class="btn-text flex items-center">
                                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                            </svg>
                                            Gửi Liên Kết Đặt Lại
                                        </span>
                                        <span class="btn-loading hidden flex items-center">
                                            <svg class="w-5 h-5 mr-3 -ml-1 text-white animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Đang gửi...
                                        </span>
                                    </button>
                                </div>

                                <!-- Back to Login -->
                                <div class="pt-6 text-center border-t border-gray-200">
                                    <p class="text-sm text-gray-600">
                                        Nhớ mật khẩu rồi?
                                        <button type="button"
                                                data-tab="login"
                                                class="ztteam-tab-btn ml-1 font-semibold text-green-600 transition-colors duration-200 hover:text-green-500 hover:underline">
                                            Quay lại Đăng Nhập
                                        </button>
                                    </p>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="ztteam-toast"
     class="fixed top-6 right-6 z-50 hidden max-w-sm w-full shadow-xl rounded-2xl overflow-hidden transform transition-all duration-300 translate-x-full">
    <div class="flex items-start p-4">
        <div id="ztteam-toast-icon" class="flex-shrink-0 mr-3 mt-0.5"></div>
        <div class="flex-1">
            <p id="ztteam-toast-title" class="text-sm font-semibold"></p>
            <p id="ztteam-toast-message" class="text-sm mt-0.5 opacity-80"></p>
        </div>
        <button type="button" id="ztteam-toast-close" class="ml-3 flex-shrink-0 opacity-60 hover:opacity-100 transition-opacity duration-200">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        </button>
    </div>
</div>

<script>
(function () {
    'use strict';

    /** ================================================
     * ZTTEAM Auth - Tab System, Forms & Toast Handler
     * ================================================ **/

    const ZTTeamAuth = {

        ajaxUrl: '<?php echo esc_js(admin_url('admin-ajax.php')); ?>',

        /** Khởi tạo toàn bộ module **/
        init() {
            this.initTabs();
            this.initPasswordToggles();
            this.initPasswordStrength();
            this.initPasswordMatch();
            this.initLoginForm();
            this.initRegisterForm();
            this.initForgotForm();
            this.initToastClose();
            this.checkUrlTab();
        },

        /** Đọc URL param để mở đúng tab khi load **/
        checkUrlTab() {
            const params = new URLSearchParams(window.location.search);
            const tab = params.get('tab');
            if (tab && document.getElementById('tab-' + tab)) {
                this.switchTab(tab);
            }
        },

        /** ========================
         *  TAB SWITCHING SYSTEM
         *  ======================== **/
        initTabs() {
            document.querySelectorAll('.ztteam-tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const tab = btn.dataset.tab;
                    if (tab) this.switchTab(tab);
                });
            });
        },

        switchTab(tab) {
            /** Ẩn tất cả tab content **/
            document.querySelectorAll('.ztteam-tab-content').forEach(el => {
                el.classList.add('hidden');
            });

            /** Reset tất cả tab nav buttons **/
            document.querySelectorAll('.ztteam-tab-btn[data-tab]').forEach(btn => {
                if (btn.closest('.flex.mb-8')) {
                    btn.classList.remove('text-green-600', 'border-green-600');
                    btn.classList.add('text-gray-400', 'border-transparent');
                    btn.setAttribute('aria-selected', 'false');
                }
            });

            /** Hiện tab được chọn **/
            const activeContent = document.getElementById('tab-' + tab);
            if (activeContent) {
                activeContent.classList.remove('hidden');
            }

            /** Active tab nav button **/
            const activeNavBtn = document.querySelector(`.flex.mb-8 .ztteam-tab-btn[data-tab="${tab}"]`);
            if (activeNavBtn) {
                activeNavBtn.classList.add('text-green-600', 'border-green-600');
                activeNavBtn.classList.remove('text-gray-400', 'border-transparent');
                activeNavBtn.setAttribute('aria-selected', 'true');
            }

            /** Cập nhật left panel text **/
            document.querySelectorAll('.panel-content').forEach(el => {
                el.classList.add('hidden');
            });
            const activePanel = document.getElementById('panel-' + tab);
            if (activePanel) {
                activePanel.classList.remove('hidden');
            }
        },

        /** ========================
         *  PASSWORD TOGGLE
         *  ======================== **/
        initPasswordToggles() {
            document.querySelectorAll('.ztteam-toggle-password').forEach(btn => {
                btn.addEventListener('click', function () {
                    const input = this.closest('.relative').querySelector('input[type="password"], input[type="text"]');
                    const eyeOpen = this.querySelector('.eye-open');
                    const eyeClosed = this.querySelector('.eye-closed');

                    if (input.getAttribute('type') === 'password') {
                        input.setAttribute('type', 'text');
                        eyeOpen.classList.add('hidden');
                        eyeClosed.classList.remove('hidden');
                    } else {
                        input.setAttribute('type', 'password');
                        eyeOpen.classList.remove('hidden');
                        eyeClosed.classList.add('hidden');
                    }
                });
            });
        },

        /** ========================
         *  PASSWORD STRENGTH METER
         *  ======================== **/
        initPasswordStrength() {
            const input = document.getElementById('reg_password');
            const strengthWrap = document.getElementById('ztteam-password-strength');
            const strengthText = document.getElementById('ztteam-strength-text');
            const bars = strengthWrap ? strengthWrap.querySelectorAll('.strength-bar') : [];

            if (!input || !strengthWrap) return;

            input.addEventListener('input', () => {
                const val = input.value;

                if (!val) {
                    strengthWrap.classList.add('hidden');
                    return;
                }

                strengthWrap.classList.remove('hidden');

                const score = this.calcPasswordStrength(val);
                const levels = [
                    { label: 'Quá yếu', color: 'bg-red-500', active: 1 },
                    { label: 'Yếu', color: 'bg-orange-500', active: 2 },
                    { label: 'Khá', color: 'bg-yellow-500', active: 3 },
                    { label: 'Mạnh', color: 'bg-green-500', active: 4 },
                ];

                const level = levels[score - 1] || levels[0];

                bars.forEach((bar, idx) => {
                    bar.className = 'strength-bar h-1.5 flex-1 rounded-full transition-all duration-300 ' +
                        (idx < level.active ? level.color : 'bg-gray-200');
                });

                strengthText.textContent = level.label;
                strengthText.className = 'text-xs ' + (score >= 3 ? 'text-green-600' : 'text-orange-500');
            });
        },

        /** Tính điểm độ mạnh password (1-4) **/
        calcPasswordStrength(password) {
            let score = 0;
            if (password.length >= 8) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;
            if (/[^A-Za-z0-9]/.test(password)) score++;
            return Math.max(1, score);
        },

        /** ========================
         *  PASSWORD MATCH CHECK
         *  ======================== **/
        initPasswordMatch() {
            const pass = document.getElementById('reg_password');
            const confirm = document.getElementById('reg_password_confirm');
            const msg = document.getElementById('ztteam-password-match');

            if (!pass || !confirm || !msg) return;

            const check = () => {
                if (!confirm.value) {
                    msg.classList.add('hidden');
                    return;
                }
                msg.classList.remove('hidden');
                if (pass.value === confirm.value) {
                    msg.textContent = '✓ Mật khẩu khớp';
                    msg.className = 'text-xs text-green-600';
                    confirm.classList.remove('border-red-300');
                    confirm.classList.add('border-green-400');
                } else {
                    msg.textContent = '✗ Mật khẩu không khớp';
                    msg.className = 'text-xs text-red-500';
                    confirm.classList.add('border-red-300');
                    confirm.classList.remove('border-green-400');
                }
            };

            pass.addEventListener('input', check);
            confirm.addEventListener('input', check);
        },

        /** ========================
         *  LOADING STATE HELPER
         *  ======================== **/
        setLoading(form, loading) {
            const btn = form.querySelector('.ztteam-submit-btn');
            const btnText = btn.querySelector('.btn-text');
            const btnLoading = btn.querySelector('.btn-loading');

            if (loading) {
                btn.disabled = true;
                btn.classList.add('opacity-75', 'cursor-not-allowed');
                btnText.classList.add('hidden');
                btnLoading.classList.remove('hidden');
            } else {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-not-allowed');
                btnText.classList.remove('hidden');
                btnLoading.classList.add('hidden');
            }
        },

        /** ========================
         *  AJAX HELPER
         *  ======================== **/
        async sendAjax(formData) {
            const response = await fetch(this.ajaxUrl, {
                method: 'POST',
                body: formData,
            });
            return response.json();
        },

        /** ========================
         *  LOGIN FORM
         *  ======================== **/
        initLoginForm() {
            const form = document.getElementById('ztteam-login-form');
            if (!form) return;

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                this.setLoading(form, true);

                const formData = new FormData(form);
                formData.append('action', 'shop_ajax_login');

                try {
                    const data = await this.sendAjax(formData);
                    if (data.success) {
                        this.showToast('success', 'Chào mừng trở lại!', 'Đang chuyển hướng đến bảng điều khiển...');
                        setTimeout(() => {
                            window.location.href = data.data.redirect_url;
                        }, 1500);
                    } else {
                        this.setLoading(form, false);
                        this.showToast('error', 'Đăng Nhập Thất Bại', data.data.message || 'Thông tin đăng nhập không hợp lệ.');
                    }
                } catch (err) {
                    this.setLoading(form, false);
                    this.showToast('error', 'Lỗi Kết Nối', 'Vui lòng kiểm tra kết nối và thử lại.');
                }
            });
        },

        /** ========================
         *  REGISTER FORM
         *  ======================== **/
        initRegisterForm() {
            const form = document.getElementById('ztteam-register-form');
            if (!form) return;

            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const pass = document.getElementById('reg_password').value;
                const confirm = document.getElementById('reg_password_confirm').value;

                /** Client-side validation **/
                if (pass !== confirm) {
                    this.showToast('error', 'Lỗi Xác Thực', 'Mật khẩu không khớp.');
                    return;
                }

                if (pass.length < 8) {
                    this.showToast('error', 'Lỗi Xác Thực', 'Mật khẩu phải có ít nhất 8 ký tự.');
                    return;
                }

                this.setLoading(form, true);

                const formData = new FormData(form);
                formData.append('action', 'ztteam_ajax_register');

                try {
                    const data = await this.sendAjax(formData);
                    if (data.success) {
                        this.showToast('success', 'Tạo Tài Khoản Thành Công!', data.data.message || 'Đang chuyển đến trang đăng nhập...');
                        form.reset();
                        document.getElementById('ztteam-password-strength').classList.add('hidden');
                        document.getElementById('ztteam-password-match').classList.add('hidden');
                        setTimeout(() => {
                            this.switchTab('login');
                            this.setLoading(form, false);
                        }, 2000);
                    } else {
                        this.setLoading(form, false);
                        this.showToast('error', 'Đăng Ký Thất Bại', data.data.message || 'Vui lòng thử lại.');
                    }
                } catch (err) {
                    this.setLoading(form, false);
                    this.showToast('error', 'Lỗi Kết Nối', 'Vui lòng kiểm tra kết nối và thử lại.');
                }
            });
        },

        /** ========================
         *  FORGOT PASSWORD FORM
         *  ======================== **/
        initForgotForm() {
            const form = document.getElementById('ztteam-forgot-form');
            if (!form) return;

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                this.setLoading(form, true);

                const formData = new FormData(form);
                formData.append('action', 'ztteam_ajax_forgot_password');

                try {
                    const data = await this.sendAjax(formData);
                    if (data.success) {
                        this.showToast('success', 'Đã Gửi Email!', data.data.message || 'Kiểm tra hộp thư để lấy liên kết đặt lại.');
                        form.reset();
                        this.setLoading(form, false);
                    } else {
                        this.setLoading(form, false);
                        this.showToast('error', 'Yêu Cầu Thất Bại', data.data.message || 'Không tìm thấy email.');
                    }
                } catch (err) {
                    this.setLoading(form, false);
                    this.showToast('error', 'Lỗi Kết Nối', 'Vui lòng kiểm tra kết nối và thử lại.');
                }
            });
        },

        /** ========================
         *  TOAST NOTIFICATION
         *  ======================== **/
        showToast(type, title, message) {
            const toast = document.getElementById('ztteam-toast');
            const toastIcon = document.getElementById('ztteam-toast-icon');
            const toastTitle = document.getElementById('ztteam-toast-title');
            const toastMsg = document.getElementById('ztteam-toast-message');

            const config = {
                success: {
                    bg: 'bg-green-50 border border-green-200',
                    titleColor: 'text-green-800',
                    msgColor: 'text-green-700',
                    icon: `<svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                           </svg>`,
                },
                error: {
                    bg: 'bg-red-50 border border-red-200',
                    titleColor: 'text-red-800',
                    msgColor: 'text-red-700',
                    icon: `<svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                           </svg>`,
                },
                info: {
                    bg: 'bg-blue-50 border border-blue-200',
                    titleColor: 'text-blue-800',
                    msgColor: 'text-blue-700',
                    icon: `<svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                           </svg>`,
                },
            };

            const c = config[type] || config.info;

            toast.className = `fixed top-6 right-6 z-50 max-w-sm w-full shadow-xl rounded-2xl overflow-hidden transform transition-all duration-300 ${c.bg}`;
            toastIcon.innerHTML = c.icon;
            toastTitle.textContent = title;
            toastTitle.className = `text-sm font-semibold ${c.titleColor}`;
            toastMsg.textContent = message;
            toastMsg.className = `text-sm mt-0.5 opacity-80 ${c.msgColor}`;

            /** Slide in **/
            toast.classList.remove('hidden', 'translate-x-full');
            toast.classList.add('translate-x-0');

            /** Auto dismiss sau 5 giây **/
            if (this._toastTimer) clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => this.hideToast(), 5000);
        },

        hideToast() {
            const toast = document.getElementById('ztteam-toast');
            toast.classList.remove('translate-x-0');
            toast.classList.add('translate-x-full');
            setTimeout(() => toast.classList.add('hidden'), 300);
        },

        initToastClose() {
            document.getElementById('ztteam-toast-close')?.addEventListener('click', () => {
                this.hideToast();
            });
        },
    };

    document.addEventListener('DOMContentLoaded', () => ZTTeamAuth.init());

}());
</script>

<?php get_footer(); ?>
