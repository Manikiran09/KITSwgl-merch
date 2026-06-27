// ============================================
// Campus Mart - Form Validation JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Registration Form Validation ----
    var registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            if (!validateRegisterForm()) {
                e.preventDefault();
            }
        });
    }

    // ---- Login Form Validation ----
    var loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            if (!validateLoginForm()) {
                e.preventDefault();
            }
        });
    }

    // ---- Checkout Form Validation ----
    var checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (e) {
            if (!validateCheckoutForm()) {
                e.preventDefault();
            }
        });
    }

    // ---- Real-time validation on input ----
    document.querySelectorAll('.form-control').forEach(function (input) {
        input.addEventListener('blur', function () {
            validateField(this);
        });

        input.addEventListener('input', function () {
            // Clear error on input
            clearFieldError(this);
        });
    });
});

/**
 * Validate registration form
 * @returns {boolean}
 */
function validateRegisterForm() {
    var isValid = true;

    var name = document.getElementById('name');
    var regNumber = document.getElementById('registration_number');
    var email = document.getElementById('email');
    var phone = document.getElementById('phone');
    var password = document.getElementById('password');
    var confirmPassword = document.getElementById('confirm_password');

    // Name validation
    if (!name.value.trim()) {
        showFieldError(name, 'Full name is required');
        isValid = false;
    } else if (name.value.trim().length < 3) {
        showFieldError(name, 'Name must be at least 3 characters');
        isValid = false;
    }

    // Registration number validation
    if (!regNumber.value.trim()) {
        showFieldError(regNumber, 'Registration number is required');
        isValid = false;
    }

    // Email validation
    if (!email.value.trim()) {
        showFieldError(email, 'Email is required');
        isValid = false;
    } else if (!isValidEmail(email.value)) {
        showFieldError(email, 'Enter a valid email address');
        isValid = false;
    }

    // Phone validation
    if (!phone.value.trim()) {
        showFieldError(phone, 'Phone number is required');
        isValid = false;
    } else if (!isValidPhone(phone.value)) {
        showFieldError(phone, 'Enter a valid 10-digit phone number');
        isValid = false;
    }

    // Password validation
    if (!password.value) {
        showFieldError(password, 'Password is required');
        isValid = false;
    } else if (password.value.length < 6) {
        showFieldError(password, 'Password must be at least 6 characters');
        isValid = false;
    }

    // Confirm password validation
    if (!confirmPassword.value) {
        showFieldError(confirmPassword, 'Please confirm your password');
        isValid = false;
    } else if (password.value !== confirmPassword.value) {
        showFieldError(confirmPassword, 'Passwords do not match');
        isValid = false;
    }

    return isValid;
}

/**
 * Validate login form
 * @returns {boolean}
 */
function validateLoginForm() {
    var isValid = true;

    var email = document.getElementById('email');
    var password = document.getElementById('password');

    if (!email.value.trim()) {
        showFieldError(email, 'Email is required');
        isValid = false;
    } else if (!isValidEmail(email.value)) {
        showFieldError(email, 'Enter a valid email address');
        isValid = false;
    }

    if (!password.value) {
        showFieldError(password, 'Password is required');
        isValid = false;
    }

    return isValid;
}

/**
 * Validate checkout form
 * @returns {boolean}
 */
function validateCheckoutForm() {
    var isValid = true;

    var address = document.getElementById('address');
    var city = document.getElementById('city');
    var state = document.getElementById('state');
    var pincode = document.getElementById('pincode');
    var phone = document.getElementById('phone');

    if (!address.value.trim()) {
        showFieldError(address, 'Delivery address is required');
        isValid = false;
    }

    if (!city.value.trim()) {
        showFieldError(city, 'City is required');
        isValid = false;
    }

    if (!state.value.trim()) {
        showFieldError(state, 'State is required');
        isValid = false;
    }

    if (!pincode.value.trim()) {
        showFieldError(pincode, 'Pincode is required');
        isValid = false;
    } else if (!/^\d{6}$/.test(pincode.value.trim())) {
        showFieldError(pincode, 'Enter a valid 6-digit pincode');
        isValid = false;
    }

    if (!phone.value.trim()) {
        showFieldError(phone, 'Phone number is required');
        isValid = false;
    } else if (!isValidPhone(phone.value)) {
        showFieldError(phone, 'Enter a valid 10-digit phone number');
        isValid = false;
    }

    return isValid;
}

/**
 * Validate a single field
 */
function validateField(input) {
    if (input.required && !input.value.trim()) {
        showFieldError(input, 'This field is required');
    }
}

/**
 * Show error message for a field
 */
function showFieldError(input, message) {
    input.classList.add('error');
    var errorEl = input.parentElement.querySelector('.form-error');
    if (errorEl) {
        errorEl.textContent = message;
        errorEl.classList.add('visible');
    }
}

/**
 * Clear error message for a field
 */
function clearFieldError(input) {
    input.classList.remove('error');
    var errorEl = input.parentElement.querySelector('.form-error');
    if (errorEl) {
        errorEl.classList.remove('visible');
    }
}

/**
 * Check if email is valid
 */
function isValidEmail(email) {
    var pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return pattern.test(email);
}

/**
 * Check if phone number is valid (10 digits)
 */
function isValidPhone(phone) {
    var cleaned = phone.replace(/\D/g, '');
    return cleaned.length === 10;
}
