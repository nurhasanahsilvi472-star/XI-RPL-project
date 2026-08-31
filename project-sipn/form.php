<?php require 'navbar.php'?>

<!--container-->
<div class="container">

  <!-- card-->
  <div class="card">
    <div class="card-header">
      <strong>form tambah siswa</strong>
    </div>
    <div class="card-body">

      <form action="" method="POST">

        <h5 class="card-title">Data profil siswa </h5>
        <p class="card-text"></p>

        <!--form-->

        <!--NIS-->
        <div class="form-floating mb-3">
          <input type="text" class="form-control" name="nis" placeholder="32178906543">
          <label for="floatingInput">Nomor induk siswa | contoh 12345</label>
        </div>

        <!--nama-->
        <div class="form-floating mb-3">
          <input type="text" class="form-control" name="nama" placeholder="nama">
          <label for="floatingPassword">nama lengkap siswa | ujang kedu</label>
        </div>

        <!--kelas-->
        <div class="form-floating mb-5">
          <input type="text" class="form-control" name="kelas" placeholder="kelas">
          <label for="floatingPassword">kelas siswa | XI RPL-1</label>
        </div>

        <!--opsi jenis kelamin-->
        <h7 class="card-title">jenis kelamin: </h7>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="jenkel" value="laki laki">
          <label class="form-check-label" for="radioDefault1">
            laki laki
          </label>
        </div>
        <div class="form-check mb-4">
          <input class="form-check-input" type="radio" name="jenkel" value="perempuan" checked>
          <label class="form-check-label" for="radioDefault2">
            perempuan
          </label>
        </div>

        <div class="mb-3">
          <h1>Data Kredensial akun (Tabel Users)</h1>

          <!--username-->
          <label for="username" class="form-label"></label>
          <input type="text" class="form-control" name="username" placeholder="Username Akun | Contoh: ujang123">
        </div>

        <!--password-->
        <div class="mb-3">
          <label for="pass" class="form-label"></label>
          <input type="password" class="form-control" name="pass" placeholder="Password Akun | Contoh: password123">
        </div>
        
        <div class="mb-3">
          <button type="submit" name="kirim" class="btn btn-primary btn-sm">Submit</button>
          <button type="button" class="btn btn-secondary btn-sm">Kembali</button>
        </div>

        <?php 
        if (isset($_POST['kirim'])) {
            $nis = $_POST['nis']; 
            $nama = $_POST['nama']; 
            $kelas = $_POST['kelas']; 
            $jenkel = $_POST['jenkel'];
            $username = $_POST['username']; 
            $password = $_POST['pass']; 

            if (empty($nis) || empty($nama) || empty($kelas) || empty($username) || empty($password)) {
                echo "<script>alert('Gagal! Data tidak boleh kosong.');</script>";
            } else {
                echo "<script>alert('Data telah dikirim');</script>";
                ?>
                <hr>
                <h3>Data Siswa</h3>
                <?php
                echo "NIS = " . $nis . "<br>";
                echo "NAMA = " . $nama . "<br>";
                echo "KELAS = " . $kelas . "<br>";
                echo "JENIS KELAMIN = " . $jenkel . "<br>";
                echo "USERNAME = " . $username . "<br>";
            }
        }
        ?>

      </form>

    </div>
  </div>
</div>

<?php require 'footer.php'?>

```