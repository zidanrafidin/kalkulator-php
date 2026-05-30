<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
</head>
<body>
    <h2>Kalkulator Sederhana</h2>
    
    <form method="POST" action="">
        Angka 1: <br>
        <input type="number" name="angka1" step="any" required><br><br>
        
        Angka 2: <br>
        <input type="number" name="angka2" step="any" required><br><br>
        
        Operasi: <br>
        <select name="operator">
            <option value="tambah">Tambah (+)</option>
            <option value="kurang">Kurang (-)</option>
            <option value="kali">Kali (×)</option>
            <option value="bagi">Bagi (÷)</option>
        </select><br><br>
        
        <input type="submit" name="hitung" value="Hitung">
    </form>

    <?php
    // Cek apakah form sudah disubmit
    if (isset($_POST['hitung'])) {
        // Ambil data dari form
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operator = $_POST['operator'];
        
        // Variabel untuk menyimpan hasil
        $hasil = 0;
        
        // Proses perhitungan
        if ($operator == "tambah") {
            $hasil = $angka1 + $angka2;
            echo "<h3>Hasil: $angka1 + $angka2 = $hasil</h3>";
        } 
        elseif ($operator == "kurang") {
            $hasil = $angka1 - $angka2;
            echo "<h3>Hasil: $angka1 - $angka2 = $hasil</h3>";
        }
        elseif ($operator == "kali") {
            $hasil = $angka1 * $angka2;
            echo "<h3>Hasil: $angka1 × $angka2 = $hasil</h3>";
        }
        elseif ($operator == "bagi") {
            if ($angka2 != 0) {
                $hasil = $angka1 / $angka2;
                echo "<h3>Hasil: $angka1 ÷ $angka2 = $hasil</h3>";
            } else {
                echo "<h3 style='color: red;'>Error: Tidak bisa membagi dengan nol!</h3>";
            }
        }
    }
    ?>
</body>
</html>