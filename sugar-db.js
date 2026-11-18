/* =====================================================================
   أبطال السكر — ربط الصفحات بقاعدة البيانات (progress.php)
   ---------------------------------------------------------------------
   يحفظ إنجاز المهام والقصص في قاعدة البيانات إذا كان المستخدم مسجّل دخوله.
   إذا لم يكن مسجّلًا أو فُتح الموقع بدون سيرفر، تكمل الصفحة عملها كالمعتاد.
   ===================================================================== */
(function () {
  'use strict';
  var page = document.body.getAttribute('data-page');

  function post(data) {
    var body = Object.keys(data).map(function (k) {
      return encodeURIComponent(k) + '=' + encodeURIComponent(data[k]);
    }).join('&');
    return fetch('progress.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body
    }).then(function (r) { return r.json(); }).catch(function () { return { success: false }; });
  }

  /* ---------- رسائل الخطأ/النجاح القادمة من PHP في الدخول والتسجيل ---------- */
  if (page === 'login' || page === 'register') {
    var params = new URLSearchParams(location.search);
    var box = document.getElementById('formAlert');
    var msg = params.get('error');
    if (box && (msg || params.get('registered'))) {
      box.hidden = false;
      box.className = 'sh-alert ' + (msg ? 'is-error' : 'is-ok');
      box.textContent = msg ? '⚠️ ' + msg : '🎉 تم إنشاء الحساب بنجاح، سجّل دخولك الآن';
      if (msg && window.SH) setTimeout(function () {
        var c = document.querySelector('.card'); c.classList.remove('sh-shake'); void c.offsetWidth; c.classList.add('sh-shake');
      }, 700);
    }
  }


  /* ---------- ملف الطفل: الاسم والشخصية (من قاعدة البيانات إلى المتصفح) ---------- */
  function lget(k) { try { return localStorage.getItem(k); } catch (e) { return null; } }
  function lset(k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  function ldel(k) { try { localStorage.removeItem(k); } catch (e) {} }

  // صفحة الدخول/التسجيل = احتمال تغيّر المستخدم، فننظّف بيانات الطفل القديمة
  if (page === 'login' || page === 'register') { ldel('sugarChildName'); ldel('sugarGender'); }

  if (page && page !== 'login' && page !== 'register') {
    fetch('me.php', { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (me) {
      if (!me || !me.success) return;
      if (me.child_name) lset('sugarChildName', me.child_name);
      if (me.gender) lset('sugarGender', me.gender);
      else if (lget('sugarGender')) post({ action: 'profile', gender: lget('sugarGender') });
    }).catch(function () {});
  }

  /* ---------- التحديات: حفظ جنس الشخصية المختارة ---------- */
  if (page === 'tasks') {
    document.addEventListener('click', function (e) {
      var opt = e.target.closest && e.target.closest('.gender-option');
      if (!opt) return;
      post({ action: 'profile', gender: opt.classList.contains('girl-option') ? 'girl' : 'boy' });
    }, true);
  }

  /* ---------- التحديات: حفظ المهمة المنجزة ---------- */
  if (page === 'tasks' && typeof window.completeMission === 'function') {
    var MISSION_BY_REWARD = { 15: 'water', 20: 'move', 25: 'healthy' };
    var orig = window.completeMission;
    window.completeMission = function (button, reward) {
      var already = button && button.classList.contains('done');
      var res = orig.apply(this, arguments);
      if (!already && MISSION_BY_REWARD[reward]) post({ action: 'mission', mission: MISSION_BY_REWARD[reward] });
      return res;
    };
  }

  /* ---------- القصص: حفظ القصة المكتملة ---------- */
  if (page === 'stories') {
    document.addEventListener('click', function (e) {
      var next = e.target.closest && e.target.closest('#next');
      if (!next || next.textContent.trim() !== 'تم') return;
      try { if (cur && cur.id) post({ action: 'story', story_id: cur.id }); } catch (err) {}
    }, true);
  }
})();
