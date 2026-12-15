/**
 * Campus Reporting System - Client-side Validation & UI Helpers
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile navigation toggle
    var navToggle = document.getElementById('navToggle');
    var mainNav = document.getElementById('mainNav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var isOpen = mainNav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // 2. Dismiss alert banners
    var closeButtons = document.querySelectorAll('.alert-close');
    closeButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var alertBox = btn.closest('.alert');
            if (alertBox) {
                alertBox.remove();
            }
        });
    });

    // 3. Helper to show/clear inline field error messages
    function setFieldError(input, message) {
        clearFieldError(input);
        var errorSpan = document.createElement('span');
        errorSpan.className = 'field-error';
        errorSpan.textContent = message;
        input.parentNode.appendChild(errorSpan);
    }

    function clearFieldError(input) {
        var existing = input.parentNode.querySelector('.field-error');
        if (existing) {
            existing.remove();
        }
    }

    function clearAllErrors(form) {
        var errors = form.querySelectorAll('.field-error');
        errors.forEach(function (el) {
            el.remove();
        });
    }

    // 4. Student Registration Form Validation
    var registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            clearAllErrors(registerForm);
            var isValid = true;

            var fullName = document.getElementById('full_name');
            var email = document.getElementById('email');
            var enrollment = document.getElementById('enrollment_number');
            var department = document.getElementById('department');
            var semester = document.getElementById('semester');
            var password = document.getElementById('password');
            var confirmPassword = document.getElementById('confirm_password');

            if (!fullName.value.trim()) {
                setFieldError(fullName, 'Full name is required.');
                isValid = false;
            }

            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email.value.trim() || !emailPattern.test(email.value.trim())) {
                setFieldError(email, 'Please enter a valid college email address.');
                isValid = false;
            }

            if (!enrollment.value.trim()) {
                setFieldError(enrollment, 'Enrollment number is required.');
                isValid = false;
            }

            if (!department.value.trim()) {
                setFieldError(department, 'Please select your department.');
                isValid = false;
            }

            if (!semester.value.trim()) {
                setFieldError(semester, 'Please select your semester or year.');
                isValid = false;
            }

            if (password.value.length < 6) {
                setFieldError(password, 'Password must be at least 6 characters long.');
                isValid = false;
            }

            if (password.value !== confirmPassword.value) {
                setFieldError(confirmPassword, 'Passwords do not match.');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }

    // 5. Login Form Validation (Student & Admin)
    var loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (event) {
            clearAllErrors(loginForm);
            var isValid = true;

            var email = document.getElementById('email');
            var password = document.getElementById('password');

            if (!email.value.trim()) {
                setFieldError(email, 'Email address is required.');
                isValid = false;
            }

            if (!password.value) {
                setFieldError(password, 'Password is required.');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }

    // 6. Submit Complaint Form Validation & Image Preview
    var complaintForm = document.getElementById('complaintForm');
    var imageInput = document.getElementById('complaint_image');
    var previewWrap = document.getElementById('imagePreviewWrap');
    var previewImg = document.getElementById('imagePreview');

    if (imageInput && previewWrap && previewImg) {
        imageInput.addEventListener('change', function () {
            clearFieldError(imageInput);
            var file = imageInput.files[0];

            if (!file) {
                previewWrap.style.display = 'none';
                previewImg.src = '';
                return;
            }

            var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (allowedTypes.indexOf(file.type) === -1) {
                setFieldError(imageInput, 'Only JPG, PNG, or WEBP images are allowed.');
                imageInput.value = '';
                previewWrap.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                setFieldError(imageInput, 'Image size must be 2 MB or less.');
                imageInput.value = '';
                previewWrap.style.display = 'none';
                return;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                previewImg.src = e.target.result;
                previewWrap.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    if (complaintForm) {
        complaintForm.addEventListener('submit', function (event) {
            clearAllErrors(complaintForm);
            var isValid = true;

            var title = document.getElementById('title');
            var category = document.getElementById('category_id');
            var location = document.getElementById('campus_location');
            var description = document.getElementById('description');

            if (!title.value.trim() || title.value.trim().length < 5) {
                setFieldError(title, 'Please enter a complaint title (at least 5 characters).');
                isValid = false;
            }

            if (!category.value) {
                setFieldError(category, 'Please select a complaint category.');
                isValid = false;
            }

            if (!location.value.trim()) {
                setFieldError(location, 'Please enter the campus location.');
                isValid = false;
            }

            if (!description.value.trim() || description.value.trim().length < 10) {
                setFieldError(description, 'Please describe the issue (at least 10 characters).');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }

    // 7. Admin Status Update Form Validation
    var statusUpdateForm = document.getElementById('statusUpdateForm');
    if (statusUpdateForm) {
        statusUpdateForm.addEventListener('submit', function (event) {
            clearAllErrors(statusUpdateForm);
            var isValid = true;

            var statusSelect = document.getElementById('status');
            var remarks = document.getElementById('remarks');

            if (!statusSelect.value) {
                setFieldError(statusSelect, 'Please choose a status.');
                isValid = false;
            }

            if (!remarks.value.trim()) {
                setFieldError(remarks, 'Please enter a short remark explaining the action.');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }
});
