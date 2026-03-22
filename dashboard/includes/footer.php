<?php
/**
 * Modern Dashboard Footer với Flowbite + Tailwind
 */

/** Bảo mật **/
if (!defined('ABSPATH')) {
    exit;
}

$is_admin = ShopDashboardAuth::is_admin();
?>

</div> <!-- End main content wrapper -->



<!-- Flowbite JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>


<!-- Enhanced Dashboard JavaScript -->
<script>
/** Dark Mode System **/
function toggleDarkMode() {
    const html = document.documentElement;
    const isDark = html.classList.contains('dark');

    if (isDark) {
        /** Switch to light mode **/
        html.classList.remove('dark');
        localStorage.setItem('theme', 'light');
        updateThemeIcons(false);
    } else {
        /** Switch to dark mode **/
        html.classList.add('dark');
        localStorage.setItem('theme', 'dark');
        updateThemeIcons(true);
    }
}

function updateThemeIcons(isDark) {
    const darkIcon = document.getElementById('theme-toggle-dark-icon');
    const lightIcon = document.getElementById('theme-toggle-light-icon');
    const text = document.getElementById('theme-toggle-text');

    if (isDark) {
        darkIcon.classList.add('hidden');
        lightIcon.classList.remove('hidden');
        text.textContent = 'Light Mode';
    } else {
        darkIcon.classList.remove('hidden');
        lightIcon.classList.add('hidden');
        text.textContent = 'Dark Mode';
    }
}

/** Initialize theme on page load **/
function initTheme() {
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const shouldBeDark = savedTheme === 'dark' || (!savedTheme && prefersDark);

    if (shouldBeDark) {
        document.documentElement.classList.add('dark');
        updateThemeIcons(true);
    } else {
        document.documentElement.classList.remove('dark');
        updateThemeIcons(false);
    }
}

/** Initialize theme immediately (before DOM ready) **/
initTheme();
function showToast(message, type = "info") {
  const toastConfig = {
    warning: {
      bgGradient:
        "from-white via-gray-50 to-yellow-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-900",
      iconBg: "from-yellow-400 to-yellow-600",
      ringColor: "border-yellow-300 dark:border-yellow-500",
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
      bgGradient:
        "from-white via-gray-50 to-red-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-900",
      iconBg: "from-red-400 to-red-600",
      ringColor: "border-red-300 dark:border-red-500",
      progressColor: "from-red-400 via-red-500 to-red-600",
      dotColor: "bg-red-500",
      title: "Lỗi!",
      icon: `<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />`,
    },
    success: {
      bgGradient:
        "from-white via-gray-50 to-green-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-900",
      iconBg: "from-green-400 to-green-600",
      ringColor: "border-green-300 dark:border-green-500",
      progressColor: "from-green-400 via-green-500 to-green-600",
      dotColor: "bg-green-500",
      title: "Thành công!",
      icon: `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>`,
    },
    info: {
      bgGradient:
        "from-white via-gray-50 to-blue-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-900",
      iconBg: "from-blue-400 to-blue-600",
      ringColor: "border-blue-300 dark:border-blue-500",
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
    } rounded-2xl shadow-2xl dark:shadow-gray-900/80 border border-white/20 dark:border-gray-700/50 backdrop-blur-sm z-50">
      <div class="p-5 w-80">
        <!-- Header -->
        <div class="flex items-center mb-5 space-x-4">
          <div class="relative">
            <!-- Icon with ring animation -->
            <div class="relative w-12 h-12">
              <div class="w-12 h-12 bg-gradient-to-br ${
                config.iconBg
              } rounded-full flex items-center justify-center shadow-lg">
                <svg class="text-white w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div class="text-lg font-semibold text-gray-900 dark:text-white">
              ${config.title}
            </div>
            <div class="text-sm text-gray-600 dark:text-gray-300">
              ${message}
            </div>
          </div>
        </div>

        <!-- Progress section -->
        <div class="space-y-4">
          <div class="flex items-center justify-between text-sm">
            <span class="font-medium text-gray-700 dark:text-gray-200">Trạng thái ${
              config.title
            }</span>
            <div class="flex space-x-1">
              ${Array.from(
                { length: 4 },
                (_, i) => `
  <div class="w-2 h-2 ${
    config.dotColor
  } rounded-full animate-bounce [animation-delay:${i * 150}ms]"></div>
`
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

/** Also run after DOM ready to update icons **/
document.addEventListener('DOMContentLoaded', function() {
    initTheme();
});
document.addEventListener('DOMContentLoaded', function() {

    /** Auto-hide alerts after 5 seconds **/
    const alerts = document.querySelectorAll('.alert-auto-hide');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.3s ease-out';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        }, 5000);
    });

    /** Confirm delete actions with modern styling **/
    const deleteButtons = document.querySelectorAll('[data-confirm-delete]');
    deleteButtons.forEach(function(button) {
        button.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm-delete') ||
                'Are you sure you want to delete this item?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    /** Enhanced form validation **/
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(function(field) {
                /** Remove existing error classes **/
                field.classList.remove('border-red-500', 'ring-red-500');

                if (!field.value.trim()) {
                    field.classList.add('border-red-500', 'ring-red-500', 'ring-1');
                    isValid = false;

                    /** Add shake animation **/
                    field.classList.add('animate-pulse');
                    setTimeout(() => field.classList.remove('animate-pulse'), 600);
                } else {
                    field.classList.add('border-green-500', 'ring-green-500', 'ring-1');
                }
            });

            if (!isValid) {
                e.preventDefault();

                /** Show toast notification **/
                showToast('Please fill in all required fields.', 'error');
            }
        });
    });

    /** Smooth scroll for anchor links **/
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

});
</script>

</body>

</html>