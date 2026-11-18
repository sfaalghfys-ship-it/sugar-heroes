<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>أبطال السكر</title>

<style>

*{
    box-sizing:border-box;
    margin:0;
    padding:0;
}

body{
    font-family:Tahoma, Arial, sans-serif;

    background-image:url("خلفية بدون ورده.jpeg");
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;

    min-height:100vh;
    color:#175b9e;
}

/* الحاوية */

.container{
    width:92%;
    max-width:950px;
    margin:auto;
    padding:45px 0 80px;
}


/* زر الرئيسية */

.home-btn{
    position:fixed;
    top:25px;
    right:30px;

    background:white;
    color:#238ee0;

    text-decoration:none;
    font-weight:bold;

    padding:12px 20px;

    border-radius:25px;

    box-shadow:0 5px 15px rgba(0,0,0,.10);

    z-index:100;
}

.home-btn:hover{
    background:#e8f6ff;
}


/* =====================
   التبويبات
===================== */

.tabs{
    display:flex;

    max-width:720px;

    margin:0 auto 25px;

    padding:6px;

    background:rgba(255,255,255,.94);

    border-radius:25px;

    box-shadow:0 8px 25px rgba(54,123,180,.15);
}

.tab-btn{
    flex:1;

    border:none;
    background:transparent;

    padding:15px 8px;

    border-radius:19px;

    font-family:inherit;

    font-size:17px;
    font-weight:bold;

    color:#58728f;

    cursor:pointer;

    transition:.3s;
}

.tab-btn:hover{
    background:#edf7ff;
}

.tab-btn.active{
    background:#d9edff;
    color:#1267ae;
}


/* =====================
   المحتوى
===================== */

.tab-content{
    display:none;
}

.tab-content.active{
    display:block;
    animation:fade .3s ease;
}

