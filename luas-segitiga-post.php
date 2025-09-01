<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Luas Segitiga</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            font-family: "Poppins", sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4, #a18cd1, #fbc2eb);
            background-size: 300% 300%;
            animation: gradientBG 10s ease infinite;
        }

        @keyframes gradientBG {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        .card {
            background: #fff;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.25);
            width: 380px;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(30px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            margin-bottom: 25px;
            font-size: 24px;
            color: #333;
            position: relative;
        }

        h2::after {
            content: "";
            display: block;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #ff9a9e, #fad0c4);
            margin: 8px auto 0;
            border-radius: 2px;
        }

        .input-group {
            display: flex;
            align-items: center;
            margin: 12px 0;
            background: #f3f4f6;
            border-radius: 12px;
            padding: 10px 15px;
        }

        .input-group span {
            font-size: 18px;
            margin-right: 10px;
            color: #ff758c;
        }

        .input-group input {
            border: none;
            outline: none;
            background: transparent;
            flex: 1;
            font-size: 16px;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
            width: 100%;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(255,118,151,0.4);
        }

        .hasil {
            margin-top: 25px;
            font-size: 18px;
            font-weight: 600;
            color: #333;
            background: #f9fafb;
            padding: 15px;
            border-left: 6px solid #ff758c;
            border-radius: 10px;
            box-shadow: inset 0 0 5px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Kalkulator Luas Segitiga</h2>
        <form method="POST">
            <div class="input-group">
                <span>📐</span>
                <input type="text" name="alas" placeholder="Masukkan alas">
            </div>
            <div class="input-group">
                <span>📏</span>
                <input type="text" name="tinggi" placeholder="Masukkan tinggi">
            </div>
            <input type="submit" value="Hitung Luas">
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $alas = $_POST['alas'];  
            $tinggi = $_POST['tinggi'];           

            if (is_numeric($alas) && is_numeric($tinggi)) {
                $luas = 2* $alas * $tinggi;
                echo "<div class='hasil'>Luas Segitiga = " . $luas . "</div>";
            } else {
                echo "<div class='hasil'>⚠️ Masukkan angka yang valid untuk alas dan tinggi!</div>";
            }
        }
        ?>
    </div>
</body>
</html>
