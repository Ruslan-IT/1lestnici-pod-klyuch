(function () {
    var MESSAGE = 'Номер телефона введён неправильно';

    function digitCount(value) {
        return (value || '').replace(/\D/g, '').length;
    }

    function nextDigitCount(input, insert) {
        var start = input.selectionStart;
        var end = input.selectionEnd;
        if (start === null || end === null) {
            return digitCount(input.value + (insert || ''));
        }
        return digitCount(input.value.slice(0, start) + (insert || '') + input.value.slice(end));
    }

    function errorElement(input) {
        var next = input.nextElementSibling;
        if (next && next.classList.contains('phone-digits-error')) {
            return next;
        }
        var element = document.createElement('p');
        element.className = 'phone-digits-error';
        element.textContent = MESSAGE;
        element.hidden = true;
        input.insertAdjacentElement('afterend', element);
        return element;
    }

    function setError(input, visible) {
        var element = errorElement(input);
        element.hidden = !visible;
        input.classList.toggle('phone-digits-invalid', visible);
        input.setAttribute('aria-invalid', visible ? 'true' : 'false');
    }

    function bindForm(form) {
        if (!form || form.dataset.phoneDigitsSubmit === '1') {
            return;
        }
        form.dataset.phoneDigitsSubmit = '1';
        form.addEventListener('submit', function (event) {
            var invalid = false;
            form.querySelectorAll('input[name="phone"], input[type="tel"]').forEach(function (field) {
                var tooLong = digitCount(field.value) > 11;
                setError(field, tooLong);
                if (tooLong) {
                    invalid = true;
                }
            });
            if (invalid) {
                event.preventDefault();
                event.stopPropagation();
            }
        }, true);
    }

    function bindInput(input) {
        if (!input || input.dataset.phoneDigitsBound === '1') {
            return;
        }
        input.dataset.phoneDigitsBound = '1';
        errorElement(input);
        bindForm(input.form);

        input.addEventListener('beforeinput', function (event) {
            if (event.inputType !== 'insertText' && event.inputType !== 'insertCompositionText') {
                return;
            }
            if (!event.data || !/\d/.test(event.data)) {
                return;
            }
            if (nextDigitCount(input, event.data) > 11) {
                event.preventDefault();
            }
        });

        input.addEventListener('input', function () {
            setError(input, digitCount(input.value) > 11);
        });
    }

    function scan(root) {
        var scope = root && root.querySelectorAll ? root : document;
        scope.querySelectorAll('input[name="phone"], input[type="tel"]').forEach(bindInput);
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }
        var invalid = false;
        form.querySelectorAll('input[name="phone"], input[type="tel"]').forEach(function (field) {
            var tooLong = digitCount(field.value) > 11;
            setError(field, tooLong);
            if (tooLong) {
                invalid = true;
            }
        });
        if (invalid) {
            event.preventDefault();
            event.stopPropagation();
        }
    }, true);

    document.addEventListener('DOMContentLoaded', function () {
        scan(document);
        var savedHolder = document.getElementById('phone-digits-old');
        var savedPhone = '';
        if (savedHolder) {
            try {
                savedPhone = JSON.parse(savedHolder.textContent || '""');
            } catch (error) {
                savedPhone = '';
            }
        }
        if (savedPhone) {
            document.querySelectorAll('input[name="phone"], input[type="tel"]').forEach(function (input) {
                if (!input.value) {
                    input.value = savedPhone;
                }
                setError(input, digitCount(input.value) > 11);
            });
        }
        var observer = new MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(function (node) {
                    if (!node || node.nodeType !== 1) {
                        return;
                    }
                    if (node.matches && node.matches('input[name="phone"], input[type="tel"]')) {
                        bindInput(node);
                    }
                    scan(node);
                });
            });
        });
        observer.observe(document.body, { childList: true, subtree: true });
    });
})();
