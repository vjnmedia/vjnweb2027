/**
 * Vision Jeunesse Nouvelle — Main JavaScript
 * Core interactive functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap components
    initializeBootstrap();

    // Setup forms
    initializeForms();

    // Setup alerts
    initializeAlerts();

    // Setup dynamic features
    setupLanguageSwitcher();
    setupMobileMenu();
});

/**
 * Initialize Bootstrap components (modals, tooltips, popovers)
 */
function initializeBootstrap() {
    // Initialize tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
        new bootstrap.Tooltip(el);
    });

    // Initialize popovers
    document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function(el) {
        new bootstrap.Popover(el);
    });
}

/**
 * Form validation and submission handling
 */
function initializeForms() {
    const forms = document.querySelectorAll('form[data-validate="true"]');

    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (!validateForm(form)) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });
}

/**
 * Validate form fields
 */
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('[required]');

    inputs.forEach(function(input) {
        const value = input.value.trim();
        const type = input.getAttribute('type') || 'text';

        // Clear previous error state
        input.classList.remove('is-invalid');
        const errorMsg = input.parentElement.querySelector('.invalid-feedback');
        if (errorMsg) {
            errorMsg.remove();
        }

        // Check if empty
        if (!value) {
            showFieldError(input, 'This field is required');
            isValid = false;
            return; // inside forEach, not a loop — `continue` is a SyntaxError here
        }

        // Type-specific validation
        switch (type) {
            case 'email':
                if (!isValidEmail(value)) {
                    showFieldError(input, 'Please enter a valid email address');
                    isValid = false;
                }
                break;

            case 'tel':
                if (!isValidPhone(value)) {
                    showFieldError(input, 'Please enter a valid phone number');
                    isValid = false;
                }
                break;

            case 'url':
                if (!isValidUrl(value)) {
                    showFieldError(input, 'Please enter a valid URL');
                    isValid = false;
                }
                break;

            case 'password':
                if (value.length < 8) {
                    showFieldError(input, 'Password must be at least 8 characters');
                    isValid = false;
                }
                break;
        }

        // Check min/max length
        const minLength = input.getAttribute('minlength');
        const maxLength = input.getAttribute('maxlength');

        if (minLength && value.length < minLength) {
            showFieldError(input, `Minimum length is ${minLength} characters`);
            isValid = false;
        }

        if (maxLength && value.length > maxLength) {
            showFieldError(input, `Maximum length is ${maxLength} characters`);
            isValid = false;
        }
    });

    // Check password confirmation
    const passwordField = form.querySelector('input[name="password"]');
    const confirmField = form.querySelector('input[name="password_confirmation"]');

    if (passwordField && confirmField && passwordField.value !== confirmField.value) {
        showFieldError(confirmField, 'Passwords do not match');
        isValid = false;
    }

    return isValid;
}

/**
 * Show validation error on a field
 */
function showFieldError(input, message) {
    input.classList.add('is-invalid');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'invalid-feedback d-block';
    errorDiv.textContent = message;
    input.parentElement.appendChild(errorDiv);
}

/**
 * Email validation
 */
function isValidEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

/**
 * Phone validation (basic)
 */
function isValidPhone(phone) {
    const regex = /^[\d\s\-\+\(\)]+$/;
    return regex.test(phone) && phone.replace(/\D/g, '').length >= 7;
}

/**
 * URL validation
 */
function isValidUrl(url) {
    try {
        new URL(url);
        return true;
    } catch {
        return false;
    }
}

/**
 * Initialize auto-dismissing alerts
 */
function initializeAlerts() {
    const alerts = document.querySelectorAll('.alert[data-dismiss-auto="true"]');

    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000); // Close after 5 seconds
    });
}

/**
 * Language switcher
 */
function setupLanguageSwitcher() {
    const langLinks = document.querySelectorAll('[data-lang]');

    langLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            const lang = this.getAttribute('data-lang');
            const currentUrl = new URL(window.location);
            currentUrl.searchParams.set('lang', lang);
            window.location.href = currentUrl.toString();
        });
    });
}

/**
 * Mobile menu handling
 */
function setupMobileMenu() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    if (navbarToggler && navbarCollapse) {
        // Close the menu when a page link is tapped. Dropdown headings are left
        // alone: tapping one must open its submenu, not close the menu.
        navbarCollapse.querySelectorAll('.nav-link:not(.dropdown-toggle)').forEach(function(link) {
            link.addEventListener('click', function() {
                if (navbarCollapse.classList.contains('show')) {
                    navbarToggler.click();
                }
            });
        });
    }
}

/**
 * AJAX helper functions
 */
window.fetchAPI = function(endpoint, options = {}) {
    const defaultOptions = {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        },
    };

    const fetchOptions = { ...defaultOptions, ...options };

    return fetch(endpoint, fetchOptions)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .catch(error => {
            console.error('API Error:', error);
            throw error;
        });
};

/**
 * Show loading spinner
 */
window.showLoading = function(element) {
    if (typeof element === 'string') {
        element = document.querySelector(element);
    }
    if (element) {
        element.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
    }
};

/**
 * Show toast notification
 */
window.showToast = function(message, type = 'info') {
    const toastContainer = document.querySelector('.toast-container') || createToastContainer();
    const toastId = 'toast-' + Date.now();

    const toastHTML = `
        <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">
                    ${type === 'success' ? '✓' : type === 'error' ? '✗' : 'ℹ'}
                    ${type.charAt(0).toUpperCase() + type.slice(1)}
                </strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;

    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    const toastEl = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastEl);
    toast.show();

    toastEl.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
};

/**
 * Create toast container if it doesn't exist
 */
function createToastContainer() {
    const container = document.createElement('div');
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    document.body.appendChild(container);
    return container;
}

/**
 * Confirm dialog helper
 */
window.confirmAction = function(message) {
    return new Promise((resolve) => {
        // Use browser confirm for now, can be replaced with custom modal
        resolve(confirm(message));
    });
};

/**
 * Format currency
 */
window.formatCurrency = function(amount, currency = 'USD', locale = 'en-US') {
    return new Intl.NumberFormat(locale, {
        style: 'currency',
        currency: currency,
    }).format(amount);
};

/**
 * Format date
 */
window.formatDate = function(date, locale = 'en-US') {
    return new Intl.DateTimeFormat(locale, {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    }).format(new Date(date));
};

/**
 * Export functions to global scope
 */
window.validateForm = validateForm;
window.isValidEmail = isValidEmail;
window.isValidPhone = isValidPhone;
window.isValidUrl = isValidUrl;
