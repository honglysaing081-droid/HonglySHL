<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BBU - Student Portfolio</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bbu-blue: #1a237e;
            --accent-red: #d50000;
            --sky-blue: #03a9f4;
            --text-font: 'Kantumruy Pro', sans-serif;
            --code-font: 'Inconsolata', monospace;
            --script-font: 'Dancing Script', cursive;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Kantumruy Pro', sans-serif;
        }

        body {
            background-color: #f0f2f5; /* ពណ៌ផ្ទៃខាងក្រោយក្រៅកាត */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        /* ប្រអប់កាតធំ (Main Container) */
        .portfolio-card {
            width: 100%;
            max-width: 1050px;
            background-color: white;
            border-radius: 50px; /* ជ្រុងមូលខ្លាំងតាមរូបភាព */
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.15); /* ស្រមោលជុំវិញកាត */
            border: 1px solid #ddd;
        }

        /* Header ផ្នែកខាងលើ */
        header {
            background-color: var(--bbu-blue);
            color: white;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom-left-radius: 45px;
            border-bottom-right-radius: 45px;
        }

        .logo-box {
            display: flex;
            align-items: center;
        }

        .logo-box img {
            width: 60px;
            margin-right: 15px;
        }

        .uni-text .en { font-weight: bold; font-size: 20px; display: block; }
        .uni-text .kh { font-size: 15px; display: block; }

        .welcome-box { text-align: right; }
        .welcome-box .top { font-family: 'Dancing Script', cursive; font-size: 30px; line-height: 1; }
        .welcome-box .bottom { color: #ff1744; font-weight: 900; font-size: 24px; margin-top: 5px; }

        /* តួខ្លួនកណ្តាល (Main Content) */
        .main-body {
            display: flex;
            padding: 60px 80px;
            justify-content: space-between;
            align-items: center;
        }

        .info-side { width: 50%; }
        
        .hi-text { font-size: 34px; font-weight: 800; margin-bottom: 20px; color: #333; }

        .name-tag {
            background-color: var(--bbu-blue);
            color: white;
            display: inline-block;
            padding: 12px 45px;
            border-radius: 20px;
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(26, 35, 126, 0.3);
        }

        .status-text { font-size: 22px; margin-bottom: 20px; }
        .status-text span { font-family: 'Dancing Script', cursive; font-weight: bold; font-size: 26px; }

        .major-text { font-size: 24px; font-weight: bold; margin-bottom: 40px; color: #333; }

        /* ប្រអប់ Skill Icons */
        .skills-container {
            background-color: #cc0000;
            padding: 15px 30px;
            border-radius: 25px;
            display: flex;
            gap: 25px;
            align-items: center;
            width: fit-content;
        }

        .skills-container img { height: 50px; }
        
        .php-oval {
            background-color: #777bb3;
            padding: 5px 15px;
            border-radius: 50px;
            border: 2px solid white;
            display: flex;
            align-items: center;
        }
        .php-oval img { height: 40px; }

        /* ផ្នែករូបភាព Profile */
        .image-side { width: 40%; text-align: right; }

        .img-frame {
            display: inline-block;
            border: 6px solid var(--sky-blue);
            border-radius: 35px;
            overflow: hidden;
            width: 340px;
            height: 480px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .img-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ជើងទំព័រ (Footer) */
        footer {
            background-color: var(--bbu-blue);
            padding: 40px 30px 25px;
            position: relative;
        }

        .hw-label {
            position: absolute;
            top: -20px;
            left: 30px;
            background-color: var(--bbu-blue);
            color: white;
            padding: 6px 20px;
            border: 2px solid white;
            border-radius: 10px;
            font-weight: bold;
            font-size: 14px;
        }

        .btn-group {
            display: flex;
            justify-content: space-around;
            gap: 15px;
        }

        .nav-btn {
            background-color: white;
            color: var(--accent-red);
            text-decoration: none;
            flex: 1;
            text-align: center;
            padding: 12px 0;
            border-radius: 25px;
            font-weight: bold;
            font-size: 18px;
            transition: 0.3s ease;
        }

        .nav-btn:hover {
            transform: translateY(-5px);
            background-color: #f0f0f0;
        }

    </style>
</head>
<body>

    <div class="portfolio-card">
        <header>
            <div class="logo-box">
                <img src="RbgBBU.png" alt="BBU Logo">
                <div class="uni-text">
                    <span class="en">Build Bright University</span>
                    <span class="kh">សាកលវិទ្យាល័យបៀលប្រាយ</span>
                </div>
            </div>
            <div class="welcome-box">
                <p class="top">Welcome To My</p>
                <p class="bottom">Web Application Development</p>
            </div>
        </header>

        <main class="main-body">
            <div class="info-side">
                <h1 class="hi-text">Hii! My name is</h1>
                <div class="name-tag">Saing Hongly</div>
                
                <p class="status-text">I am a <span>Student Information</span></p>
                <h2 class="major-text">Major: Infomation Teachnology</h2>

                <div class="skills-container">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/61/HTML5_logo_and_wordmark.svg" alt="HTML">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d5/CSS3_logo_and_wordmark.svg" alt="CSS">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6a/JavaScript-logo.png" alt="JS">
                    <div class="php-oval">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/27/PHP-logo.svg" alt="PHP">
                    </div>
                </div>
            </div>

            <div class="image-side">
                <div class="img-frame">
                    <img src="me.jpg" alt="Profile Photo">
                </div>
            </div>
        </main>

        <footer>
            <div class="hw-label">My Homework</div>
            <div class="btn-group">
                <a href="Viriable.php" class="nav-btn">Variable</a>
                <a href="datatyes.php" class="nav-btn">Data Type</a>
                <a href="If.php" class="nav-btn">Elictricity Bill</a>
                <a href="PhoneNumber.php" class="nav-btn">Phone Number</a>
                <a href="Student.php" class="nav-btn">Student</a>
                <a href="#" class="nav-btn">Variable</a>
            </div>
        </footer>
    </div>

</body>
</html>








