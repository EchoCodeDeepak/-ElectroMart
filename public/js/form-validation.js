/**
 * ElectroMart Form Validation
 * Centralized client-side validation for real-time input control and validation
 * Works with Laravel server-side validation via Form Requests
 */

class FormValidator {
    constructor() {
        this.initializeValidationRules();
        this.attachEventListeners();
    }

    /**
     * Initialize all validation rules
     */
    initializeValidationRules() {
        this.rules = {
            name: {
                pattern: /^[a-zA-Z\s]*$/,
                message: 'Name can only contain letters and spaces',
                allowChars: /[a-zA-Z\s]/g,
            },
            phone: {
                pattern: /^[0-9]{10}$/,
                message: 'Phone must be 10 digits',
                allowChars: /[0-9]/g,
                maxLength: 10,
            },
            price: {
                pattern: /^\d+\.?\d{0,2}$/,
                message: 'Price must be a valid number with up to 2 decimal places',
                allowChars: /[0-9.]/g,
            },
            quantity: {
                pattern: /^[0-9]+$/,
                message: 'Quantity must be a whole number',
                allowChars: /[0-9]/g,
            },
            email: {
                pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                message: 'Please enter a valid email address',
            },
            password: {
                pattern: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/,
                message: 'Password must contain: uppercase, lowercase, number, special char (@$!%*?&), min 8 chars',
                strongRegex: true,
            },
            url: {
                pattern: /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/,
                message: 'Please enter a valid URL',
            },
        };
    }

