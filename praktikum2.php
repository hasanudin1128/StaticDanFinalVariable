<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum 2 - Static Method</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px; background-color: #f4f4f9; }
        .container { max-width: 500px; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: auto; }
        h2 { color: #333; text-align: center; border-bottom: 2px solid #8e44ad; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="number"], select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #8e44ad; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; font-weight: bold; margin-top: 10px; }
        button:hover { background-color: #732d91; }
        .result { margin-top: 20px; padding: 15px; background: #e7f3ff; border-left: 5px solid #2196F3; font-size: 18px; text-align: center; font-weight: bold; }
        .note { font-size: 12px; color: #666; margin-top: 5px; font-style: italic; }
    </style>
</head>
<body>

<div class="container">
    <h2>Kalkulator Static Method</h2>

    <?php
    class Matematika {
        public static function kali($a, $b) {
            return $a * $b;
        }

        public static function bagi($a, $b) {
            if ($b == 0) return "Error: Dibagi dengan nol!";
            return $a / $b;
        }

        public static function tambah($a, $b) {
            return $a + $b;
        }

        public static function kurang($a, $b) {
            return $a - $b;
        }

        public static function luasPersegi($sisi) {
            return $sisi * $sisi;
        }
    }

    $hasil = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $angka1 = isset($_POST['angka1']) ? (float)$_POST['angka1'] : 0;
        $angka2 = isset($_POST['angka2']) ? (float)$_POST['angka2'] : 0;
        $operasi = $_POST['operasi'];

        switch ($operasi) {
            case 'tambah':
                $hasil = "$angka1 + $angka2 = " . Matematika::tambah($angka1, $angka2);
                break;
            case 'kurang':
                $hasil = "$angka1 - $angka2 = " . Matematika::kurang($angka1, $angka2);
                break;
            case 'kali':
                $hasil = "$angka1 x $angka2 = " . Matematika::kali($angka1, $angka2);
                break;
            case 'bagi':
                $hasil = "$angka1 / $angka2 = " . Matematika::bagi($angka1, $angka2);
                break;
            case 'luas':
                $hasil = "Luas Persegi (sisi $angka1) = " . Matematika::luasPersegi($angka1);
                break;
        }
    }
    ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="angka1">Angka 1 (atau Sisi Persegi):</label>
            <input type="number" step="any" name="angka1" id="angka1" required value="<?php echo isset($_POST['angka1']) ? $_POST['angka1'] : ''; ?>">
        </div>

        <div class="form-group">
            <label for="angka2">Angka 2:</label>
            <input type="number" step="any" name="angka2" id="angka2" value="<?php echo isset($_POST['angka2']) ? $_POST['angka2'] : ''; ?>">
            <div class="note">*Kosongkan/Abaikan Angka 2 jika memilih operasi Luas Persegi.</div>
        </div>

        <div class="form-group">
            <label for="operasi">Pilih Operasi:</label>
            <select name="operasi" id="operasi">
                <option value="tambah">Tambah (+)</option>
                <option value="kurang">Kurang (-)</option>
                <option value="kali">Kali (x)</option>
                <option value="bagi">Bagi (/)</option>
                <option value="luas">Luas Persegi</option>
            </select>
        </div>

        <button type="submit">Hitung</button>
    </form>

    <?php
    if ($hasil != "") {
        echo "<div class='result'>Hasil: $hasil</div>";
    }
    ?>

</div>

</body>
</html>