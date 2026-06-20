<?php
include 'koneksi.php';

$id=$_GET['id'];

$data=mysqli_query($conn,
"SELECT * FROM project
WHERE id='$id'");

$d=mysqli_fetch_array($data);

if(isset($_POST['update'])){

$nama=$_POST['nama'];
$deskripsi=$_POST['deskripsi'];

mysqli_query($conn,
"UPDATE project
SET
nama_project='$nama',
deskripsi='$deskripsi'
WHERE id='$id'");

header("Location:index.php");
}
?>

<form method="POST">

<input
type="text"
name="nama"
value="<?= $d['nama_project']; ?>">

<br><br>

<textarea
name="deskripsi"><?= $d['deskripsi']; ?></textarea>

<br><br>

<button name="update">
Update
</button>

</form>