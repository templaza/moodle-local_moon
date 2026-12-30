/**
 * Astroid Pro - Finder widget
 */
(function () {
    'use strict';

    if (window.__asFinder) {
        return;
    }
    window.__asFinder = true;

    var pointer = 0;

    function parts(root) {
        return {
            config: JSON.parse(root.dataset.asFinder),
            form: root.querySelector('.as-fd-form'),
            questions: Array.prototype.slice.call(root.querySelectorAll('.as-fd-question')),
            result: root.querySelector('.as-fd-result')
        };
    }

    function current(finder) {
        return finder.questions.findIndex(function (question) {
            return !question.hidden;
        });
    }

    function check(finder) {
        finder.form.querySelector('.as-fd-next').disabled = !finder.questions[current(finder)].querySelector(':checked');
    }

    function show(finder, index) {
        var total = finder.questions.length;
        var count = finder.form.querySelector('.as-fd-count');
        finder.form.hidden = false;
        finder.result.hidden = true;
        finder.questions.forEach(function (question, key) {
            question.hidden = key !== index;
        });
        finder.form.querySelector('.as-fd-back').hidden = index === 0;
        finder.form.querySelector('.as-fd-next').textContent = index === total - 1 ? finder.config.finish : finder.config.next;
        if (count) {
            count.textContent = finder.config.progress.replace('%1$s', index + 1).replace('%2$s', total);
            finder.form.querySelector('.as-fd-bar span').style.width = (index + 1) / total * 100 + '%';
        }
        check(finder);
        finder.questions[index].querySelector('legend').focus();
    }

    function finish(finder) {
        var points = {};
        finder.form.querySelectorAll('input:checked').forEach(function (input) {
            var add = JSON.parse(input.dataset.points);
            Object.keys(add).forEach(function (name) {
                points[name] = (points[name] || 0) + add[name];
            });
        });
        // The order of the settings decides between equal results.
        var cards = Array.prototype.slice.call(finder.result.querySelectorAll('.as-fd-card'));
        cards.forEach(function (card, index) {
            card.dataset.order = card.dataset.order || index;
        });
        cards.sort(function (a, b) {
            return (points[b.dataset.name] || 0) - (points[a.dataset.name] || 0) || a.dataset.order - b.dataset.order;
        }).forEach(function (card, index) {
            // One result is always shown, more of them only when an answer speaks for them.
            card.hidden = index > 0 && (index >= finder.config.show || !points[card.dataset.name]);
            card.parentElement.appendChild(card);
        });
        finder.form.hidden = true;
        finder.result.hidden = false;
        finder.result.querySelector('.as-fd-result-heading').focus();
    }

    function next(finder) {
        var index = current(finder);
        if (!finder.questions[index].querySelector(':checked')) {
            return;
        }
        if (index === finder.questions.length - 1) {
            finish(finder);
        } else {
            show(finder, index + 1);
        }
    }

    // The front-end builder shows everything at once.
    function rootOf(target) {
        return target.closest ? target.closest('.as-finder') : null;
    }

    document.addEventListener('pointerdown', function () {
        pointer = Date.now();
    }, true);

    document.addEventListener('change', function (event) {
        var root = rootOf(event.target);
        if (!root) {
            return;
        }
        var finder = parts(root);
        check(finder);
        // A click on a single answer goes on by itself. With the arrow keys the visitor is still choosing.
        if (event.target.type === 'radio' && Date.now() - pointer < 1000 && current(finder) < finder.questions.length - 1) {
            window.setTimeout(function () {
                if (event.target.checked && !event.target.closest('.as-fd-question').hidden) {
                    next(finder);
                }
            }, 250);
        }
    });

    document.addEventListener('submit', function (event) {
        if (!event.target.closest('.as-finder')) {
            return;
        }
        event.preventDefault();
        var root = rootOf(event.target);
        if (root) {
            next(parts(root));
        }
    });

    document.addEventListener('click', function (event) {
        var button = event.target.closest('.as-fd-back, .as-fd-restart');
        var root = button ? rootOf(button) : null;
        if (!root) {
            return;
        }
        var finder = parts(root);
        if (button.classList.contains('as-fd-back')) {
            show(finder, current(finder) - 1);
        } else {
            finder.form.reset();
            show(finder, 0);
        }
    });
})();
