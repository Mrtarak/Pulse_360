
(function () {

    'use strict';

    const MAX_NAME = 50;
    const MAX_WORDS = 500;

    const messages = {
        name: 'Only letters and spaces are allowed.',
        nameLength: 'Maximum 50 characters allowed.',
        phone: 'Please enter a valid 10-digit phone number.',
        aadhaar: 'Please enter a valid 12-digit Aadhaar number.',
        pincode: 'Please enter a valid 6-digit PIN Code.',
        email: 'Please enter a valid email address.',
        words: 'Maximum 500 words allowed.'
    };

    function getEditor(field) {

        if (
            field.nextElementSibling &&
            field.nextElementSibling.classList.contains('note-editor')
        ) {

            return field.nextElementSibling.querySelector(
                '.note-editable'
            );

        }

        return null;
    }

    function getValue(field) {
        const editor = getEditor(field);

        return editor ? editor.innerText : field.value;
    }

    function countWords(value) {
        value = (value || '').trim();

        return value ? value.split(/\s+/u).length : 0;
    }

    function isValidEmail(value) {

        // Maximum email length
        if (value.length > 254 || value !== value.trim()) {
            return false;
        }

        // Exactly one @ symbol
        const parts = value.split('@');

        if (parts.length !== 2) {
            return false;
        }

        const localPart = parts[0];
        const domain = parts[1];

        // Username validation (maximum 64 characters)
        if (localPart.length === 0 || localPart.length > 64) {
            return false;
        }

        const localPattern =
            /^[A-Za-z0-9!#$%&'*+/=?^_`{|}~-]+(?:\.[A-Za-z0-9!#$%&'*+/=?^_`{|}~-]+)*$/;

        if (!localPattern.test(localPart)) {
            return false;
        }

        // Domain validation
        const domainPattern =
            /^(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z]{2,63}$/;

        if (!domainPattern.test(domain)) {
            return false;
        }

        return true;
    }

    function getErrorElement(field) {

        const editor = getEditor(field);

        const parent = editor
            ? editor.parentElement
            : field.parentElement;

        let error = parent.querySelector(
            ':scope > .pulse-validation-error'
        );

        if (!error) {
            error = document.createElement('small');

            error.className =
                'pulse-validation-error text-danger d-block mt-1';

            parent.appendChild(error);
        }

        return error;
    }

    function getCounterElement(field) {

        const editor = getEditor(field);

        const parent = editor
            ? editor.parentElement
            : field.parentElement;

        let counter = parent.querySelector(
            ':scope > .pulse-word-counter'
        );

        if (!counter) {
            counter = document.createElement('small');

            counter.className =
                'pulse-word-counter text-muted d-block text-end';

            parent.appendChild(counter);
        }

        return counter;
    }

    function showError(field, message) {

        const error = getErrorElement(field);

        error.textContent = message;

        field.classList.toggle('is-invalid', !!message);

        const editor = getEditor(field);

        if (editor) {
            editor.classList.toggle('is-invalid', !!message);
        }

        field.setCustomValidity(message || '');
    }

    function validate(field) {

        const type = field.dataset.validation;
        const value = getValue(field);

        let error = '';

        if (type === 'name') {

            if (value.length > MAX_NAME) {
                error = messages.nameLength;
            } else if (
                value.trim() !== '' &&
                !/^\p{L}+(?: +\p{L}+)*$/u.test(value.trim())
            ) {
                error = messages.name;
            }
        }

        if (type === 'phone') {

            if (value.trim() !== '' && !/^[0-9]{10}$/.test(value.trim())) {
                error = messages.phone;
            }
        }

        if (type === 'aadhaar') {

            if (value.trim() !== '' && !/^[0-9]{12}$/.test(value.trim())) {
                error = messages.aadhaar;
            }
        }

        if (type === 'pincode') {

            if (
                value.trim() !== '' &&
                !/^[0-9]{6}$/.test(value.trim())
            ) {
                error = messages.pincode;
            }
        }

        if (type === 'email') {

            if (
                value.trim() !== '' &&
                !isValidEmail(value)
            ) {
                error = messages.email;
            }
        }

        if (type === 'words') {

            const limit = parseInt(
                field.dataset.maxWords || MAX_WORDS,
                10
            );

            const count = countWords(value);

            const counter = getCounterElement(field);

            counter.textContent =
                count + ' / ' + limit + ' words';

            if (count > limit) {
                error = 'Maximum ' + limit + ' words allowed.';
            }
        }

        showError(field, error);

        return !error;
    }

    function initializeField(field) {

        if (field.dataset.pulseInitialized) {
            return;
        }

        field.dataset.pulseInitialized = 'true';

        if (field.dataset.validation === 'name') {
            field.setAttribute('maxlength', MAX_NAME);
        }

        if (
            field.dataset.validation === 'phone' ||
            field.dataset.validation === 'aadhaar'
        ) {
            field.setAttribute('inputmode', 'numeric');
        }

        if (field.dataset.validation === 'phone') {
            field.setAttribute('maxlength', '10');
        }

        if (field.dataset.validation === 'aadhaar') {
            field.setAttribute('maxlength', '12');
        }

        if (field.dataset.validation === 'pincode') {
            field.setAttribute('maxlength', '6');
            field.setAttribute('inputmode', 'numeric');
        }

        if (field.dataset.validation === 'email') {
            field.setAttribute('maxlength', '254');
        }

        field.addEventListener('input', function () {
            validate(field);
        });

        field.addEventListener('blur', function () {
            validate(field);
        });

        if (field.dataset.validation === 'words') {
            validate(field);
        }
    }

    function initialize() {

        document.querySelectorAll('[data-validation]')
            .forEach(initializeField);


        /*
        |--------------------------------------------------------------------------
        | Display Backend Validation Errors
        |--------------------------------------------------------------------------
        */

        const serverErrors = window.PULSE_SERVER_ERRORS || {};

        Object.keys(serverErrors).forEach(function (fieldName) {

            const field = document.querySelector(
                '[name="' + fieldName + '"]'
            );

            if (field) {

                showError(field, serverErrors[fieldName]);

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Summernote Editor Support
        |--------------------------------------------------------------------------
        */
        if (window.jQuery) {

            jQuery(document).on(
                'summernote.change',
                'textarea[data-validation="words"]',
                function () {
                    validate(this);
                }
            );
        }

        // Form submission validation
        document.querySelectorAll('form').forEach(function (form) {

            form.addEventListener('submit', function (event) {

                let valid = true;

                form.querySelectorAll('[data-validation]')
                    .forEach(function (field) {

                        if (!validate(field)) {
                            valid = false;
                        }
                    });

                if (!valid) {

                    event.preventDefault();

                    event.stopImmediatePropagation();

                    const invalid = form.querySelector(
                        '.is-invalid'
                    );

                    if (invalid) {

                        const editor = getEditor(invalid);

                        (editor || invalid).focus();

                        (editor || invalid).scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }

            }, true);

        });

    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initialize
        );

    } else {

        initialize();

    }

})();
