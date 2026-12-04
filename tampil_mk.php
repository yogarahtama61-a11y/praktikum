<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM matakuliah ORDER BY semester ASC, kode_mk ASC");

$hasil_sum = mysqli_query($koneksi, "SELECT SUM(sks) AS total_sks FROM matakuliah");
$data_sum = mysqli_fetch_array($hasil_sum);
$total_sks = $data_sum['total_sks'];
?>

<h2>Data Mata Kuliah</h2>
<table border="1">
<tr>
<th>No</th>
<th>Kode MK</th>
<th>Nama MK</th>
<th>SKS</th>
<th>Semester</th>
<th>Jenis</th>
<th>Dosen Pengampu</th>
</tr>

<?php
$no = 1;
while($row = mysqli_fetch_array($query)) {
?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $row['kode_mk']; ?></td>
<td><?php echo $row['nama_mk']; ?></td>
<td><?php echo $row['sks']; ?></td>
<td><?php echo $row['semester']; ?></td>
<td><?php echo $row['jenis']; ?></td>
<td><?php echo $row['dosen_pengampu']; ?></td>
</tr>
<?php } ?>
</table>

<p>Total SKS: <?php echo $total_sks; ?> SKS</p>
