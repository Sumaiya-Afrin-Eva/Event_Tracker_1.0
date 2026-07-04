/* assets/js/validate.js
   Even Tracker - lightweight client-side validation.
   NOTE: this is a UX convenience only. The server (login.php, register.php,
   create.php, edit.php) always re-validates everything -- never trust the client.
*/

document.addEventListener('DOMContentLoaded', function () {
    // Applies to every form that opts out of native browser validation
    // (login, register, event-form) so we can show our own consistent messages.
    var forms = document.querySelectorAll('form[novalidate]');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var errors = collectErrors(form);

            if (errors.length > 0) {
                event.preventDefault();
                showErrors(form, errors);
            }
        });
    });

    function collectErrors(form) {
        var errors = [];

        // 1. Required fields (works for input + textarea)
        form.querySelectorAll('[required]').forEach(function (field) {
            var value = field.value.trim();
            if (value === '') {
                errors.push(labelFor(field) + ' is required.');
                markInvalid(field);
            } else {
                markValid(field);
            }
        });

        // 2. Email format
        var emailField = form.querySelector('input[type="email"]');
        if (emailField && emailField.value.trim() !== '') {
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailField.value.trim())) {
                errors.push('Please enter a valid email address.');
                markInvalid(emailField);
            }
        }

        // 3. Password length (registration only - field has minlength set)
        var passwordField = form.querySelector('input[name="password"][minlength]');
        if (passwordField && passwordField.value !== '') {
            var minLength = parseInt(passwordField.getAttribute('minlength'), 10);
            if (passwordField.value.length < minLength) {
                errors.push('Password must be at least ' + minLength + ' characters long.');
                markInvalid(passwordField);
            }
        }

        // 4. Password confirmation match (registration only)
        var confirmField = form.querySelector('input[name="confirm_password"]');
        if (passwordField && confirmField && confirmField.value !== '') {
            if (passwordField.value !== confirmField.value) {
                errors.push('Passwords do not match.');
                markInvalid(confirmField);
            }
        }

        // 5. Title max length (event form)
        var titleField = form.querySelector('input[name="title"][maxlength]');
        if (titleField) {
            var maxLength = parseInt(titleField.getAttribute('maxlength'), 10);
            if (titleField.value.length > maxLength) {
                errors.push('Title must be ' + maxLength + ' characters or fewer.');
                markInvalid(titleField);
            }
        }

        // De-duplicate (e.g. avoid "X is required" showing twice for the same field)
        return errors.filter(function (msg, index) {
            return errors.indexOf(msg) === index;
        });
    }

    function labelFor(field) {
        var label = field.closest('.form-group') &&
            field.closest('.form-group').querySelector('label');
        if (label) {
            return label.textContent.replace('*', '').trim();
        }
        return field.name || 'This field';
    }

    function markInvalid(field) {
        field.style.borderColor = '#dc2626';
    }

    function markValid(field) {
        field.style.borderColor = '';
    }

    function showErrors(form, errors) {
        // Remove any error box we previously injected for this form
        var existing = form.parentNode.querySelector('.js-validation-errors');
        if (existing) {
            existing.remove();
        }

        var box = document.createElement('div');
        box.className = 'alert alert-error js-validation-errors';

        errors.forEach(function (message) {
            var p = document.createElement('p');
            p.textContent = message;
            box.appendChild(p);
        });

        form.parentNode.insertBefore(box, form);
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Clear the red border as soon as the user starts fixing a field
    document.querySelectorAll('form[novalidate] input, form[novalidate] textarea')
        .forEach(function (field) {
            field.addEventListener('input', function () {
                field.style.borderColor = '';
            });
        });
});