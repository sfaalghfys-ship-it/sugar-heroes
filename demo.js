/* =====================================================================
   نسخة العرض (بدون سيرفر): تحاكي ملفات PHP داخل المتصفح نفسه
   ---------------------------------------------------------------------
   • الوجبات ورسائل الأم والنقاط تُحفظ في متصفح كل شخص (localStorage).
   • الدخول والتسجيل ينتقلان للصفحة الرئيسية مباشرة (عرض فقط).
   • هذا الملف للنسخة المنشورة فقط، ولا يُستخدم في نسخة XAMPP.
   ===================================================================== */
(function () {
  'use strict';
  function lget(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function lset(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  function loadList(k) { try { return JSON.parse(lget(k) || '[]'); } catch (e) { return []; } }
  function saveList(k, list, max) { lset(k, JSON.stringify(list.slice(0, max))); }
  function reply(obj) {
    return Promise.resolve(new Response(JSON.stringify(obj), { status: 200, headers: { 'Content-Type': 'application/json' } }));
  }
  function params(body) {
    var p = {};
    if (!body) return p;
    if (typeof body === 'string' && body.trim().charAt(0) === '{') { try { return JSON.parse(body); } catch (e) { return p; } }
    new URLSearchParams(body).forEach(function (v, k) { p[k] = v; });
    return p;
  }
  function today(d) { var n = new Date(); return d.getFullYear() === n.getFullYear() && d.getMonth() === n.getMonth() && d.getDate() === n.getDate(); }
  function stamp(d) { function z(n) { return (n < 10 ? '0' : '') + n; } return d.getFullYear() + '-' + z(d.getMonth() + 1) + '-' + z(d.getDate()) + ' ' + z(d.getHours()) + ':' + z(d.getMinutes()) + ':' + z(d.getSeconds()); }

  var realFetch = window.fetch ? window.fetch.bind(window) : null;
  window.fetch = function (url, opts) {
    var full = String(url), u = full.split('?')[0].split('/').pop();
    var query = new URLSearchParams(full.indexOf('?') > -1 ? full.split('?')[1] : '');
    var method = ((opts && opts.method) || 'GET').toUpperCase();

    if (u === 'foods.php') return reply({ success: false });            // الحاسبة تستخدم قائمتها الاحتياطية

    if (u === 'log_meal.php') {
      var p = params(opts && opts.body);
      var total = Number(p.total_carbs) || 0, names = [];
      try { names = plate.map(function (x) { return x.name; }); } catch (e) {}
      var list = loadList('demoMeals');
      list.unshift({
        id: Date.now(), total_carbs: total, items_count: Number(p.items_count) || names.length,
        level: total <= 60 ? 'normal' : (total <= 110 ? 'moderate' : 'high'),
        created_at: stamp(new Date()), items: names.join('، ')
      });
      saveList('demoMeals', list, 30);
      return reply({ success: true, total_carbs: total });
    }

    if (u === 'meals.php') {
      var all = loadList('demoMeals'), t = all.filter(function (m) { return today(new Date(m.created_at.replace(' ', 'T'))); });
      return reply({
        success: true, meals: all.slice(0, 5), today_meals: t.length,
        today_total: t.reduce(function (s, m) { return s + m.total_carbs; }, 0)
      });
    }

    if (u === 'me.php') {
      return reply({ success: true, child_name: lget('demoChild') || '', gender: lget('demoGender') || null });
    }

    if (u === 'progress.php') {
      var q = method === 'POST' ? params(opts && opts.body) : {};
      if (q.action === 'profile') { lset('demoGender', q.gender); return reply({ success: true }); }
      if (q.action === 'message') {
        var msg = String(q.message || '').trim();
        if (!msg) return reply({ success: false, message: 'الرسالة غير صالحة' });
        var msgs = loadList('demoMessages');
        msgs.unshift({ id: Date.now(), message: msg, sent_at: stamp(new Date()) });
        saveList('demoMessages', msgs, 20);
        return reply({ success: true });
      }
      if (q.action) return reply({ success: true });                   // mission / story
      if (query.get('action') === 'messages') {
        return reply({
          success: true, child_name: lget('demoChild') || '', gender: lget('demoGender') || null,
          messages: loadList('demoMessages').slice(0, 3)
        });
      }
      var points = Number(lget('sugarPoints')) || 0;
      return reply({
        success: true, username: '', points: points, level: Math.floor(points / 100) + 1,
        today_missions: [], stories_done: [], messages_sent: loadList('demoMessages').length
      });
    }

    return realFetch ? realFetch(url, opts) : Promise.reject(new Error('fetch unavailable'));
  };

  // الدخول والتسجيل: بعد التحقق من الحقول ننتقل للرئيسية بدل الإرسال لـ PHP
  document.addEventListener('DOMContentLoaded', function () {
    var page = document.body.getAttribute('data-page');
    if (page !== 'login' && page !== 'register') return;
    var form = document.querySelector('form');
    if (!form) return;
    form.addEventListener('submit', function (e) {
      if (e.defaultPrevented) return;          // فيه حقل ناقص أو كلمتا مرور غير متطابقتين
      e.preventDefault();
      var cn = document.getElementById('childName');
      if (cn && cn.value.trim()) { lset('demoChild', cn.value.trim()); try { localStorage.removeItem('demoGender'); } catch (x) {} }
      if (window.SH && SH.go) SH.go('interface11.html'); else location.href = 'interface11.html';
    });
  });
})();
