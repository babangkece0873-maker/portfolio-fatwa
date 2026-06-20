<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Portofolio Fatwa Maulana</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
<h1>PORTOFOLIO PRIBADI</h1>
</div>

<div class="container">

<div class="hero">
<img src="foto.jpeg" class="foto">

<h1>Fatwa Maulana</h1>

<p>Mahasiswa Semester 4 Teknik Informatika</p>
</div>

<div class="card">
<h2>Tentang Saya</h2>

<p>
Saya adalah mahasiswa semester 4 yang memiliki minat pada
bidang pemrograman, web development, jaringan komputer,
database dan artificial intelligence.
</p>
</div>

<div class="card">
<h2>Data Diri</h2>

<ul>
<li>Nama : Fatwa Maulana</li>
<li>Status : Mahasiswa</li>
<li>Semester : 4</li>
<li>Universitas : UIR</li>
</ul>
</div>

<div class="card">
<h2>Skill</h2>

<ul>
<li>HTML</li>
<li>CSS</li>
<li>PHP</li>
<li>MySQL</li>
<li>Cisco Networking</li>
</ul>
</div>

<div class="card">

<h2>CRUD Project</h2>

<a href="tambah.php" class="btn">
Tambah Project
</a>

<br><br>

<table>

<tr>
<th>No</th>
<th>Nama Project</th>
<th>Deskripsi</th>
<th>Aksi</th>
</tr>

<?php

$no=1;

$data=mysqli_query($conn,
"SELECT * FROM project");

while($d=mysqli_fetch_array($data))
{
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_project']; ?></td>

<td><?= $d['deskripsi']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id']; ?>">
Edit
</a>

|

<a href="hapus.php?id=<?= $d['id']; ?>">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>