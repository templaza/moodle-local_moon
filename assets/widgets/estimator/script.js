/**
 * Astroid Pro - Estimator widget
 */
(function () {
    'use strict';

    if (window.__asEstimator) {
        return;
    }
    window.__asEstimator = true;

    var FUNCTIONS = {
        min: Math.min,
        max: Math.max,
        round: Math.round,
        ceil: Math.ceil,
        floor: Math.floor
    };

    /**
     * Works out a formula such as "(rooms * 40 + extra) * 1.2". It knows numbers, names, + - * / ( )
     * and the functions above, and nothing else: no script of the page can be run with it.
     */
    function calculate(formula, values) {
        var tokens = formula.match(/\d+(?:\.\d+)?|[A-Za-z_]\w*|[-+*/(),]|\S/g) || [];
        var at = 0;

        function take(token) {
            if (tokens[at] !== token) {
                throw new Error('Expected ' + token);
            }
            at++;
        }
        function sum() {
            var value = product();
            while (tokens[at] === '+' || tokens[at] === '-') {
                value = tokens[at++] === '+' ? value + product() : value - product();
            }
            return value;
        }
        function product() {
            var value = unary();
            while (tokens[at] === '*' || tokens[at] === '/') {
                value = tokens[at++] === '*' ? value * unary() : value / unary();
            }
            return value;
        }
        function unary() {
            if (tokens[at] === '-') {
                at++;
                return -unary();
            }
            return single();
        }
        function single() {
            var token = tokens[at++];
            var value;
            if (token === '(') {
                value = sum();
                take(')');
                return value;
            }
            if (/^\d/.test(token)) {
                return parseFloat(token);
            }
            if (Object.prototype.hasOwnProperty.call(FUNCTIONS, token) && tokens[at] === '(') {
                at++;
                value = [sum()];
                while (tokens[at] === ',') {
                    at++;
                    value.push(sum());
                }
                take(')');
                return FUNCTIONS[token].apply(null, value);
            }
            if (Object.prototype.hasOwnProperty.call(values, token)) {
                return values[token];
            }
            throw new Error('Unknown name ' + token);
        }

        var result = sum();
        if (at < tokens.length) {
            throw new Error('Unexpected ' + tokens[at]);
        }
        return result;
    }

    function format(value, decimals) {
        var options = { minimumFractionDigits: decimals, maximumFractionDigits: decimals };
        try {
            return value.toLocaleString(document.documentElement.lang || undefined, options);
        } catch (error) {
            return value.toLocaleString(undefined, options);
        }
    }

    function money(value, config) {
        return (value < 0 ? '-' : '') + config.prefix + format(Math.abs(value), config.decimals) + config.suffix;
    }

    // What a field is worth: value for a formula, amount for the sum, text for the list.
    function read(field) {
        var input;
        if (field.dataset.type === 'number') {
            input = field.querySelector('input');
            var value = parseFloat(input.value);
            value = isNaN(value) ? 0 : Math.min(parseFloat(input.max), Math.max(parseFloat(input.min), value));
            var text = (value.toLocaleString(document.documentElement.lang || undefined) + ' ' + input.dataset.unit).trim();
            var output = field.querySelector('output');
            if (output) {
                output.textContent = text;
                input.setAttribute('aria-valuetext', text);
            }
            return { value: value, amount: value * parseFloat(input.dataset.amount), text: text };
        }
        if (field.dataset.type === 'option') {
            input = field.querySelector('option:checked, input:checked');
            var price = input ? parseFloat(input.value) : 0;
            return { value: price, amount: price, text: input ? input.dataset.text || input.textContent : '' };
        }
        input = field.querySelector('input');
        var worth = input.checked ? parseFloat(input.value) : 0;
        return { value: worth, amount: worth, text: '' };
    }

    function update(root) {
        var config = JSON.parse(root.dataset.asEstimator);
        var fields = Array.prototype.slice.call(root.querySelectorAll('.as-es-field'));
        var values = {};
        var rows = [];
        var total = config.base;
        var percents = [];

        fields.forEach(function (field) {
            var result = read(field);
            var label = field.dataset.label + (result.text ? ': ' + result.text : '');
            if (field.dataset.name) {
                values[field.dataset.name] = result.value;
            }
            if (field.dataset.effect === 'percent') {
                percents.push({ label: label, percent: result.amount });
            } else {
                total += result.amount;
                if (result.amount) {
                    rows.push([label, money(result.amount, config)]);
                }
            }
        });
        // Percentages are of everything that was added up, in the order of the fields.
        percents.forEach(function (item) {
            var change = total * item.percent / 100;
            total += change;
            if (change) {
                rows.push([item.label, (change > 0 ? '+' : '') + money(change, config)]);
            }
        });

        if (config.formula) {
            try {
                total = calculate(config.formula, values);
            } catch (error) {
                total = NaN;
                window.console.warn('Moon Estimator: ' + error.message + ' in "' + config.formula + '"');
            }
        }
        root.querySelector('.as-es-total').textContent = isFinite(total) ? money(total, config) : '–';

        var list = root.querySelector('.as-es-breakdown');
        if (list) {
            list.textContent = '';
            rows.forEach(function (row) {
                var line = document.createElement('div');
                ['dt', 'dd'].forEach(function (tag, i) {
                    var cell = document.createElement(tag);
                    cell.textContent = row[i];
                    line.appendChild(cell);
                });
                list.appendChild(line);
            });
        }
        root.__asEstimator = true;
    }

    function start() {
        document.querySelectorAll('.as-estimator').forEach(function (root) {
            if (!root.__asEstimator) {
                update(root);
            }
        });
    }

    document.addEventListener('input', function (event) {
        var root = event.target.closest('.as-estimator');
        if (root) {
            update(root);
        }
    });

    // A number outside of the limits is corrected when the visitor leaves the field.
    document.addEventListener('change', function (event) {
        var input = event.target;
        if (input.type === 'number' && input.closest('.as-estimator')) {
            input.value = Math.min(parseFloat(input.max), Math.max(parseFloat(input.min), parseFloat(input.value) || 0));
            update(input.closest('.as-estimator'));
        }
    });

    start();
    // The front-end builder shows the page in a frame and puts in changed parts.
    if (window.parent !== window) {
        new MutationObserver(start).observe(document.body, { childList: true, subtree: true });
    }
})();
