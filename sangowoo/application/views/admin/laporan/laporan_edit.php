<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
	<h1 class="h2">Edit Laporan</h1>
</div>
<!-- table admin ppdb -->
<form method="post" enctype="multipart/form-data">
	<div class="mb-3">
		<label class="form-label">id laporan</label>
		<input type="number" name="id_laporan" class="form-control" value="<?php echo $tkt['id_laporan'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">id staff</label>
		<input type="number" name="id_staff" class="form-control" value="<?php echo $tkt['id_staff'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">nama staff</label>
		<input type="text" name="nama_staff" class="form-control" value="<?php echo $tkt['nama_staff'] ?>">
	</div>
	<div class="mb-3">
		<label class="form-label">nam kriteria</label>
		<input type="text" name="nama_kriteria" class="form-control" value="<?php echo $tkt['nama_kriteria'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">nilai perangkingan</label>
		<input type="number" name="nilai_perangkingan" class="form-control" value="<?php echo $tkt['nilai_perangkingan'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">tgl penilaian</label>
		<input type="date" name="tgl_penilaian" class="form-control" value="<?php echo $tkt['tgl_penilaian'] ?>">
	</div>
    <div class="mb-3">
		<label class="form-label">komentar</label>
		<input type="text" name="komentar" class="form-control" value="<?php echo $tkt['komentar'] ?>">
	</div>
	<div>
		<button class="btn btn-primary" onClick="return confirm('Yakin Simpan!')">Simpan</button>
	</div>
</form>