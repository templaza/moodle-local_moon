/**
 * Astroid Pro - Animated Heading
 * Rotates the words of every .as-animated-heading on the page.
 */
(function () {
    "use strict";

    var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    function wait(ms) {
        return new Promise(function (resolve) {
            setTimeout(resolve, ms);
        });
    }

    function setActive(words, index) {
        words.forEach(function (word, i) {
            word.classList.toggle("is-active", i === index);
        });
    }

    function redraw(wrapper) {
        // Restart the underline / marker animation for the new word.
        wrapper.classList.remove("is-drawn");
        void wrapper.offsetWidth;
        wrapper.classList.add("is-drawn");
    }

    function sizeWrapper(wrapper, word) {
        // Keep the width of the current word so following text slides smoothly.
        wrapper.style.width = word.scrollWidth + "px";
    }

    async function typewriter(heading, words, delay, speed, loop) {
        var index = 0;
        var wrapper = heading.querySelector(".as-ah-words");
        wrapper.classList.add("is-typing");
        while (true) {
            var word = words[index];
            var text = word.getAttribute("data-as-ah-text") || "";
            setActive(words, index);
            word.textContent = "";
            for (var i = 1; i <= text.length; i++) {
                word.textContent = text.slice(0, i);
                await wait(speed);
            }
            if (!loop && index === words.length - 1) {
                return;
            }
            await wait(delay);
            for (var j = text.length - 1; j >= 0; j--) {
                word.textContent = text.slice(0, j);
                await wait(Math.max(15, speed / 2));
            }
            await wait(speed * 3);
            index = (index + 1) % words.length;
        }
    }

    async function rotate(heading, words, delay, loop) {
        var index = 0;
        var wrapper = heading.querySelector(".as-ah-words");
        wrapper.classList.add("is-rotating");
        sizeWrapper(wrapper, words[0]);
        redraw(wrapper);
        while (true) {
            await wait(delay);
            if (!loop && index === words.length - 1) {
                return;
            }
            var current = words[index];
            index = (index + 1) % words.length;
            var next = words[index];
            current.classList.remove("is-active");
            current.classList.add("is-leaving");
            next.classList.add("is-active");
            sizeWrapper(wrapper, next);
            redraw(wrapper);
            setTimeout(function (el) {
                el.classList.remove("is-leaving");
            }, 700, current);
        }
    }

    function start(heading) {
        if (heading.dataset.asAhReady) {
            return;
        }
        heading.dataset.asAhReady = "1";
        var words = Array.prototype.slice.call(heading.querySelectorAll(".as-ah-word"));
        if (words.length === 0 || reduceMotion) {
            return;
        }
        var effect = heading.getAttribute("data-as-ah-effect") || "typewriter";
        var delay = parseInt(heading.getAttribute("data-as-ah-delay"), 10) || 2500;
        var speed = parseInt(heading.getAttribute("data-as-ah-speed"), 10) || 70;
        var loop = heading.getAttribute("data-as-ah-loop") !== "0";

        if (effect === "typewriter") {
            typewriter(heading, words, delay, speed, loop);
        } else if (words.length > 1) {
            rotate(heading, words, delay, loop);
        }
    }

    function init() {
        var headings = document.querySelectorAll(".as-animated-heading");
        if (!("IntersectionObserver" in window)) {
            headings.forEach(start);
            return;
        }
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    observer.unobserve(entry.target);
                    start(entry.target);
                }
            });
        }, {threshold: 0.2});
        headings.forEach(function (heading) {
            observer.observe(heading);
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
