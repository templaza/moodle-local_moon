/**
 * Astroid Pro - Lottie widget
 */
(function () {
    'use strict';

    if (window.__asLottie) {
        return;
    }
    window.__asLottie = true;

    var still = window.matchMedia('(prefers-reduced-motion: reduce)');
    var player;

    function loadPlayer(url) {
        if (!player) {
            player = window.lottie ? Promise.resolve(window.lottie) : new Promise(function (resolve, reject) {
                // The player is a UMD file. Next to Moodle's RequireJS it defines a module and leaves no global,
                // so it is asked from RequireJS there.
                if (typeof window.require === 'function' && typeof window.define === 'function' && window.define.amd) {
                    window.require([url], resolve, reject);
                    return;
                }
                var script = document.createElement('script');
                script.src = url;
                script.onload = function () {
                    resolve(window.lottie);
                };
                script.onerror = reject;
                document.head.appendChild(script);
            });
        }
        return player;
    }

    function start(root, config, data, lottie) {
        var stage = root.querySelector('.as-lt-stage');
        var control = root.querySelector('.as-lt-control');
        var visible = false;
        // Set by the visitor with the button. With reduced motion nothing starts by itself.
        var stopped = still.matches;
        stage.style.aspectRatio = data.w + ' / ' + data.h;
        var animation = lottie.loadAnimation({
            container: stage,
            renderer: 'svg',
            loop: config.loop,
            autoplay: false,
            animationData: data
        });
        var last = Math.max(0, animation.totalFrames - 1);
        animation.setSpeed(config.speed);
        if (still.matches && config.trigger !== 'click') {
            // The end shows more than the often empty first frame of an animation that plays once.
            animation.goToAndStop(config.loop ? Math.round(last / 2) : last, true);
        }

        function update() {
            if (visible && !stopped) {
                animation.play();
            } else {
                animation.pause();
            }
            if (control) {
                control.hidden = false;
                control.classList.toggle('as-lt-paused', stopped);
                control.setAttribute('aria-label', stopped ? control.dataset.play : control.dataset.pause);
            }
        }

        function follow() {
            if (!root.isConnected) {
                window.removeEventListener('scroll', follow);
                return;
            }
            var box = root.getBoundingClientRect();
            var part = (window.innerHeight - box.top) / (window.innerHeight + box.height);
            animation.goToAndStop(Math.max(0, Math.min(1, part)) * last, true);
        }

        if (config.trigger === 'view') {
            if (control) {
                control.addEventListener('click', function () {
                    stopped = !stopped;
                    if (!stopped && !config.loop && animation.currentFrame >= last - 1) {
                        animation.goToAndStop(0, true);
                    }
                    update();
                });
                animation.addEventListener('complete', function () {
                    stopped = true;
                    update();
                });
            }
            new IntersectionObserver(function (entries) {
                visible = entries[entries.length - 1].isIntersecting;
                update();
            }, { threshold: 0.2 }).observe(root);
        } else if (config.trigger === 'click') {
            root.querySelector('.as-lt-body').addEventListener('click', function () {
                if (!animation.isPaused) {
                    animation.pause();
                } else if (animation.currentFrame >= last - 1) {
                    animation.goToAndPlay(0, true);
                } else {
                    animation.play();
                }
            });
        } else if (config.trigger === 'hover' && !still.matches) {
            var body = root.querySelector('.as-lt-body');
            ['pointerenter', 'focusin'].forEach(function (name) {
                body.addEventListener(name, function () {
                    if (animation.currentFrame >= last - 1) {
                        animation.goToAndStop(0, true);
                    }
                    animation.play();
                });
            });
            // An animation that plays once is played to its end.
            ['pointerleave', 'focusout'].forEach(function (name) {
                body.addEventListener(name, function () {
                    if (config.loop) {
                        animation.pause();
                    }
                });
            });
        } else if (config.trigger === 'scroll' && !still.matches) {
            window.addEventListener('scroll', follow, { passive: true });
            follow();
        }
    }

    function init(root) {
        if (root.__asLottie) {
            return;
        }
        root.__asLottie = true;
        var config = JSON.parse(root.dataset.asLottie);
        var near = new IntersectionObserver(function (entries) {
            if (!entries.some(function (entry) { return entry.isIntersecting; })) {
                return;
            }
            near.disconnect();
            Promise.all([
                fetch(config.file).then(function (response) {
                    if (!response.ok) {
                        throw new Error(response.status);
                    }
                    return response.json();
                }),
                loadPlayer(config.player)
            ]).then(function (all) {
                start(root, config, all[0], all[1]);
            }).catch(function (error) {
                console.warn('Moon Lottie: ' + config.file + ' could not be played.', error);
            });
        }, { rootMargin: '300px' });
        near.observe(root);
    }

    function initAll() {
        document.querySelectorAll('.as-lottie').forEach(init);
    }

    initAll();
    // The front-end builder puts elements in anew.
    if (window.parent !== window) {
        new MutationObserver(initAll).observe(document.body, { childList: true, subtree: true });
    }
})();
