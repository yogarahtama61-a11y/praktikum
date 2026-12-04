<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM matakuliah");
$total_sks = 0;
?>

<h2>Data Mata Kuliah</h2>

<table border="1">
<tr>
  <th>Kode MK</th>
  <th>Nama MK</th>
  <th>SKS</th>
  <th>Semester</th>
  <th>Jenis</th>
  <th>Dosen Pengampu</th>
</tr>

<?php while($row = mysqli_fetch_array($query)) { ?>
<tr>
  <td><?php echo $row['kode_mk']; ?></td>
  <td><?php echo $row['nama_mk']; ?></td>
  <td><?php echo $row['sks']; ?></td>
  <td><?php echo $row['semester']; ?></td>
  <td><?php echo $row['jenis']; ?></td>
  <td><?php echo $row['dosen_pengampu']; ?></td>
</tr>
<?php $total_sks += $row['sks']; } ?>

</table>

<p>Total SKS: <?php echo $total_sks; ?> SKS</p>