@keyframes fade{

    from{
        opacity:0;
        transform:translateY(5px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }
}


/* البطاقة */

.card{
    background:rgba(255,255,255,.94);

    padding:32px;

    border-radius:30px;

    box-shadow:0 12px 35px rgba(51,112,170,.15);
}

.title{
    text-align:center;
    font-size:35px;
    color:#1768ad;
    margin-bottom:7px;
}

.subtitle{
    text-align:center;
    color:#7187a2;
    margin-bottom:28px;
}


/* =====================
   الأسئلة
===================== */

.faq-item{
    background:white;

    border:1px solid #dfedf9;

    border-radius:17px;

    margin-bottom:11px;

    overflow:hidden;

    box-shadow:0 3px 10px rgba(51,100,150,.06);
}

.faq-question{
    width:100%;

    border:none;
    background:transparent;

    padding:15px 17px;

    display:flex;
    align-items:center;
    gap:12px;

    text-align:right;

    font-family:inherit;
    font-size:16px;
    font-weight:bold;

    color:#175b9e;

    cursor:pointer;
}

.icon{
    width:42px;
    height:42px;

    min-width:42px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;

    font-size:20px;
}

.yellow{background:#fff2cb;}
.pink{background:#ffe1eb;}
.blue{background:#def3ff;}
.purple{background:#eee3ff;}
.green{background:#dcf7ee;}

.arrow{
    margin-right:auto;

    width:32px;
    height:32px;

    min-width:32px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;

    background:#ddecff;

    transition:.3s;
}


/* الإجابات */

.faq-answer{
    max-height:0;
    overflow:hidden;

    transition:max-height .35s ease;

    color:#607792;
    line-height:1.9;
}

.faq-answer p{
    margin:0 17px 15px;

    padding:14px 17px;

    background:#f1f8ff;

    border-radius:12px;
}

.faq-item.open .faq-answer{
    max-height:250px;
}

.faq-item.open .arrow{
    transform:rotate(180deg);
}


/* =====================
   من نحن
===================== */

.about{
    max-width:720px;

    margin:auto;

    text-align:center;

    line-height:2;

    color:#55708e;
}

.about-heart{
    width:85px;
    height:85px;

    margin:5px auto 20px;

    display:flex;
    align-items:center;
    justify-content:center;

    background:#ffe4ed;

    border-radius:50%;

    font-size:40px;
}

.about p{
    background:#f6fbff;

    padding:18px;

    border-radius:17px;

    margin-bottom:14px;
}


/* =====================
   التواصل
===================== */

.contact{
    max-width:620px;
    margin:auto;
}

.contact-item{
    display:flex;
    align-items:center;
    gap:16px;

    background:white;

    padding:18px;

    margin-bottom:15px;

    border-radius:18px;

    border:1px solid #e1edf8;

    box-shadow:0 4px 12px rgba(50,100,150,.07);
}

.contact-icon{
    width:52px;
    height:52px;

    min-width:52px;

    display:flex;
    align-items:center;
    justify-content:center;

    border-radius:50%;

    background:#ffe3ec;

    font-size:24px;
}

.contact h3{
    font-size:16px;
    color:#175b9e;
}

.contact a{
    color:#2889df;
    text-decoration:none;

    direction:ltr;
    display:inline-block;
}


/* =====================
   الجوال
===================== */

@media(max-width:650px){

    .container{
        width:95%;
        padding-top:80px;
    }

    .home-btn{
        top:15px;
        right:15px;
    }

    .tabs{
        padding:4px;
    }

    .tab-btn{
        font-size:13px;
        padding:12px 3px;
    }

    .card{
        padding:22px 11px;
    }

    .title{
        font-size:27px;
    }

    .faq-question{
        font-size:13px;
        padding:11px;
    }

    .icon{
        width:36px;
        height:36px;
        min-width:36px;
    }
}

</style>

</head>


<body>


<!-- زر الرجوع للرئيسية -->

<a href="index.html" class="home-btn">
🏠 الرئيسية
</a>


<div class="container">


<!-- =====================
     التبويبات
===================== -->

<div class="tabs">

<button
class="tab-btn active"
onclick="openTab('faq',this)">
❓ الأسئلة الشائعة
</button>


<button
class="tab-btn"
onclick="openTab('about',this)">
👥 من نحن
</button>


<button
class="tab-btn"
onclick="openTab('contact',this)">
✉️ تواصل معنا
</button>

</div>



<!-- =====================
     الأسئلة الشائعة
===================== -->

<section id="faq" class="tab-content active">

<div class="card">

<h1 class="title">
الأسئلة الشائعة
</h1>

<p class="subtitle">
إجابات لأكثر الأسئلة شيوعًا حول تطبيق أبطال السكر
</p>



<div class="faq-item open">

<button class="faq-question">

<span class="icon yellow">💡</span>

ما هو تطبيق أبطال السكر؟

<span class="arrow">▼</span>

</button>

<div class="faq-answer">

<p>
تطبيق توعوي يساعد الأطفال على اكتساب عادات صحية بطريقة ممتعة وتفاعلية.
</p>

</div>

</div>



<div class="faq-item">

<button class="faq-question">

<span class="icon pink">👥</span>

لمن صُمم تطبيق أبطال السكر؟

<span class="arrow">▼</span>

</button>

<div class="faq-answer">

<p>
للأطفال وأولياء أمورهم بهدف تعزيز العادات الصحية والوقاية من السكري من النوع الثاني.
</p>

</div>

</div>



<div class="faq-item">

<button class="faq-question">

<span class="icon pink">🎁</span>

كيف يعمل نظام النقاط والمكافآت؟

<span class="arrow">▼</span>

</button>

<div class="faq-answer">

<p>
يجمع الطفل نقاطًا عند إكمال التحديات والمهام الصحية اليومية.
</p>

</div>

</div>



<div class="faq-item">

<button class="faq-question">

<span class="icon blue">🏃</span>

ما نوع التحديات الموجودة؟

<span class="arrow">▼</span>

</button>

<div class="faq-answer">

<p>
تحديات مرتبطة بالنشاط البدني، شرب الماء، التغذية الصحية والعادات اليومية.
</p>

</div>

</div>



<div class="faq-item">

<button class="faq-question">

<span class="icon purple">📊</span>

هل يستطيع ولي الأمر متابعة الطفل؟

<span class="arrow">▼</span>

</button>

<div class="faq-answer">

<p>
نعم، يمكنه متابعة تقدم الطفل وإنجازاته وعاداته من خلال حساب ولي الأمر.
</p>

</div>

</div>



<div class="faq-item">

<button class="faq-question">

<span class="icon green">🛡️</span>

هل التطبيق مخصص للأطفال المصابين بالسكري؟

<span class="arrow">▼</span>

</button>

<div class="faq-answer">

<p>
التطبيق يركز بشكل أساسي على التوعية وتعزيز العادات الصحية والوقاية من السكري من النوع الثاني، وليس بديلًا عن المتابعة الطبية.
</p>

</div>

</div>



<div class="faq-item">

<button class="faq-question">

<span class="icon purple">🩺</span>

هل يقدم التطبيق تشخيصًا أو علاجًا طبيًا؟

<span class="arrow">▼</span>

</button>

<div class="faq-answer">

<p>
لا، التطبيق توعوي ولا يقدم تشخيصًا أو علاجًا، ويجب الرجوع للطبيب عند الحاجة.
</p>

</div>

</div>



<div class="faq-item">

<button class="faq-question">

<span class="icon pink">🔒</span>

هل بيانات الطفل محفوظة وآمنة؟

<span class="arrow">▼</span>

</button>

<div class="faq-answer">

<p>
يتم التعامل مع بيانات المستخدم وفق ضوابط الخصوصية والأمان المعتمدة في التطبيق.
</p>

</div>

</div>


</div>

</section>



<!-- =====================
     من نحن
===================== -->

<section id="about" class="tab-content">

<div class="card">

<h1 class="title">
من نحن
</h1>

<p class="subtitle">
تعرفوا أكثر على أبطال السكر 💙
</p>


<div class="about">

<div class="about-heart">
💗
</div>


<p>
أبطال السكر منصة توعوية تفاعلية تهدف إلى تعزيز العادات الصحية لدى الأطفال والمساهمة في الوقاية من السكري من النوع الثاني بأسلوب ممتع ومحفّز.
</p>


<p>
نسعى إلى تحويل العادات اليومية الصحية إلى تجربة مليئة بالتحديات والنقاط والمكافآت، مع تمكين أولياء الأمور من متابعة تقدم أطفالهم ودعمهم نحو نمط حياة أكثر صحة.
</p>

</div>


</div>

</section>



<!-- =====================
     تواصل معنا
===================== -->

<section id="contact" class="tab-content">

<div class="card">

<h1 class="title">
تواصل معنا
</h1>

<p class="subtitle">
يسعدنا تواصلكم معنا 💗
</p>


<div class="contact">


<div class="contact-item">

<div class="contact-icon">
✉️
</div>

<div>

<h3>
البريد الإلكتروني
</h3>

<a href="mailto:sugarheroes.sa@gmail.com">
sugarheroes.sa@gmail.com
</a>

</div>

</div>



<div class="contact-item">

<div class="contact-icon">
📞
</div>

<div>

<h3>
رقم الهاتف
</h3>

<a href="tel:0543872070">
0543872070
</a>

</div>

</div>


</div>

</div>

</section>


</div>



<script>

/* =====================
   التبويبات
===================== */

function openTab(tabName,button){

    document
    .querySelectorAll(".tab-content")
    .forEach(function(content){

        content.classList.remove("active");

    });


    document
    .querySelectorAll(".tab-btn")
    .forEach(function(btn){

        btn.classList.remove("active");

    });


    document
    .getElementById(tabName)
    .classList.add("active");


    button.classList.add("active");

}



/* =====================
   الأسئلة
===================== */

const faqItems =
document.querySelectorAll(".faq-item");


faqItems.forEach(function(item){

    const question =
    item.querySelector(".faq-question");


    question.addEventListener("click",function(){


        const isOpen =
        item.classList.contains("open");


        /* إغلاق الباقي */

        faqItems.forEach(function(other){

            other.classList.remove("open");

        });


        /* فتح السؤال المختار */

        if(!isOpen){

            item.classList.add("open");

        }

    });

});

</script>


</body>

</html>