<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลลัพธ์การคำนวณ</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }

        .result-card {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 350px;
            text-align: center;
        }

        .title {
            font-size: 24px;
            font-weight: 600;
            color: #1f2937;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .data-box {
            background-color: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            margin-bottom: 20px;
            text-align: left;
        }

        .data-box p {
            margin: 5px 0;
            color: #4b5563;
        }

        .result-highlight {
            font-size: 32px;
            font-weight: 600;
            color: #10b981; /* สีเขียวเด่นๆ สำหรับผลลัพธ์ */
            margin: 20px 0;
        }

        .btn-back {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background-color: #e5e7eb;
            color: #374151;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: background-color 0.3s;
            box-sizing: border-box;
        }

        .btn-back:hover {
            background-color: #d1d5db;
        }
    </style>
</head>
<body>
    <?php
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];

        $area = ($num1 * $num2) / 2;
    ?>

    <div class="result-card">
        <h2 class="title">ผลลัพธ์</h2>
        
        <div class="data-box">
            <p><strong>เส้นทแยงมุมที่ 1:</strong> <?php echo $num1; ?> หน่วย</p>
            <p><strong>เส้นทแยงมุมที่ 2:</strong> <?php echo $num2; ?> หน่วย</p>
        </div>

        <p style="margin-bottom: 5px; color: #6b7280;">พื้นที่สี่เหลี่ยมขนมเปียกปูนคือ</p>
        
        <div class="result-highlight">
            <?php echo $area; ?>
        </div>

        <a href="index.php" class="btn-back">กลับไปคำนวณใหม่</a>
    </div>
</body>
</html>