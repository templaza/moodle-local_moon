/**
 * Astroid Pro - Content Filter widget
 */
(function () {
    'use strict';

    if (window.__asContentFilter) {
        return;
    }
    window.__asContentFilter = true;

    // Items of the widgets Grid and Featured Courses. The Grid widget itself has the class moon-grid too.
    // Themes made with the theme kit have cards of their own for Featured Courses.
    var ITEMS = '.as-grid, .moon-grid[id^="grid-"], .moon-course-grid__item, .tk-course-list > .tk-course';

    // The list with the given id, or else the first list of grid items or courses after the filter.
    function findItems(root, target) {
        var scope = target ? document.getElementById(target) : document;
        var items = scope ? Array.prototype.slice.call(scope.querySelectorAll(ITEMS)) : [];
        var first = items.filter(function (item) {
            return target || root.compareDocumentPosition(item) & Node.DOCUMENT_POSITION_FOLLOWING;
        })[0];
        return first ? Array.prototype.slice.call(first.parentElement.children).filter(function (item) {
            return item.matches(ITEMS);
        }) : [];
    }

    function valuesOf(item, by) {
        if (by === 'category') {
            // A course card shows its category.
            var category = item.querySelector('.moon-course-card__cat, .tk-course__cat');
            var name = item.dataset.asCategory || (category ? category.textContent.trim() : '');
            return name ? [name] : [];
        }
        return item.dataset.asTags ? JSON.parse(item.dataset.asTags) : [];
    }

    // Small letters without accents, so that "cafe" finds "Café".
    function plain(text) {
        return text.toLocaleLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
    }

    function refresh(list) {
        var masonry = window.Masonry && typeof window.Masonry.data === 'function' ? window.Masonry.data(list) : null;
        if (masonry) {
            masonry.layout();
        }
        var slider = list.closest('.swiper');
        if (slider && slider.swiper) {
            slider.swiper.update();
            slider.swiper.slideTo(0);
        }
    }

    function init(root) {
        var config = JSON.parse(root.dataset.asContentFilter);
        var items = findItems(root, config.target);
        var buttons = root.querySelector('.as-cf-buttons');
        var search = root.querySelector('.as-cf-search');
        var status = root.querySelector('.as-cf-status');
        var still = window.matchMedia('(prefers-reduced-motion: reduce)');
        var active = '';
        var hint = root.nextElementSibling && root.nextElementSibling.classList.contains('as-cf-hint') ? root.nextElementSibling : null;
        if (hint) {
            hint.hidden = items.length > 0;
        }
        if (!items.length) {
            return;
        }

        function apply() {
            var words = search ? plain(search.value).split(/\s+/).filter(Boolean) : [];
            var shown = 0;
            items.forEach(function (item) {
                var text = words.length ? plain(item.textContent) : '';
                var visible = (!active || valuesOf(item, config.by).indexOf(active) > -1) && words.every(function (word) {
                    return text.indexOf(word) > -1;
                });
                var before = item.classList.contains('as-cf-hidden');
                item.classList.toggle('as-cf-hidden', !visible);
                if (visible) {
                    shown++;
                    if (before && !still.matches && item.animate) {
                        item.animate([{ opacity: 0 }, { opacity: 1 }], 250);
                    }
                }
            });
            status.textContent = shown ? config.found.replace('%d', shown) : config.empty;
            status.classList.toggle('visually-hidden', shown > 0);
            status.classList.toggle('sr-only', shown > 0);
            refresh(items[0].parentElement);
        }

        function addButton(value, label, count) {
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'as-cf-button';
            button.textContent = label;
            if (config.count) {
                var number = document.createElement('small');
                number.textContent = count;
                button.appendChild(number);
            }
            button.setAttribute('aria-pressed', value === active ? 'true' : 'false');
            button.addEventListener('click', function () {
                active = value;
                Array.prototype.forEach.call(buttons.children, function (other) {
                    other.setAttribute('aria-pressed', other === button ? 'true' : 'false');
                });
                apply();
            });
            buttons.appendChild(button);
        }

        if (buttons) {
            var counts = new Map();
            items.forEach(function (item) {
                valuesOf(item, config.by).forEach(function (value) {
                    counts.set(value, (counts.get(value) || 0) + 1);
                });
            });
            buttons.textContent = '';
            if (counts.size) {
                addButton('', config.all, items.length);
                Array.from(counts.keys()).sort(function (a, b) {
                    return a.localeCompare(b);
                }).forEach(function (value) {
                    addButton(value, value, counts.get(value));
                });
            }
            if (!counts.size && !search) {
                return;
            }
        }
        if (search) {
            search.addEventListener('input', apply);
        }
        root.hidden = false;
        root.__asItem = items[0];
    }

    function start() {
        document.querySelectorAll('.as-content-filter').forEach(function (root) {
            // Again when the list was put in anew.
            if (!root.__asItem || !root.__asItem.isConnected) {
                init(root);
            }
        });
    }

    start();
    if (window.parent !== window) {
        var timer;
        new MutationObserver(function () {
            window.clearTimeout(timer);
            timer = window.setTimeout(start, 100);
        }).observe(document.body, { childList: true, subtree: true });
    }
})();
