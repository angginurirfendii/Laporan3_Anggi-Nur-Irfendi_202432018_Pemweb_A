<?php
// Anggi Nur Irfendi - 202432018 | Laporan 3 PEMWEB A
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Mata Kuliah</title>
</head>
<body>

<h2>Program Informasi Mata Kuliah</h2>
<p>Nama: Anggi Nur Irfendi</p>
<p>NIM: 202432018</p>

<form method="post" action="">
    <label for="nama_matkul">Masukkan Nama Mata Kuliah:</label><br><br>
    <input type="text" name="nama_matkul" id="nama_matkul" placeholder="Contoh: Pemrograman Web"
           value="<?php echo isset($_POST['nama_matkul']) ? htmlspecialchars($_POST['nama_matkul']) : ''; ?>">
    <button type="submit" name="cari">Cari</button>
</form>

<br>

<?php
if (isset($_POST['cari'])) {
    $input_asli = trim($_POST['nama_matkul']);
    $matkul = strtolower($input_asli);

    if ($matkul == "data warehouse") {
        $laboratorium = "Information Retrieval Laboratory";
        $nama_matkul = "Data Warehouse";
        $kode_matkul = "IRL101";
        $sks = 3;
        $deskripsi = "Mata kuliah yang mempelajari konsep pengumpulan, penyimpanan, dan pengelolaan data dalam jumlah besar untuk kebutuhan analisis.";
    } elseif ($matkul == "data mining") {
        $laboratorium = "Information Retrieval Laboratory";
        $nama_matkul = "Data Mining";
        $kode_matkul = "IRL102";
        $sks = 3;
        $deskripsi = "Mata kuliah yang membahas proses menemukan pola, informasi, dan pengetahuan dari data menggunakan teknik tertentu.";
    } elseif ($matkul == "pengantar big data") {
        $laboratorium = "Information Retrieval Laboratory";
        $nama_matkul = "Pengantar Big Data";
        $kode_matkul = "IRL103";
        $sks = 3;
        $deskripsi = "Mata kuliah yang mengenalkan konsep dasar big data, karakteristik data besar, serta pemanfaatannya dalam berbagai bidang.";
    } elseif ($matkul == "pemrograman mobile") {
        $laboratorium = "Information Retrieval Laboratory";
        $nama_matkul = "Pemrograman Mobile";
        $kode_matkul = "IRL104";
        $sks = 3;
        $deskripsi = "Mata kuliah yang mempelajari pembuatan aplikasi pada perangkat mobile dengan memperhatikan tampilan dan fungsi aplikasi.";
    } elseif ($matkul == "pemrograman visual") {
        $laboratorium = "Software Engineering Laboratory";
        $nama_matkul = "Pemrograman Visual";
        $kode_matkul = "SEL101";
        $sks = 3;
        $deskripsi = "Mata kuliah yang membahas pembuatan program berbasis tampilan visual agar lebih mudah digunakan oleh pengguna.";
    } elseif ($matkul == "rekayasa perangkat lunak") {
        $laboratorium = "Software Engineering Laboratory";
        $nama_matkul = "Rekayasa Perangkat Lunak";
        $kode_matkul = "SEL102";
        $sks = 3;
        $deskripsi = "Mata kuliah yang mempelajari tahapan pengembangan perangkat lunak mulai dari analisis kebutuhan, desain, implementasi, hingga pengujian.";
    } elseif ($matkul == "pemrograman web") {
        $laboratorium = "Software Engineering Laboratory";
        $nama_matkul = "Pemrograman Web";
        $kode_matkul = "SEL103";
        $sks = 3;
        $deskripsi = "Mata kuliah yang mempelajari pembuatan website menggunakan HTML, CSS, JavaScript, PHP, dan teknologi pendukung lainnya.";
    } elseif ($matkul == "basis data") {
        $laboratorium = "Software Engineering Laboratory";
        $nama_matkul = "Basis Data";
        $kode_matkul = "SEL104";
        $sks = 3;
        $deskripsi = "Mata kuliah yang membahas konsep penyimpanan, pengolahan, dan pengelolaan data menggunakan sistem basis data.";
    } else {
        $laboratorium = "";
        $nama_matkul = "";
        $kode_matkul = "";
        $sks = "";
        $deskripsi = "";
    }

    if ($nama_matkul != "") {
        echo "<fieldset>";
        echo "<legend>Informasi Mata Kuliah</legend>";
        echo "Nama Laboratorium: " . $laboratorium . "<br>";
        echo "Nama Mata Kuliah: " . $nama_matkul . "<br>";
        echo "Kode Mata Kuliah: " . $kode_matkul . "<br>";
        echo "Jumlah SKS: " . $sks . "<br>";
        echo "Deskripsi: " . $deskripsi;
        echo "</fieldset>";
    } else {
        echo "<fieldset>";
        echo "Mata kuliah \"" . htmlspecialchars($input_asli) . "\" tidak ditemukan.";
        echo "</fieldset>";
    }
}
?>

</body>
</html>
