<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>โปรแกรมคำนวณพื้นที่สี่เหลี่ยมขนมเปียกปูน</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* รีเซ็ตค่าเริ่มต้นและตั้งค่าฟอนต์ */
        body {
            font-family: 'Prompt', sans-serif;
            background-color: #f3f4f6; /* สีพื้นหลังโทนสว่างสบายตา */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }

        /* กล่องการ์ดสำหรับฟอร์ม */
        .calculator-card {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 350px;
        }

        /* หัวข้อ */
        .title {
            text-align: center;
            font-size: 22px;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 5px;
            color: #1f2937;
        }

        /* สูตรคำนวณ */
        .formula {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 25px;
            background-color: #f9fafb;
            padding: 10px;
            border-radius: 8px;
            border: 1px dashed #d1d5db;
        }

        /* จัดกลุ่ม Input */
        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4b5563;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 16px;
            font-family: 'Prompt', sans-serif;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        /* เอฟเฟกต์ตอนคลิกที่ช่องกรอกข้อมูล */
        .input-group input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        /* ปุ่มคำนวณ */
        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #3b82f6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Prompt', sans-serif;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
        }

        .btn-submit:hover {
            background-color: #2563eb;
        }

        .btn-submit:active {
            transform: scale(0.98);
        }
    </style>
</head>
<body>

    <div class="calculator-card">
        <h2 class="title">คำนวณพื้นที่</h2>
        <div class="formula">
            <strong>ขนมเปียกปูน</strong><br>
            ½ × เส้นทแยงมุม1 × เส้นทแยงมุม2
        </div>

        <form action="result.php" method="post">
            <div class="input-group">
                <label for="num1">ความยาวเส้นทแยงมุมที่ 1 (หน่วย)</label>
                <input type="number" id="num1" name="num1" placeholder="เช่น 6" required>
            </div>
            
            <div class="input-group">
                <label for="num2">ความยาวเส้นทแยงมุมที่ 2 (หน่วย)</label>
                <input type="number" id="num2" name="num2" placeholder="เช่น 8" required>
            </div>
            
            <button type="submit" class="btn-submit">คำนวณผลลัพธ์</button>
        </form>
    </div>

</body>
</html>