<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator FPB</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background: white;
            padding: 30px;
            width: 320px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
        }

        input:focus {
            border-color: #667eea;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: none;
            border-radius: 8px;
            background: #667eea;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5a67d8;
        }

        .result {
            margin-top: 20px;
            padding: 10px;
            border-radius: 8px;
        }

        .prima {
            background: #d4edda;
            color: #155724;
        }

        .tidak {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>🔢 Kalkulator FPB</h2>

    <form method="POST">
        <input type="number" name="a" placeholder="Masukkan Nilai A" required>
        <input type="number" name="b" placeholder="Masukkan Nilai B" required>
        <button type="submit" name="hitung">Hitung FPB</button>
    </form>

    <?php
    if(isset($_POST['hitung'])){

        $a = $_POST['a'];
        $b = $_POST['b'];

        function fpb($a, $b){
            while($b != 0){
                $temp = $b;
                $b = $a % $b;
                $a = $temp;
            }
            return $a;
        }

        $hasil = fpb($a, $b);

        if($hasil == 1){
            echo "<div class='result prima'>";
            echo "<h3>FPB: $hasil</h3>";
            echo "Kedua angka RELATIF PRIMA";
            echo "</div>";
        } else {
            echo "<div class='result tidak'>";
            echo "<h3>FPB: $hasil</h3>";
            echo "TIDAK RELATIF PRIMA";
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>