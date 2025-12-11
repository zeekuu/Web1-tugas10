<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas P10</title>
</head>
<body>
    <div class="judul">
        <div class="bio">
        <h1>Tengku Muhamad Azi Juniar</h1>
        <h1>251110204</h1>
        <h1>D2025</h1>
        </div>
        <h1>TUGAS PERTEMUAN 10</h1>
    </div>
    <div class="container">
        <div class="card">
            <h1>Input Nilai Mahasiswa</h1>
            <?php
                $namaMHS = ["Leonardo","Misel","Mickel","Rudi","Budi","Siti"];
                $nilaiMHS = [90,97,87,84,82,91];
                $rataR = ($nilaiMHS[0] + $nilaiMHS[1] + $nilaiMHS[2] + $nilaiMHS[3] + $nilaiMHS[4] + $nilaiMHS[5]) / 6;
                

                echo "<br>$namaMHS[0]: <strong>$nilaiMHS[0]</strong> <br>";
                echo "$namaMHS[1]: <strong>$nilaiMHS[1]</strong> <br>";
                echo "$namaMHS[2]: <strong>$nilaiMHS[2]</strong> <br>";
                echo "$namaMHS[3]: <strong>$nilaiMHS[3]</strong> <br>";
                echo "$namaMHS[4]: <strong>$nilaiMHS[4]</strong> <br>";
                echo "$namaMHS[5]: <strong>$nilaiMHS[5]</strong> <br>";
                echo "<br>Nilai Rata - rata: <strong>$rataR</strong> ";
                ?>
        </div>
        <div class="card">
            <h1>Operator Aritmatika</h1>
            <?php
                $operator = ["Rata - rata","Penjumlahan","Pengurangan", "Pembagian", "Perkalian", "Sisa Bagi"];
                $nilai1 = 32;
                $nilai2 = 15;
                $penjumlahan = $nilai1 + $nilai2;
                $pengurangan = $nilai1 - $nilai2;
                $pembagian = $nilai1 / $nilai2;
                $perkalian = $nilai1 * $nilai2;
                $sisaBagi = $nilai1 % $nilai2;
                echo "<br>32 + 15: <strong> $penjumlahan </strong> <br>";
                echo "32 - 15: <strong> $pengurangan </strong> <br>";
                echo "32 x 15: <strong> $perkalian </strong> <br>";
                echo "32 / 15: <strong> $pembagian </strong> <br>";
                echo "Sisa Bagi: <strong> $sisaBagi </strong> <br>";
            ?>
        </div>
        <div class="card">
            <h1>Perulangan</h1>
            <div class="layout">
                <div>
                    <p>Increment:</p>
                    <?php
                    $a = 0;
                    for($a = 0; $a < 10 ; $a++){
                        echo "<br>Ini Perulangan <strong>ke-$a</strong>";
                    }
                    ?>
                </div>
                <div>
                    <p>Decrement:</p>
                    <?php
                    $b = 10;
                    for($b = 10; $b > 0 ; $b--){
                        echo "<br>Ini Perulangan <strong>ke-$b</strong>";
                    }
                    ?>
                </div>
            </div>
        </div>
        <div class="card">
            <h1>Kategori/Grade A/B/C/D</h1>
            <div class="layout">
                <div>
                    <?php
                        $nama = "Budiman";
                        $nilai = 90;

                        if($nilai >= 90){
                            $grade = "A";
                        }else if($nilai >= 80){
                            $grade = "B";
                        }else if($nilai >= 70){
                            $grade = "C";
                        }else if($nilai >= 60){
                            $grade = "D";
                        }else {
                            $grade = "E";
                        }
                        echo "<br>Nama: <strong>$nama</strong> <br>";
                        echo "Nilai: <strong>$nilai</strong> <br>";
                        echo "Grade: <strong>$grade</strong>";
                    ?>
                </div>
                <div>
                    <?php
                        $nama2 = "Saepul";
                        $nilai2 = 78;
                        if($nilai2 >= 90){
                            $grade = "A";
                        }else if($nilai2 >= 80){
                            $grade = "B";
                        }else if($nilai2 >= 70){
                            $grade = "C";
                        }else if($nilai2 >= 60){
                            $grade = "D";
                        }else {
                            $grade = "E";
                        }
                        echo "<br>Nama: <strong>$nama2</strong> <br>";
                        echo "Nilai: <strong>$nilai2</strong> <br>";
                        echo "Grade: <strong>$grade</strong>";
                    ?>
                </div>
                <div>
                    <?php
                        $nama3 = "Anomali";
                        $nilai3 = 30;
                        if($nilai2 >= 90){
                            $grade = "A";
                        }else if($nilai3 >= 80){
                            $grade = "B";
                        }else if($nilai3 >= 70){
                            $grade = "C";
                        }else if($nilai3 >= 60 ){
                            $grade = "D";
                        }else {
                            $grade = "E";
                        }
                        echo "<br>Nama: <strong>$nama3</strong> <br>";
                        echo "Nilai: <strong>$nilai3</strong> <br>";
                        echo "Grade: <strong>$grade</strong>";
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<style>
    * {
        padding: 0;
        margin: 0;
    }
    .judul {
        background-color: #1b1b1b;
        color: #fbfbfb;
        padding: 20px;
        border-radius: 0 0 20px 20px;
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        align-items: center;
    }

    .bio {
        text-align: left;
    }

    .container {
        margin-top: 10px;
        display: grid;
        grid-template-columns: auto auto auto;
        justify-content: center;
        gap: 30px;
    }

    .card {
        background-color: #005461;
        color: #F4F4F4;
        padding: 20px;
        border-radius: 10px;
    }
    
    .layout {
        display: flex;
        gap: 20px;
    }

    strong {
        color: #8CE4FF;
    }
</style>