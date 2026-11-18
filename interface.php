<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>معًا نحو حياة أكثر صحة وسعادة</title>
<link href="https://fonts.googleapis.com/css2?family=Baloo+Bhaijaan+2:wght@500;700&display=swap" rel="stylesheet">
<style>
:root{--bg:#eef6fd;--blue:#3b82d6;--ink:#2c63a8;--soft:#d6e9fb;--card:#fff;--muted:#5b7ea8;
  box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){--bg:#10243d;--ink:#cfe6ff;--soft:#27507f;--card:#1b3858;--muted:#9fc2e6}}
:root[data-theme="dark"]{--bg:#10243d;--ink:#cfe6ff;--soft:#27507f;--card:#1b3858;--muted:#9fc2e6}
*{box-sizing:border-box}
body{background: linear-gradient(rgba(255,255,255,0.6),rgba(255,255,255,0.6)), url("WhatsApp Image 2026-10-06 at 9.59.15 AM.jpeg") no-repeat center center fixed;
background-size: cover;}

/* ===== شريط التبويبات (أفقي دائمًا) ===== */
.nav{position:sticky;top:env(safe-area-inset-top,0px);z-index:10;width:min(1100px,94%);margin:14px auto 0}
.tabs{display:flex;flex-direction:row;flex-wrap:nowrap;justify-content:center; gap: 6px;overflow-x:auto;scrollbar-width:none;padding:8px}
.tabs::-webkit-scrollbar{display:none}
.tab{flex:0 0 auto;border:0;background:none;font:inherit;font-size:16px;color:var(--blue);cursor:pointer;white-space:nowrap;transition:.2s}
.tab:focus-visible{outline:3px solid var(--blue);outline-offset:2px}

/* نموذج 2: خط سفلي */
.nav[data-style="2"]{border-bottom:2px solid var(--soft)}
[data-style="2"] .tab{padding:10px 18px;border-bottom:4px solid transparent;border-radius:0}
[data-style="2"] .tab[aria-selected="true"]{border-bottom-color:var(--blue);font-weight:700}

/* أيقونات فوق النص */
.tab{display:flex;flex-direction:column;align-items:center;gap:4px;min-width:84px}
.tab .ic{width:26px;height:26px}
[data-style="2"] .tab{padding-top:8px}

/* ===== المحتوى ===== */
main{width:min(1100px,94%);margin:0 auto;padding:24px 0 60px}
.panel[hidden]{display:none}
.hero{display:grid;grid-template-columns:1fr minmax(260px,460px) 1fr;gap:16px;align-items:center;min-height:380px}
/* أماكن الصور: ضع صورك داخل هذه الحاويات */
.slot{min-height:200px}
.slot img{max-width:100%;height:auto;display:block;margin:auto}
.slogan{text-align:center}
.slogan h1{margin:0;font-size:clamp(26px,4vw,38px);line-height:1.6;color:var(--blue)}
.card{background:var(--card);border-radius:24px;padding:28px;max-width:720px;margin:20px auto;box-shadow:0 6px 24px rgba(59,130,214,.1)}
.card h2{margin-top:0;color:var(--blue)}.card p{margin:0;line-height:1.9;color:var(--muted)}
img{filter: brightness(80%);}

@media (max-width:720px){.hero{grid-template-columns:1fr 1fr}.slogan{grid-column:1/-1;order:-1}}
</style>
</head>
<body>

<nav class="nav" id="nav" data-style="2" aria-label="التنقل الرئيسي">
  <div class="tabs" role="tablist">
    <button class="tab" role="tab" aria-selected="true"  data-t="home"><svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/></svg>الرئيسية</button>
    <<button class="tab" role="tab" aria-selected="false"
        data-t="mom"
        onclick="window.location.href='motharpage.php'">
  <svg class="ic" viewBox="0 0 24 24"
       fill="none" stroke="currentColor"
       stroke-width="1.8"
       stroke-linecap="round"
       stroke-linejoin="round"
       aria-hidden="true">
    <circle cx="12" cy="8" r="4"/>
    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
  </svg>
  صفحة الأم
</button>
    <button class="tab" role="tab" aria-selected="false"
        data-t="calc"
        onclick="window.location.href='calc.html'">
  <svg class="ic" viewBox="0 0 24 24"
       fill="none" stroke="currentColor"
       stroke-width="1.8"
       stroke-linecap="round"
       stroke-linejoin="round"
       aria-hidden="true">
    <rect x="5" y="3" width="14" height="18" rx="3"/>
    <path d="M8 7h8M8 11h8M8 15h2M14 15h2"/>
  </svg>
  الحاسبة
</button>
<button class="tab" role="tab" aria-selected="false"
        data-t="stories"
        onclick="window.location.href='القصص.html'">
  <svg class="ic" viewBox="0 0 24 24"
       fill="none" stroke="currentColor"
       stroke-width="1.8"
       stroke-linecap="round"
       stroke-linejoin="round"
       aria-hidden="true">
    <path d="M12 6c-3-2-6-2-9-1v14c3-1 6-1 9 1"/>
    <path d="M12 6c3-2 6-2 9-1v14c-3-1-6-1-9 1"/>
    <path d="M12 6v14"/>
  </svg>
  قصص
</button>  <button class="tab" role="tab" aria-selected="false"
        data-t="cats"
        onclick="window.location.href='التصنيفات.html'">
  <svg class="ic" viewBox="0 0 24 24"
       fill="none" stroke="currentColor"
       stroke-width="1.8"
       stroke-linecap="round"
       stroke-linejoin="round"
       aria-hidden="true">
    <rect x="3" y="3" width="7" height="7" rx="2"/>
    <rect x="14" y="3" width="7" height="7" rx="2"/>
    <rect x="3" y="14" width="7" height="7" rx="2"/>
    <rect x="14" y="14" width="7" height="7" rx="2"/>
  </svg>
  تصنيفات
</button>
    <button class="tab" role="tab" aria-selected="false"
        data-t="tasks"
        onclick="window.location.href='تحديات.html'">
  <svg class="ic" viewBox="0 0 24 24"
       fill="none" stroke="currentColor"
       stroke-width="1.8"
       stroke-linecap="round"
       stroke-linejoin="round"
       aria-hidden="true">
    <path d="M8 12l3 3 5-6"/>
    <circle cx="12" cy="12" r="9"/>
  </svg>
  إنجاز المهام
</button>
    <button class="tab" role="tab" aria-selected="false"
        data-t="info"
        onclick="window.location.href='info.html'">
  <svg class="ic" viewBox="0 0 24 24"
       fill="none" stroke="currentColor"
       stroke-width="1.8"
       stroke-linecap="round"
       stroke-linejoin="round"
       aria-hidden="true">
    <circle cx="12" cy="12" r="9"/>
    <path d="M12 11v5"/>
    <circle cx="12" cy="8" r="1" fill="currentColor" stroke="none"/>
  </svg>
  من نحن
</button>
    <button class="tab" role="tab" aria-selected="false"
        data-t="about"
        onclick="window.location.href='about.html'">
  <svg class="ic" viewBox="0 0 24 24"
       fill="none" stroke="currentColor"
       stroke-width="1.8"
       stroke-linecap="round"
       stroke-linejoin="round"
       aria-hidden="true">
    <circle cx="12" cy="12" r="9"/>
    <path d="M12 11v5"/>
    <circle cx="12" cy="8" r="1" fill="currentColor" stroke="none"/>
  </svg>
  من نحن
</button>
  </div>
</nav>

<main>
  <section class="panel" id="home">
    <div class="hero">
      <div class="slot" id="img-right"><!-- صورة الولد: <img src="boy.png" alt=""> --></div>
      <div class="slogan"><h1>معًا نحو حياة أكثر صحة وسعادة</h1></div>
      <div   class="slot" id="img-left"><!-- صورة البنت: <img src="girl.png" alt=""> --></div>
    </div>
  </section>
  <section  class="panel" id="mom" hidden><div class="card"><h2>صفحة الأم</h2><p>محتوى صفحة الأم هنا.</p></div></section>
  <section class="panel" id="calc" hidden><div class="card"><h2>حاسبة</h2><p>محتوى الحاسبة هنا.</p></div></section>
  <section class="panel" id="stories" hidden><div class="card"><h2>قصص</h2><p>محتوى القصص هنا.</p></div></section>
  <section class="panel" id="cats" hidden><div class="card"><h2>تصنيفات</h2><p>محتوى التصنيفات هنا.</p></div></section>
  <section class="panel" id="tasks" hidden><div class="card"><h2>إنجاز المهام</h2><p>محتوى إنجاز المهام هنا.</p></div></section>
  <section class="panel" id="about" hidden><div class="card"><h2>من نحن</h2><p>محتوى من نحن هنا.</p></div></section>
  <section class="panel" id="faq" hidden><div class="card"><h2>الأسئلة الشائعة</h2><p>محتوى الأسئلة الشائعة هنا.</p></div></section>
</main>

<script>
const tabs=[...document.querySelectorAll('.tab')];
tabs.forEach(b=>b.addEventListener('click',()=>{
  tabs.forEach(t=>t.setAttribute('aria-selected',t===b));
  document.querySelectorAll('.panel').forEach(p=>p.hidden=p.id!==b.dataset.t);
  b.scrollIntoView({inline:'center',block:'nearest',behavior:'smooth'});
}));
</script>
</body>
</html>

