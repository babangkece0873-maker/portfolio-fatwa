<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

$nama=$_POST['nama'];
$deskripsi=$_POST['deskripsi'];

mysqli_query($conn,
"INSERT INTO project
(nama_project,deskripsi)
VALUES
('$nama','$deskripsi')");

header("Location:index.php");
}
?>

<h2>Tambah Project</h2>

<form method="POST">

<input type="text"
name="nama"
placeholder="Nama Project">

<br><br>

<textarea
name="deskripsi">
</textarea>

<br><br>

<button name="simpan">
Simpan
</button>

</form>