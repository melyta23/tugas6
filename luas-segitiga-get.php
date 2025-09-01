<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hitung Luas Segitiga</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        input[type="number"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        input[type="submit"] {
            background: #ff6f61;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 15px;
            transition: 0.3s;
        }
        input[type="submit"]:hover {
            background: #e85a4f;
        }
        .result {
            margin-top: 20px;
            padding: 12px;
            border-radius: 8px;
            background: #f0f8ff;
            font-weight: bold;
            color: #333;
        }
        .error {
            margin-top: 20px;
            padding: 12px;
            border-radius: 8px;
            background: #ffe0e0;
            font-weight: bold;
            color: #c00;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Hitung Luas Segitiga</h2>
        <form method="GET">
            <input type="number" name="alas" placeholder="Masukkan alas"><br>
            <input type="number" name="tinggi" placeholder="Masukkan tinggi"><br>
            <input type="submit" value="Hitung Luas">
        </form>

        <?php
        if (isset($_GET['alas']) && isset($_GET['tinggi'])) {
            $alas = $_GET['alas'];
            $tinggi = $_GET['tinggi'];

            if (is_numeric($alas) && is_numeric($tinggi) && $alas > 0 && $tinggi > 0) {
                $luas = 0.5 * $alas * $tinggi;
                echo "<div class='result'>✅ Luas Segitiga = $luas</div>";
            } else {
                echo "<div class='error'>⚠️ Masukkan angka positif yang valid untuk alas dan tinggi!</div>";
            }
        }
        ?>
    </div>
</body>
</html>