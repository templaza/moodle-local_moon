"use strict";

const tz_flex_grid = {

    verticle_masonry: function (columnCount, gridId) {
        const heights = Array(columnCount).fill(0);
        const itemsWrapper = document.querySelector("#" + gridId + " .tz-flex-items");

        if (!itemsWrapper) {
            return;
        }

        const children = Array.from(itemsWrapper.children);
        children.forEach(function (child, index) {
            const columnIndex = index % columnCount;
            child.style.order = String(columnIndex);
            heights[columnIndex] += child.getBoundingClientRect().height;

            child.querySelectorAll(":scope > .tz-flex-grid-media").forEach(function (media) {
                const image = media.querySelector("img");
                if (image && image.getAttribute("src")) {
                    media.style.backgroundImage = 'url("' + image.getAttribute("src") + '")';
                }
                media.innerHTML = "";
            });
        });

        const applyHeight = function () {
            if (window.innerWidth < 992) {
                itemsWrapper.style.height = "";
                return;
            }
            itemsWrapper.style.height = Math.max.apply(Math, heights) + "px";
        };

        applyHeight();
        window.addEventListener("resize", applyHeight);
    },

    grid_style_2: function (gridId, columnWidthResponsive) {
        const wrapper = document.querySelector("#" + gridId + " .tz-flex-items");
        if (!wrapper) {
            return true;
        }
        const columnWidth = this.getColumnWidth(columnWidthResponsive);
        const items = Array.from(wrapper.querySelectorAll(":scope > .tz-flex-item"));
        const total = items.length;
        const columns = (wrapper.clientWidth - (wrapper.clientWidth % columnWidth)) / columnWidth;

        if (items[1]) {
            items[1].style.gridColumnEnd = "";
            items[1].style.gridRowEnd = "";
        }
        if (items.length) {
            items[items.length - 1].style.display = "";
        }

        if (total < 9 || columns < 4 || total - columns < 3) {
            return true;
        }

        let span = (total - (columns + 1)) / 2;
        if (span < Math.round(span)) {
            span = Math.round(span) - 1;
            if (items.length) {
                items[items.length - 1].style.display = "none";
            }
        } else {
            span = Math.round(span);
        }

        if (items[1]) {
            items[1].style.gridColumnEnd = "span " + (columns - 2);
            items[1].style.gridRowEnd = "span " + span;
        }
    },

    grid_style_3: function (gridId, columnWidthResponsive) {
        const wrapper = document.querySelector("#" + gridId + " .tz-flex-items");
        if (!wrapper) {
            return true;
        }
        const columnWidth = this.getColumnWidth(columnWidthResponsive);
        const items = Array.from(wrapper.querySelectorAll(":scope > .tz-flex-item"));
        const total = items.length;
        const columns = (wrapper.clientWidth - (wrapper.clientWidth % columnWidth)) / columnWidth;

        items.forEach(function (item) {
            item.style.gridRowEnd = "";
            item.style.display = "";
        });

        if (total < 6 || columns < 3) {
            return true;
        }

        const featuredCount = Math.round(columns / 2);
        const remainderBase = total - featuredCount;
        const divisor = columns - featuredCount;
        const remainder = remainderBase % divisor;
        const span = (remainderBase - remainder) / divisor;
        let applied = 0;

        if (span === 1) {
            return true;
        }

        items.forEach(function (item, index) {
            if (applied < featuredCount && index % 2 === 0) {
                item.style.gridRowEnd = "span " + span;
                applied++;
            }
            if (index >= total - remainder) {
                item.style.display = "none";
            }
        });
    },

    grid_style_4: function (gridId, columnWidthResponsive) {
        const wrapper = document.querySelector("#" + gridId + " .tz-flex-items");
        if (!wrapper) {
            return true;
        }
        const columnWidth = this.getColumnWidth(columnWidthResponsive);
        const items = Array.from(wrapper.querySelectorAll(":scope > .tz-flex-item"));
        const total = items.length;
        const columns = (wrapper.clientWidth - (wrapper.clientWidth % columnWidth)) / columnWidth;

        items.forEach(function (item) {
            item.style.gridColumnEnd = "";
            item.style.gridRowEnd = "";
            item.style.display = "";
        });

        if (total === 3 && columns === 2 && items[1]) {
            items[1].style.gridColumnEnd = "span 1";
            items[1].style.gridRowEnd = "span 2";
        }
        if (total === 3 && columns === 3 && items[1]) {
            items[1].style.gridColumnEnd = "span 2";
            items[1].style.gridRowEnd = "span 2";
        }
        if (total < 3 || columns < 3 || columns >= total) {
            return true;
        }

        let rows = 2;
        let blocks = 1;
        while ((total >= 6 || columns < 4) && (rows * columns <= total || rows * columns - total <= columns)) {
            rows++;
        }

        if (rows * columns >= 12 && total >= 6) {
            blocks = 2;
        }

        let emptySlots = rows * columns - 6 * blocks;
        let reducedTotal = total - 3 * blocks;
        let overflow = reducedTotal - emptySlots;

        if (total < 8 && 2 * reducedTotal < emptySlots) {
            rows = 2;
            while ((total >= 6 || columns < 4) && (rows * columns <= total || rows * columns < total + 4)) {
                rows++;
            }
            emptySlots = blocks === 2 ? rows * columns - 10 : rows * columns - 6;
            overflow = reducedTotal - emptySlots;

            if (columns % 3 === 0 || total < 6) {
                if (items[1]) {
                    items[1].style.gridColumnEnd = "span 2";
                    items[1].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[3]) {
                    items[3].style.gridColumnEnd = "span 2";
                }
            } else {
                if (items[2]) {
                    items[2].style.gridColumnEnd = "span 2";
                    items[2].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[3]) {
                    items[3].style.gridColumnEnd = "span 2";
                }
            }
        } else {
            if (columns > 6) {
                emptySlots = rows * columns - (6 * blocks + 2 * (columns - 6));
                reducedTotal = total - (3 * blocks + 2 * (columns - 6));
                if (2 * reducedTotal < emptySlots && rows > 2) {
                    rows--;
                    emptySlots = rows * columns - (6 * blocks + 2 * (columns - 6));
                    reducedTotal = total - (3 * blocks + 2 * (columns - 6));
                    overflow = reducedTotal - emptySlots;
                } else if (2 * reducedTotal < emptySlots) {
                    return true;
                }
            }

            if (columns === 5) {
                reducedTotal = total - (3 * blocks + 3);
                emptySlots = rows * columns - (6 * blocks + 3);
            }

            while (reducedTotal > columns && emptySlots > columns) {
                reducedTotal -= columns;
                emptySlots -= columns;
            }

            if (columns % 3 === 0 || total < 6 || columns === 7) {
                if (items[1]) {
                    items[1].style.gridColumnEnd = "span 2";
                    items[1].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[3]) {
                    items[3].style.gridColumnEnd = "span 2";
                    items[3].style.gridRowEnd = "span 2";
                }
            } else {
                if (items[2]) {
                    items[2].style.gridColumnEnd = "span 2";
                    items[2].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[3]) {
                    items[3].style.gridColumnEnd = "span 2";
                    items[3].style.gridRowEnd = "span 2";
                }
            }
        }

        if (overflow < 0) {
            if (2 * reducedTotal >= emptySlots) {
                for (var i = 1; i <= reducedTotal && reducedTotal + i <= emptySlots; i++) {
                    if (items[total - i]) {
                        items[total - i].style.gridColumnEnd = "span 2";
                    }
                }
            } else if (reducedTotal === -1 && emptySlots === 0) {
                if (items.length) {
                    items[items.length - 1].style.gridColumnEnd = "span 2";
                }
            } else {
                for (var j = 1; j <= reducedTotal; j++) {
                    if (items[total - j]) {
                        items[total - j].style.display = "none";
                    }
                }
            }
        }

        for (var k = 0; k < overflow; k++) {
            if (items[total - k - 1]) {
                items[total - k - 1].style.display = "none";
            }
        }
    },

    grid_style_5: function (gridId, columnWidthResponsive) {
        const wrapper = document.querySelector("#" + gridId + " .tz-flex-items");
        if (!wrapper) {
            return true;
        }
        const columnWidth = this.getColumnWidth(columnWidthResponsive);
        const items = Array.from(wrapper.querySelectorAll(":scope > .tz-flex-item"));
        const total = items.length;
        const columns = (wrapper.clientWidth - (wrapper.clientWidth % columnWidth)) / columnWidth;

        items.forEach(function (item) {
            item.style.gridColumnEnd = "";
            item.style.gridRowEnd = "";
            item.style.display = "";
        });

        if (total === 3 && columns === 2 && items[0]) {
            items[0].style.gridColumnEnd = "span 1";
            items[0].style.gridRowEnd = "span 2";
        }
        if (total === 3 && columns === 3 && items[0]) {
            items[0].style.gridColumnEnd = "span 2";
            items[0].style.gridRowEnd = "span 2";
        }
        if (total < 3 || columns < 3 || columns >= total) {
            return true;
        }

        let rows = 2;
        let blocks = 1;
        while ((total >= 6 || columns < 4) && (rows * columns <= total || rows * columns - total <= columns)) {
            rows++;
        }

        if (rows * columns >= 12 && total >= 6) {
            blocks = 2;
        }

        let emptySlots = rows * columns - 6 * blocks;
        let reducedTotal = total - 3 * blocks;
        let overflow = reducedTotal - emptySlots;

        if (total < 8 && 2 * reducedTotal < emptySlots) {
            rows = 2;
            while ((total >= 6 || columns < 4) && (rows * columns <= total || rows * columns < total + 4)) {
                rows++;
            }
            emptySlots = blocks === 2 ? rows * columns - 10 : rows * columns - 6;
            overflow = reducedTotal - emptySlots;

            if (columns === 3) {
                if (items[0]) {
                    items[0].style.gridColumnEnd = "span 2";
                    items[0].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[4]) {
                    items[4].style.gridColumnEnd = "span 2";
                }
            } else if (columns % 3 === 0 || total < 6) {
                if (items[0]) {
                    items[0].style.gridColumnEnd = "span 2";
                    items[0].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[2]) {
                    items[2].style.gridColumnEnd = "span 2";
                }
            } else {
                if (items[0]) {
                    items[0].style.gridColumnEnd = "span 2";
                    items[0].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[3]) {
                    items[3].style.gridColumnEnd = "span 2";
                }
            }
        } else {
            if (columns > 6) {
                emptySlots = rows * columns - (6 * blocks + 2 * (columns - 6));
                reducedTotal = total - (3 * blocks + 2 * (columns - 6));
                if (2 * reducedTotal < emptySlots && rows > 2) {
                    rows--;
                    emptySlots = rows * columns - (6 * blocks + 2 * (columns - 6));
                    reducedTotal = total - (3 * blocks + 2 * (columns - 6));
                    overflow = reducedTotal - emptySlots;
                } else if (2 * reducedTotal < emptySlots) {
                    return true;
                }
            }

            if (columns === 5) {
                reducedTotal = total - (3 * blocks + 3);
                emptySlots = rows * columns - (6 * blocks + 3);
            }

            while (reducedTotal > columns && emptySlots > columns) {
                reducedTotal -= columns;
                emptySlots -= columns;
            }

            if (columns === 3) {
                if (items[0]) {
                    items[0].style.gridColumnEnd = "span 2";
                    items[0].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[4]) {
                    items[4].style.gridColumnEnd = "span 2";
                    items[4].style.gridRowEnd = "span 2";
                }
            } else if (columns % 3 === 0 || total < 6 || columns === 7) {
                if (items[0]) {
                    items[0].style.gridColumnEnd = "span 2";
                    items[0].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[2]) {
                    items[2].style.gridColumnEnd = "span 2";
                    items[2].style.gridRowEnd = "span 2";
                }
            } else {
                if (items[0]) {
                    items[0].style.gridColumnEnd = "span 2";
                    items[0].style.gridRowEnd = "span 2";
                }
                if (blocks === 2 && items[3]) {
                    items[3].style.gridColumnEnd = "span 2";
                    items[3].style.gridRowEnd = "span 2";
                }
            }
        }

        if (overflow < 0) {
            if (2 * reducedTotal >= emptySlots) {
                for (var i = 1; i <= reducedTotal && reducedTotal + i <= emptySlots; i++) {
                    if (items[total - i]) {
                        items[total - i].style.gridColumnEnd = "span 2";
                    }
                }
            } else if (reducedTotal === -1 && emptySlots === 0) {
                if (items.length) {
                    items[items.length - 1].style.gridColumnEnd = "span 2";
                }
            } else {
                for (let j = 1; j <= reducedTotal; j++) {
                    if (items[total - j]) {
                        items[total - j].style.display = "none";
                    }
                }
            }
        }

        for (let k = 0; k < overflow; k++) {
            if (items[total - k - 1]) {
                items[total - k - 1].style.display = "none";
            }
        }
    },

    getColumnWidth: function(columnWidthResponsive) {
        const devices = {mobile: 576, landscape_mobile: 768, tablet: 992, desktop: 1200, large_desktop: 1400, larger_desktop: 1600};
        const device = Object.keys(devices).find((name) => window.innerWidth < devices[name]) || "global";
        return Number(columnWidthResponsive[device]);
    }
};
