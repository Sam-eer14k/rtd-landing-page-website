/* RTDcom International — interactions */
(function () {
  "use strict";

  var prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---- sticky header shadow ---- */
  var header = document.getElementById("siteHeader");
  function onScroll() {
    if (header) header.classList.toggle("scrolled", window.scrollY > 20);
    var top = document.getElementById("toTop");
    if (top) top.classList.toggle("show", window.scrollY > 500);
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* ---- mobile menu ---- */
  var burger = document.getElementById("burger");
  var menu = document.getElementById("mobileMenu");
  var overlay = document.getElementById("overlay");
  var closeBtn = document.getElementById("mobileClose");

  function openMenu() {
    menu.classList.add("open");
    overlay.classList.add("show");
    menu.setAttribute("aria-hidden", "false");
    burger.setAttribute("aria-expanded", "true");
    document.body.style.overflow = "hidden";
  }
  function closeMenu() {
    menu.classList.remove("open");
    overlay.classList.remove("show");
    menu.setAttribute("aria-hidden", "true");
    burger.setAttribute("aria-expanded", "false");
    document.body.style.overflow = "";
  }
  if (burger) burger.addEventListener("click", openMenu);
  if (closeBtn) closeBtn.addEventListener("click", closeMenu);
  if (overlay) overlay.addEventListener("click", closeMenu);
  if (menu) {
    menu.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", closeMenu);
    });
  }
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && menu.classList.contains("open")) closeMenu();
  });

  /* ---- animated counters ---- */
  var counters = document.querySelectorAll(".counter");
  function runCounter(el) {
    var target = parseInt(el.getAttribute("data-target"), 10) || 0;
    if (prefersReduced) { el.textContent = target; return; }
    var start = 0, dur = 1400, t0 = null;
    function step(ts) {
      if (!t0) t0 = ts;
      var p = Math.min((ts - t0) / dur, 1);
      el.textContent = Math.floor(p * (target - start) + start);
      if (p < 1) requestAnimationFrame(step);
      else el.textContent = target;
    }
    requestAnimationFrame(step);
  }
  if ("IntersectionObserver" in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { runCounter(en.target); io.unobserve(en.target); }
      });
    }, { threshold: 0.5 });
    counters.forEach(function (c) { io.observe(c); });
  } else {
    counters.forEach(runCounter);
  }

  /* ---- pricing toggle ---- */
  var toggleBtns = document.querySelectorAll(".plans__toggle button");
  function setPeriod(period) {
    toggleBtns.forEach(function (b) {
      var active = b.getAttribute("data-period") === period;
      b.classList.toggle("is-active", active);
      b.setAttribute("aria-selected", active ? "true" : "false");
    });
    document.querySelectorAll(".plan__price .amount").forEach(function (el) {
      el.textContent = "$" + el.getAttribute("data-" + period);
    });
    document.querySelectorAll(".plan__price .per").forEach(function (el) {
      el.textContent = el.getAttribute("data-" + period);
    });
  }
  toggleBtns.forEach(function (b) {
    b.addEventListener("click", function () { setPeriod(b.getAttribute("data-period")); });
  });

  /* ---- testimonial slider ---- */
  var slides = document.querySelectorAll(".quote__slide");
  var idx = 0;
  function show(n) {
    if (!slides.length) return;
    idx = (n + slides.length) % slides.length;
    slides.forEach(function (s, i) { s.classList.toggle("is-active", i === idx); });
  }
  var prev = document.getElementById("quotePrev");
  var next = document.getElementById("quoteNext");
  if (prev) prev.addEventListener("click", function () { show(idx - 1); });
  if (next) next.addEventListener("click", function () { show(idx + 1); });

  /* ---- newsletter validation ---- */
  var form = document.getElementById("newsForm");
  var msg = document.getElementById("newsMsg");
  if (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var email = document.getElementById("newsEmail");
      var ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());
      if (!ok) {
        msg.textContent = "Please enter a valid email address.";
        msg.style.color = "#fff";
        email.focus();
        return;
      }
      msg.textContent = "Thanks. You are on the list.";
      msg.style.color = "#fff";
      form.reset();
    });
  }

  /* ---- back to top ---- */
  var top = document.getElementById("toTop");
  if (top) top.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: prefersReduced ? "auto" : "smooth" });
  });

  /* ---- deployment rail (expanding accordion + slow autoplay) ---- */
  (function workRail() {
    var rail = document.getElementById("workRail");
    if (!rail) return;
    var panels = Array.prototype.slice.call(rail.querySelectorAll(".wp"));
    if (!panels.length) return;

    var autoTimer = null;
    var AUTO_MS = 6000;

    function openPanel(target, fromUser) {
      panels.forEach(function (p) {
        var open = p === target;
        p.classList.toggle("is-open", open);
        var bar = p.querySelector(".wp__bar");
        if (bar) bar.setAttribute("aria-expanded", open ? "true" : "false");
      });
      if (fromUser) stopAuto();
    }

    function next() {
      var i = panels.findIndex(function (p) { return p.classList.contains("is-open"); });
      openPanel(panels[(i + 1) % panels.length], false);
    }

    function startAuto() {
      if (prefersReduced) return;
      rail.classList.add("autoplay");      // arms the progress-bar animation
      stopAuto();
      autoTimer = setInterval(next, AUTO_MS);
    }
    function stopAuto() {
      rail.classList.remove("autoplay");
      if (autoTimer) { clearInterval(autoTimer); autoTimer = null; }
    }

    panels.forEach(function (p) {
      var bar = p.querySelector(".wp__bar");
      if (!bar) return;
      bar.addEventListener("click", function () {
        // clicking the already-open row collapses to the next one for a lively feel
        openPanel(p, true);
      });
    });

    // pause on hover, resume on leave
    rail.addEventListener("mouseenter", stopAuto);
    rail.addEventListener("mouseleave", startAuto);
    // pause when a control inside gets keyboard focus
    rail.addEventListener("focusin", stopAuto);

    // only autoplay once the section is in view
    if ("IntersectionObserver" in window && !prefersReduced) {
      var seen = false;
      var ob = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting && !seen) { seen = true; startAuto(); }
          else if (!en.isIntersecting) { stopAuto(); seen = false; }
        });
      }, { threshold: 0.35 });
      ob.observe(rail);
    }
  })();

  /* ---- ensure muted video autoplays where allowed ---- */
  var v = document.querySelector(".hero__video");
  if (v) {
    v.muted = true;
    var p = v.play();
    if (p && p.catch) p.catch(function () { /* autoplay blocked; poster/bg shows */ });
  }

  /* ---- scroll reveal with per-group stagger ---- */
  (function reveal() {
    var items = document.querySelectorAll(".reveal");
    if (!items.length) return;
    if (prefersReduced || !("IntersectionObserver" in window)) {
      items.forEach(function (el) { el.classList.add("in"); });
      return;
    }
    // assign stagger delay based on position among reveal siblings in the same parent
    var seen = new Map();
    items.forEach(function (el) {
      var parent = el.parentElement;
      var n = seen.get(parent) || 0;
      if (n > 0) el.setAttribute("data-d", String(Math.min(n, 5)));
      seen.set(parent, n + 1);
    });
    var ro = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) {
          en.target.classList.add("in");
          ro.unobserve(en.target);
        }
      });
    }, { threshold: 0.14, rootMargin: "0px 0px -8% 0px" });
    items.forEach(function (el) { ro.observe(el); });
  })();

  /* ---- custom cursor (fine pointers only) ---- */
  (function customCursor() {
    var fine = window.matchMedia("(hover:hover) and (pointer:fine)").matches;
    if (!fine || prefersReduced) return;
    var dot = document.getElementById("cursorDot");
    var ring = document.getElementById("cursorRing");
    if (!dot || !ring) return;
    var mx = 0, my = 0, rx = 0, ry = 0, ready = false;
    window.addEventListener("mousemove", function (e) {
      mx = e.clientX; my = e.clientY;
      dot.style.transform = "translate(" + mx + "px," + my + "px)";
      if (!ready) { ready = true; document.body.classList.add("cursor-ready"); rx = mx; ry = my; }
    }, { passive: true });
    (function loop() {
      rx += (mx - rx) * 0.18; ry += (my - ry) * 0.18; // magnetic lag
      ring.style.transform = "translate(" + rx + "px," + ry + "px)";
      requestAnimationFrame(loop);
    })();
    var hoverSel = "a, button, [data-magnetic], input, .plans__toggle button, .quote__nav button";
    document.addEventListener("mouseover", function (e) {
      if (e.target.closest(hoverSel)) ring.classList.add("hover");
    });
    document.addEventListener("mouseout", function (e) {
      if (e.target.closest(hoverSel)) ring.classList.remove("hover");
    });
    window.addEventListener("mouseleave", function () { document.body.classList.remove("cursor-ready"); });
    window.addEventListener("mouseenter", function () { document.body.classList.add("cursor-ready"); });
  })();

  /* ---- magnetic buttons ---- */
  (function magnetic() {
    var fine = window.matchMedia("(hover:hover) and (pointer:fine)").matches;
    if (!fine || prefersReduced) return;
    document.querySelectorAll("[data-magnetic]").forEach(function (btn) {
      var strength = 0.3;
      btn.addEventListener("mousemove", function (e) {
        var r = btn.getBoundingClientRect();
        var dx = e.clientX - (r.left + r.width / 2);
        var dy = e.clientY - (r.top + r.height / 2);
        btn.style.transform = "translate(" + (dx * strength) + "px," + (dy * strength) + "px)";
      });
      btn.addEventListener("mouseleave", function () { btn.style.transform = ""; });
    });
  })();
})();
