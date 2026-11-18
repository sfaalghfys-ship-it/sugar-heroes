<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>سكر بطل - صفحة الأم</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Arial", sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(
                135deg,
                #eaf8ff,
                #dff3ff,
                #f7fbff
            );

            color: #31536b;
            overflow-x: hidden;
        }


        /* ---------------- الخلفية ---------------- */

        .cloud {
            position: fixed;
            background: rgba(255,255,255,0.65);
            border-radius: 50px;
            filter: blur(1px);
            z-index: -1;
        }

        .cloud1 {
            width: 180px;
            height: 55px;
            top: 90px;
            left: 60px;
        }

        .cloud2 {
            width: 220px;
            height: 65px;
            bottom: 80px;
            right: 30px;
        }


        /* ---------------- الهيدر ---------------- */

        header {
            width: 100%;
            padding: 20px 6%;

            display: flex;
            justify-content: space-between;
            align-items: center;

            background: rgba(255,255,255,0.55);
            backdrop-filter: blur(8px);

            border-bottom: 1px solid rgba(255,255,255,0.7);
        }


        .logo {
            display: flex;
            align-items: center;
            gap: 10px;

            font-size: 22px;
            font-weight: bold;
            color: #287fb5;
        }


        .logo span {
            color: #f28ca0;
        }


        .logout {
            padding: 10px 22px;

            border: 1px solid #6eb7df;
            border-radius: 25px;

            background: white;
            color: #287fb5;

            text-decoration: none;
            font-size: 14px;
        }


        .logout:hover {
            background: #287fb5;
            color: white;
        }


        /* ---------------- المحتوى ---------------- */

        .container {
            width: 90%;
            max-width: 1100px;

            margin: 40px auto;
        }


        .welcome {
            text-align: right;
            margin-bottom: 30px;
        }


        .welcome h1 {
            color: #287fb5;
            font-size: 32px;
            margin-bottom: 8px;
        }


        .welcome p {
            color: #6f8999;
            font-size: 16px;
        }


        /* ---------------- معلومات الطفل ---------------- */

        .child-card {
            background: rgba(255,255,255,0.88);

            border-radius: 25px;

            padding: 25px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            box-shadow: 0 8px 25px rgba(80,150,190,0.12);

            margin-bottom: 25px;
        }


        .child-info h2 {
            color: #287fb5;
            margin-bottom: 8px;
        }


        .child-info p {
            color: #78909c;
        }


        .child-button {
            padding: 11px 22px;

            background: #55aee0;
            color: white;

            border: none;
            border-radius: 20px;

            cursor: pointer;
        }


        .child-button:hover {
            background: #398fc1;
        }


        /* ---------------- الكروت ---------------- */

        .cards {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;
        }


        .card {
            background: rgba(255,255,255,0.9);

            padding: 25px;

            border-radius: 25px;

            text-align: center;

            box-shadow:
                0 8px 25px
                rgba(80,150,190,0.12);

            transition: 0.3s;
        }


        .card:hover {
            transform: translateY(-5px);
        }


        .icon {
            width: 60px;
            height: 60px;

            margin: auto;
            margin-bottom: 15px;

            border-radius: 50%;

            display: flex;
            justify-content: center;
            align-items: center;

            background: #e5f5ff;

            font-size: 28px;
        }


        .card h3 {
            color: #287fb5;

            margin-bottom: 10px;
        }


        .card p {
            color: #78909c;

            font-size: 14px;

            line-height: 1.7;

            margin-bottom: 15px;
        }


        .card a {
            display: inline-block;

            padding: 9px 20px;

            border-radius: 20px;

            background: #f5a5b4;

            color: white;

            text-decoration: none;

            font-size: 14px;
        }


        .card a:hover {
            background: #e7899c;
        }


        /* ---------------- نصيحة ---------------- */

        .tip {
            margin-top: 25px;

            background: #fff7d9;

            border-radius: 25px;

            padding: 22px;

            display: flex;

            align-items: center;

            gap: 15px;

            box-shadow:
                0 8px 20px
                rgba(190,160,70,0.08);
        }


        .tip-icon {
            font-size: 30px;
        }


        .tip h3 {
            color: #b28b27;

            margin-bottom: 5px;
        }


        .tip p {
            color: #7f7250;

            font-size: 14px;
        }


        /* ---------------- الجوال ---------------- */

        @media (max-width: 800px) {

            .cards {
                grid-template-columns: 1fr;
            }

            .child-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .welcome h1 {
                font-size: 26px;
            }

        }

    </style>
</head>


<body>


    <!-- عناصر الخلفية -->

    <div class="cloud cloud1"></div>
    <div class="cloud cloud2"></div>


    <!-- Header -->

    <header>

        <div class="logo">
            🦸‍♀️ Sugar <span>Hero</span>
        </div>


        <a href="login.html" class="logout">
            تسجيل الخروج
        </a>

    </header>



    <!-- المحتوى -->

    <main class="container">


        <!-- الترحيب -->

        <section class="welcome">

            <h1>
                أهلاً بكِ يا أم البطل 💗
            </h1>

            <p>
                تابعي رحلة طفلكِ وكوني دائماً بجانب بطل السكر.
            </p>

        </section>



        <!-- معلومات الطفل -->

        <section class="child-card">

            <div class="child-info">

                <h2>
                    👦 ملف الطفل
                </h2>

                <p>
                    الاسم: محمد
                </p>

                <p>
                    العمر: 9 سنوات
                </p>

            </div>


            <button class="child-button">
                عرض الملف
            </button>

        </section>



        <!-- الخدمات -->

        <section class="cards">


            <!-- متابعة السكر -->

            <div class="card">

                <div class="icon">
                    🩸
                </div>

                <h3>
                    متابعة السكر
                </h3>

                <p>
                    سجلي وتابعي قراءات مستوى السكر لدى طفلك.
                </p>

                <a href="#">
                    متابعة الآن
                </a>

            </div>



            <!-- الأنشطة -->

            <div class="card">

                <div class="icon">
                    🎮
                </div>

                <h3>
                    الأنشطة التعليمية
                </h3>

                <p>
                    أنشطة ممتعة تساعد طفلك على فهم السكري بطريقة سهلة.
                </p>

                <a href="#">
                    استكشاف
                </a>

            </div>



            <!-- النصائح -->

            <div class="card">

                <div class="icon">
                    💡
                </div>

                <h3>
                    نصائح للأم
                </h3>

                <p>
                    معلومات ونصائح تساعدك في دعم طفلك والعناية به.
                </p>

                <a href="#">
                    اكتشفي المزيد
                </a>

            </div>


        </section>



        <!-- نصيحة -->

        <section class="tip">

            <div class="tip-icon">
                ⭐
            </div>

            <div>

                <h3>
                    نصيحة اليوم
                </h3>

                <p>
                    شجعي طفلك دائماً واحتفلي بإنجازاته الصغيرة،
                    فكل خطوة تجعله بطلاً أقوى.
                </p>

            </div>

        </section>


    </main>


</body>

</html>