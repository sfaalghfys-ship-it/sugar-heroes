<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>بطل السكر</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+Bhaijaan+2:wght@600;800&family=Tajawal:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{
    --blue-deep:#1E88E5; --paper:#FAF9FF; --ink:#221D3B;
  }
  *{box-sizing:border-box;}
  html,body{height:100%; margin:0;}
  body{
    background:var(--paper); color:var(--ink); font-family:'Tajawal',sans-serif;
    display:flex; align-items:center; justify-content:center;
    overflow:hidden;
  }

  .splash{
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    opacity:0; transform:scale(0.85);
    animation:appear 0.9s cubic-bezier(.22,1,.36,1) forwards;
  }
  @keyframes appear{
    to{opacity:1; transform:scale(1);}
  }

  .logo{
    width:180px; height:auto; display:block;
    animation:pulse 1.8s ease-in-out infinite 0.9s;
  }
  @keyframes pulse{
    0%,100%{transform:scale(1);}
    50%{transform:scale(1.04);}
  }

  .tagline{
    margin-top:18px; font-size:0.95rem; opacity:0; color:var(--blue-deep); font-weight:700;
    animation:fadeIn 0.6s ease forwards 0.6s;
  }
  @keyframes fadeIn{ to{opacity:0.85;} }

  .loader{
    margin-top:28px; width:120px; height:4px; border-radius:999px;
    background:rgba(30,136,229,0.15); overflow:hidden; opacity:0;
    animation:fadeIn 0.4s ease forwards 0.9s;
  }
  .loader-bar{
    height:100%; width:0%; border-radius:999px; background:var(--blue-deep);
    animation:load 1.4s ease forwards 1s;
  }
  @keyframes load{ to{width:100%;} }

  @media (prefers-reduced-motion: reduce){
    .splash, .logo, .tagline, .loader, .loader-bar{animation:none; opacity:1; transform:none; width:100%;}
  }
 
  header .brand{display:flex; align-items:center; gap:12px;}
  header .logo{height:60px; width:auto; display:block;}
  header .brand-name{font-family:'Baloo Bhaijaan 2',sans-serif; font-weight:700; font-size:1.1rem; color:var(--ink);}
  header .badge{
    font-size:0.8rem; font-weight:700; color:var(--blue-deep); background:var(--blue-light);
    padding:7px 16px; border-radius:999px; letter-spacing:0.2px;
  }
</style>

</head>

<body>

  <div class="splash">

    <img class="logo" src="شفافية.png" >

    <p class="tagline">منصّة تعليمية تفاعلية لأبطال السكر الصغار</p>

    <div class="loader"><div class="loader-bar"></div></div>
  </div>


  <script>

    // بعد ما تخلص الحركة، ننتقل تلقائيًا لصفحة تسجيل الدخول

    setTimeout(function(){
      window.location.href = 'login1.php';
    }, 2400);

  
  </script>

</body>

</html>