    /**
     * Attach event listeners to form elements
     */
    attachEventListeners() {
        document.addEventListener('input', (e) => {
            const field = e.target;
            
            // Real-time input restriction
            if (field.dataset.validation) {
                this.restrictInput(field);
            }
        });

        document.addEventListener('blur', (e) => {
            const field = e.target;
            
            // Real-time validation on blur
            if (field.dataset.validation) {
                this.validateField(field);
            }
        });

        // Form submit validation
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form.classList.contains('validated-form')) {
                if (!this.validateForm(form)) {
                    e.preventDefault();
                }
            }
        });
    }

    /**
     * Restrict input in real-time based on field type
     */
    restrictInput(field) {
        const validationType = field.dataset.validation;
        const rule = this.rules[validationType];

        if (!rule || !rule.allowChars) return;

        let value = field.value;
        let restricted = '';

        for (let char of value) {
            if (rule.allowChars.test(char)) {
                restricted += char;
            }
        }

        // Apply max length if specified
        if (rule.maxLength) {
            restricted = restricted.substring(0, rule.maxLength);
        }

        if (value !== restricted) {
            field.value = restricted;
            this.showWarning(field, `Invalid character removed`);
        }
    }

    /**
     * Validate a single field
     */
    validateField(field) {
        const validationType = field.dataset.validation;
        const value = field.value.trim();

        if (!validationType || !value) {
            this.clearFieldError(field);
            return true;
        }

        const rule = this.rules[validationType];
        if (!rule) return true;

        // Special handling for email
        if (validationType === 'email') {
            return this.validateEmail(field);
        }

        // Special handling for password
        if (validationType === 'password' && rule.strongRegex) {
            return this.validatePasswordStrength(field);
        }

        // Standard pattern matching
        if (rule.pattern && !rule.pattern.test(value)) {
            this.showFieldError(field, rule.message);
            return false;
        }

        this.clearFieldError(field);
        return true;
    }

    /**
     * Validate email format
     */
    validateEmail(field) {
        const value = field.value.trim();
        if (!value) {
            this.clearFieldError(field);
            return true;
        }

        const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
        
        if (!isValid) {
            this.showFieldError(field, 'Please enter a valid email address');
            return false;
        }

        this.clearFieldError(field);
        return true;
    }

    /**
     * Validate password strength
     */
    validatePasswordStrength(field) {
        const value = field.value;
        if (!value) {
            this.clearFieldError(field);
            return true;
        }

        let strength = {
            hasLower: /[a-z]/.test(value),
            hasUpper: /[A-Z]/.test(value),
            hasNumber: /\d/.test(value),
            hasSpecial: /[@$!%*?&]/.test(value),
            isLongEnough: value.length >= 8,
        };

        if (!strength.hasLower || !strength.hasUpper || !strength.hasNumber || !strength.hasSpecial || !strength.isLongEnough) {
            const missing = [];
            if (!strength.hasUpper) missing.push('uppercase letter');
            if (!strength.hasLower) missing.push('lowercase letter');
            if (!strength.hasNumber) missing.push('number');
            if (!strength.hasSpecial) missing.push('special character (@$!%*?&)');
            if (!strength.isLongEnough) missing.push('at least 8 characters');

            this.showFieldError(field, `Password must contain: ${missing.join(', ')}`);
            return false;
        }

        this.clearFieldError(field);
        return true;
    }

    /**
     * Validate entire form
     */
    validateForm(form) {
        let isValid = true;
        const fields = form.querySelectorAll('[data-validation]');

        fields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        return isValid;
    }

    /**
     * Show field error
     */
    showFieldError(field, message) {
        field.classList.remove('is-valid');
        field.classList.add('is-invalid');

        // Remove existing error message
        const existingError = field.parentElement.querySelector('.invalid-feedback');
        if (existingError) {
            existingError.remove();
        }

        // Create and show error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback d-block';
        errorDiv.textContent = message;
        field.parentElement.appendChild(errorDiv);
    }

    /**
     * Clear field error
     */
    clearFieldError(field) {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');

        const existingError = field.parentElement.querySelector('.invalid-feedback');
        if (existingError) {
            existingError.remove();
        }
    }

    /**
     * Show warning message (for restricted input)
     */
    showWarning(field, message) {
        // Only show warning briefly
        const existingWarning = field.parentElement.querySelector('.form-text.text-warning');
        if (!existingWarning) {
            const warningDiv = document.createElement('small');
            warningDiv.className = 'form-text text-warning';
            warningDiv.textContent = message;
            field.parentElement.appendChild(warningDiv);

            setTimeout(() => {
                warningDiv.remove();
            }, 2000);
        }
    }

    /**
     * Validate file input (type and size)
     */
    validateFile(field, allowedMimes, maxSizeMB) {
        const file = field.files[0];
        if (!file) return true;

        const validMimes = allowedMimes.split(',').map(m => m.trim());
        const maxSizeBytes = maxSizeMB * 1024 * 1024;

        // Check file size
        if (file.size > maxSizeBytes) {
            this.showFieldError(field, `File must not exceed ${maxSizeMB}MB`);
            return false;
        }

        // Check file type
        if (!validMimes.includes(file.type)) {
            this.showFieldError(field, `File type must be one of: ${allowedMimes}`);
            return false;
        }

        this.clearFieldError(field);
        return true;
    }

    /**
     * Check if field has value
     */
    isFieldEmpty(field) {
        return field.value.trim() === '';
    }

    /**
     * Get form validation status
     */
    getFormStatus(form) {
        const fields = form.querySelectorAll('[data-validation]');
        let valid = true;
        let emptyFields = [];

        fields.forEach(field => {
            if (field.hasAttribute('required') && this.isFieldEmpty(field)) {
                emptyFields.push(field.name || field.id);
                valid = false;
            }
            if (field.classList.contains('is-invalid')) {
                valid = false;
            }
        });

        return {
            isValid: valid,
            emptyFields: emptyFields,
        };
    }
}

// Initialize validator when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.formValidator = new FormValidator();
});

/**
 * Helper function to validate a single field programmatically
 */
function validateField(fieldSelector) {
    const field = document.querySelector(fieldSelector);
    if (field && window.formValidator) {
        return window.formValidator.validateField(field);
    }
    return false;
}

/**
 * Helper function to validate entire form programmatically
 */
function validateForm(formSelector) {
    const form = document.querySelector(formSelector);
    if (form && window.formValidator) {
        return window.formValidator.validateForm(form);
    }
    return false;
}

/**
 * Helper function to get form validation status
 */
function getFormStatus(formSelector) {
    const form = document.querySelector(formSelector);
    if (form && window.formValidator) {
        return window.formValidator.getFormStatus(form);
    }
    return { isValid: false, emptyFields: [] };
}
