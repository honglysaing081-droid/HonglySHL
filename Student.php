<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BBU Student Result System</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&display=swap');
        
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            padding-top: 50px;
            margin: 0;
        }

        .main-container {
            width: 850px;
            background: #fff;
            border: 1px solid #ccc;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        /* Header */
        .header {
            background-color: #1a237e;
            color: white;
            padding: 10px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-box {
            display: flex;
            align-items: center;
        }

        .logo-img {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
            margin-right: 15px;
            object-fit: cover;
        }

        .home-btn {
            background-color: #e91e63;
            color: white;
            padding: 8px 30px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            font-style: italic;
        }

        /* Form Content */
        .content {
            display: flex;
            padding: 40px;
            position: relative;
        }

        .vertical-line {
            width: 2px;
            background-color: #ff5252;
            margin: 0 35px;
        }

        .left, .right { flex: 1; }

        h2 { color: #d32f2f; font-size: 1.25rem; margin-bottom: 30px; }

        .form-group { margin-bottom: 20px; }

        label { display: block; font-weight: bold; margin-bottom: 8px; color: #333; }

        input {
            width: 100%;
            padding: 12px 25px;
            border: 2px solid #1a237e;
            border-radius: 30px;
            box-sizing: border-box;
            outline: none;
            font-size: 1rem;
        }

        input:disabled { background-color: #eee; border-color: #bbb; cursor: not-allowed; }

        /* Results */
        .result-footer {
            padding: 0 40px 40px;
            display: flex;
            align-items: center;
        }

        .res-title { color: #d32f2f; font-weight: bold; font-size: 1.5rem; margin-right: 20px; }

        .res-output {
            flex-grow: 1;
            padding: 15px;
            border: 2px solid #1a237e;
            border-radius: 35px;
            text-align: center;
            font-weight: bold;
            color: #1a237e;
            background: #f9f9f9;
            min-height: 25px;
        }

        .btn-submit {
            display: block;
            margin: 0 auto 20px;
            background: #1a237e;
            color: white;
            border: none;
            padding: 12px 60px;
            border-radius: 25px;
            cursor: pointer;
            font-family: 'Kantumruy Pro';
            font-size: 1rem;
        }
    </style>
</head>
<body>

<?php
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $absent = (int)($_POST['absent'] ?? 0);
    $midterm = (float)($_POST['midterm'] ?? 0);
    $final = (float)($_POST['final'] ?? 0);
    $total = $midterm + $final;

    if ($absent >= 16) {
        $message = "គ្មានសិទ្ធិប្រឡង ត្រូវរៀនសង";
    } elseif ($absent >= 11 && $absent <= 15) {
        $message = "គ្មានសិទ្ធិប្រឡង ត្រូវប្រឡងសង";
    } else {
        if ($midterm < 20) {
            $message = "ត្រូវរៀនសងឡើងវិញលើមុខវិជ្ជានេះ";
        } elseif ($midterm >= 20 && $total < 60) {
            $message = "ត្រូវប្រឡងសងលើមុខវិជ្ជានេះ";
        } else {
            $message = "និស្សិត $name: ប្រឡងជាប់ (ពិន្ទុសរុប: $total)";
        }
    }
}
?>

<div class="main-container">
    <div class="header">
        <div class="logo-box">
            <img src="RbgBBU.png" alt="Logo" class="logo-img">
            <div>
                <div style="font-weight:bold; font-size:16px;">Build Bright University</div>
                <div style="font-size:12px;">សាកលវិទ្យាល័យបៀលប្រាយ</div>
            </div>
        </div>
        <a href="index.php" class="home-btn">Home</a>
    </div>

    <form method="POST">
        <div class="content">
            <div class="left">
                <h2>លទ្ធផលប្រចាំឆមាសសម្រាប់និស្សិត</h2>
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="name" oninput="this.value = this.value.replace(/[0-9]/g, '')" required>
                </div>
                <div class="form-group">
                    <label>Room</label>
                    <input type="text" name="room" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                </div>
                <div class="form-group">
                    <label>ID</label>
                    <input type="text" name="id" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                </div>
            </div>

            <div class="vertical-line"></div>

            <div class="right" style="padding-top: 50px;">
                <div class="form-group">
                    <label>Attendance</label>
                    <input type="number" name="attendance" id="att" oninput="limitValue(this, 30)" required>
                </div>
                <div class="form-group">
                    <label>Absent</label>
                    <input type="number" name="absent" id="abs" oninput="limitValue(this, 30); handleAbsent(this.value)" required>
                </div>
                <div class="form-group">
                    <label>Mid Term</label>
                    <input type="number" name="midterm" id="mid" oninput="limitValue(this, 60)" required>
                </div>
                <div class="form-group">
                    <label>Final</label>
                    <input type="number" name="final" id="fin" oninput="limitValue(this, 40)" required>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-submit">គណនា</button>

        <div class="result-footer">
            <div class="res-title">Results</div>
            <div class="res-output"><?php echo $message; ?></div>
        </div>
    </form>
</div>

<script>
// មុខងារកំណត់មិនឱ្យបញ្ចូលលេខលើសពីការកំណត់
function limitValue(input, max) {
    if (input.value > max) {
        input.value = max;
    }
    if (input.value < 0) {
        input.value = 0;
    }
}

// មុខងារបិទ Mid Term និង Final បើ Absent >= 11
function handleAbsent(val) {
    let absent = parseInt(val);
    let midInput = document.getElementById('mid');
    let finInput = document.getElementById('fin');

    if (absent >= 11) {
        midInput.disabled = true;
        finInput.disabled = true;
        midInput.value = "";
        finInput.value = "";
    } else {
        midInput.disabled = false;
        finInput.disabled = false;
    }
}
</script>

</body>
</html>