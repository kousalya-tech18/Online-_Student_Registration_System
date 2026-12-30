/**
 * js/script.js
 * Client-side form validation using JavaScript & jQuery.
 * Validates all 14 registration fields, shows clear inline errors,
 * prevents invalid submission, and handles form reset cleanly.
 */

$(document).ready(function () {
    const $form = $('#registrationForm');

    /**
     * Display an error message for a specific field and highlight it.
     */
    function showError(fieldId, message) {
        const $field = $('#' + fieldId);
        const $errorSpan = $('#error_' + fieldId);
        $field.addClass('is-invalid');
        $errorSpan.text(message);
    }

    /**
     * Clear the error message and highlight for a specific field.
     */
    function clearError(fieldId) {
        const $field = $('#' + fieldId);
        const $errorSpan = $('#error_' + fieldId);
        $field.removeClass('is-invalid');
        $errorSpan.text('');
    }

    /**
     * Validate a single field by its ID.
     * Returns true if valid, false otherwise.
     */
    function validateField(fieldId) {
        const value = $.trim($('#' + fieldId).val() || '');

        switch (fieldId) {
            case 'full_name':
                if (value === '') {
                    showError(fieldId, 'Full Name is required.');
                    return false;
                }
                if (value.length < 2 || !/^[a-zA-Z.\s'-]+$/.test(value)) {
                    showError(fieldId, 'Enter a valid name using letters and spaces.');
                    return false;
                }
                break;

            case 'dob':
                if (value === '') {
                    showError(fieldId, 'Date of Birth is required.');
                    return false;
                }
                const dobDate = new Date(value + 'T00:00:00');
                const today = new Date();
                today.setHours(0, 0, 0, 0);

                if (isNaN(dobDate.getTime())) {
                    showError(fieldId, 'Enter a valid Date of Birth.');
                    return false;
                }
                if (dobDate > today) {
                    showError(fieldId, 'Date of Birth cannot be in the future.');
                    return false;
                }
                // Check minimum age of 15 years for college registration
                let age = today.getFullYear() - dobDate.getFullYear();
                const monthDiff = today.getMonth() - dobDate.getMonth();
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobDate.getDate())) {
                    age--;
                }
                if (age < 15 || age > 100) {
                    showError(fieldId, 'Applicant age must be between 15 and 100 years.');
                    return false;
                }
                break;

            case 'gender':
                if (value === '') {
                    showError(fieldId, 'Please select your Gender.');
                    return false;
                }
                break;

            case 'email':
                if (value === '') {
                    showError(fieldId, 'Email Address is required.');
                    return false;
                }
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
                if (!emailPattern.test(value)) {
                    showError(fieldId, 'Enter a valid email address (e.g., name@example.com).');
                    return false;
                }
                break;

            case 'mobile':
                if (value === '') {
                    showError(fieldId, 'Mobile Number is required.');
                    return false;
                }
                if (!/^\d{10}$/.test(value)) {
                    showError(fieldId, 'Mobile Number must be exactly 10 digits.');
                    return false;
                }
                break;

            case 'address':
                if (value === '') {
                    showError(fieldId, 'Residential Address is required.');
                    return false;
                }
                if (value.length < 5) {
                    showError(fieldId, 'Please enter a complete address (at least 5 characters).');
                    return false;
                }
                break;

            case 'state':
                if (value === '') {
                    showError(fieldId, 'State is required.');
                    return false;
                }
                break;

            case 'district':
                if (value === '') {
                    showError(fieldId, 'District is required.');
                    return false;
                }
                break;

            case 'pin_code':
                if (value === '') {
                    showError(fieldId, 'PIN Code is required.');
                    return false;
                }
                if (!/^\d{6}$/.test(value)) {
                    showError(fieldId, 'PIN Code must be exactly 6 digits.');
                    return false;
                }
                break;

            case 'course':
                if (value === '') {
                    showError(fieldId, 'Please select a Course.');
                    return false;
                }
                break;

            case 'qualification':
                if (value === '') {
                    showError(fieldId, 'Please select your Qualification.');
                    return false;
                }
                break;

            case 'college_name':
                if (value === '') {
                    showError(fieldId, 'College / Institution Name is required.');
                    return false;
                }
                break;

            case 'guardian_name':
                if (value === '') {
                    showError(fieldId, 'Parent / Guardian Name is required.');
                    return false;
                }
                if (value.length < 2 || !/^[a-zA-Z.\s'-]+$/.test(value)) {
                    showError(fieldId, 'Enter a valid Parent / Guardian Name.');
                    return false;
                }
                break;

            case 'guardian_mobile':
                if (value === '') {
                    showError(fieldId, 'Parent / Guardian Mobile Number is required.');
                    return false;
                }
                if (!/^\d{10}$/.test(value)) {
                    showError(fieldId, 'Guardian Mobile Number must be exactly 10 digits.');
                    return false;
                }
                break;
        }

        clearError(fieldId);
        return true;
    }

    // List of all 14 field IDs in display order
    const fieldIds = [
        'full_name',
        'dob',
        'gender',
        'email',
        'mobile',
        'address',
        'state',
        'district',
        'pin_code',
        'course',
        'qualification',
        'college_name',
        'guardian_name',
        'guardian_mobile'
    ];

    // Restrict numeric-only fields (mobile, guardian_mobile, pin_code) to digits
    $('#mobile, #guardian_mobile, #pin_code').on('input', function () {
        this.value = this.value.replace(/\D/g, '');
    });

    // Clear or re-validate on blur / change for immediate user feedback
    $form.find('input, select, textarea').on('blur change', function () {
        validateField(this.id);
    });

    // Validate all fields on form submission
    $form.on('submit', function (event) {
        let isFormValid = true;
        let firstInvalidField = null;

        $.each(fieldIds, function (_, fieldId) {
            const valid = validateField(fieldId);
            if (!valid) {
                isFormValid = false;
                if (firstInvalidField === null) {
                    firstInvalidField = $('#' + fieldId);
                }
            }
        });

        // Prevent submission and focus the first invalid field
        if (!isFormValid) {
            event.preventDefault();
            if (firstInvalidField) {
                $('html, body').animate(
                    { scrollTop: firstInvalidField.offset().top - 110 },
                    300
                );
                firstInvalidField.focus();
            }
        }
    });

    // Clear all validation errors and highlights when Reset button is clicked
    $form.on('reset', function () {
        $.each(fieldIds, function (_, fieldId) {
            clearError(fieldId);
        });
    });
});
