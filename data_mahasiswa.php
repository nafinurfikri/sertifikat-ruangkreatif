<?php include "header.php"; ?>

<div class="container">

<?php
$view = isset($_GET['view']) ? $_GET['view'] : null;

switch($view){
	default:
	?>
	<div class="row">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h3 class="panel-title">Data Siswa Lulus</h3>
			</div>
			<div class="panel-body">
				<a class="btn btn-primary" style="margin-bottom: 10px" href="data_mahasiswa.php?view=tambah">Tambah Data</a>
				<table class="table table-bordered table-striped">
					<tr>
						<th>No</th>
						<th>No. Reg</th>
						<th>Nama Siswa</th>
						<th>Program</th>
						<th>Tanggal Lulus</th>
						<th>Nomor Sertifikat</th>
						<th>Nilai</th>
						<th>Sertifikat</th>
					</tr>
					<?php
					$sql=mysqli_query($konek, "SELECT * FROM mahasiswa ORDER BY id ASC");
					$no=1;
					while($d=mysqli_fetch_array($sql)):
					?>
						<tr>
							<td width='40px' align='center'><?= $no ?></td>
							<td><?= $d["npm"] ?></td>
							<td><?= $d["nama_mhs"] ?></td>
							<td><?= $d["prodi"] ?></td>
							<td><?= $d["tgl_lulus"] ?></td>
							<td><?= $d["no_ijazah"] ?></td>
							<td><?= intval($d["ipk"] * 10) ?></td>
							<td width='180px' align='center'>
								<a class='btn btn-danger btn-sm' href='buatQRCode.php?npm=<?= $d["npm"] ?>&nomor=<?= $d["no_ijazah"] ?>'>Buat Kode QR</a>
								<a class='btn btn-success btn-sm' href='cetak_ijazah.php?id=<?= $d["id"] ?>' target='_blank'>Cetak</a>
							</td>
						</tr>			
					<?php $no++; endwhile ?>
					
				</table>
			</div>
		</div>
	</div>

<?php
	break;
	case "tambah":

?>
	<div class="row">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h3 class="panel-title">Tambah Data Siswa Lulus</h3>
			</div>
			<div class="panel-body">
				
				<form method="post" action="aksi_mahasiswa.php?act=insert">
					<table class="table">
						<tr>
							<td width="160">No. Reg</td>
							<td>
								<div class="col-md-4"><input class="form-control" type="text" name="npm" required /></div>
							</td>
						</tr>
						<tr>
							<td>Nama Siswa</td>
							<td><div class="col-md-6"><input class="form-control" type="text" name="nama" required /></div></td>
						</tr>
						<tr>
							<td>Program</td>
							<td>
								<div class="col-md-6">
									<select name="prodi" class="form-control">
									<option value="Adobe Photoshop">Adobe Photoshop</option>   
									<option value="Adobe Illustrator">Illustrator</option>
									<option value="CorelDraw">CorelDraw</option>
									<option value="Desain Canva">Desain Canva</option>
									<option value="CorelDraw dan Adobe Photoshop">CorelDraw dan Adobe Photoshop</option>
									<option value="Adobe Photoshop dan Illustrator">Adobe Photoshop dan Illustrator</option> 
									<option value="Adobe Premiere Pro">Adobe Premiere Pro</option>  
									<option value="Adobe After Effect">Adobe After Effect</option> 
									<option value="Video Editing (Adobe Premiere Pro dan After Effect)">Video Editing (Adobe Premiere Pro dan After Effect)</option>
									<option value="Desain UI/UX dengan Figma">Desain UI/UX dengan Figma</option> 
									<option value="Game Programming (Java, HTML, CSS)">Game Programming (Java, HTML, CSS)</option>
									<option value="Wordpress Dev">Wordpress Dev</option>
									<option value="Web Programming (PHP, Mysql)">Web Programming (PHP, Mysql)</option>
									<option value="Web Design & Programming (HTML, CSS, PHP, Mysql)">Web Design & Programming (HTML, CSS, PHP, Mysql)</option>
									<option value="Autocad 2D">Autocad 2D</option>
									<option value="Autocad 3D">Autocad 3D</option>
									<option value="Autocad 2D & 3D">Autocad 2D & 3D</option>
									<option value="Microsoft Office (Word, Excel, Power Point)">Microsoft Office (Word, Excel, Power Point)</option>
									<option value="Microsoft Office (Excel, Power Point)">Microsoft Office (Excel, Power Point)</option>
									<option value="Microsoft Office (Word, Excel)">Microsoft Office (Word, Excel)</option>
									<option value="Microsoft Office Word">Microsoft Office Word</option>
									<option value="Microsoft Office Excel Basic">Microsoft Office Excel Basic</option>
									<option value="Microsoft Office Power Point">Microsoft Office Power Point</option>
									<option value="Microsoft Office Excel Intermediate">Microsoft Office Excel Intermediate</option>
									<option value="Microsoft Office Excel Advanced">Microsoft Office Excel Advanced</option>
									<option value="MS. Excel Intermediate-Advanced">MS. Excel Intermediate-Advanced</option>
									<option value="MS. Excel Basic-Intermediate-Advanced">MS. Excel Basic-Intermediate-Advanced</option>
									<option value="MS. Power Point Intermediate">MS. Power Point Intermediate</option>
									<option value="MS. Power Point Basic-Intermediate">MS. Power Point Basic-Intermediate</option>
									<option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
									<option value="Internship Ruangkreatif">Internship Ruangkreatif</option>
									<option value="TOEFL ETP (English Proficiency Test)">TOEFL ETP (English Proficiency Test)</option>
									<option value="Data Science:Python">Data Science:Python</option>
						        	<option value="Comic Strip & Motion Graphic">Comic Strip & Motion Graphic</option>
						        	<option value="Landing Page">Landing Page</option>
						        	<option value="Microsoft Office (Word, Power Point)">Microsoft Office (Word, Power Point)</option>
						        	<option value="Bahasa Inggris (Basic Level)">Bahasa Inggris (Basic Level)</option>
						        	<option value="SketchUp">SketchUp</option>
						        <option value="Instruktur Desain Grafis">Instruktur Desain Grafis</option>
						        <option value="Pelatihan Operator Komputer KORBIMOB TA 2025">Pelatihan Operator Komputer KORBIMOB TA 2025</option>
									</select>
								</div>
							</td>
						</tr>
						<tr>
							<td>Tanggal Lulus</td>
							<td><div class="col-md-4"><input class="form-control" type="date" name="tgllulus" required /></div></td>
						</tr>
						<tr>
							<td>No. Sertifikat</td>
							<td><div class="col-md-6"><input class="form-control" type="text" name="noijazah" required /></div></td>
						</tr>
						<tr>
							<td>Nilai</td>
							<td><div class="col-md-2"><input class="form-control" type="number" step="0.01" name="ipk" required /></div></td>
						</tr>
						<tr>
							<td></td>
							<td>
							<div class="col-md-6">
								<input class="btn btn-primary" type="submit" value="Simpan" />
								<a class="btn btn-danger" href="data_mahasiswa.php">Kembali</a>
								</div>
							</td>
						</tr>
					</table>
				</form>

			</div>
		</div>
	</div>

<?php
	break;
}
?>

</div>

<?php include "footer.php"; ?>