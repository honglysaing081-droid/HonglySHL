<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ក្បួនទស្សន៍ទាយលេខទូរស័ព្ទ - BBU</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        /* Header រចនាដូច Screenshot */
        .header {
            background-color: #1a237e; /* Blue Color */
            color: white;
            padding: 10px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logo-container img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }
        .bbu-text {
            font-weight: bold;
            font-size: 16px;
            line-height: 1.2;
        }
        .bbu-text small {
            font-size: 12px;
            font-weight: normal;
        }
        .home-btn {
            background-color: #d50000; /* Red Color */
            color: white;
            text-decoration: none;
            padding: 8px 35px;
            border-radius: 8px;
            font-size: 18px;
            font-style: italic;
            font-weight: bold;
        }

        /* ផ្នែកកណ្តាល (Body) */
        .main-container {
            max-width: 800px;
            margin: 30px auto;
            text-align: center;
            padding: 20px;
        }
        .page-title {
            color: #d50000;
            font-size: 26px;
            font-weight: bold;
            text-align: left;
            margin-bottom: 40px;
        }
        .input-label {
            font-size: 20px;
            font-weight: bold;
            color: #000;
            margin-bottom: 15px;
            display: block;
        }
        
        /* ប្រអប់បញ្ចូលលេខទូរស័ព្ទ */
        .phone-input {
            width: 60%;
            padding: 12px 20px;
            border: 2px solid #1a237e;
            border-radius: 30px;
            font-size: 18px;
            text-align: center;
            outline: none;
            font-family: 'Kantumruy Pro', sans-serif;
        }
        .btn-predict {
            background-color: #1a237e;
            color: white;
            border: none;
            padding: 10px 40px;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            font-family: 'Kantumruy Pro', sans-serif;
        }

        /* ផ្នែកលទ្ធផល */
        .result-wrapper {
            margin-top: 40px;
        }
        .result-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .result-label {
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }
        .box-blue {
            background-color: #1a237e;
            color: white;
            padding: 12px 30px;
            border-radius: 15px;
            font-size: 18px;
            min-width: 120px;
            min-height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .meaning-box {
            border: 2px solid #1a237e;
            border-radius: 30px;
            width: 70%;
            margin: 15px auto;
            padding: 15px 20px;
            min-height: 30px;
            font-size: 18px;
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

<?php
$luckyNumber = "";
$status = "";
$meaning = "";
$phone_input = "";

if (isset($_POST['predict'])) {
    $phone_input = $_POST['phone_number'];
    
    // សម្អាតយកតែលេខសុទ្ធ
    $phone = preg_replace('/[^0-9]/', '', $phone_input);
    
    // ទាមទារឱ្យមានលេខ ១០ ខ្ទង់គត់
    if (strlen($phone) == 10) {
        // ក្បួនគណនាតាម PDF [cite: 3, 4, 6]
        $lastSix = substr($phone, -6);
        $division = $lastSix / 80;
        $decimalPart = $division - floor($division);
        $luckyNumber = round($decimalPart * 80);
        
        if ($luckyNumber == 0) $luckyNumber = 80; // [cite: 7]

        // ឈុតទិន្នន័យពី PDF [cite: 12-93]
        $meanings = [
            1 => ["ល្អណាស់", "រីកចំរើនល្អអាចទទួលបានជ័យជំនះ"],
                2 => ["ធម្មតា", "មានលាភមានបង់មិនទទួលផលអ្វីទេ"],
                3 => ["ល្អណាស់", "មានភាពរីកចំរើនអ្វីៗអាចសំរេចបានដូចបំណង"],
                4 => ["អាក្រក់", "ផ្លូវអនាគតមានឧបសគ្គច្រើនលំបាកវេទនា"],
                5 => ["ល្អណាស់", "រកស៊ីមានបានទទួលបានទាំងកិត្តិយសទាំងផលប្រយោជន៍"],
                6 => ["ល្អណាស់", "មានសំណាងច្រើនអាចទទួលបានគុណសម្បត្តិធំ"],
                7 => ["ល្អ", "មានចិត្តអត់ធ្មត់ពិតជាអាចទទួលបានជោគជ័យដ៏ធំ"],
                8 => ["ល្អ", "អាចមានឳកាសទទួលបានជោគជ័យ"],
                9 => ["អាក្រក់", "ឯកកោរ គ្មានអ្នកជួយពិបាកទទួលទ្រព្យមកវិញ"],
                10 => ["អាក្រក់", "ខាតបង់ទឹកចិត្តនិងកម្លាំងទទេ ខិតខំដោយឥតបានផល"],
                11 => ["ល្អ", "មានលំនឹងល្អអ្នកដទៃស្ងើចសរសើរ"],
                12 => ["អាក្រក់", "ទន់ខ្សោយធ្វើអ្វីក៏មិនបានសំរេចដែរ"],
                13 => ["ល្អណាស់", "មានសំណាង់ល្អក្តីសង្ឃឹមច្រើន"],
                14 => ["ធម្មតា", "ជ័យជំនះ ឬបរាជ័យពឹងផ្អែកលើការតាំងចិត្តរបស់ខ្លួន"],
                15 => ["ល្អ", "ជ័យជំនះច្រើនមានការរីកចំរើន"],
                16 => ["ល្អណាស់", "អាចសំរេចកិច្ចការធំបានទទួលទាំងកិត្តិយសទាំងផលប្រយោជន៍"],
                17 => ["ល្អ", "មានអ្នកធំជួយអាចទទួលបានជោគជ័យ"],
                18 => ["ល្អ", "មានភាពរីកចចម្រើននឹងបានសំរេចដូចបំណង"],
                19 => ["អាក្រក់", "មានទំនាស់ច្រើនមានឧបសគ្គគ្រប់ជំពូក"],
                20 => ["អាក្រក់", "ឧបសគ្គច្រើនឈឺច្រើនពិបាកចិត្តច្រើន"],
                21 => ["ល្អ", "ធ្វើការល្អិតល្អន់មានប្រាជ្ញា"],
                22 => ["អាក្រក់ណាស់", "ខាតបង់លាភធ្វើអ្វីក៏មិនបានសំរេចដូចបំណងដែរ"],
                23 => ["ល្អណាស់", "កិត្តិយសល្អសំរេចកិច្ចការធំបាន"],
                24 => ["ល្អ", "ពឹងផ្អែកលើសមត្តភាពផ្ទាល់ខ្លួនអាចសម្រេចកិច្ចការបាន"],
                25 => ["ល្អណាស់", "មានសំណាងល្អមានគេជួយ"],
                26 => ["អាក្រក់ណាស់", "មានឧបសគ្គច្រើន"],
                27 => ["ល្អ", "អាចមានលាភសំណាងនិងជ័យជំនះ"],
                28 => ["ល្អណាស់", "រាសីឡើងខ្ពស់រកស៊ីមានបាន"],
                29 => ["អាក្រក់", "សំណាងល្អនិងអាក្រក់ កើតមានឡើងព្រមគ្នា"],
                30 => ["ល្អណាស់", "ទទួលបាននូវលាភសំណាងនិងកិត្តិយស"],
                31 => ["ល្អណាស់", "មានសំណាងអាចទទួលជោគជ័យ"],
                32 => ["ល្អ", "មានប្រាជ្ញាឈ្លាសវៃមានភាពរីកចម្រើនច្រើន"],
                33 => ["អាក្រក់ណាស់", "ជួបឧបសគ្គមិនចេះអស់ពិបាកនឹងទទួលបានជោគជ័យ"],
                34 => ["ធម្មតា", "ត្រូវមានលំនឹងចិត្តកុំលោភលន់"],
                35 => ["អាក្រក់", "ឧបសគ្គច្រើនតែជួបភាពលំបាក និងក្រខ្សត់"],
                36 => ["ល្អ", "ឧបសគ្គអាចក្លាយជាសំណាងធ្វើអ្វីៗអាចបានដូចបំណង"],
                37 => ["ធម្មតា", "អាចទទួលបាននូវកិត្តិយសតែពិបាកទទួលនូវលាភសំណាង"],
                38 => ["ល្អណាស់", "អនាគតភ្លឺស្វាងត្រចះត្រចង់"],
                39 => ["ធម្មតា", "មានសំណាងឬឧបសគ្គមានមិនទៀង"],
                40 => ["ល្អណាស់", "មានសំណាងល្អអនាគតល្អហើយភ្លឺស្វាង ត្រចះត្រចង់"],
                41 => ["អាក្រក់", "ការរកស៊ីត្រូវខាតបង់"],
                42 => ["ល្អ", "បើមានចិត្តអត់ធ្មត់សំណាងអាក្រក់ អាចក្លាយជាមានលាភ"],
                43 => ["អាក្រក់", "រឿងអ្វីៗពិបាកសម្រេចដូចបំណងប្រាថ្នា"],
                44 => ["ល្អ", "មានសំណាងមានភាពរីកចម្រើន"],
                45 => ["ល្អណាស់", "ជួបឧបសគ្គ មិនចេះអស់"],
                46 => ["ល្អណាស់", "មានគេតាមជួយថែរក្សា អាចប្រកបមុខជំនួញបាន"],
                47 => ["ល្អណាស់", "មានទាំងកិត្តិយសមានទាំងទ្រព្យសម្បត្តិ"],
                48 => ["ធម្មតា", "មានឧបសគ្គហើយក៏មានសំណាងដែរ"],
                49 => ["ធម្មតា", "មានឧបសគ្គហើយក៏មានសំណាងដែរ"],
                50 => ["ធម្មតា", "លាភសំណាងនិងឧបសគ្គគឺមកមិនទៀង"],
                51 => ["ល្អ", "ខិតខំនិងទទួលបានជោគជ័យ"],
                52 => ["អាក្រក់", "ពេលបានលាភសំណាងនិងមានឧបសគ្គតាមមកពីក្រោយ"],
                53 => ["ធម្មតា", "ខិតខំប្រឹងប្រែងខ្លាំងតែទទួលបានលទ្ធផលតិចតួច"],
                54 => ["អាក្រក់", "ល្អតែសំបកក្រៅតែតាមការពិតមានឧបសគ្គ និងគ្រោះថ្នាក់"],
                55 => ["អាក្រក់ណាស់", "ជួបឧបសគ្គ មិនចេះអស់អាចមានគ្រោះថ្នាក់"],
                56 => ["ល្អ", "ខិតខំប្រឹងប្រែងអាចកែប្រែនូវជោគវាសនា"],
                57 => ["ធម្មតា", "មានឧបសគ្គច្រើន តែសំណាងល្អនឹងមកពីក្រោយ"],
                58 => ["អាក្រក់", "ពេលជួបនិងបញ្ហាចិត្តមិត្តនឹងនរពិបាកសំរេចចិត្ត"],
                59 => ["ធម្មតា", "ចិត្តច្របូកច្របល់ពិបាកសំរេចចិត្ត"],
                60 => ["អាក្រក់", "ជួបឧបសគ្គច្រើន"],
                61 => ["អាក្រក់", "មានរឿងស្មុគស្មាញច្រើនពិបាកសំរេចអ្វីៗដែលបានប៉ងទុក"],
                62 => ["ល្អ", "ខិតខំនិងទទួលបាននូវផលប្រយោជន៍"],
                63 => ["អាក្រក់", "ខឹងខំ តែគ្មានទទួលបានផលប្រយោជន៍អ្វីឡើយ"],
                64 => ["ល្អ", "មានសំណាងល្អអាចប្រកបមុខជំនួយបានធំបាន"],
                65 => ["ធម្មតា", "ល្អ តែខ្វះទំនុកចិត្តលើខ្លួនឯង"],
                66 => ["ល្អណាស់", "ធ្វើអ្វីៗតែងបានសំរេចមាសប្រាក់ហូរចូលច្រើន"],
                67 => ["ល្អ", "ប្រសិនបើអាចក្តាប់ជាប់នូវឱកាសល្អអាចទទួលបានជោគជំនះ"],
                68 => ["អាក្រក់", "ស្ថានភាពមិននឹងនរអាចចាញ់បោកគេជួបឧបសគ្គច្រើន"],
                69 => ["អាក្រក់", "រកស៊ីខាតបង់ជួបភាពច្របូកច្របល់និងឧបសគ្គ"],
                70 => ["ធម្មតា", "សំណាងល្អឬអាក្រក់អាស្រ័យលើភាពក្លាហាន"],
                71 => ["អាក្រក់", "បានហើយតែប្រែជាបាត់បង់ទៅវិញពិបាកសំរេចតាមបំណងណាស់"],
                72 => ["ល្អ", "មានសុភមង្គលនិងសំណាងល្អ"],
                73 => ["ធម្មតា", "បើសិនជារុញរាពិបាកនិងទទួលជោគជំនះណាស់"],
                74 => ["ធម្មតា", "មានសំណាងល្អណាស់ក៏មានសំណាងអក្រក់ដែរ"],
                75 => ["អាក្រក់", "ការងាររកស៊ីខាតបង់ឱកាស អស់ទ្រព្យសម្បត្តិ"],
                76 => ["ល្អ", "ពិបាកមុនស្រណុកក្រោយ"],
                77 => ["ធម្មតា", "មានលាភមានបង់មិនអាចស្តុកស្តម្ភ"],
                78 => ["ធម្មតា", "អនាគតមិនសូវភ្លឺស្វាងទេហើយក៏មិនសូវមានទ្រព្យសម្បត្តិដែរ"],
                79 => ["អាក្រក់", "បានហើយតែប្រែជាខាតបង់ទៅវិញខិតខំឥតប្រយោជន៍"],
                80 => ["ល្អណាស់", "អាចទទួលបានជោគជ័យច្រើន"]
        ];

        if (isset($meanings[$luckyNumber])) {
            $status = $meanings[$luckyNumber][0];
            $meaning = $meanings[$luckyNumber][1];
        }
    }
}
?>

<div class="header">
    <div class="logo-container">
        <img src="RbgBBU.png" alt="BBU Logo">
        <div class="bbu-text">
            Build Bright University<br>
            <small>សាកលវិទ្យាល័យបៀលប្រាយ</small>
        </div>
    </div>
    <a href="index.php" class="home-btn">Home</a>
</div>

<div class="main-container">
    <div class="page-title">ទស្សន៍ទាយលេខទូរស័ព្ទ</div>
    
    <form method="POST" id="predictForm" onsubmit="return validateSubmission()">
        <label class="input-label" for="phone_number">Phone Number</label>
        
        <input type="text" name="phone_number" id="phone_number" class="phone-input" 
               maxlength="10" 
               placeholder="បញ្ចូលលេខទូរស័ព្ទ ១០ ខ្ទង់"
               onkeypress="return event.charCode >= 48 && event.charCode <= 57"
               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
               value="<?php echo htmlspecialchars($phone_input); ?>" autocomplete="off">
        <br>
        <button type="submit" name="predict" class="btn-predict">ទស្សន៍ទាយ</button>
    </form>

    <div class="result-wrapper">
        <div class="result-row">
            <span class="result-label">លេខសំណាងរបស់អ្នកគឺ</span>
            <div class="box-blue"><?php echo $luckyNumber; ?></div>
            
            <span class="result-label">កម្រិត:</span>
            <div class="box-blue"><?php echo $status; ?></div>
        </div>

        <div class="result-label" style="margin-bottom: 10px;">អត្ថន័យ:</div>
        <div class="meaning-box">
            <?php echo $meaning; ?>
        </div>
    </div>
</div>

<script>
function validateSubmission() {
    var phone = document.getElementById("phone_number").value;
    
    // លោត Message Box ប្រសិនបើទទេ ឬមិនគ្រប់ ១០ ខ្ទង់ [cite: 9]
    if (phone.trim() === "") {
        alert("សូមបញ្ចូលលេខទូរស័ព្ទជាមុនសិន!");
        return false;
    }
    if (phone.length !== 10) {
        alert("សូមបញ្ចូលលេខទូរស័ព្ទឱ្យបានត្រឹមត្រូវ (១០ ខ្ទង់គត់)!");
        return false;
    }
    return true;
}
</script>

</body>
</html>