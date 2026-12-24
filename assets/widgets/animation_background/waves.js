/**
 * @package   Astroid Framework
 * @author    Astroid Framework Team https://astroidframe.work
 * @copyright Copyright (C) 2026 AstroidFrame.work.
 * @license Released under the MIT License
 */

'use strict';

(function () {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Each ribbon is a bundle of thin lines interpolated between two sine curves.
  // c = CSS color variable, n = number of lines, base = vertical position (0-1),
  // a1/a2 = amplitude, f1/f2 = frequency, s1/s2 = speed, gap = ribbon thickness
  const ribbons = [
    {
      c: '--line1',
      fallback: '55, 105, 220',
      n: 70,
      base: 0.62,
      a1: 0.14,
      a2: 0.09,
      f1: 1.6,
      f2: 2.3,
      s1: 0.35,
      s2: -0.28,
      gap: 0.10,
      p: 0
    },
    {
      c: '--line2',
      fallback: '0, 157, 181',
      n: 60,
      base: 0.52,
      a1: 0.10,
      a2: 0.13,
      f1: 2.1,
      f2: 1.4,
      s1: -0.3,
      s2: 0.4,
      gap: 0.12,
      p: 2
    },
    {
      c: '--line3',
      fallback: '105, 100, 220',
      n: 55,
      base: 0.72,
      a1: 0.08,
      a2: 0.11,
      f1: 1.2,
      f2: 2.7,
      s1: 0.22,
      s2: 0.33,
      gap: 0.09,
      p: 4
    }
  ];

  const instances = [];

  function Waves(canvas, index) {
    this.canvas = canvas;
    this.ctx = canvas.getContext('2d');
    this.offset = index * 3.7;   // each section gets a different wave phase
    this.visible = true;
    this.w = 0; this.h = 0;
    this.colors = [];
    this.updateColors();
    this.resize();
  }

  Waves.prototype.updateColors = function () {
    const ctx = this.ctx;
    this.colors = ribbons.map(function (r, index) {
      const name = 'data-wave-color-' + (index + 1);
      const color = this.canvas.getAttribute(name);
      if (color === null) return null;

      // An invalid canvas color leaves strokeStyle unchanged.
      ctx.strokeStyle = '#010203';
      ctx.strokeStyle = color;
      const first = ctx.strokeStyle;
      ctx.strokeStyle = '#040506';
      ctx.strokeStyle = color;
      if (first === ctx.strokeStyle) return first;

      console.warn('Invalid ' + name + ' value:', color, this.canvas);
      return null;
    }, this);
  };

  Waves.prototype.resize = function () {
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    this.w = this.canvas.clientWidth;
    this.h = this.canvas.clientHeight;
    this.canvas.width = this.w * dpr;
    this.canvas.height = this.h * dpr;
    this.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  };

  Waves.prototype.draw = function (time) {
    const ctx = this.ctx, w = this.w, h = this.h, t = time + this.offset;
    const styles = getComputedStyle(this.canvas);
    let alpha = parseFloat(styles.getPropertyValue('--line-alpha'));
    if (!Number.isFinite(alpha)) alpha = 0.2;
    alpha = Math.max(0, Math.min(1, alpha));
    ctx.clearRect(0, 0, w, h);
    ctx.lineWidth = 1;
    const step = Math.max(6, Math.floor(w / 160));

    ribbons.forEach(function (r, index) {
      const rgb = styles.getPropertyValue(r.c).trim() || r.fallback;
      const color = this.colors[index] || 'rgb(' + rgb + ')';
      for (let i = 0; i < r.n; i++) {
        const k = i / (r.n - 1);
        ctx.beginPath();
        for (let x = 0; x <= w + step; x += step) {
          const u = x / w;
          const envelope = 0.35 + 0.65 * Math.sin(Math.PI * Math.min(1, Math.max(0, u)));
          const y1 = Math.sin(u * Math.PI * r.f1 + t * r.s1 + r.p) * r.a1;
          const y2 = Math.sin(u * Math.PI * r.f2 + t * r.s2 + r.p * 1.7) * r.a2;
          const y = r.base + (y1 * (1 - k) + y2 * k) * (0.6 + envelope) + (k - 0.5) * r.gap * (0.4 + envelope);
          if (x === 0) ctx.moveTo(x, y * h); else ctx.lineTo(x, y * h);
        }
        const fade = 0.35 + 0.65 * Math.sin(Math.PI * k);
        ctx.globalAlpha = alpha * fade;
        ctx.strokeStyle = color;
        ctx.stroke();
      }
    }, this);
    ctx.globalAlpha = 1;
  };

  function init() {
    const canvases = document.querySelectorAll('.astroid-waves');
    if (!canvases.length) return;

    canvases.forEach(function (canvas, i) { instances.push(new Waves(canvas, i)); });

    if ('MutationObserver' in window) {
      const mo = new MutationObserver(function (entries) {
        entries.forEach(function (entry) {
          const inst = instances.find(function (x) { return x.canvas === entry.target; });
          if (inst) {
            inst.updateColors();
            if (reduce) inst.draw(2);
          }
        });
      });
      instances.forEach(function (inst) {
        mo.observe(inst.canvas, {
          attributes: true,
          attributeFilter: ['data-wave-color-1', 'data-wave-color-2', 'data-wave-color-3']
        });
      });
    }

    // Redraw when a section changes size
    if ('ResizeObserver' in window) {
      const ro = new ResizeObserver(function (entries) {
        entries.forEach(function (e) {
          const inst = instances.find(function (x) { return x.canvas === e.target; });
          if (inst) { inst.resize(); if (reduce) inst.draw(2); }
        });
      });
      instances.forEach(function (inst) { ro.observe(inst.canvas); });
    } else {
      window.addEventListener('resize', function () {
        instances.forEach(function (inst) { inst.resize(); if (reduce) inst.draw(2); });
      });
    }

    if (reduce) {
      instances.forEach(function (inst) { inst.draw(2); });
      return;
    }

    // Only animate sections that are on screen
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          const inst = instances.find(function (x) { return x.canvas === e.target; });
          if (inst) inst.visible = e.isIntersecting;
        });
      });
      instances.forEach(function (inst) { io.observe(inst.canvas); });
    }

    // One shared animation loop for all sections
    function loop(ms) {
      instances.forEach(function (inst) { if (inst.visible) inst.draw(ms / 1000); });
      requestAnimationFrame(loop);
    }
    requestAnimationFrame(loop);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
