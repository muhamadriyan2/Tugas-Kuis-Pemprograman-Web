<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Aplikasi Biodata Mahasiswa</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(120deg, #6a11cb 0%, #2575fc 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 40px;
      color: #333;
    }

    .container {
      width: 450px;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2575fc;
      border-bottom: 2px solid #eee;
      padding-bottom: 10px;
    }

    form {
      margin-bottom: 25px;
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 5px;
      color: #444;
    }

    input[type=text], select, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ddd;
      border-radius: 8px;
      transition: all 0.2s;
    }

    input[type=text]:focus, select:focus, textarea:focus {
      border-color: #2575fc;
      box-shadow: 0 0 5px rgba(37,117,252,0.4);
      outline: none;
    }

    input[type=radio], input[type=checkbox] {
      margin-right: 6px;
    }

    .radio-group, .checkbox-group {
      margin-bottom: 15px;
    }

    input[type=submit] {
      background: linear-gradient(90deg, #2575fc, #6a11cb);
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      width: 100%;
      font-size: 15px;
      font-weight: 600;
      transition: 0.3s;
    }

    input[type=submit]:hover {
      opacity: 0.9;
      transform: translateY(-2px);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      border-radius: 10px;
      overflow: hidden;
    }

    table, th, td {
      border: none;
    }

    th {
      background: #2575fc;
      color: #fff;
      padding: 10px;
      text-align: left;
      width: 40%;
    }

    td {
      background: #f9f9f9;
      padding: 10px;
    }

    p {
      background: #eaf3ff;
      padding: 10px;
      border-left: 5px solid #2575fc;
      border-radius: 6px;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Form Biodata Mahasiswa</h2>
    <form method="POST" action="">
      <label>Nama Lengkap:</label>
      <input type="text" name="nama">

      <label>NIM:</label>
      <input type="text" name="nim">

      <label>Program Studi:</label>
      <select name="prodi">
        <option value="Informatika">Informatika</option>
        <option value="Sistem Informasi">Sistem Informasi</option>
        <option value="Teknik Elektro">Teknik Elektro</option>
      </select>

      <label>Jenis Kelamin:</label>
      <div class="radio-group">
        <input type="radio" name="gender" value="Laki-laki"> Laki-laki
        <input type="radio" name="gender" value="Perempuan"> Perempuan
      </div>

      <label>Hobi:</label>
      <div class="checkbox-group">
        <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
        <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
        <input type="checkbox" name="hobi[]" value="Musik"> Musik
        <input type="checkbox" name="hobi[]" value="Traveling"> Traveling
      </div>

      <label>Alamat:</label>
      <textarea name="alamat" rows="3"></textarea>

      <input type="submit" name="submit_biodata" value="Kirim Biodata">
    </form>

    <?php
    if (isset($_POST['submit_biodata'])) {
        $nama = $_POST['nama'];
        $nim = $_POST['nim'];
        $prodi = $_POST['prodi'];
        $gender = $_POST['gender'] ?? "-";
        $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "-";
        $alamat = $_POST['alamat'];

        echo "<h2>Data Biodata</h2>";
        echo "<table>
                <tr><th>Nama</th><td>$nama</td></tr>
                <tr><th>NIM</th><td>$nim</td></tr>
                <tr><th>Program Studi</th><td>$prodi</td></tr>
                <tr><th>Jenis Kelamin</th><td>$gender</td></tr>
                <tr><th>Hobi</th><td>$hobi</td></tr>
                <tr><th>Alamat</th><td>$alamat</td></tr>
              </table>";
    }
    ?>

    <h2>Form Pencarian</h2>
    <form method="GET" action="">
      <label>Kata Kunci:</label>
      <input type="text" name="keyword">
      <input type="submit" name="cari" value="Cari">
    </form>

    <?php
    if (isset($_GET['cari'])) {
        $keyword = $_GET['keyword'];
        echo "<p>Anda mencari data dengan kata kunci: <b>$keyword</b></p>";
    }
    ?>
  </div>

</body>
</html>
