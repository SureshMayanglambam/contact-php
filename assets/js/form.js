(function () {
    'use strict';

    function getFieldValues(form, fieldName) {
        var selector = '[name="' + fieldName + '"], [name="' + fieldName + '[]"]';
        var elements = form.querySelectorAll(selector);
        var values = [];

        elements.forEach(function (el) {
            if (el.type === 'radio' || el.type === 'checkbox') {
                if (el.checked) {
                    values.push(el.value);
                }
            } else if (el.value !== '') {
                values.push(el.value);
            }
        });

        return values;
    }

    function conditionMet(form, rules) {
        return rules.some(function (cond) {
            var actual = getFieldValues(form, cond.field);
            return cond.value.some(function (expected) {
                return actual.indexOf(String(expected)) !== -1;
            });
        });
    }

    function syncBadges(form, labels) {
        labels.forEach(function (label) {
            var badge = label.querySelector('.required');
            if (!badge) {
                return;
            }

            var rules;
            try {
                rules = JSON.parse(label.getAttribute('data-require-if'));
            } catch (e) {
                return;
            }

            badge.style.display = conditionMet(form, rules) ? '' : 'none';
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var form = document.querySelector('.form-content');
        if (!form) {
            return;
        }

        var labels = Array.prototype.slice.call(
            form.querySelectorAll('[data-require-if]')
        );
        if (!labels.length) {
            return;
        }

        var update = function () {
            syncBadges(form, labels);
        };

        form.addEventListener('change', update);
        form.addEventListener('input', update);
        update();
    });
})();
