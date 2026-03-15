<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Data Types Lesson</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bbu-blue: #1a237e;
            --code-bg: #1a237e;
            --accent-red: #e60000;
            --light-pink: #ffcdd2;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Kantumruy Pro', sans-serif;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            padding: 20px;
            min-height: 100vh;
        }

        /* ប្រអប់កាតធំ */
        .main-card {
            width: 1000px;
            background-color: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
            border: 1px solid #ddd;
        }

        /* Header ពណ៌ខៀវ */
        header {
            background-color: var(--bbu-blue);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-box {
            display: flex;
            align-items: center;
        }

        .logo-box img {
            width: 55px;
            margin-right: 15px;
        }

        .uni-name .en { font-weight: bold; font-size: 18px; display: block; }
        .uni-name .kh { font-size: 14px; display: block; }

        .home-btn {
            background-color: var(--accent-red);
            color: white;
            text-decoration: none;
            padding: 8px 40px;
            border-radius: 12px;
            font-family: 'Dancing Script', cursive;
            font-size: 24px;
            font-weight: bold;
            box-shadow: 0 4px 0px #b30000;
        }

        /* តួខ្លួនមេរៀន */
        .content-wrapper {
            display: flex;
            padding: 40px 50px;
            position: relative;
            min-height: 650px;
        }

        /* ខ្សែបន្ទាត់ក្រហមស្តើងនៅកណ្តាល */
        .content-wrapper::after {
            content: "";
            position: absolute;
            left: 50%;
            top: 40px;
            bottom: 40px;
            width: 1px;
            background-color: var(--light-pink);
        }

        .column {
            width: 50%;
            padding: 0 20px;
        }

        .main-title {
            color: var(--accent-red);
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .how-to-use {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .how-to-use span {
            color: var(--accent-red);
        }

        /* រចនាប័ទ្មចំណុចនីមួយៗ */
        .item-group {
            margin-bottom: 22px;
        }

        .label {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #222;
        }

        /* ប្រអប់កូដរាងមូល */
        .code-pill {
            background-color: var(--code-bg);
            color: white;
            display: inline-block;
            padding: 10px 30px;
            border-radius: 50px;
            font-family: 'Consolas', monospace;
            font-size: 22px;
            font-weight: bold;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* ប្រអប់កូដសម្រាប់ Object (រាងបួនជ្រុងមូល) */
        .code-block {
            background-color: var(--code-bg);
            color: white;
            padding: 20px;
            border-radius: 25px;
            font-family: 'Consolas', monospace;
            font-size: 16px;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        /* ប៊ូតុង Next នៅខាងក្រោមស្តាំ */
        .next-btn {
            position: absolute;
            bottom: 25px;
            right: 40px;
            background-color: var(--accent-red);
            color: white;
            text-decoration: none;
            padding: 6px 35px;
            border-radius: 25px;
            font-family: 'Dancing Script', cursive;
            font-size: 22px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }

        .next-btn::after {
            content: " →";
            font-size: 22px;
            margin-left: 5px;
        }

    </style>
</head>
<body>

    <div class="main-card">
        <header>
            <div class="logo-box">
                <img src="RbgBBU.png" alt="BBU Logo">
                <div class="uni-name">
                    <span class="en">Build Bright University</span>
                    <span class="kh">សាកលវិទ្យាល័យបៀលប្រាយ</span>
                </div>
            </div>
            <a href="index.php" class="home-btn">Home</a>
        </header>

        <div class="content-wrapper">
            <div class="column">
                <h1 class="main-title">About: Data Types</h1>
                <h2 class="how-to-use">របៀបប្រើប្រាស់ <span>Data Types</span></h2>

                <div class="item-group">
                    <p class="label">1. Integer (ចំនួនគត់)</p>
                    <div class="code-pill">$age = 25;</div>
                </div>

                <div class="item-group">
                    <p class="label">2. Float / Double (លេខទសភាគ)</p>
                    <div class="code-pill">$price = 12.5;</div>
                </div>

                <div class="item-group">
                    <p class="label">3. String (អក្សរ)</p>
                    <div class="code-pill">$name = "Sokha";</div>
                </div>

                <div class="item-group">
                    <p class="label">4. Boolean (true/false)</p>
                    <div class="code-pill">$isLogin = true;</div>
                </div>
            </div>

            <div class="column">
                <div class="item-group" style="margin-top: 15px;">
                    <p class="label">5. Array (អារេ)</p>
                    <div class="code-pill" style="width: 100%;">$colors = array("Red", "Green", "Blue");</div>
                </div>

                <div class="item-group">
                    <p class="label">6. Object (វត្ថុ) </p>
                    <div class="code-block">
                        class Car {<br>
                        &nbsp;&nbsp;public $color;<br>
                        }<br><br>
                        $myCar = new Car();<br>
                        $myCar->color = "Red";<br>
                        echo "myCar: " . $myCar->color;
                    </div>
                </div>

                <div class="item-group">
                    <p class="label">7. NULL (អថេរដែលគ្មានតម្លៃ)</p>
                    <div class="code-pill">$data = null;</div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

