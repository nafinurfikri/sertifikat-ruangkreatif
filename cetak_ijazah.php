<?php 
session_start();
if(isset($_SESSION['login'])){
	include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
	<title>Cek Validasi Sertifikat: https://sertifikat.school.ruangkreatif.com/</title>
	<link rel="icon" href="./assets/img/logo.png">
	<style type="text/css">
		body{
			font-family: Arial;
		}

		@media print{
			.no-print{
				display: none;
			}
		}

		table{
			border-collapse: collapse;
		}
	</style>
</head>
<body>
<table border="6" cellpadding="60" cellspacing="0" width="100%">
<tr>
	<td>
	<table width="100%">
		<?php
		$sql=mysqli_query($konek, "SELECT * FROM mahasiswa WHERE id='$_GET[id]'");
		$d=mysqli_fetch_array($sql);
		?>
		<tr>
			<td colspan="3">
				<center>
				<img src="assets/img/logo.png" width="90px">
    				<h1>RUANGKREATIF SCHOOL</h1>
				<p><b>PT. Techno Innovation Group</b>
				
				<br>Izin KEMENKUMHAM RI: AHU-031392.AH.01.30.Tahun 2022
				<br>Izin Lembaga Pelatihan KEMENAKER RI No.VIN: 2404327601</p>
				<hr>
				<br>
				<p>Dengan penuh kebanggaan dan apresiasi setinggi-tingginya kami terbitkan sertifikat belajar di Ruangkreatif School.</p>
				<p>Diberikan kepada: </p>

				<h1><u><?php echo $d['nama_mhs']; ?></u></h1>

				<p>Telah menyelesaikan dengan baik dan memenuhi segala syarat pendidikan kursus di lembaga pendidikan Ruangkreatif School. Kami berharap kedepan dengan kemampuan yang dilatih dan dikembangkan saat menempuh kegiatan belajar bersama kami menjadi investasi terbaik untuk anda sukses kedepannya.</p>
				<p>Kami ucapkan terimakasih yang sebesar-besarnya atas kepercayaan anda memilih Ruangkreatif School sebagai pilihan terbaik anda untuk belajar. Terdapat QR Code yang diapat dipindai untuk memastikan keabsahan sertifikat ini.</p>
				</center>
			</td>
		</tr>
		<tr>
			<td><img src="temp/<?php echo $d['npm'].".png"; ?>"</td>
			<td></td>
			<td width="300px">
				<p>Jakarta, <?php echo tglIndonesia(date('Y-m-d')); ?><br/>
				CEO PT.Techno Innovation Group,</p>
				<br/>
				<br/>
				<br/>
				<p><b>Riyantoro Djati, S.Kom., M.Kom.</b></p>
			</td>
		</tr>
	</table>
	</td>
</tr>
</table>
<br>
<center><a href="#" class="no-print" onclick="window.print();">Cetak/Print</a></center>
</body>
</html>

<?php
}else{
	header('location:login.php');
}
?>