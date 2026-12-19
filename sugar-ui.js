/* =====================================================================
   أبطال السكر — طبقة التفاعل (Sugar UI Layer)
   ---------------------------------------------------------------------
   يُربط في نهاية <body> لكل صفحة:  <script src="sugar-ui.js" defer></script>
   لا يغيّر أي بيانات أو منطق موجود؛ فقط يضيف حركات وتغذية راجعة فوقه.
   كل الوظائف داخل دالة مغلقة حتى لا تتعارض مع متغيرات الصفحات.
   ===================================================================== */
(function () {
  'use strict';

  var body = document.body;
  var page = body.getAttribute('data-page') || '';
  var reduceMotion = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var SH = window.SH = window.SH || {};

  function $(sel, root) { return (root || document).querySelector(sel); }
  function $$(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }
  function restart(el, cls) { if (!el) return; el.classList.remove(cls); void el.offsetWidth; el.classList.add(cls); }
  function vibrate(p) { try { if (navigator.vibrate) navigator.vibrate(p); } catch (e) {} }
  SH.vibrate = vibrate;

  /* ---------------------------------------------------------------
     1) انتقال ناعم بين الصفحات (تلاشي قبل الانتقال)
     --------------------------------------------------------------- */
  SH.go = function (url) {
    if (reduceMotion) { location.href = url; return; }
    body.classList.add('sh-leaving');
    setTimeout(function () { location.href = url; }, 240);
  };
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    if (a.target && a.target !== '_self') return;
    var href = a.getAttribute('href') || '';
    if (!href || href.charAt(0) === '#' || /^(mailto:|tel:|javascript:)/i.test(href)) return;
    e.preventDefault();
    SH.go(a.href);
  });
  // عند الرجوع بزر المتصفح نعيد إظهار الصفحة
  window.addEventListener('pageshow', function () { body.classList.remove('sh-leaving'); });

  /* ---------------------------------------------------------------
     2) فقاعات ونجوم عائمة خفيفة في الخلفية
     --------------------------------------------------------------- */
  if (!reduceMotion) {
    var sky = document.createElement('div');
    sky.className = 'sh-sky';
    sky.setAttribute('aria-hidden', 'true');
    var colors = ['#9fd0ff', '#ffc2d6', '#ffe08a', '#b9f0d3', '#d7c8ff'];
    var bubbles = page === 'splash' ? 12 : 7;
    var html = '';
    for (var i = 0; i < bubbles; i++) {
      var size = 40 + Math.random() * 110;
      html += '<i style="width:' + size + 'px;height:' + size + 'px;top:' + (Math.random() * 95) + '%;left:' +
        (Math.random() * 95) + '%;--c:' + colors[i % colors.length] + ';--t:' + (14 + Math.random() * 12) +
        's;--d:-' + (Math.random() * 10) + 's"></i>';
    }
    var sparkles = ['✦', '✧', '⋆', '✦', '✧', '⋆'];
    for (var j = 0; j < sparkles.length; j++) {
      html += '<b style="top:' + (5 + Math.random() * 88) + '%;left:' + (3 + Math.random() * 92) + '%;--c:' +
        colors[(j + 2) % colors.length] + ';--s:' + (12 + Math.random() * 14) + 'px;--t:' + (4 + Math.random() * 4) +
        's;--d:' + (Math.random() * 5) + 's">' + sparkles[j] + '</b>';
    }
    sky.innerHTML = html;
    body.appendChild(sky);
  }

  /* ---------------------------------------------------------------
     3) شريط تقدّم التمرير (يظهر فقط في الصفحات الطويلة)
     --------------------------------------------------------------- */
  var bar = document.createElement('div');
  bar.className = 'sh-progress';
  bar.setAttribute('aria-hidden', 'true');
  body.appendChild(bar);
  function onScroll() {
    var max = document.documentElement.scrollHeight - innerHeight;
    bar.style.display = max > 60 ? '' : 'none';
    bar.style.scale = (max > 0 ? Math.min(scrollY / max, 1) : 0) + ' 1';
  }
  addEventListener('scroll', onScroll, { passive: true });
  addEventListener('resize', onScroll);
  setTimeout(onScroll, 300);

  /* ---------------------------------------------------------------
     4) تأثير الموجة (Ripple) على الأزرار والتبويبات
     --------------------------------------------------------------- */
  var RIPPLE = 'button, .btn, .tab, .tab-btn, .home, .chip, .item, .send, .mission-btn, .gender-option';
  document.addEventListener('pointerdown', function (e) {
    if (reduceMotion) return;
    var el = e.target.closest && e.target.closest(RIPPLE);
    if (!el || el.disabled || el.classList.contains('sh-eye')) return;
    var r = el.getBoundingClientRect();
    var s = Math.max(r.width, r.height) * 2.2;
    var dot = document.createElement('span');
    dot.className = 'sh-ripple';
    dot.setAttribute('aria-hidden', 'true');
    dot.style.width = dot.style.height = s + 'px';
    dot.style.left = (e.clientX - r.left - s / 2) + 'px';
    dot.style.top = (e.clientY - r.top - s / 2) + 'px';
    if (getComputedStyle(el).position === 'static') el.style.position = 'relative';
    el.classList.add('sh-ripple-host');
    el.appendChild(dot);
    setTimeout(function () { dot.remove(); }, 700);
  });

  /* لمعة على الأزرار الأساسية */
  $$('.btn-primary, .btn-coral, .mission-btn, .popup button').forEach(function (b) { b.classList.add('sh-shine'); });

  /* ---------------------------------------------------------------
     5) ظهور العناصر تدريجيًا عند التمرير
     --------------------------------------------------------------- */
  var REVEAL = {
    tasks: '.hero, .section-row, .mission, .daily-progress, .road-card',
    calc: '.gauge-card, .add-card, .plate-card, .note',
    about: '.about p'
  };
  if (REVEAL[page] && 'IntersectionObserver' in window && !reduceMotion) {
    var io = new IntersectionObserver(function (entries) {
      var n = 0;
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target;
        el.style.setProperty('--sh-d', (n++ * 0.08) + 's');
        el.classList.add('sh-in');
        io.unobserve(el);
        // بعد انتهاء الظهور نزيل الكلاسات حتى ترجع حركات العنصر الأصلية
        setTimeout(function () { el.classList.remove('sh-reveal', 'sh-in'); el.style.removeProperty('--sh-d'); }, 1300);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
    $$(REVEAL[page]).forEach(function (el) { el.classList.add('sh-reveal'); io.observe(el); });
  }

  /* ---------------------------------------------------------------
     6) أدوات مساعدة: عدّاد أرقام، نبضة، قصاصات احتفال، نص عائم
     --------------------------------------------------------------- */
  SH.countTo = function (el, from, to, dur, fmt) {
    if (!el) return;
    fmt = fmt || function (v) { return String(v); };
    if (reduceMotion || from === to) { el.textContent = fmt(to); return; }
    var t0 = performance.now(); dur = dur || 900;
    el.textContent = fmt(from);
    (function step(t) {
      var p = Math.min((t - t0) / dur, 1), e = 1 - Math.pow(1 - p, 3);
      el.textContent = fmt(Math.round(from + (to - from) * e));
      if (p < 1) requestAnimationFrame(step);
    })(t0);
  };

  SH.bumpOnChange = function (ids) {
    ids.forEach(function (id) {
      var el = document.getElementById(id);
      if (!el) return;
      var last = el.textContent;
      new MutationObserver(function () {
        if (el.textContent === last) return;
        last = el.textContent;
        el.style.display = getComputedStyle(el).display === 'inline' ? 'inline-block' : el.style.display;
        restart(el, 'sh-bump');
      }).observe(el, { childList: true, characterData: true, subtree: true });
    });
  };

  SH.confetti = function (x, y, count, spread) {
    if (reduceMotion) return;
    var colors = ['#2f95f5', '#ff8fb1', '#ffc83d', '#4cc38a', '#8b63e6', '#76d5e8'];
    var shapes = ['●', '■', '▲', '★', '✦'];
    count = count || 28; spread = spread || 160;
    for (var i = 0; i < count; i++) {
      var p = document.createElement('span');
      p.textContent = shapes[i % shapes.length];
      p.setAttribute('aria-hidden', 'true');
      p.style.cssText = 'position:fixed;left:' + x + 'px;top:' + y + 'px;z-index:10000;pointer-events:none;font-size:' +
        (8 + Math.random() * 10) + 'px;color:' + colors[i % colors.length] + ';line-height:1';
      body.appendChild(p);
      var ang = Math.random() * Math.PI * 2, dist = spread * (0.35 + Math.random() * 0.65);
      var dx = Math.cos(ang) * dist, dy = Math.sin(ang) * dist - spread * 0.35;
      var anim = p.animate([
        { transform: 'translate(-50%,-50%) scale(.4) rotate(0deg)', opacity: 1 },
        { transform: 'translate(calc(-50% + ' + dx + 'px), calc(-50% + ' + dy + 'px)) scale(1) rotate(' + (Math.random() * 360) + 'deg)', opacity: 1, offset: 0.6 },
        { transform: 'translate(calc(-50% + ' + dx * 1.1 + 'px), calc(-50% + ' + (dy + 70) + 'px)) scale(.8) rotate(' + (Math.random() * 540) + 'deg)', opacity: 0 }
      ], { duration: 1100 + Math.random() * 500, easing: 'cubic-bezier(.15,.8,.3,1)' });
      anim.onfinish = (function (n) { return function () { n.remove(); }; })(p);
    }
  };
  SH.confettiFrom = function (el, count, spread) {
    if (!el) return;
    var r = el.getBoundingClientRect();
    SH.confetti(r.left + r.width / 2, r.top + r.height / 2, count, spread);
  };

  SH.floatText = function (el, text) {
    if (!el || reduceMotion) return;
    var r = el.getBoundingClientRect();
    var t = document.createElement('div');
    t.className = 'sh-float-text';
    t.textContent = text;
    t.style.left = (r.left + r.width / 2) + 'px';
    t.style.top = (r.top - 8) + 'px';
    body.appendChild(t);
    setTimeout(function () { t.remove(); }, 1200);
  };

  /* يلفّ دالة عامة موجودة في الصفحة بدون تغيير منطقها الأصلي */
  var SKIP = {};
  function wrapGlobal(name, before, after) {
    var orig = window[name];
    if (typeof orig !== 'function') return;
    window[name] = function () {
      var args = arguments, self = this, ctx = before ? before.apply(self, args) : undefined;
      if (ctx === SKIP) return; // before تكفّل باستدعاء الأصل لاحقًا
      var res = orig.apply(self, args);
      if (after) after.call(self, args, ctx);
      return res;
    };
    window[name].__orig = orig;
  }

  /* ---------------------------------------------------------------
     7) صفحتا الدخول والتسجيل: إظهار كلمة المرور + اهتزاز عند النقص
     --------------------------------------------------------------- */
  if (page === 'login' || page === 'register') {
    var eye = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    var eyeOff = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.4 10.4 0 0 1 12 19c-7 0-11-7-11-7a19 19 0 0 1 5.1-5.9M9.9 4.2A10 10 0 0 1 12 4c7 0 11 7 11 7a19 19 0 0 1-2.2 3.2"/><path d="M14.1 14.1a3 3 0 1 1-4.2-4.2"/><path d="M1 1l22 22"/></svg>';
    $$('input[type="password"]').forEach(function (inp) {
      var wrap = document.createElement('div');
      wrap.className = 'sh-pass-wrap';
      inp.parentNode.insertBefore(wrap, inp);
      wrap.appendChild(inp);
      var b = document.createElement('button');
      b.type = 'button'; b.className = 'sh-eye'; b.innerHTML = eye;
      b.setAttribute('aria-label', 'إظهار كلمة المرور');
      b.addEventListener('click', function () {
        var show = inp.type === 'password';
        inp.type = show ? 'text' : 'password';
        b.innerHTML = show ? eyeOff : eye;
        b.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
        inp.focus();
      });
      wrap.appendChild(b);
    });

    var form = $('form');
    var card = $('.card');
    if (form) {
      $$('input', form).forEach(function (inp) {
        inp.addEventListener('input', function () { inp.classList.remove('sh-invalid'); });
      });
      form.addEventListener('submit', function (e) {
        var missing = $$('[required]', form).filter(function (inp) {
          return inp.type === 'checkbox' ? !inp.checked : !inp.value.trim();
        });
        missing.forEach(function (inp) { if (inp.type !== 'checkbox') inp.classList.add('sh-invalid'); });
        if (missing.length) {
          e.preventDefault();
          var first = missing[0];
          if (first.type === 'checkbox') restart(first.closest('label') || first, 'sh-shake');
          else first.focus();
        }
        if (e.defaultPrevented) { restart(card, 'sh-shake'); vibrate([30, 40, 30]); }
      });
    }
  }

  /* ---------------------------------------------------------------
     7-ب) الطفلان الطائران في خلفية الدخول والتسجيل
     الخلفية bg-clean.jpeg بدون الطفلين، ونضع boy.png و girl.png
     في نفس مكانهما بالضبط (نحسب نفس قياس object-fit: cover) ثم نحرّكهما.
     --------------------------------------------------------------- */
  if (page === 'login' || page === 'register') {
    var BG_W = 1600, BG_H = 900;
    // مكان وحجم كل طفل داخل صورة الخلفية الأصلية (بالبكسل)
    var KIDS = [
      { src: 'boy.png',  cls: 'sh-flyer-boy',  cx: 150,  cy: 560, w: 360 },
      { src: 'girl.png', cls: 'sh-flyer-girl', cx: 1452, cy: 575, w: 360 }
    ];
    var flyers = KIDS.map(function (k) {
      var wrap = document.createElement('div');
      wrap.className = 'sh-flyer ' + k.cls;
      wrap.setAttribute('aria-hidden', 'true');
      wrap.innerHTML = '<span class="sh-wind"><i></i><i></i><i></i></span><img src="' + k.src + '" alt="">';
      var overlay = $('.bg-overlay');
      if (overlay && overlay.nextSibling) body.insertBefore(wrap, overlay.nextSibling); else body.appendChild(wrap);
      return { el: wrap, k: k };
    });
    function placeKids() {
      var W = innerWidth, H = innerHeight, s = Math.max(W / BG_W, H / BG_H);
      var ox = (W - BG_W * s) / 2, oy = (H - BG_H * s) / 2;
      flyers.forEach(function (f) {
        var size = f.k.w * s;
        f.el.style.width = f.el.style.height = size + 'px';
        f.el.style.left = (ox + f.k.cx * s - size / 2) + 'px';
        f.el.style.top = (oy + f.k.cy * s - size / 2) + 'px';
      });
    }
    placeKids();
    addEventListener('resize', placeKids);
  }

  /* ---------------------------------------------------------------
     8) لوحة الأم: عدّاد للأرقام عند فتح الصفحة
     --------------------------------------------------------------- */
  if (page === 'mom') {
    var big = $('.score .big');
    if (big) { var target = parseInt(big.textContent, 10) || 0; setTimeout(function () { SH.countTo(big, 0, target, 1400); }, 350); }
    $$('.val b').forEach(function (b, k) {
      var m = b.textContent.trim().match(/^(\d+)(\/\d+)$/);
      if (!m) return;
      var to = +m[1], tail = m[2];
      b.textContent = '0' + tail;
      setTimeout(function () { SH.countTo(b, 0, to, 900, function (v) { return v + tail; }); }, 500 + k * 90);
    });
    var send = $('#s');
    if (send) send.addEventListener('click', function () { vibrate(20); });
  }

  /* ---------------------------------------------------------------
     9) الحاسبة: عدّاد للمؤشر، دخول/خروج الأصناف، نبضات للأرقام
     --------------------------------------------------------------- */
  if (page === 'calc') {
    var gaugeNum = $('#gaugeNum');
    var shown = parseInt(gaugeNum && gaugeNum.textContent, 10) || 0;
    wrapGlobal('render', function () {
      return { count: $$('#plateList .plate-item').length, tag: ($('#gaugeTag') || {}).className };
    }, function (args, before) {
      var target = parseInt(gaugeNum.textContent, 10) || 0;
      SH.countTo(gaugeNum, shown, target, 650);
      if (target !== shown) restart(gaugeNum, 'sh-bump');
      shown = target;
      var items = $$('#plateList .plate-item');
      if (items.length > before.count) items[items.length - 1].classList.add('sh-new');
      var tag = $('#gaugeTag');
      if (tag && tag.className !== before.tag) restart(tag, 'sh-bump');
    });
    SH.bumpOnChange(['plateCount', 'footerTotal', 'statItems', 'statAvg', 'statPct', 'unitCarb']);

    // حركة خروج للصنف قبل حذفه (ثم نترك كود الصفحة يحذفه كالمعتاد)
    document.addEventListener('click', function (e) {
      var rm = e.target.closest && e.target.closest('#plateList .remove');
      if (!rm || rm.dataset.shGo || reduceMotion) return;
      e.stopPropagation(); e.preventDefault();
      var item = rm.closest('.plate-item');
      item.classList.add('sh-out');
      setTimeout(function () { rm.dataset.shGo = '1'; rm.click(); }, 260);
    }, true);

    var addBtn = $('#addBtn');
    if (addBtn) addBtn.addEventListener('click', function () { restart(addBtn, 'sh-bump'); vibrate(12); });
    var logBtn = $('#logBtn');
    var toast = $('#toast');
    if (toast) new MutationObserver(function () {
      if (toast.classList.contains('show') && /✅/.test(toast.textContent)) SH.confettiFrom(logBtn || toast, 34, 180);
    }).observe(toast, { attributes: true, attributeFilter: ['class'] });
  }

  /* ---------------------------------------------------------------
     10) القصص: تقليب الصفحات بحركة + احتفال عند إنهاء القصة
     --------------------------------------------------------------- */
  if (page === 'stories') {
    var rTxt = $('#rTxt'), rArt = $('#rArt'), reader = $('#reader'), nextBtn = $('#next');
    if (rTxt) new MutationObserver(function () {
      restart(rTxt, 'sh-turn-txt'); restart(rArt, 'sh-turn-art');
    }).observe(rTxt, { childList: true, characterData: true, subtree: true });

    // احتفال عند الضغط على "تم" في آخر صفحة
    document.addEventListener('click', function (e) {
      if (nextBtn && e.target.closest && e.target.closest('#next') && nextBtn.textContent.trim() === 'تم') {
        SH.confettiFrom(nextBtn, 50, 240); vibrate([20, 30, 20]);
      }
    }, true);
    if (rTxt) new MutationObserver(function () {
      if ($('.fin', rTxt)) SH.confettiFrom($('.fin', rTxt), 36, 200);
    }).observe(rTxt, { childList: true });

    // إغلاق القارئ بحركة تلاشي
    wrapGlobal('closeReader', function () {
      if (reduceMotion || !reader.classList.contains('open') || reader.classList.contains('sh-closing')) return;
      var self = this, orig = window.closeReader.__orig;
      reader.classList.add('sh-closing');
      setTimeout(function () { reader.classList.remove('sh-closing'); orig.call(self); }, 210);
      return SKIP;
    });
    var closeBtn = $('#close');
    if (closeBtn) closeBtn.onclick = function () { window.closeReader(); };
    if (reader) reader.addEventListener('click', function (e) { if (e.target === reader) window.closeReader(); });
  }

  /* ---------------------------------------------------------------
     11) التصنيفات: تبديل نصيحة اليوم بحركة
     --------------------------------------------------------------- */
  if (page === 'cats') {
    var tip = $('#tipText');
    if (tip) new MutationObserver(function () { restart(tip, 'sh-swap'); })
      .observe(tip, { childList: true, characterData: true, subtree: true });
    var newTip = $('#newTip');
    if (newTip) newTip.addEventListener('click', function () {
      newTip.classList.remove('spin'); void newTip.offsetWidth; newTip.classList.add('spin');
      setTimeout(function () { newTip.classList.remove('spin'); }, 400);
    });
  }

  /* ---------------------------------------------------------------
     12) التحديات: احتفال عند إنجاز مهمة أو فتح شخصية
     --------------------------------------------------------------- */
  if (page === 'tasks') {
    SH.bumpOnChange(['points', 'missionCount', 'dailyText', 'xpText', 'level']);

    wrapGlobal('completeMission', function (button) {
      return button && button.classList.contains('done');
    }, function (args, wasDone) {
      var button = args[0], reward = args[1];
      if (wasDone || !button) return;
      var mission = button.closest('.mission');
      restart(mission, 'sh-just-done');
      SH.confettiFrom(button, 26, 130);
      SH.floatText(button, '+' + reward + ' ⭐');
      restart($('.hero-points'), 'sh-bump');
      vibrate(25);
    });

    wrapGlobal('showUnlockPopup', null, function () {
      setTimeout(function () { SH.confettiFrom($('.popup-card'), 60, 280); }, 250);
      vibrate([30, 50, 30]);
    });

    function fadeOutThen(el, fn, self, args) {
      if (reduceMotion || !el) { fn.apply(self, args); return; }
      el.classList.add('sh-out');
      setTimeout(function () { el.classList.remove('sh-out'); fn.apply(self, args); }, 230);
    }
    wrapGlobal('chooseGender', function () {
      fadeOutThen($('#genderSelect'), window.chooseGender.__orig, this, arguments);
      return SKIP;
    });
    wrapGlobal('closePopup', function () {
      fadeOutThen($('#popup'), window.closePopup.__orig, this, arguments);
      return SKIP;
    });
  }

  /* ---------------------------------------------------------------
     13) الأسئلة الشائعة: نبضة للأيقونة عند الفتح
     --------------------------------------------------------------- */
  if (page === 'faq') {
    $$('.faq-question').forEach(function (q) {
      q.addEventListener('click', function () {
        var item = q.closest('.faq-item');
        if (item.classList.contains('open')) restart($('.icon', item), 'sh-bump');
      });
    });
  }
})();
